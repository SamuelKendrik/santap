
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FoodPreferenceController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\MealPlanController;
use App\Http\Controllers\SupportController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\SettingsController;

use App\Models\Menu;

Route::get('/', function () {
    $menus = Menu::where('is_available', true)
        ->latest()
        ->take(6)
        ->get();

    return view('home', compact('menus'));
})->name('home');

// Authentication
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected pages
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/food-preferences', [FoodPreferenceController::class, 'edit'])->name('food-preferences.edit');
    Route::put('/food-preferences', [FoodPreferenceController::class, 'update'])->name('food-preferences.update');
    Route::get('/chatbot', [ChatbotController::class, 'index'])->name('chatbot');
    Route::post('/chatbot/message', [ChatbotController::class, 'send'])->name('chatbot.send');
    Route::post('/chatbot/reset', [ChatbotController::class, 'reset'])->name('chatbot.reset');
    Route::post('/subscription/cancel', [DashboardController::class, 'cancelSubscription'])->name('subscription.cancel');
    Route::get('/meal-plan/create', [MealPlanController::class, 'create'])->name('meal-plan.create');
    Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar.index');
    Route::get('/meal-plan/{mealPlan}', [MealPlanController::class, 'preview'])->name('meal-plan.preview');
    Route::post('/meal-plan/{mealPlan}/approve', [MealPlanController::class, 'approve'])->name('meal-plan.approve');
    Route::get('/meal-plan/{mealPlan}/checkout', [MealPlanController::class, 'checkout'])->name('meal-plan.checkout');
    Route::post('/meal-plan/{mealPlan}/purchase', [MealPlanController::class, 'purchase'])->name('meal-plan.purchase');
    // Customer Support
    Route::get('/support', [SupportController::class, 'index'])->name('support.index');
    Route::get('/support/create', [SupportController::class, 'create'])->name('support.create');
    Route::post('/support', [SupportController::class, 'store'])->name('support.store');
    Route::get('/support/{ticket}', [SupportController::class, 'show'])->name('support.show');
    Route::post('/support/{ticket}/reply', [SupportController::class, 'reply'])->name('support.reply');
    // Admin Customer Support
    Route::middleware('admin')
        ->prefix('admin/support')
        ->name('admin.support.')
        ->group(function () {
            Route::get('/', [SupportController::class, 'adminIndex'])->name('index');
            Route::get('/{ticket}', [SupportController::class, 'adminShow'])->name('show');
            Route::post('/{ticket}/reply', [SupportController::class, 'adminReply'])->name('reply');
            Route::patch('/{ticket}/status', [SupportController::class, 'updateStatus'])->name('status');
    });

    // Account Settings
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
});
