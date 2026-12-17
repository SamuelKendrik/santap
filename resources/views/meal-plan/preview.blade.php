@extends('layouts.app')

@section('title', 'Meal Plan Calendar - Santap')

@section('content')

<div class="dashboard-page">

    @if(session('success'))
        <div class="meal-plan-alert success-alert">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="meal-plan-alert error-alert">
            {{ session('error') }}
        </div>
    @endif

    <section class="dashboard-welcome">
        <div>
            <span class="dashboard-eyebrow">YOUR PERSONALIZED MEAL PLAN</span>
            <h1>Meal Plan Calendar 🥗</h1>
            <p>View and review your meal schedule for the next 30 days.</p>
        </div>
    </section>

    <section class="dashboard-section">

        {{-- PLAN INFORMATION --}}
        <div class="dashboard-section-heading">
            <div>
                <span class="dashboard-eyebrow">SUBSCRIPTION</span>
                <h2>
                    {{ [
                        'Murah' => 'Affordable',
                        'Reguler' => 'Regular',
                        'Premium' => 'Premium',
                    ][$mealPlan->plan_name] ?? $mealPlan->plan_name }} Plan
                </h2>
                <p>30 days · 3 meals every day · 90 meals</p>
            </div>
        </div>

        {{-- TOTAL PRICE --}}
        <div class="recommendation-card">
            <div class="recommendation-card-content">
                <span class="dashboard-eyebrow">ESTIMATED TOTAL PRICE</span>

                <h2>
                    Rp{{ number_format((float) $mealPlan->total_price, 0, ',', '.') }}
                </h2>

                <p>Estimated price based on the combined base prices of all meals.</p>
            </div>
        </div>

        {{-- CALENDAR --}}
        <div class="meal-calendar-container">

            <div class="meal-calendar-header">
                <div>
                    <span class="dashboard-eyebrow">YOUR SCHEDULE</span>
                    <h2 id="calendar-month">Meal Schedule</h2>
                    <p>Select a date to view its scheduled meals.</p>
                </div>

                <div class="calendar-navigation">
                    <button type="button" id="prev-month">‹</button>
                    <button type="button" id="next-month">›</button>
                </div>
            </div>

            <div class="calendar-weekdays">
                <div>Sun</div>
                <div>Mon</div>
                <div>Tue</div>
                <div>Wed</div>
                <div>Thu</div>
                <div>Fri</div>
                <div>Sat</div>
            </div>

            <div class="calendar-grid" id="calendar-grid"></div>

            <div class="calendar-legend">
                <span><i></i> 3 meals scheduled</span>
                <span>🍳 Breakfast</span>
                <span>🍱 Lunch</span>
                <span>🍽 Dinner</span>
            </div>

        </div>

        {{-- SELECTED DAY DETAIL --}}
        <div class="selected-day-container" id="selected-day-container">

            <div class="selected-day-header">
                <div>
                    <span class="dashboard-eyebrow">DAILY MENU</span>
                    <h2 id="selected-day-title">Select a date</h2>
                </div>
            </div>

            <div class="selected-meals" id="selected-meals"></div>

        </div>

    </section>

    @if($mealPlan->status === 'pending_approval')
        <div class="meal-plan-approval">

            <form action="{{ route('meal-plan.approve', $mealPlan) }}" method="POST">
                @csrf

                <button type="submit"
                    class="meal-plan-approve-button"
                    onclick="return confirm('Are you sure you want to approve all 90 meals?')">
                    Approve Meal Plan →
                </button>
            </form>

        </div>

    @elseif($mealPlan->status === 'approved')

        <div class="recommendation-card approved-plan-card">
            <div class="recommendation-card-content">
                <h3>✓ Meal Plan Approved</h3>
                <p>Your meal plan has been approved. You can now proceed to checkout.</p>
            </div>
        </div>

    @endif

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const mealData = {{ Illuminate\Support\Js::from(
        $groupedItems->map(function ($items) {
            return $items->map(function ($item) {
                return [
                    'category' => $item->category,
                    'name' => $item->menu_name,
                    'description' => $item->menu_description,
                    'price' => (float) $item->base_price,
                ];
            })->values();
        })->all()
    ) }};

    const calendarGrid = document.getElementById('calendar-grid');
    const calendarMonth = document.getElementById('calendar-month');
    const selectedDayTitle = document.getElementById('selected-day-title');
    const selectedMeals = document.getElementById('selected-meals');

    const firstDate = new Date(
        '{{ $mealPlan->items->min('scheduled_date')->format('Y-m-d') }}T00:00:00'
    );

    let currentMonth = new Date(
        firstDate.getFullYear(),
        firstDate.getMonth(),
        1
    );

    let selectedDay = 1;

    const monthNames = [
        'January', 'February', 'March', 'April',
        'May', 'June', 'July', 'August',
        'September', 'October', 'November', 'December'
    ];

    const categoryIcons = {
        breakfast: '🌅',
        lunch: '☀️',
        dinner: '🌙'
    };

    function renderCalendar() {

        calendarGrid.innerHTML = '';

        const year = currentMonth.getFullYear();
        const month = currentMonth.getMonth();

        calendarMonth.textContent = monthNames[month] + ' ' + year;

        const firstWeekday = new Date(year, month, 1).getDay();
        const daysInMonth = new Date(year, month + 1, 0).getDate();

        for (let i = 0; i < firstWeekday; i++) {
            const empty = document.createElement('div');
            empty.className = 'calendar-day empty';
            calendarGrid.appendChild(empty);
        }

        for (let date = 1; date <= daysInMonth; date++) {

            const dayNumber = Math.round(
                (new Date(year, month, date) - firstDate) / 86400000
            ) + 1;

            const dayData = mealData[dayNumber];

            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'calendar-day';

            if (dayNumber === selectedDay) {
                button.classList.add('active');
            }

            if (dayData) {
                button.innerHTML = `
                    <span class="calendar-day-number">${date}</span>
                    <div class="calendar-day-indicators">
                        <span></span><span></span><span></span>
                    </div>
                    <span class="calendar-day-count">3 meals</span>
                `;

                button.addEventListener('click', function () {
                    selectedDay = dayNumber;
                    renderCalendar();
                    renderSelectedDay();
                });

            } else {
                button.innerHTML = `
                    <span class="calendar-day-number">${date}</span>
                `;

                button.disabled = true;
                button.classList.add('unavailable-day');
            }

            calendarGrid.appendChild(button);
        }
    }

    function renderSelectedDay() {

        const items = mealData[selectedDay] || [];

        selectedDayTitle.textContent = 'Day ' + selectedDay;

        selectedMeals.innerHTML = '';

        items.forEach(function (item) {

            const category = item.category.toLowerCase();

            const card = document.createElement('div');
            card.className = 'selected-meal-card';

            const type = document.createElement('span');
            type.className = 'selected-meal-type';
            type.textContent =
                (categoryIcons[category] || '🍽') + ' ' + item.category;

            const name = document.createElement('h3');
            name.textContent = item.name;

            const description = document.createElement('p');
            description.textContent = item.description || '';

            const price = document.createElement('strong');
            price.className = 'selected-meal-price';
            price.textContent = 'Rp' +
                new Intl.NumberFormat('id-ID').format(item.price);

            card.append(type, name, description, price);
            selectedMeals.appendChild(card);
        });
    }

    document.getElementById('prev-month').addEventListener('click', function () {
        currentMonth.setMonth(currentMonth.getMonth() - 1);
        renderCalendar();
    });

    document.getElementById('next-month').addEventListener('click', function () {
        currentMonth.setMonth(currentMonth.getMonth() + 1);
        renderCalendar();
    });

    renderCalendar();
    renderSelectedDay();

});
</script>

@endsection