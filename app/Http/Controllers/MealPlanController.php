<?php

namespace App\Http\Controllers;

use App\Models\MealPlan;
use App\Models\ChatConversation;
use App\Services\MealPlanService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MealPlanController extends Controller
{
    public function create(Request $request, MealPlanService $service)
    {
        $user = $request->user();

        // Retrieve the completed chatbot conversation.
        $conversationId = $request->session()->get('santap_conversation_id');

        $conversation = ChatConversation::where('user_id', $user->id)
            ->where('status', 'completed')
            ->whereNotNull('selected_plan')
            ->when($conversationId, function ($query) use ($conversationId) {
                $query->where('id', $conversationId);
            })
            ->latest()
            ->first();

        // If the session conversation is unavailable, use the latest
        // completed conversation that has a selected plan.
        if (!$conversation && $conversationId) {
            $conversation = ChatConversation::where('user_id', $user->id)
                ->where('status', 'completed')
                ->whereNotNull('selected_plan')
                ->latest()
                ->first();
        }

        if (!$conversation) {
            return redirect()
                ->route('chatbot')
                ->with('error', 'Please complete the food consultation and select a meal plan first.');
        }

        // Only allow the existing database plan names.
        $selectedPlan = $conversation->selected_plan;

        if (!in_array($selectedPlan, ['Murah', 'Reguler', 'Premium'], true)) {
            return redirect()
                ->route('chatbot')
                ->with('error', 'The selected meal plan is invalid. Please select a plan again.');
        }

        // Reuse a pending meal plan only if its tier matches the selection.
        $mealPlan = $user->mealPlans()
            ->where('plan_name', $selectedPlan)
            ->whereIn('status', ['draft', 'pending_approval'])
            ->latest()
            ->first();

        // Generate a new meal plan using the selected tier.
        if (!$mealPlan) {
            $mealPlan = $service->create($user, $selectedPlan);
        }

        return redirect()->route('meal-plan.preview', $mealPlan);
    }

    public function preview(Request $request, MealPlan $mealPlan)
    {
        abort_unless($mealPlan->user_id === $request->user()->id, 403);

        $mealPlan->load('items');

        $groupedItems = $mealPlan->items
            ->groupBy('day_number')
            ->sortKeys();

        return view('meal-plan.preview', compact(
            'mealPlan',
            'groupedItems'
        ));
    }

    public function approve(Request $request, MealPlan $mealPlan)
    {
        abort_unless($mealPlan->user_id === $request->user()->id, 403);

        if ($mealPlan->status !== 'pending_approval') {
            return back()->with('error', 'This meal plan cannot be approved.');
        }

        if ($mealPlan->items()->count() !== 90) {
            return back()->with('error', 'The meal plan must contain exactly 90 meals.');
        }

        DB::transaction(function () use ($mealPlan) {
            $mealPlan->update([
                'status' => 'approved',
                'approved_at' => now(),
            ]);
        });

        return redirect()
            ->route('meal-plan.checkout', $mealPlan)
            ->with('success', 'Your meal plan has been successfully approved!');
    }

    public function checkout(Request $request, MealPlan $mealPlan)
    {
        abort_unless($mealPlan->user_id === $request->user()->id, 403);

        abort_unless($mealPlan->status === 'approved', 403);

        $mealPlan->load('items');

        return view('meal-plan.checkout', compact('mealPlan'));
    }

    public function purchase(Request $request, MealPlan $mealPlan)
    {
        $user = $request->user();

        abort_unless($mealPlan->user_id === $user->id, 403);

        if ($mealPlan->status !== 'approved') {
            return back()->with('error', 'Your meal plan has not been approved yet.');
        }

        if ($user->subscriptions()->where('status', 'active')->exists()) {
            return back()->with('error', 'You already have an active subscription.');
        }

        try {
            DB::transaction(function () use ($user, $mealPlan) {

                $mealPlan = MealPlan::whereKey($mealPlan->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($mealPlan->status !== 'approved') {
                    throw new \RuntimeException('This meal plan is not available for purchase.');
                }

                $items = $mealPlan->items()->orderBy('day_number')->get();

                $counts = $items->groupBy('category')->map->count();

                if (
                    $items->count() !== 90 ||
                    $counts->get('breakfast') !== 30 ||
                    $counts->get('lunch') !== 30 ||
                    $counts->get('dinner') !== 30
                ) {
                    throw new \RuntimeException('The meal plan must contain 90 valid meals.');
                }

                $startDate = now()->startOfDay();

                $subscription = $user->subscriptions()->create([
                    'plan_name' => $mealPlan->plan_name,
                    'price' => $mealPlan->total_price,
                    'start_date' => $startDate,
                    'end_date' => $startDate->copy()->addDays(29),
                    'status' => 'active',
                ]);

                foreach ($items as $item) {

                    $scheduledDate = $startDate->copy()
                        ->addDays($item->day_number - 1);

                    $subscription->mealSchedules()->create([
                        'user_id' => $user->id,
                        'menu_id' => $item->menu_id,
                        'meal_name' => $item->menu_name,
                        'description' => $item->menu_description,
                        'meal_type' => $item->category,
                        'day_number' => $item->day_number,
                        'scheduled_date' => $scheduledDate,
                        'status' => 'scheduled',
                    ]);
                }

                $mealPlan->update([
                    'status' => 'active',
                    'start_date' => $startDate,
                    'end_date' => $startDate->copy()->addDays(29),
                    'activated_at' => now(),
                ]);
            });

        } catch (\RuntimeException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return redirect()
            ->route('dashboard')
            ->with('success', 'Purchase successful! Your Santap subscription is now active for 30 days.');
    }
}