@extends('driver.driverview')

@section('main-content')
<div class="triporder-full">
    <p class="date-time">Wednesday, April 30 · 09:41</p>
    <h1 class="triporder-title">Trip Order</h1>

    <div class="triporder-card">
        <div class="triporder-card-top">
            <div>
                <h2 class="triporder-order-name">Order #PN-2026-0842</h2>
                <p class="triporder-order-sub">Issued: April 30, 2026 at 05:45</p>
            </div>
            <span class="triporder-badge-green">Active</span>
        </div>

        <div class="triporder-info-grid">
            <div class="triporder-info-col">
                <div class="triporder-info-row">
                    <p class="triporder-info-label">Driver</p>
                    <p class="triporder-info-value">Marko Jovanović</p>
                </div>
                <hr>
                <div class="triporder-info-row">
                    <p class="triporder-info-label">Vehicle</p>
                    <p class="triporder-info-value">Bus 42 · BG-123-AB</p>
                </div>
                <hr>
                <div class="triporder-info-row">
                    <p class="triporder-info-label">Line</p>
                    <p class="triporder-info-value">L-72 Center — Zemun</p>
                </div>
            </div>
            <div class="triporder-info-col">
                <div class="triporder-info-row">
                    <p class="triporder-info-label">Departure</p>
                    <p class="triporder-info-value">06:00</p>
                </div>
                <hr>
                <div class="triporder-info-row">
                    <p class="triporder-info-label">Return</p>
                    <p class="triporder-info-value">14:00</p>
                </div>
                <hr>
                <div class="triporder-info-row">
                    <p class="triporder-info-label">Planned trips</p>
                    <p class="triporder-info-value">4 trips</p>
                </div>
            </div>
        </div>
    </div>

    <div class="triporder-trips-card">
        <div class="triporder-trips-top">
            <h2>Trip Realisation</h2>
        </div>

        <div class="triporder-trip">
            <div class="triporder-trip-num done">1</div>
            <div class="triporder-trip-info">
                <p class="triporder-trip-name">Trip 1 — Center → Zemun</p>
                <p class="triporder-trip-desc">06:00 – 07:15 · On time</p>
            </div>
            <span class="triporder-badge-green">Completed</span>
            <p class="triporder-trip-duration">75 min</p>
        </div>
        <hr>

        <div class="triporder-trip">
            <div class="triporder-trip-num done">2</div>
            <div class="triporder-trip-info">
                <p class="triporder-trip-name">Trip 2 — Zemun → Center</p>
                <p class="triporder-trip-desc">07:30 – 08:45 · Delayed +3 min</p>
            </div>
            <span class="triporder-badge-amber">+3 min</span>
            <p class="triporder-trip-duration">75 min</p>
        </div>
        <hr>

        <div class="triporder-trip">
            <div class="triporder-trip-num active">3</div>
            <div class="triporder-trip-info">
                <p class="triporder-trip-name">Trip 3 — Center → Zemun</p>
                <p class="triporder-trip-desc">09:00 – in progress · Currently at Slavija</p>
            </div>
            <span class="triporder-badge-blue">In Progress</span>
            <p class="triporder-trip-duration">~75 min</p>
        </div>
        <hr>

        <div class="triporder-trip">
            <div class="triporder-trip-num">4</div>
            <div class="triporder-trip-info">
                <p class="triporder-trip-name">Trip 4 — Zemun → Center</p>
                <p class="triporder-trip-desc">Planned: 11:00 – 12:20</p>
            </div>
            <span class="triporder-badge-gray">Planned</span>
            <p class="triporder-trip-duration">80 min</p>
        </div>

        <div class="triporder-buttons">
<button class="triporder-btn-primary">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:18px;height:18px;">
        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
    </svg>
    Download PDF
</button>

<button class="triporder-btn-outline">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:18px;height:18px;">
        <path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5" />
    </svg>
    Send to Dispatch
</button>
        </div>
    </div>

</div>
@endsection