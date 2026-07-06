@extends('controller.controllerview')

@section('main-content')
<div class="ctrl-full">
    <p class="date-time">Wednesday, April 30 · 10:15</p>
    <h1 class="ctrl-title">Dashboard</h1>

    <div class="ctrl-stats">
        <div class="ctrl-stat">
            <h3>VALIDATED TODAY</h3>
            <h1>38</h1>
            <p>Tickets checked</p>
        </div>
        <div class="ctrl-stat">
            <h3>VALID</h3>
            <h1>34</h1>
            <p>Passed</p>
        </div>
        <div class="ctrl-stat">
            <h3>INVALID</h3>
            <h1>4</h1>
            <p>Violations</p>
        </div>
        <div class="ctrl-stat">
            <h3>ASSIGNED LINE</h3>
            <h1>L-72</h1>
            <p>Centar → Zemun</p>
        </div>
    </div>

    <div class="ctrl-two">
        <div class="ctrl-card">
            <div class="ctrl-card-top">
                <h2>Recent validations</h2>
                <span class="ctrl-badge-green">Live</span>
            </div>

            <div class="ctrl-val-item">
                <div class="ctrl-val-icon" style="background-color:#f0fdf4;">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="#15803d" style="width:18px;height:18px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                    </svg>
                </div>
                <div class="ctrl-val-info">
                    <p class="ctrl-val-name">Monthly pass · Zone A+B</p>
                    <p class="ctrl-val-desc">Bus 42 · Slavija stop</p>
                </div>
                <p class="ctrl-val-time">10:12</p>
            </div>
            <hr class="ctrl-hr">

            <div class="ctrl-val-item">
                <div class="ctrl-val-icon" style="background-color:#fef2f2;">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="#991b1b" style="width:18px;height:18px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </div>
                <div class="ctrl-val-info">
                    <p class="ctrl-val-name">Single journey · Zone A</p>
                    <p class="ctrl-val-desc">Bus 42 · Expired ticket</p>
                </div>
                <p class="ctrl-val-time">10:09</p>
            </div>
            <hr class="ctrl-hr">

            <div class="ctrl-val-item">
                <div class="ctrl-val-icon" style="background-color:#f0fdf4;">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="#15803d" style="width:18px;height:18px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                    </svg>
                </div>
                <div class="ctrl-val-info">
                    <p class="ctrl-val-name">Day pass · Zone A</p>
                    <p class="ctrl-val-desc">Bus 42 · Centar stop</p>
                </div>
                <p class="ctrl-val-time">10:07</p>
            </div>
            <hr class="ctrl-hr">

            <div class="ctrl-val-item">
                <div class="ctrl-val-icon" style="background-color:#fef2f2;">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="#991b1b" style="width:18px;height:18px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </div>
                <div class="ctrl-val-info">
                    <p class="ctrl-val-name">No ticket</p>
                    <p class="ctrl-val-desc">Bus 42 · Fine issued</p>
                </div>
                <p class="ctrl-val-time">10:02</p>
            </div>
        </div>

        <div class="ctrl-card">
            <div class="ctrl-card-top">
                <h2>Today's summary</h2>
            </div>
            <div class="ctrl-row"><span class="ctrl-rl">Shift start</span><span class="ctrl-rv">06:00</span></div>
            <hr class="ctrl-hr">
            <div class="ctrl-row"><span class="ctrl-rl">Assigned vehicle</span><span class="ctrl-rv">Bus 42</span></div>
            <hr class="ctrl-hr">
            <div class="ctrl-row"><span class="ctrl-rl">Line</span><span class="ctrl-rv">L-72 · Centar → Zemun</span></div>
            <hr class="ctrl-hr">
            <div class="ctrl-row"><span class="ctrl-rl">Fines issued</span><span class="ctrl-rv">2</span></div>
            <hr class="ctrl-hr">
            <div class="ctrl-row"><span class="ctrl-rl">Validation rate</span><span class="ctrl-rv">89.5%</span></div>
            <hr class="ctrl-hr">
            <div class="ctrl-row"><span class="ctrl-rl">Shift end</span><span class="ctrl-rv">14:00</span></div>
        </div>
    </div>
</div>
@endsection