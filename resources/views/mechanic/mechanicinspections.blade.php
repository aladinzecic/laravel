@extends('mechanic.mechanicview')

@section('main-content')
<div class="insp-full">
    <p class="date-timee" id="dateTime"></p>
    <h1 class="insp-title">Inspections</h1>

    <div class="insp-layout">

        <!-- LEFT — lista -->
        <div class="insp-list-panel">
            <div class="insp-list-header">
                <h2>All inspections</h2>
                <div class="insp-filters">
                    <button class="insp-filter active" onclick="setFilter(this)">All</button>
                    <button class="insp-filter" onclick="setFilter(this)">Scheduled</button>
                    <button class="insp-filter" onclick="setFilter(this)">In progress</button>
                    <button class="insp-filter" onclick="setFilter(this)">Completed</button>
                </div>
            </div>

            <div class="insp-list">
                <div class="insp-card active" onclick="selectInsp(this, 'bus17')">
                    <div class="insp-card-top">
                        <div>
                            <p class="insp-card-name">Bus 17 — routine inspection</p>
                            <p class="insp-card-sub">Volvo 7900 · BG-456-CD · Garage B</p>
                        </div>
                        <span class="insp-badge-amber">Scheduled</span>
                    </div>
                    <div class="insp-card-meta">
                        <p class="insp-card-time">Today 11:00</p>
                        <p class="insp-card-progress">0 / 8 done</p>
                    </div>
                </div>

                <div class="insp-card" onclick="selectInsp(this, 'bus42')">
                    <div class="insp-card-top">
                        <div>
                            <p class="insp-card-name">Bus 42 — post-fault check</p>
                            <p class="insp-card-sub">Mercedes Citaro · BG-123-AB · On route</p>
                        </div>
                        <span class="insp-badge-blue">In progress</span>
                    </div>
                    <div class="insp-card-meta">
                        <p class="insp-card-time">Today 14:00</p>
                        <p class="insp-card-progress">3 / 6 done</p>
                    </div>
                </div>

                <div class="insp-card" onclick="selectInsp(this, 'tram08')">
                    <div class="insp-card-top">
                        <div>
                            <p class="insp-card-name">Tram 08 — brake check</p>
                            <p class="insp-card-sub">CAF Urbos · BG-012-GH · Garage A</p>
                        </div>
                        <span class="insp-badge-gray">Pending</span>
                    </div>
                    <div class="insp-card-meta">
                        <p class="insp-card-time">Today 15:30</p>
                        <p class="insp-card-progress">0 / 4 done</p>
                    </div>
                </div>

                <div class="insp-card" onclick="selectInsp(this, 'bus55')">
                    <div class="insp-card-top">
                        <div>
                            <p class="insp-card-name">Bus 55 — pre-service check</p>
                            <p class="insp-card-sub">MAN Lion's City · BG-345-IJ · Reserve</p>
                        </div>
                        <span class="insp-badge-green">Completed</span>
                    </div>
                    <div class="insp-card-meta">
                        <p class="insp-card-time">Today 08:00</p>
                        <p class="insp-card-progress" style="color:#15803d;">8 / 8 done</p>
                    </div>
                </div>

                <div class="insp-card" onclick="selectInsp(this, 'bus33')">
                    <div class="insp-card-top">
                        <div>
                            <p class="insp-card-name">Bus 33 — engine inspection</p>
                            <p class="insp-card-sub">Mercedes Citaro · BG-789-EF · Broken down</p>
                        </div>
                        <span class="insp-badge-red">Failed</span>
                    </div>
                    <div class="insp-card-meta">
                        <p class="insp-card-time">Today 09:38</p>
                        <p class="insp-card-progress" style="color:#991b1b;">1 issue flagged</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT — detalj -->
        <div class="insp-detail-panel">
            <div class="insp-detail-header">
                <div>
                    <p class="insp-detail-eyebrow">Inspection detail</p>
                    <h2 class="insp-detail-title" id="detail-title">Bus 17 — routine inspection</h2>
                    <p class="insp-detail-sub" id="detail-sub">Scheduled · Today 11:00 · Mechanic: Đorđe Savić</p>
                </div>
            </div>

            <div class="insp-detail-body">
                <div class="insp-info-row">
                    <div class="insp-info-box">
                        <p class="insp-info-label">Vehicle</p>
                        <p class="insp-info-val" id="info-vehicle">Bus 17 — Volvo 7900</p>
                    </div>
                    <div class="insp-info-box">
                        <p class="insp-info-label">Type</p>
                        <p class="insp-info-val" id="info-type">6-month routine</p>
                    </div>
                    <div class="insp-info-box">
                        <p class="insp-info-label">Last inspection</p>
                        <p class="insp-info-val" id="info-last">Oct 2025</p>
                    </div>
                </div>

                <div>
                    <p class="insp-section-label">Checklist progress</p>
                    <div class="insp-progress-row">
                        <div class="insp-progress-bar">
                            <div class="insp-progress-fill" id="progress-fill" style="width:0%;"></div>
                        </div>
                        <p class="insp-progress-txt" id="progress-txt">0 / 8</p>
                    </div>
                </div>

                <div>
                    <p class="insp-section-label">Safety & mechanical</p>
                    <div class="insp-check-group">
                        <div class="insp-check-item" onclick="toggleCheck(this)">
                            <div class="insp-chk"></div>
                            <p class="insp-chk-label">Brakes — front and rear</p>
                            <p class="insp-chk-status">Pending</p>
                        </div>
                        <hr class="insp-hr">
                        <div class="insp-check-item" onclick="toggleCheck(this)">
                            <div class="insp-chk"></div>
                            <p class="insp-chk-label">Engine oil level and quality</p>
                            <p class="insp-chk-status">Pending</p>
                        </div>
                        <hr class="insp-hr">
                        <div class="insp-check-item" onclick="toggleCheck(this)">
                            <div class="insp-chk"></div>
                            <p class="insp-chk-label">Tire pressure and tread depth</p>
                            <p class="insp-chk-status">Pending</p>
                        </div>
                        <hr class="insp-hr">
                        <div class="insp-check-item" onclick="toggleCheck(this)">
                            <div class="insp-chk"></div>
                            <p class="insp-chk-label">Coolant and washer fluid</p>
                            <p class="insp-chk-status">Pending</p>
                        </div>
                    </div>
                </div>

                <div>
                    <p class="insp-section-label">Interior & systems</p>
                    <div class="insp-check-group">
                        <div class="insp-check-item" onclick="toggleCheck(this)">
                            <div class="insp-chk"></div>
                            <p class="insp-chk-label">Lights — headlights, indicators, brake</p>
                            <p class="insp-chk-status">Pending</p>
                        </div>
                        <hr class="insp-hr">
                        <div class="insp-check-item" onclick="toggleCheck(this)">
                            <div class="insp-chk"></div>
                            <p class="insp-chk-label">Doors and emergency exits</p>
                            <p class="insp-chk-status">Pending</p>
                        </div>
                        <hr class="insp-hr">
                        <div class="insp-check-item" onclick="toggleCheck(this)">
                            <div class="insp-chk"></div>
                            <p class="insp-chk-label">Ticket validator operational</p>
                            <p class="insp-chk-status">Pending</p>
                        </div>
                        <hr class="insp-hr">
                        <div class="insp-check-item" onclick="toggleCheck(this)">
                            <div class="insp-chk"></div>
                            <p class="insp-chk-label">GPS tracking unit active</p>
                            <p class="insp-chk-status">Pending</p>
                        </div>
                    </div>
                </div>

                <div>
                    <p class="insp-section-label">Notes</p>
                    <textarea class="insp-textarea" placeholder="Describe any findings, issues or recommendations..."></textarea>
                </div>
            </div>

            <div class="insp-detail-footer">
                <button class="insp-btn-flag" onclick="openFlagModal()">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:16px;height:16px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                    </svg>
                    Flag issue
                </button>
                <button class="insp-btn-submit">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:16px;height:16px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    Submit report
                </button>
            </div>
        </div>
    </div>
