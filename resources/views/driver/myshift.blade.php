@extends('driver.driverview')

@section('main-content')
<div class="shift-full">
    <p class="date-time">Wednesday, April 30 · 09:41</p>
    <h1 class="shift-title">My Shift</h1>

    <div class="shift-stats">
        <div class="shift-stat">
            <h3>START</h3>
            <h1>06:00</h1>
            <p>April 30, 2026</p>
        </div>
        <div class="shift-stat">
            <h3>END</h3>
            <h1>14:00</h1>
            <p>8 hours total</p>
        </div>
        <div class="shift-stat">
            <h3>DISTANCE</h3>
            <h1>34 km</h1>
            <p>of 98 km planned</p>
        </div>
        <div class="shift-stat">
            <h3>AVG. DELAY</h3>
            <h1>+2 min</h1>
            <p>Today's average</p>
        </div>
    </div>

    <div class="shift-progress-card">
        <div class="shift-progress-top">
            <h2>Shift Progress</h2>
            <span class="shift-badge-green">Active</span>
        </div>
        <div class="shift-progress-labels">
            <p>06:00 Start</p>
            <p>Now · 09:41</p>
            <p>14:00 End</p>
        </div>
        <div class="shift-progress-bar">
            <div class="shift-progress-fill" style="width: 47%;"></div>
            <div class="shift-progress-dot" style="left: 47%;"></div>
        </div>
        <p class="shift-progress-sub">47% complete · 4h 19min remaining</p>
        <div class="shift-progress-buttons">
            <button class="shift-btn-outline">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:18px;height:18px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.25 9v6m-4.5 0V9M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
                Take a Break
            </button>
            <button class="shift-btn-danger">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:18px;height:18px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 7.5A2.25 2.25 0 0 1 7.5 5.25h9a2.25 2.25 0 0 1 2.25 2.25v9a2.25 2.25 0 0 1-2.25 2.25h-9a2.25 2.25 0 0 1-2.25-2.25v-9Z" />
                </svg>
                End Shift Early
            </button>
        </div>
    </div>

    <div class="shift-down">
        <div class="shift-card">
            <div class="shift-card-top">
                <h2>Vehicle Details</h2>
            </div>
            <div class="shift-info-row">
                <p>Vehicle ID</p>
                <h3>Bus 42</h3>
            </div>
            <hr>
            <div class="shift-info-row">
                <p>Make / Model</p>
                <h3>Mercedes Citaro</h3>
            </div>
            <hr>
            <div class="shift-info-row">
                <p>Year</p>
                <h3>2019</h3>
            </div>
            <hr>
            <div class="shift-info-row">
                <p>Plate</p>
                <h3>BG-123-AB</h3>
            </div>
            <hr>
            <div class="shift-info-row">
                <p>Seat count</p>
                <h3>42 seats</h3>
            </div>
            <hr>
            <div class="shift-info-row">
                <p>Fuel type</p>
                <h3>Diesel</h3>
            </div>
            <hr>
            <div class="shift-info-row">
                <p>Registration</p>
                <h3 class="shift-green">Valid</h3>
            </div>
        </div>

        <div class="shift-card">
            <div class="shift-card-top">
                <h2>Driving Economy</h2>
            </div>
            <div class="shift-eco-top">
                <h1 class="shift-eco-score">87</h1>
                <div>
                    <p class="shift-eco-label">Today's score</p>
                    <span class="shift-badge-green">Excellent</span>
                </div>
            </div>
            <div class="shift-info-row">
                <p>Avg. speed</p>
                <h3>32 km/h</h3>
            </div>
            <hr>
            <div class="shift-info-row">
                <p>Hard braking</p>
                <h3>2 times</h3>
            </div>
            <hr>
            <div class="shift-info-row">
                <p>Fuel consumption</p>
                <h3>18.4 L/100km</h3>
            </div>
            <hr>
            <div class="shift-info-row">
                <p>Fleet rank</p>
                <h3>#3 of 48 drivers</h3>
            </div>
        </div>
    </div>

</div>
@endsection