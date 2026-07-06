@extends('driver.driverview')

@section('main-content')
<div class="predep-full">
    <p class="date-time">Wednesday, April 30 · 09:41</p>
    <h1 class="predep-title">Pre-Departure Check</h1>

    <div class="predep-grid">

        <div class="predep-card">
            <div class="predep-card-top">
                <h2>Safety & Mechanical</h2>
                <span class="predep-badge-amber">4/5 done</span>
            </div>
            <div class="predep-item">
                <div class="predep-checkbox checked" onclick="toggleCheck(this)">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width:14px;height:14px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                    </svg>
                </div>
                <p>Brakes functioning properly</p>
            </div>
            <hr>
            <div class="predep-item">
                <div class="predep-checkbox checked" onclick="toggleCheck(this)">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width:14px;height:14px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                    </svg>
                </div>
                <p>Lights and indicators working</p>
            </div>
            <hr>
            <div class="predep-item">
                <div class="predep-checkbox checked" onclick="toggleCheck(this)">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width:14px;height:14px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                    </svg>
                </div>
                <p>Mirrors adjusted correctly</p>
            </div>
            <hr>
            <div class="predep-item">
                <div class="predep-checkbox checked" onclick="toggleCheck(this)">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width:14px;height:14px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                    </svg>
                </div>
                <p>Doors open and close properly</p>
            </div>
            <hr>
            <div class="predep-item">
                <div class="predep-checkbox" onclick="toggleCheck(this)"></div>
                <p>Emergency exits accessible</p>
            </div>
        </div>

        <div class="predep-card">
            <div class="predep-card-top">
                <h2>Interior & Passenger</h2>
                <span class="predep-badge-amber">3/5 done</span>
            </div>
            <div class="predep-item">
                <div class="predep-checkbox checked" onclick="toggleCheck(this)">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width:14px;height:14px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                    </svg>
                </div>
                <p>Seats clean and undamaged</p>
            </div>
            <hr>
            <div class="predep-item">
                <div class="predep-checkbox checked" onclick="toggleCheck(this)">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width:14px;height:14px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                    </svg>
                </div>
                <p>Ticket validator operational</p>
            </div>
            <hr>
            <div class="predep-item">
                <div class="predep-checkbox checked" onclick="toggleCheck(this)">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width:14px;height:14px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                    </svg>
                </div>
                <p>Air conditioning / heating on</p>
            </div>
            <hr>
            <div class="predep-item">
                <div class="predep-checkbox" onclick="toggleCheck(this)"></div>
                <p>Announcement system working</p>
            </div>
            <hr>
            <div class="predep-item">
                <div class="predep-checkbox" onclick="toggleCheck(this)"></div>
                <p>Disability ramp functional</p>
            </div>
        </div>

        <div class="predep-card">
            <div class="predep-card-top">
                <h2>Documentation</h2>
                <span class="predep-badge-green">3/3 done</span>
            </div>
            <div class="predep-item">
                <div class="predep-checkbox checked" onclick="toggleCheck(this)">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width:14px;height:14px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                    </svg>
                </div>
                <p>Trip order received and signed</p>
            </div>
            <hr>
            <div class="predep-item">
                <div class="predep-checkbox checked" onclick="toggleCheck(this)">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width:14px;height:14px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                    </svg>
                </div>
                <p>Driver's license checked</p>
            </div>
            <hr>
            <div class="predep-item">
                <div class="predep-checkbox checked" onclick="toggleCheck(this)">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width:14px;height:14px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                    </svg>
                </div>
                <p>Vehicle registration valid</p>
            </div>
        </div>

        <div class="predep-card">
            <div class="predep-card-top">
                <h2>Fuel & Systems</h2>
                <span class="predep-badge-green">2/2 done</span>
            </div>
            <div class="predep-item">
                <div class="predep-checkbox checked" onclick="toggleCheck(this)">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width:14px;height:14px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                    </svg>
                </div>
                <p>Fuel level above 20%</p>
            </div>
            <hr>
            <div class="predep-item">
                <div class="predep-checkbox checked" onclick="toggleCheck(this)">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width:14px;height:14px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                    </svg>
                </div>
                <p>GPS tracking active</p>
            </div>
        </div>

    </div>

    <div class="predep-summary">
        <div class="predep-summary-left">
            <p class="predep-summary-title">Overall Status</p>
            <p class="predep-summary-sub">12 of 14 checks completed · 2 items pending</p>
            <div class="predep-progress-bar">
                <div class="predep-progress-fill" style="width: 85%;"></div>
            </div>
        </div>
        <button class="predep-confirm-btn">Confirm & Depart</button>
    </div>

</div>

<script>
function toggleCheck(el) {
    el.classList.toggle('checked');
    if (el.classList.contains('checked')) {
        el.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width:14px;height:14px;"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>`;
    } else {
        el.innerHTML = '';
    }
}
</script>

@endsection