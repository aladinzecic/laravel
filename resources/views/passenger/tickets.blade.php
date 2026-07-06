@extends('passenger.mainview')

@section('main-content')
<div class="tickets-div">
    <div id="ticketModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h2>Purchase Ticket</h2>
            <p class="modal-p">Choose a pass type and zone coverage</p>
            <h3>PASS TYPE</h3>
            <div class="pass-types">
                <div class="pass-type">
                    <div class="pass-top-div">
                        <p>Single journey</p>
                        <p>150RSD</p>
                    </div>
                    <p class="pass-desc">One trip, any line, any direction.</p>
                    <h5 class="pass-price">Cheapest</h5>
                </div>
                <div class="pass-type-active">
                    <div class="pass-top-div">
                        <p>Day pass</p>
                        <p>450RSD</p>
                    </div>
                    <p class="pass-desc">Unlimited travel for one full day.</p>
                    <h5 class="pass-price">24h</h5>
                </div>            </div>
            <div class="pass-types">
                <div class="pass-type">
                    <div class="pass-top-div">
                        <p>Weekly pass</p>
                        <p>1,200 RSD</p>
                    </div>
                    <p class="pass-desc">7 days of unlimited rides.</p>
                    <h5 class="pass-price">Most popular</h5>
                </div>                
                <div class="pass-type">
                    <div class="pass-top-div">
                        <p>Monthly pass</p>
                        <p>3,500 RSD</p>
                    </div>
                    <p class="pass-desc">Full month, best value per trip.</p>
                    <h5 class="pass-price">Best value</h5>
                </div>              
            </div>
            <h3>ZONE COVERAGE</h3>
            <div class="zone-div">
                <div class="zone-active">
                    <h5>Zone A</h5>
                    <p>City center</p>
                </div>
                <div class="zone">
                    <h5>Zone B</h5>
                    <p>Suburbs</p>

                </div>
                <div class="zone">
                    <h5>Zone A+B</h5>
                    <p>All areas</p>

                </div>
            </div>

            <div class="ticket-summary">
                <div class="summary-left">
                    <div class="pass-zone"><p>Day pass · Zone A</p></div>
                    <div class="pass-zone-desc"><p>Unlimited travel for one full day · City center</p></div>
                </div>
                <div class="summary-right">
                    <h1>3,500 RSD</h1>
                </div>
            </div>

            <div class="modal-buttons">
                <button class="modal-cancel">Cancel</button>
                <button class="modal-buy">Buy Now</button>
            </div>

        </div>
    </div>
    <div class="tickets-top">
        <h4>Your travel documents</h4>
        <h1>Tickets & Passes</h1>
    </div>
    <div class="tickets-bottom">
        <div class="tickets-left">
            <button class="tickets-button" id="openModalBtn">
                + Purchase New Ticket
            </button>
            <div class="ticket">
                <div class="ticket-left">
                    <h3 class="ticket-type">MONTHLY PASS</h3>
                    <h1 class="ticket-name">Zone A Unlimited</h1>
                    <p class="ticket-desc">Valid: 01 Apr – 30 Apr 2026 · All metro & tram lines</p>
                    <h3 class="ticket-status ticket-active">✓ Active</h3>
                </div>
                <div class="ticket-right">
                    <h1 class="ticket-price">
                        3,500 RSD
                    </h1>
                </div>
            </div>
            <div class="ticket">
                <div class="ticket-left">
                    <h3 class="ticket-type">Single Journey</h3>
                    <h1 class="ticket-name">IC Train · Belgrade → Novi Sad</h1>
                    <p class="ticket-desc">30 Apr 2026 · 10:18 departure · Coach 3, Seat 24</p>
                    <h3 class="ticket-status ticket-active">✓ Active</h3>
                </div>
                <div class="ticket-right">
                    <h1 class="ticket-price">
                        980 RSD
                    </h1>
                </div>
            </div>
            <div class="ticket">
                <div class="ticket-left">
                    <h3 class="ticket-type">Single Journey</h3>
                    <h1 class="ticket-name">IC Train · Belgrade → Novi Sad</h1>
                    <p class="ticket-desc">30 Apr 2026 · 10:18 departure · Coach 3, Seat 24</p>
                    <h3 class="ticket-status ticket-active">✓ Active</h3>
                </div>
                <div class="ticket-right">
                    <h1 class="ticket-price">
                        980 RSD
                    </h1>
                </div>
            </div>
        </div>
    <div class="tickets-right">
        <div class="ticket-selected">
            <h2 class="ticket-selected-name">Zone A Unlimited</h2>
            <h4 class="ticket-selected-type">Monthly Pass · Active</h4>
            <div class="qr-code-div">
                <div id="qrcode"></div>
            </div>
            <hr>
            <div class="ticket-details">
                <h3>Holder</h3>
                <h4>Alex</h4>
            </div>
            <hr>
            <div class="ticket-details">
                <h3>Valid from</h3>
                <h4>01 Apr 2026</h4>
            </div>
            <hr>
            <div class="ticket-details">
                <h3>Expires</h3>
                <h4>30 Apr 2026</h4>
            </div>
            <hr>
            <div class="ticket-details">
                <h3>Zones</h3>
                <h4>A (City wide)</h4>
            </div>
            <hr>
            <div class="ticket-details">
                <h3>Ticket ID</h3>
                <h4>#MH-2026-8821</h4>
            </div>


        </div>

    </div>
    </div>
</div>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const modal = document.getElementById("ticketModal");
    const openBtn = document.getElementById("openModalBtn");
    const closeBtn = document.querySelector(".close");

    openBtn.addEventListener("click", () => {
        modal.style.display = "flex";
    });

    closeBtn.addEventListener("click", () => {
        modal.style.display = "none";
    });

    window.addEventListener("click", (e) => {
        if (e.target === modal) {
            modal.style.display = "none";
        }
    });
});
</script>
@endsection