</div>

<!-- FLAG ISSUE MODAL -->
<div class="insp-modal-overlay" id="flag-modal-overlay">
    <div class="insp-modal">
        <div class="insp-modal-header">
            <div style="display:flex;align-items:center;gap:10px;">
                <div class="insp-modal-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="#991b1b" style="width:18px;height:18px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                    </svg>
                </div>
                <div>
                    <h3 class="insp-modal-title">Flag an issue</h3>
                    <p class="insp-modal-sub">Bus 17 — routine inspection #INS-142</p>
                </div>
            </div>
            <button class="insp-modal-close" onclick="closeFlagModal()">✕</button>
        </div>

        <form action="/inspections/1/flag" method="POST">
            @csrf
            <div class="insp-modal-body">

                <div>
                    <p class="insp-modal-label">Inspection item</p>
                    <select name="inspection_item" class="insp-modal-input">
                        <option>Tire pressure and tread depth</option>
                        <option>Brake pads — front and rear</option>
                        <option>Engine oil level and quality</option>
                        <option>Lights — headlights, indicators</option>
                        <option>Doors and emergency exits</option>
                        <option>Ticket validator operational</option>
                        <option>Other (custom)</option>
                    </select>
                </div>

                <div>
                    <p class="insp-modal-label">Severity</p>
                    <div class="insp-severity-grid">
                        <div class="insp-sev-card" onclick="setSev(this,'minor')" data-sev="minor">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="insp-sev-icon" style="width:22px;height:22px;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                            </svg>
                            <p class="insp-sev-name">Minor</p>
                            <p class="insp-sev-sub">Can wait</p>
                        </div>
                        <div class="insp-sev-card selected-moderate" onclick="setSev(this,'moderate')" data-sev="moderate">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="#92400e" class="insp-sev-icon" style="width:22px;height:22px;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                            </svg>
                            <p class="insp-sev-name" style="color:#92400e;">Moderate</p>
                            <p class="insp-sev-sub" style="color:#92400e;opacity:0.7;">Schedule soon</p>
                        </div>
                        <div class="insp-sev-card" onclick="setSev(this,'critical')" data-sev="critical">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="insp-sev-icon" style="width:22px;height:22px;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                            </svg>
                            <p class="insp-sev-name">Critical</p>
                            <p class="insp-sev-sub">Immediate</p>
                        </div>
                    </div>
                    <input type="hidden" name="severity" id="severity-input" value="moderate">
                </div>

                <div>
                    <p class="insp-modal-label">Description</p>
                    <textarea name="description" class="insp-modal-textarea" placeholder="Describe the issue in detail..."></textarea>
                </div>

                <div class="insp-wo-checkbox">
                    <input type="checkbox" name="create_work_order" id="create-wo" checked>
                    <div>
                        <label for="create-wo" class="insp-wo-label">Automatically create work order</label>
                        <p class="insp-wo-desc">A maintenance order will be created and the dispatcher will be notified immediately.</p>
                    </div>
                </div>

                <div class="insp-critical-warning" id="critical-warning" style="display:none;">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:14px;height:14px;flex-shrink:0;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                    </svg>
                    Critical issues will pull the vehicle from service immediately and notify the dispatcher to send a replacement.
                </div>
            </div>

            <div class="insp-modal-footer">
                <button type="button" class="insp-modal-cancel" onclick="closeFlagModal()">Cancel</button>
                <button type="submit" class="insp-modal-submit">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:15px;height:15px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3v1.5M3 21v-6m0 0 2.77-.693a9 9 0 0 1 6.208.682l.108.054a9 9 0 0 0 6.086.71l3.114-.732a48.524 48.524 0 0 1-.005-10.499l-3.11.732a9 9 0 0 1-6.085-.711l-.108-.054a9 9 0 0 0-6.208-.682L3 4.5M3 15V4.5" />
                    </svg>
                    Submit flag & create work order
                </button>
            </div>
        </form>
    </div>
