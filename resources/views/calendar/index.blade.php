@extends('layouts.app')

@section('title', 'Calendar - Santap')

@section('content')
<div class="calendar-page">

    <div class="calendar-heading">
        <div>
            <p class="calendar-eyebrow">MEAL SCHEDULE</p>
            <h1>My Calendar</h1>
            <p>View your healthy meal schedule for every day.</p>
        </div>
    </div>

    <div class="calendar-card">

        <div class="calendar-header">
            <div>
                <h2>{{ $currentMonth->translatedFormat('F Y') }}</h2>
                <p>Select a date to view your meal schedule.</p>
            </div>

            <div class="calendar-navigation">
                <a href="{{ route('calendar.index', [
                    'month' => $currentMonth->copy()->subMonth()->format('Y-m'),
                    'date' => $selectedDate
                ]) }}">&lsaquo;</a>

                <a href="{{ route('calendar.index', [
                    'month' => now()->format('Y-m'),
                    'date' => now()->format('Y-m-d')
                ]) }}" class="today-button">Today</a>

                <a href="{{ route('calendar.index', [
                    'month' => $currentMonth->copy()->addMonth()->format('Y-m'),
                    'date' => $selectedDate
                ]) }}">&rsaquo;</a>
            </div>
        </div>

        <div class="calendar-grid">

            @foreach (['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $day)
                <div class="calendar-weekday">{{ $day }}</div>
            @endforeach

            @for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay())

                @php
                    $dateString = $date->format('Y-m-d');

                    $dayMeals = $meals->get($dateString, collect());

                    $uniqueDayMeals = $dayMeals->unique('meal_type');

                    $isCurrentMonth = $date->month === $currentMonth->month
                        && $date->year === $currentMonth->year;

                    $isToday = $date->isToday();
                    $isSelected = $dateString === $selectedDate;
                @endphp

                <a href="{{ route('calendar.index', [
                    'month' => $currentMonth->format('Y-m'),
                    'date' => $dateString
                ]) }}"
                   class="calendar-day
                   {{ !$isCurrentMonth ? 'other-month' : '' }}
                   {{ $isToday ? 'is-today' : '' }}
                   {{ $isSelected ? 'is-selected' : '' }}">

                    <span class="calendar-day-number">
                        {{ $date->day }}
                    </span>

                    @if ($uniqueDayMeals->isNotEmpty())
                        <div class="calendar-meal-dots">
                            @foreach (['breakfast', 'lunch', 'dinner'] as $type)
                                @if ($uniqueDayMeals->contains('meal_type', $type))
                                    <span class="meal-dot {{ $type }}"></span>
                                @endif
                            @endforeach
                        </div>

                        <span class="calendar-meal-count">
                            {{ $uniqueDayMeals->count() }} / 3 meals
                        </span>
                    @endif

                </a>

            @endfor

        </div>

        <div class="calendar-legend">
            <span><i class="meal-dot breakfast"></i> Breakfast</span>
            <span><i class="meal-dot lunch"></i> Lunch</span>
            <span><i class="meal-dot dinner"></i> Dinner</span>
        </div>

    </div>

    <div class="selected-meals-section">

        <div class="selected-meals-heading">
            <div>
                <p class="calendar-eyebrow">DAILY MENU</p>
                <h2>{{ \Carbon\Carbon::parse($selectedDate)->translatedFormat('d F Y') }}</h2>
            </div>

            <span class="meal-total">
                {{ $selectedMeals->unique('meal_type')->count() }} / 3 Meals
            </span>
        </div>

        <div class="meal-cards">

            @foreach ([
                'breakfast' => ['Breakfast', '☀️', 'Breakfast'],
                'lunch' => ['Lunch', '🌤️', 'Lunch'],
                'dinner' => ['Dinner', '🌙', 'Dinner'],
            ] as $type => $info)

                @php
                    $meal = $selectedMeals->firstWhere('meal_type', $type);
                @endphp

                <div class="daily-meal-card">

                    <div class="daily-meal-icon">
                        {{ $info[1] }}
                    </div>

                    <div class="daily-meal-content">

                        <span class="daily-meal-type">
                            {{ $info[0] }}
                        </span>

                        @if ($meal)
                            <h3>{{ $meal->meal_name }}</h3>

                            <p>
                                {{ $meal->description ?: $info[2] }}
                            </p>

                            <span class="meal-status status-{{ $meal->status }}">
                                {{ ucfirst($meal->status) }}
                            </span>
                        @else
                            <h3>No meal scheduled</h3>
                            <p>No {{ strtolower($info[2]) }} has been scheduled for this date.</p>
                        @endif

                    </div>

                </div>

            @endforeach

        </div>

    </div>

</div>
@endsection