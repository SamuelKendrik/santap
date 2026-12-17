<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\MenuRecommendationService;

class DashboardController extends Controller
{
    public function index(
        Request $request,
        MenuRecommendationService $recommendationService
    ) {
        $user = $request->user();

        $subscription = $user->subscriptions()
            ->where('status', 'active')
            ->latest()
            ->first();

        $activeOrderCount = $user->orders()
            ->whereIn('status', ['pending', 'processing', 'delivering'])
            ->count();

        $upcomingMeals = $user->mealSchedules()
            ->where('subscription_id', $subscription?->id)
            ->whereDate('scheduled_date', today())
            ->whereIn('status', ['scheduled', 'preparing'])
            ->orderByRaw("
                FIELD(meal_type, 'breakfast', 'lunch', 'dinner')
            ")
            ->get();

        $recentOrders = $user->orders()
            ->latest()
            ->take(5)
            ->get();

        $recommendedMenus = $recommendationService->recommend($user)
            ->take(3);

        return view('dashboard', compact(
            'user',
            'subscription',
            'activeOrderCount',
            'upcomingMeals',
            'recentOrders',
            'recommendedMenus'
        ));
    }

    public function cancelSubscription(Request $request)
    {
        $user = $request->user();

        $subscription = $user->subscriptions()
            ->where('status', 'active')
            ->latest()
            ->first();

        if (!$subscription) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'There is no active subscription available to cancel.');
        }

        DB::transaction(function () use ($subscription) {
            $subscription->update([
                'status' => 'cancelled',
            ]);
        });

        return redirect()
            ->route('dashboard')
            ->with('success', 'Your subscription has been successfully cancelled. You can now update your food preferences and choose a new plan.');
    }
}