</div>

<script>
const total = 8;
let checked = 0;
const states = {};

function toggleCheck(item) {
    const chk = item.querySelector('.insp-chk');
    const statusEl = item.querySelector('.insp-chk-status');
    const id = item.dataset.id || (item.dataset.id = Math.random());

    if (!states[id]) {
        states[id] = 'pass';
        chk.classList.add('passed');
        chk.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width:12px;height:12px;"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>`;
        statusEl.textContent = 'Passed';
        statusEl.style.color = '#15803d';
        checked++;
    } else if (states[id] === 'pass') {
        states[id] = 'fail';
        chk.classList.remove('passed');
        chk.classList.add('failed');
        chk.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width:12px;height:12px;"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>`;
        statusEl.textContent = 'Failed';
        statusEl.style.color = '#991b1b';
    } else {
        states[id] = null;
        chk.classList.remove('passed', 'failed');
        chk.innerHTML = '';
        statusEl.textContent = 'Pending';
        statusEl.style.color = '#999993';
        checked--;
    }

    const pct = Math.round((checked / total) * 100);
    document.getElementById('progress-fill').style.width = pct + '%';
    document.getElementById('progress-txt').textContent = checked + ' / ' + total;
}

function setFilter(el) {
    document.querySelectorAll('.insp-filter').forEach(b => b.classList.remove('active'));
    el.classList.add('active');
}

