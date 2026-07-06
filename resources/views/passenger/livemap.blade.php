@extends('passenger.mainview')

@section('main-content')
<div class="map-div">

    <div class="map-overlay">
        <input type="text" class="map-search" placeholder="Search for a station...">
 </div>

    <div class="map-stops-div">
        <div class="map-stops-title">Central Line · Route A</div>
        <div class="map-stops-h3">Belgrade Center → MetroHub</div>
        <div class="map-stops">
            <div class="map-stop">
                <div class="map-stop-left">
                    <div class="circle"></div>
                    <h2>Belgrade Center</h2>
                </div>
                <p>Now</p>
            </div>
            <div class="vertical"></div>
            <div class="map-stop">
                <div class="map-stop-left">
                    <div class="circle" style="background:#bdbdaf;"></div>
                    <h2 style="color:#919182;">Savski Venac</h2>
                </div>
                <p>+3 min</p>
            </div>
            <div class="vertical"></div>
            <div class="map-stop">
                <div class="map-stop-left">
                    <div class="circle" style="background:#bdbdaf;"></div>
                    <h2 style="color:#919182;">Slavija Square</h2>
                </div>
                <p>+8 min</p>
            </div>
            <div class="vertical"></div>
            <div class="map-stop">
                <div class="map-stop-left">
                    <div class="circle" style="background:#bdbdaf;"></div>
                    <h2 style="color:#919182;">Autokomanda</h2>
                </div>
                <p>+14 min</p>
            </div>
            <div class="vertical"></div>
            <div class="map-stop">
                <div class="map-stop-left">
                    <div class="circle" style="background:#bdbdaf;"></div>
                    <h2 style="color:#919182;">MetroHub Central</h2>
                </div>
                <p>+22 min</p>
            </div>
        </div>
        <button class="map-nav-btn">Start Navigation</button>
    </div>

    <div id="map"></div>
</div>
@endsection