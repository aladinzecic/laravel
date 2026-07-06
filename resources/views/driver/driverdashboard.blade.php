@extends('driver.driverview')

@section('main-content')
<div class="dashboard-full">
    <p class="date-time">Wednesday, April 30 · 09:41</p>
    <h1 class="morning">Good morning, Marko</h1>
    <div class="dashboard-main">
        <div class="dashboard-prop">
            <h3>VEHICLE</h3>
            <h1>Bus 42</h1>
            <p>Mercedes Citaro 2019</p>
        </div>
        <div class="dashboard-prop">
            <h3>CURRENT LINE</h3>
            <h1>L-72</h1>
            <p>Center → Zemun</p>
        </div>
        <div class="dashboard-prop">
            <h3>NEXT STOP</h3>
            <h1>Slavija</h1>
            <p>~3 min away</p>
        </div>
        <div class="dashboard-prop">
            <h3>ECO SCORE</h3>
            <h1>87</h1>
            <p>#3 of 48 drivers</p>
        </div>
    </div>

    <div class="dashboard-down">
        <div class="dashboard-vehicle">
            <div class="dashboard-vehicle-top">
                <h1>Vehicle Status</h1>
                <p>✓ In Service</p>
            </div>
            <div class="line-text">
                <p>Registration</p>
                <h3>Expires in 45 days</h3>
            </div>
            <hr>
            <div class="line-text">
                <p>Fuel level</p>
                <h3>68% · ~340 km</h3>
            </div>
            <hr>
            <div class="line-text">
                <p>Air conditioning</p>
                <h3 class="green">Working</h3>
            </div>
            <hr>
            <div class="line-text">
                <p>Ticket validator</p>
                <h3 class="red">Warning</h3>
            </div>
            <hr>
            <div class="line-text">
                <p>Doors</p>
                <h3 class="green">Working</h3>
            </div>
            <hr>
            <div class="dashboard-vehicle-down">
                <button class="report">⚠ Report Fault</button>
                <button class="pre-departuree">✓ Pre-Departure</button>
            </div>
        </div>

        <div class="dashboard-route">
            <div class="dashboard-route-top">
                <h1>Current Route</h1>
                <p>8 stops</p>
            </div>
            <div class="route-stops">
                <div class="route-stop">
                    <div class="route-stop-left">
                        <div class="route-dot done"></div>
                        <p class="route-stop-name done-text">Belgrade Center</p>
                    </div>
                    <p class="route-stop-time done-text">09:20</p>
                </div>
                <div class="route-line"></div>
                <div class="route-stop">
                    <div class="route-stop-left">
                        <div class="route-dot done"></div>
                        <p class="route-stop-name done-text">Savski Venac</p>
                    </div>
                    <p class="route-stop-time done-text">09:28</p>
                </div>
                <div class="route-line"></div>
                <div class="route-stop">
                    <div class="route-stop-left">
                        <div class="route-dot next"></div>
                        <p class="route-stop-name">Slavija <span class="next-badge">Next</span></p>
                    </div>
                    <p class="route-stop-time">09:44</p>
                </div>
                <div class="route-line"></div>
                <div class="route-stop">
                    <div class="route-stop-left">
                        <div class="route-dot"></div>
                        <p class="route-stop-name done-text">Autokomanda</p>
                    </div>
                    <p class="route-stop-time done-text">09:52</p>
                </div>
                <div class="route-line"></div>
                <div class="route-stop">
                    <div class="route-stop-left">
                        <div class="route-dot"></div>
                        <p class="route-stop-name done-text">Vojvode Stepe</p>
                    </div>
                    <p class="route-stop-time done-text">10:04</p>
                </div>
                <div class="route-line"></div>
                <div class="route-stop">
                    <div class="route-stop-left">
                        <div class="route-dot"></div>
                        <p class="route-stop-name done-text">Zemun</p>
                    </div>
                    <p class="route-stop-time done-text">10:15</p>
                </div>
            </div>
        </div>
        
    </div>
<div class="dashboard-notifications">
    <div class="notif-header">
        <h1>Notifications</h1>
        <span class="notif-count">3 new</span>
    </div>

    <div class="notif-item">
        <div class="notif-indicator urgent"></div>
        <div class="notif-body">
            <p class="notif-title">Route diversion — Line L-72</p>
            <p class="notif-desc">Incident at Terazije — rerouting through Knez Mihailova → Republic Square → Slavija.</p>
        </div>
        <p class="notif-time">09:38</p>
    </div>
    <hr class="notif-hr">

    <div class="notif-item">
        <div class="notif-indicator warning"></div>
        <div class="notif-body">
            <p class="notif-title">Ticket validator error — Bus 42</p>
            <p class="notif-desc">Sensor error detected. Mechanic assigned. Please check at your next stop break.</p>
        </div>
        <p class="notif-time">09:15</p>
    </div>
    <hr class="notif-hr">

    <div class="notif-item">
        <div class="notif-indicator"></div>
        <div class="notif-body">
            <p class="notif-title">Shift reminder</p>
            <p class="notif-desc">Your shift ends at 14:00. Return to Garage B, entrance 2.</p>
        </div>
        <p class="notif-time">06:00</p>
    </div>
</div>
</div>
@endsection