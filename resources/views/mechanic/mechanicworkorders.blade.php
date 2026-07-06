@extends('mechanic.mechanicview')

@section('main-content')
<div class="wo-full">
    <p class="date-time" id="dateTime"></p>
    <h1 class="wo-title">Work Orders</h1>

    <div class="wo-stats">
        <div class="wo-stat">
            <h3>TOTAL TODAY</h3>
            <h1>5</h1>
            <p>Assigned to me</p>
        </div>
        <div class="wo-stat">
            <h3>CRITICAL</h3>
            <h1>2</h1>
            <p>Immediate action</p>
        </div>
        <div class="wo-stat">
            <h3>IN PROGRESS</h3>
            <h1>2</h1>
            <p>Currently working</p>
        </div>
        <div class="wo-stat">
            <h3>COMPLETED</h3>
            <h1>3</h1>
            <p>Today</p>
        </div>
    </div>

    <div class="wo-card">
        <div class="wo-card-top">
            <h2>Active work orders</h2>
        </div>

        <div class="wo-item">
            <div class="wo-item-icon" style="background-color:#fef2f2;">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="#991b1b" style="width:20px;height:20px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                </svg>
            </div>
            <div class="wo-item-info">
                <p class="wo-item-title">WO-2026-0091 — Bus 33 engine failure</p>
                <p class="wo-item-desc">Reported by driver Milan Nikolić · Location: Terazije · Tow truck requested</p>
            </div>
            <div class="wo-item-meta">
                <span class="wo-badge-red">Critical</span>
                <p class="wo-item-time">09:38</p>
                <form action="/workorders/1/start" method="POST">
                    @csrf
                    <button type="submit" class="wo-btn-start">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:14px;height:14px;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 5.653c0-.856.917-1.398 1.667-.986l11.54 6.347a1.125 1.125 0 0 1 0 1.972l-11.54 6.347a1.125 1.125 0 0 1-1.667-.986V5.653Z" />
                        </svg>
                        Start
                    </button>
                </form>
            </div>
        </div>
        <hr class="wo-hr">

        <div class="wo-item">
            <div class="wo-item-icon" style="background-color:#fffbeb;">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="#92400e" style="width:20px;height:20px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z" />
                </svg>
            </div>
            <div class="wo-item-info">
                <p class="wo-item-title">WO-2026-0089 — Bus 42 ticket validator</p>
                <p class="wo-item-desc">Sensor error on front unit · Parts needed: sensor module #VLD-42 · Driver on route</p>
            </div>
            <div class="wo-item-meta">
                <span class="wo-badge-amber">In progress</span>
                <p class="wo-item-time">09:15</p>
                <button class="wo-btn-complete" onclick="openCompleteModal()">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:14px;height:14px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                    </svg>
                    Complete
                </button>
            </div>
        </div>
        <hr class="wo-hr">

        <div class="wo-item">
            <div class="wo-item-icon" style="background-color:#fffbeb;">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="#92400e" style="width:20px;height:20px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                </svg>
            </div>
            <div class="wo-item-info">
                <p class="wo-item-title">WO-2026-0088 — Bus 42 air conditioning</p>
                <p class="wo-item-desc">Weak airflow · Inspect compressor and filters · Schedule: end of shift 14:00</p>
            </div>
            <div class="wo-item-meta">
                <span class="wo-badge-amber">Pending</span>
                <p class="wo-item-time">07:42</p>
                <form action="/workorders/3/start" method="POST">
                    @csrf
                    <button type="submit" class="wo-btn-start">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:14px;height:14px;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 5.653c0-.856.917-1.398 1.667-.986l11.54 6.347a1.125 1.125 0 0 1 0 1.972l-11.54 6.347a1.125 1.125 0 0 1-1.667-.986V5.653Z" />
                        </svg>
                        Start
                    </button>
                </form>
            </div>
        </div>
        <hr class="wo-hr">

        <div class="wo-item">
            <div class="wo-item-icon" style="background-color:#f5f2ed;">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="#555550" style="width:20px;height:20px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 1 1-3.586-3.586l5.654-4.654m5.292-5.292 4.654-5.654a2.548 2.548 0 0 1 3.586 3.586L12.43 8.906" />
                </svg>
            </div>
            <div class="wo-item-info">
                <p class="wo-item-title">WO-2026-0085 — Bus 17 routine inspection</p>
                <p class="wo-item-desc">Scheduled 6-month check · Brakes, oil, filters, lights · 11:00</p>
            </div>
            <div class="wo-item-meta">
                <span class="wo-badge-gray">Scheduled</span>
                <p class="wo-item-time">Scheduled</p>
            </div>
        </div>
        <hr class="wo-hr">

        <div class="wo-item">
            <div class="wo-item-icon" style="background-color:#f0fdf4;">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="#15803d" style="width:20px;height:20px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
            </div>
            <div class="wo-item-info">
                <p class="wo-item-title">WO-2026-0082 — Tram 08 door fault</p>
                <p class="wo-item-desc">Front door actuator replaced · Parts used: actuator #DOR-08 · 35 min</p>
            </div>
            <div class="wo-item-meta">
                <span class="wo-badge-green">Completed</span>
                <p class="wo-item-time">06:30</p>
            </div>
        </div>

    </div>
