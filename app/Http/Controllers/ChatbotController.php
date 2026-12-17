<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\MenuRecommendationService;

class ChatbotController extends Controller
{
    private array $sessionKeys = [
        'santap_favorites',
        'santap_disliked',
        'santap_allergies',
        'santap_dietary',
        'santap_cuisines',
        'santap_spice',
        'santap_food_goal',
    ];

    public function index(Request $request)
    {
        $user = $request->user();

        $conversationId = $request->session()->get('santap_conversation_id');

        $conversation = $user->chatConversations()
            ->where('id', $conversationId)
            ->first();

        if (!$conversation) {
            $conversation = $user->chatConversations()
                ->where('status', 'active')
                ->latest()
                ->first();
        }

        if (!$conversation) {
            $conversation = $user->chatConversations()
                ->latest()
                ->first();
        }

        if (
            !$conversation ||
            ($conversation->status === 'completed' && !$conversation->selected_plan)
        ) {
            $this->clearPreferenceSession($request);

            $conversation = $user->chatConversations()->create([
                'title' => 'Food Consultation',
                'status' => 'active',
                'current_step' => 'favorite',
            ]);

            $conversation->messages()->createMany([
                [
                    'sender' => 'bot',
                    'message' => 'Hello! Welcome to Santap 👋 I will help you create a meal plan that matches your dietary needs and food preferences.',
                ],
                [
                    'sender' => 'bot',
                    'message' => 'First, what are your favorite foods? Separate them with commas. Example: Chicken, Egg, Broccoli. If you have none, type None.',
                ],
            ]);
        }

        $request->session()->put(
            'santap_conversation_id',
            $conversation->id
        );

        $request->session()->put(
            'santap_chat_step',
            $conversation->status === 'completed'
                ? 'completed'
                : $conversation->current_step
        );

        $messages = $conversation->messages()
            ->orderBy('id')
            ->get();

        return view('chatbot', compact('messages'));
    }

