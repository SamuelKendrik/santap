<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;

class CalendarController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->query('month', now()->format('Y-m'));

        try {
            $currentMonth = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        } catch (\Exception $e) {
            $currentMonth = now()->startOfMonth();
        }

        $startDate = $currentMonth->copy()->startOfMonth()->startOfWeek(Carbon::MONDAY);
        $endDate = $currentMonth->copy()->endOfMonth()->endOfWeek(Carbon::SUNDAY);

        $meals = $request->user()
            ->mealSchedules()
            ->whereBetween('scheduled_date', [
                $startDate->toDateString(),
                $endDate->toDateString(),
            ])
            ->orderBy('scheduled_date')
            ->get()
            ->groupBy(fn ($meal) => $meal->scheduled_date->format('Y-m-d'));

        $selectedDate = $request->query('date', now()->format('Y-m-d'));

        $selectedMeals = $meals->get($selectedDate, collect())
            ->sortBy(function ($meal) {
                return match ($meal->meal_type) {
                    'breakfast' => 1,
                    'lunch' => 2,
                    'dinner' => 3,
                    default => 4,
                };
            });

        return view('calendar.index', compact(
            'currentMonth',
            'startDate',
            'endDate',
            'meals',
            'selectedDate',
            'selectedMeals'
        ));
    }
}