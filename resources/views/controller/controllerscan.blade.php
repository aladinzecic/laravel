@extends('controller.controllerview')

@section('main-content')
<div class="ctrl-full">
    <p class="date-time">Wednesday, April 30 · 10:15</p>
    <h1 class="ctrl-title">Scan ticket</h1>

    <div class="ctrl-two" style="margin-top:3vh;">

        <div class="ctrl-card">
            <div class="ctrl-card-top">
                <h2>QR <br> scanner</h2>
                <button class="ctrl-scan-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:16px;height:16px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5Z" />
                    </svg>
                    Start scan
                </button>
            </div>

            <div class="ctrl-scan-area">
                <div class="ctrl-scan-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor" style="width:52px;height:52px;color:#999993;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5Z" />
                    </svg>
                </div>
                <p class="ctrl-scan-title">Point camera at QR code</p>
                <p class="ctrl-scan-sub">Ticket will be validated automatically</p>
            </div>

            <div class="ctrl-divider"></div>

            <p class="ctrl-section-label">Or enter ticket ID manually</p>
            <form action="/controller/validate" method="POST" style="display:flex;gap:10px;margin-top:8px;">
                @csrf
                <input type="text" name="ticket_id" class="ctrl-input" placeholder="e.g. TICKET-12345">
                <button type="submit" class="ctrl-validate-btn">Validate</button>
            </form>
        </div>

        <div class="ctrl-card">
            <div class="ctrl-card-top">
                <h2>Last scan result</h2>
                <span class="ctrl-badge-green">Valid</span>
            </div>

            <div class="ctrl-result-box ctrl-result-valid">
                <div class="ctrl-result-icon ctrl-result-icon-valid">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:24px;height:24px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                    </svg>
                </div>
                <div>
                    <p class="ctrl-result-title">Valid</p>
                    <p class="ctrl-result-sub">Karta je ispravna · Putnik može ući</p>
                </div>
            </div>

            <div class="ctrl-divider"></div>

            <div class="ctrl-row"><span class="ctrl-rl">Ticket ID</span><span class="ctrl-rv">#TK-12345</span></div>
            <hr class="ctrl-hr">
            <div class="ctrl-row"><span class="ctrl-rl">Type</span><span class="ctrl-rv">Monthly pass</span></div>
            <hr class="ctrl-hr">
            <div class="ctrl-row"><span class="ctrl-rl">Zone</span><span class="ctrl-rv">A+B</span></div>
            <hr class="ctrl-hr">
            <div class="ctrl-row"><span class="ctrl-rl">Passenger</span><span class="ctrl-rv">Ana Petrović</span></div>
            <hr class="ctrl-hr">
            <div class="ctrl-row"><span class="ctrl-rl">Valid until</span><span class="ctrl-rv">31 May 2026</span></div>
            <hr class="ctrl-hr">
            <div class="ctrl-row">
                <span class="ctrl-rl">Status</span>
                <span class="ctrl-badge-green">✓ Valid</span>
            </div>
        </div>

    </div>
</div>
@endsection