const data = {
    bus17: { title: 'Bus 17 — routine inspection', sub: 'Scheduled · Today 11:00 · Mechanic: Đorđe Savić', vehicle: 'Bus 17 — Volvo 7900', type: '6-month routine', last: 'Oct 2025' },
    bus42: { title: 'Bus 42 — post-fault check', sub: 'In progress · Today 14:00 · Post validator repair', vehicle: 'Bus 42 — Mercedes Citaro', type: 'Post-fault', last: 'Feb 2026' },
    tram08: { title: 'Tram 08 — brake check', sub: 'Pending · Today 15:30 · Mechanic: Đorđe Savić', vehicle: 'Tram 08 — CAF Urbos', type: 'Brake check', last: 'Jan 2026' },
    bus55: { title: 'Bus 55 — pre-service check', sub: 'Completed · Today 08:00 · All checks passed', vehicle: 'Bus 55 — MAN Lion\'s City', type: 'Pre-service', last: 'Nov 2025' },
    bus33: { title: 'Bus 33 — engine inspection', sub: 'Failed · Today 09:38 · Engine fault found', vehicle: 'Bus 33 — Mercedes Citaro', type: 'Emergency', last: 'Dec 2025' },
};

function selectInsp(el, id) {
    document.querySelectorAll('.insp-card').forEach(c => c.classList.remove('active'));
    el.classList.add('active');
    const d = data[id];
    document.getElementById('detail-title').textContent = d.title;
    document.getElementById('detail-sub').textContent = d.sub;
    document.getElementById('info-vehicle').textContent = d.vehicle;
    document.getElementById('info-type').textContent = d.type;
    document.getElementById('info-last').textContent = d.last;
}

function openFlagModal() {
    document.getElementById('flag-modal-overlay').classList.add('open');
}

function closeFlagModal() {
    document.getElementById('flag-modal-overlay').classList.remove('open');
}

function setSev(el, level) {
    document.querySelectorAll('.insp-sev-card').forEach(c => {
        c.className = 'insp-sev-card';
        c.querySelector('.insp-sev-icon').style.stroke = 'currentColor';
        c.querySelector('.insp-sev-name').style.color = '#0a0a0a';
        c.querySelector('.insp-sev-sub').style.color = '#999993';
        c.querySelector('.insp-sev-sub').style.opacity = '1';
    });

    if (level === 'minor') el.classList.add('selected-minor');
    if (level === 'moderate') {
        el.classList.add('selected-moderate');
        el.querySelector('.insp-sev-icon').style.stroke = '#92400e';
        el.querySelector('.insp-sev-name').style.color = '#92400e';
        el.querySelector('.insp-sev-sub').style.color = '#92400e';
        el.querySelector('.insp-sev-sub').style.opacity = '0.7';
    }
    if (level === 'critical') el.classList.add('selected-critical');

    document.getElementById('severity-input').value = level;
    document.getElementById('critical-warning').style.display = level === 'critical' ? 'flex' : 'none';
}
</script>
@endsection