</div>

<!-- COMPLETE MODAL -->
<div class="wo-modal-overlay" id="wo-modal-overlay">
    <div class="wo-modal">
        <div class="wo-modal-header">
            <div>
                <p class="wo-modal-eyebrow">Complete work order</p>
                <h2 class="wo-modal-title">WO-2026-0089 — Bus 42</h2>
                <p class="wo-modal-sub">Ticket validator — sensor error · Started 09:15</p>
            </div>
            <button class="wo-modal-close" onclick="closeCompleteModal()">✕</button>
        </div>

        <form action="/workorders/2/complete" method="POST">
            @csrf
            <div class="wo-modal-body">

                <div class="wo-modal-info-row">
                    <div class="wo-modal-info-box">
                        <p class="wo-mib-label">Vehicle</p>
                        <p class="wo-mib-val">Bus 42 — BG-123-AB</p>
                    </div>
                    <div class="wo-modal-info-box">
                        <p class="wo-mib-label">Fault type</p>
                        <p class="wo-mib-val">Ticket validator</p>
                    </div>
                    <div class="wo-modal-info-box">
                        <p class="wo-mib-label">Reported by</p>
                        <p class="wo-mib-val">Marko Jovanović</p>
                    </div>
                </div>

                <div>
                    <p class="wo-modal-section-label">Parts used</p>
                    <div id="wo-parts-list">
                        <div class="wo-part-entry">
                            <input type="text" name="parts[0][name]" placeholder="Part name (e.g. Sensor module #VLD-42)" class="wo-input">
                            <input type="number" name="parts[0][qty]" value="1" min="1" class="wo-input-qty">
                            <button type="button" class="wo-part-remove" onclick="removePart(this)">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:14px;height:14px;">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                </svg>
                            </button>
                        </div>
                    </div>
                    <button type="button" class="wo-add-part-btn" onclick="addPart()">+ Add another part</button>
                </div>

                <div class="wo-modal-two-col">
                    <div>
                        <p class="wo-modal-section-label">Time spent</p>
                        <div style="display:flex;gap:8px;">
                            <div style="flex:1;">
                                <p class="wo-input-label">Hours</p>
                                <input type="number" name="hours" min="0" max="12" value="0" class="wo-input">
                            </div>
                            <div style="flex:1;">
                                <p class="wo-input-label">Minutes</p>
                                <input type="number" name="minutes" min="0" max="59" value="35" class="wo-input">
                            </div>
                        </div>
                    </div>
                    <div>
                        <p class="wo-modal-section-label">Vehicle status after repair</p>
                        <select name="vehicle_status" class="wo-input w-top">
                            <option value="in_service">Return to service</option>
                            <option value="garage">Keep in garage</option>
                            <option value="further_inspection">Needs further inspection</option>
                        </select>
                    </div>
                </div>

                <div>
                    <p class="wo-modal-section-label">Findings & notes</p>
                    <textarea name="notes" class="wo-textarea" placeholder="Describe what was found, what was done, and any recommendations..."></textarea>
                </div>

                <div class="wo-modal-two-col">
                    <div>
                        <p class="wo-modal-section-label">Next service date</p>
                        <input type="date" name="next_service_at" value="2026-07-30" class="wo-input">
                    </div>
                    <div>
                        <p class="wo-modal-section-label">Next service type</p>
                        <select name="next_service_type" class="wo-input">
                            <option>Routine check</option>
                            <option>Validator inspection</option>
                            <option>Full service</option>
                            <option>Brake check</option>
                        </select>
                    </div>
                </div>

            </div>

            <div class="wo-modal-footer">
                <button type="button" class="wo-btn-cancel" onclick="closeCompleteModal()">Cancel</button>
                <button type="submit" class="wo-btn-submit">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:16px;height:16px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    Mark as complete & submit report
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openCompleteModal() {
    document.getElementById('wo-modal-overlay').classList.add('open');
}
function closeCompleteModal() {
    document.getElementById('wo-modal-overlay').classList.remove('open');
}

let partIndex = 1;
function addPart() {
    const list = document.getElementById('wo-parts-list');
    const div = document.createElement('div');
    div.className = 'wo-part-entry';
    div.innerHTML = `
        <input type="text" name="parts[${partIndex}][name]" placeholder="Part name" class="wo-input">
        <input type="number" name="parts[${partIndex}][qty]" value="1" min="1" class="wo-input-qty">
        <button type="button" class="wo-part-remove" onclick="removePart(this)">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:14px;height:14px;">
                <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
            </svg>
        </button>
    `;
    list.appendChild(div);
    partIndex++;
}
function removePart(btn) {
    const entries = document.querySelectorAll('.wo-part-entry');
    if (entries.length > 1) btn.closest('.wo-part-entry').remove();
}
</script>
@endsection