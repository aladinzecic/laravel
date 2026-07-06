@extends('driver.driverview')

@section('main-content')
<div class="faults-full">
    <p class="date-time">Wednesday, April 30 · 09:41</p>
    <h1 class="faults-title">Faults & Incidents</h1>

    <div class="faults-grid">

        <div class="faults-report-card">
            <div class="faults-card-top">
                <h2>Report a new fault</h2>
            </div>

            <div class="faults-types-grid">
                <div class="faults-type selected" onclick="selectFault(this)">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:26px;height:26px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                    </svg>
                    <p class="faults-type-name">Brakes</p>
                    <p class="faults-type-severity">Critical</p>
                </div>
                <div class="faults-type" onclick="selectFault(this)">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:26px;height:26px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                    </svg>
                    <p class="faults-type-name">Air conditioning</p>
                    <p class="faults-type-severity">Moderate</p>
                </div>
                <div class="faults-type" onclick="selectFault(this)">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:26px;height:26px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z" />
                    </svg>
                    <p class="faults-type-name">Ticket validator</p>
                    <p class="faults-type-severity">Moderate</p>
                </div>
                <div class="faults-type" onclick="selectFault(this)">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:26px;height:26px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.991a6.932 6.932 0 0 1 0-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    </svg>
                    <p class="faults-type-name">Doors</p>
                    <p class="faults-type-severity">Mechanical</p>
                </div>
                <div class="faults-type" onclick="selectFault(this)">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:26px;height:26px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 21v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21m0 0h4.5V3.545M12.75 21h7.5V10.75M2.25 21h1.5m18 0h-18M2.25 9l4.5-1.636M18.75 3l-1.5.545m0 6.205 3 1m1.5.5-1.5-.5M6.75 7.364V3h-3v18m3-13.636 10.5-3.819" />
                    </svg>
                    <p class="faults-type-name">Seats</p>
                    <p class="faults-type-severity">Hygiene</p>
                </div>
                <div class="faults-type" onclick="selectFault(this)">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:26px;height:26px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM12.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM18.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                    </svg>
                    <p class="faults-type-name">Other</p>
                    <p class="faults-type-severity">Free text</p>
                </div>
            </div>

            <textarea class="faults-textarea" placeholder="Describe the fault in detail (optional)..."></textarea>

            <p class="faults-warning">⚠ Critical faults (brakes, engine) will automatically pull the vehicle from service and dispatch a replacement.</p>

            <button class="faults-submit-btn">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:18px;height:18px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                </svg>
                Submit Fault Report
            </button>
        </div>

        <div class="faults-active-card">
            <div class="faults-card-top">
                <h2>Active Faults — Bus 42</h2>
                <span class="faults-badge-red">2 open</span>
            </div>

            <div class="faults-incident">
                <div class="faults-incident-icon" style="background-color:#fef2f2;">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="#991b1b" style="width:20px;height:20px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z" />
                    </svg>
                </div>
                <div class="faults-incident-info">
                    <p class="faults-incident-title">Ticket validator — sensor error</p>
                    <p class="faults-incident-desc">Reported at 09:15 · Assigned to mechanic Đorđe Savić</p>
                </div>
                <div class="faults-incident-meta">
                    <span class="faults-badge-amber">In Progress</span>
                    <p class="faults-incident-time">09:15</p>
                </div>
            </div>
            <hr class="faults-hr">

            <div class="faults-incident">
                <div class="faults-incident-icon" style="background-color:#fffbeb;">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="#92400e" style="width:20px;height:20px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                    </svg>
                </div>
                <div class="faults-incident-info">
                    <p class="faults-incident-title">Air conditioning — weak airflow</p>
                    <p class="faults-incident-desc">Reported at 07:42 · Awaiting inspection at end of shift</p>
                </div>
                <div class="faults-incident-meta">
                    <span class="faults-badge-amber">Pending</span>
                    <p class="faults-incident-time">07:42</p>
                </div>
            </div>
            <hr class="faults-hr">

            <div class="faults-incident">
                <div class="faults-incident-icon" style="background-color:#f0fdf4;">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="#15803d" style="width:20px;height:20px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </div>
                <div class="faults-incident-info">
                    <p class="faults-incident-title">Door malfunction — front door</p>
                    <p class="faults-incident-desc">Reported at 06:30 · Resolved by mechanic</p>
                </div>
                <div class="faults-incident-meta">
                    <span class="faults-badge-green">Resolved</span>
                    <p class="faults-incident-time">06:30</p>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
function selectFault(el) {
    document.querySelectorAll('.faults-type').forEach(t => t.classList.remove('selected'));
    el.classList.add('selected');
}
</script>

@endsection