    public function send(
        Request $request,
        MenuRecommendationService $recommendationService
    ) {
        $request->validate([
            'message' => ['required', 'string', 'max:1000'],
        ]);

        $user = $request->user();

        $conversationId = $request->session()->get('santap_conversation_id');

        $conversation = $user->chatConversations()
            ->where('status', 'active')
            ->where('id', $conversationId)
            ->first();

        if (!$conversation) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Conversation not found. Please refresh the page.',
                ], 404);
            }

            return redirect()->route('chatbot');
        }

        $message = trim($request->message);
        $step = $conversation->current_step;

        $conversation->messages()->create([
            'sender' => 'user',
            'message' => $message,
        ]);

        if ($step === 'favorite') {

            $request->session()->put(
                'santap_favorites',
                $this->parseList($message)
            );

            $conversation->update([
                'current_step' => 'disliked',
            ]);

            $reply = 'Great! Now, which foods do you dislike? Example: Spicy Food, Mushroom, Seafood. If you have none, type None.';

        } elseif ($step === 'disliked') {

            $request->session()->put(
                'santap_disliked',
                $this->parseList($message)
            );

            $conversation->update([
                'current_step' => 'allergies',
            ]);

            $reply = 'Do you have any food allergies? Example: Shrimp, Milk, Peanut, Egg. If you have none, type None.';

        } elseif ($step === 'allergies') {

            $request->session()->put(
                'santap_allergies',
                $this->parseList($message)
            );

            $conversation->update([
                'current_step' => 'dietary',
            ]);

            $reply = "What dietary preferences or eating habits do you follow?\n\nExamples:\n- Halal\n- Vegetarian\n- Vegan\n- Low Carb\n- High Protein\n\nYou can select more than one by separating them with commas. If you have no dietary restrictions, type None.";

        } elseif ($step === 'dietary') {

            $request->session()->put(
                'santap_dietary',
                $this->parseList($message)
            );

            $conversation->update([
                'current_step' => 'cuisines',
            ]);

            $reply = "What types of cuisine do you enjoy the most?\n\nExamples:\n- Indonesian\n- Japanese\n- Korean\n- Western\n- Chinese\n- Italian\n\nYou can select multiple cuisines. If you have no particular preference, type None.";

        } elseif ($step === 'cuisines') {

            $request->session()->put(
                'santap_cuisines',
                $this->parseList($message)
            );

            $conversation->update([
                'current_step' => 'spice',
            ]);

            $reply = "How spicy do you like your food?\n\n1. Not Spicy\n2. Medium Spicy\n3. Spicy\n\nPlease type one of the options above.";

        } elseif ($step === 'spice') {

            $spice = strtolower(trim($message));

            $spiceOptions = [
                '1' => 'mild',
                'tidak pedas' => 'mild',
                'not spicy' => 'mild',
                'mild' => 'mild',
                '2' => 'medium',
                'sedang' => 'medium',
                'medium' => 'medium',
                '3' => 'hot',
                'pedas' => 'hot',
                'spicy' => 'hot',
                'hot' => 'hot',
            ];

            if (!isset($spiceOptions[$spice])) {
                $reply = 'Invalid choice. Please enter Not Spicy, Medium Spicy, or Spicy.';
            } else {
                $request->session()->put(
                    'santap_spice',
                    $spiceOptions[$spice]
                );

                $conversation->update([
                    'current_step' => 'food_goal',
                ]);

                $reply = "What is your main goal when choosing meals from Santap?\n\nExamples:\n1. Maintain healthy eating habits\n2. Increase protein intake\n3. Get balanced nutrition\n4. Manage your weight\n5. Enjoy convenient meals for your daily activities\n\nYou can choose more than one or describe your own goals.";
            }

        } elseif ($step === 'food_goal') {

            $request->session()->put(
                'santap_food_goal',
                $message
            );

            $conversation->update([
                'current_step' => 'confirm',
            ]);

            $favorites = $request->session()->get('santap_favorites', []);
            $disliked = $request->session()->get('santap_disliked', []);
            $allergies = $request->session()->get('santap_allergies', []);
            $dietary = $request->session()->get('santap_dietary', []);
            $cuisines = $request->session()->get('santap_cuisines', []);
            $spice = $request->session()->get('santap_spice', 'medium');

            $reply = "Thank you! Here is a summary of your food preferences:\n\n"
                . "❤️ Favorite foods: " . $this->displayList($favorites) . "\n"
                . "🚫 Disliked foods: " . $this->displayList($disliked) . "\n"
                . "⚠️ Allergies: " . $this->displayList($allergies) . "\n"
                . "🥗 Dietary preferences: " . $this->displayList($dietary) . "\n"
                . "🍜 Favorite cuisines: " . $this->displayList($cuisines) . "\n"
                . "🌶️ Spice level: " . ucfirst($spice) . "\n"
                . "🎯 Food goals: " . $message . "\n\n"
                . "Is all the information above correct?\n\n"
                . "Type Yes to save or No to restart the consultation.";

        } elseif ($step === 'confirm') {

            $answer = strtolower(trim($message));

            if (in_array($answer, ['ya', 'yes', 'benar', 'correct', 'setuju', 'agree', 'lanjut', 'continue'])) {

                $allergies = $request->session()->get('santap_allergies', []);

                DB::transaction(function () use ($user, $request, $allergies) {

                    $user->foodPreference()->updateOrCreate(
                        ['user_id' => $user->id],
                        [
                            'favorite_foods' => $request->session()->get('santap_favorites', []),
                            'disliked_foods' => $request->session()->get('santap_disliked', []),
                            'dietary_restrictions' => $request->session()->get('santap_dietary', []),
                            'preferred_cuisines' => $request->session()->get('santap_cuisines', []),
                            'spice_level' => $request->session()->get('santap_spice', 'medium'),
                            'food_goal' => $request->session()->get('santap_food_goal'),
                            'monthly_budget' => null,
                            'meals_per_day' => 3,
                        ]
                    );

                    $user->allergies()->delete();

                    foreach ($allergies as $allergen) {
                        $user->allergies()->create([
                            'allergen' => $allergen,
                        ]);
                    }
                });

                $conversation->update([
                    'current_step' => 'plan',
                ]);

                $reply = "Your food preferences and allergies have been saved successfully! 🎉\n\nNow, choose your preferred subscription plan:\n\n"
                    . "1. Affordable — budget-friendly and nutritious meals.\n"
                    . "2. Regular — a wider variety of meal options.\n"
                    . "3. Premium — more exclusive ingredients and meal options.\n\n"
                    . "All plans include 3 meals per day for 30 days.\n\n"
                    . "Type Affordable, Regular, or Premium.";

            } elseif (in_array($answer, ['tidak', 'no', 'ulang', 'restart', 'ubah', 'change'])) {

                $this->clearPreferenceSession($request);

                $conversation->update([
                    'current_step' => 'favorite',
                ]);

                $reply = 'No problem! Let’s start again. 😊 What are your favorite foods? Separate them with commas. Example: Chicken, Egg, Broccoli. If you have none, type None.';

            } else {
                $reply = 'Please type Yes if the information is correct or No if you want to restart the consultation.';
            }

        } elseif ($step === 'plan') {

            $selectedPlan = strtolower(trim($message));

            $plans = [
                'murah' => 'Murah',
                'ekonomis' => 'Murah',
                'affordable' => 'Murah',
                'budget' => 'Murah',
                '1' => 'Murah',
                'reguler' => 'Reguler',
                'regular' => 'Reguler',
                '2' => 'Reguler',
                'premium' => 'Premium',
                '3' => 'Premium',
            ];

            if (!isset($plans[$selectedPlan])) {
                $reply = 'Invalid plan selection. Please choose Affordable, Regular, or Premium.';
            } else {
                $selectedPlan = $plans[$selectedPlan];

                $conversation->update([
                    'selected_plan' => $selectedPlan,
                    'current_step' => 'preview',
                    'status' => 'completed',
                    'completed_at' => now(),
                ]);

                $request->session()->put('santap_chat_step', 'completed');

                $displayPlan = [
                    'Murah' => 'Affordable',
                    'Reguler' => 'Regular',
                    'Premium' => 'Premium',
                ][$selectedPlan];

                $reply = "Your {$displayPlan} plan has been selected successfully! 🎉\n\nYour food preferences have been saved.\n\nThe next step is to create your 30-day meal plan containing 90 meals. You can review the entire menu before proceeding to checkout.";
            }

        } else {
            $reply = 'Your consultation is complete. Please continue to the meal plan preview.';
        }

        $conversation->messages()->create([
            'sender' => 'bot',
            'message' => $reply,
        ]);

        $freshConversation = $conversation->fresh();

        $request->session()->put(
            'santap_chat_step',
            $freshConversation->current_step === 'preview'
                ? 'completed'
                : $freshConversation->current_step
        );

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'reply' => $reply,
                'user_message' => $message,
                'time' => now()->format('H:i'),
                'step' => $freshConversation->current_step,
                'completed' => $freshConversation->status === 'completed',
            ]);
        }

        return redirect()->route('chatbot');
    }

    public function reset(Request $request)
    {
        $user = $request->user();

        $this->clearPreferenceSession($request);

        $conversation = $user->chatConversations()->create([
            'title' => 'Food Consultation',
            'status' => 'active',
            'current_step' => 'favorite',
        ]);

        $request->session()->put(
            'santap_conversation_id',
            $conversation->id
        );

        $request->session()->put('santap_chat_step', 'favorite');

        $conversation->messages()->createMany([
            [
                'sender' => 'bot',
                'message' => 'Hello! Welcome back to Santap 👋 Let’s start a new food consultation.',
            ],
            [
                'sender' => 'bot',
                'message' => 'First, what are your favorite foods? Separate them with commas. Example: Chicken, Egg, Broccoli. If you have none, type None.',
            ],
        ]);

        return redirect()->route('chatbot');
    }

    private function parseList(string $value): array
    {
        if (in_array(strtolower(trim($value)), [
            'tidak ada',
            'none',
            'tidak punya',
            'bebas',
            'no preference',
            'no restrictions',
        ])) {
            return [];
        }

        return collect(explode(',', $value))
            ->map(fn ($item) => trim($item))
            ->filter()
            ->unique(fn ($item) => strtolower($item))
            ->values()
            ->all();
    }

    private function displayList(array $items): string
    {
        return empty($items) ? 'None' : implode(', ', $items);
    }

    private function clearPreferenceSession(Request $request): void
    {
        $request->session()->forget($this->sessionKeys);
    }
}