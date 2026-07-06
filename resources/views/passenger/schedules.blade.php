@extends('passenger.mainview')

@section('main-content')
<div class="schedules-div">
    <div class="schedules-top">
        <h3>Real-time departures</h3>
        <h1>Schedules</h1>
    </div>
    <div class="schedules-bottom">
        <div class="schedules-inputs">
            <div class="inputs-left">
                <p>FROM</p>
                <input type="text" placeholder="Your destination">
            </div>
            <div class="inputs-right">
                <p>TO</p>
                <input type="text" placeholder="Any destination">
            </div>
        </div>
        <div class="schedules-inputs">
            <div class="inputs-left">
                <p>DATE</p>
                <input type="date">
            </div>
            <div class="inputs-right">
                <p>TIME</p>
                <input type="time">
            </div>
            <div class="inputs-button">
                <button>Search</button>
            </div>
        </div>
        <div class="schedules-lines">
            <div class="schedules-lines-left">
                <div class="schedule-line">
                    <div class="line-time">
                        <h1>09:41</h1>
                        <p>arr 10:03</p>
                    </div>
                    <div class="line-line"></div>
                    <div class="line-text">
                        <h1>Central Line · Metro</h1>
                        <p>Beograd C. → Slavija → MetroHub</p>
                    </div>
                    <div class="line-info">
                        <h2>36 min</h2>
                        <h3>1 change</h3>
                    </div>
                </div>
                <div class="schedule-line">
                    <div class="line-time">
                        <h1>09:52</h1>
                        <p>arr 10:05</p>
                    </div>
                    <div class="line-line"></div>
                    <div class="line-text">
                        <h1>Bus Line 72</h1>
                        <p>Beograd C. → Zeleni venac → Zemun</p>
                    </div>
                    <div class="line-info">
                        <h2>36 min</h2>
                        <h3>Direct</h3>
                    </div>
                </div>
                <div class="schedule-line active-line">
                    <div class="line-time">
                        <h1>10:05</h1>
                        <p>arr 10:19</p>
                    </div>
                    <div class="line-line"></div>
                    <div class="line-text">
                        <h1>Tram Line 2</h1>
                        <p>Beograd C. → Kalemegdan → N. Sad</p>
                    </div>
                    <div class="line-info">
                        <h2>14 min</h2>
                        <h3>Express</h3>
                    </div>
                </div>
            </div>
            <div class="schedules-lines-right">
                <div class="line-summary">
                    <div class="line-text-summary">
                        <h1>Tram Line 2</h1>
                        <p>Beograd C. → Kalemegdan → N. Sad</p>
                    </div>
                    <div class="summary-boxes">
                        <div class="box">
                            <h1>22</h1>
                            <p>Minutes</p>
                        </div>
                        <div class="box">
                            <h1>5</h1>
                            <p>Stops</p>
                        </div>
                        <div class="box">
                            <h1>8.4</h1>
                            <p>Kilometers</p>
                        </div>
                        <div class="box">
                            <h1>0</h1>
                            <p>Changes</p>
                        </div>
                    </div>
                <h3 class="stops-h3">Stops along the route</h3>
                <div class="stops">
                    <div class="stop">
                        <div class="stop-left">
                            <div class="circle"></div>
                            <h2>Belgrade Center</h2>
                        </div>
                        <p>09:41</p>
                    </div>
                    <div class="vertical"></div>
                    <div class="stop">
                        <div class="stop-left">
                            <div class="circle"></div>
                            <h2>Savski Venac</h2>
                        </div>
                        <p>09:46</p>
                    </div>
                    <div class="vertical"></div>
                    <div class="stop">
                        <div class="stop-left">
                            <div class="circle"></div>
                            <h2>Slavija Square</h2>
                        </div>
                        <p>09:57</p>
                    </div>
                    <div class="vertical"></div>
                    <div class="stop">
                        <div class="stop-left">
                            <div class="circle"></div>
                            <h2>Slavija Square</h2>
                        </div>
                        <p>09:57</p>
                    </div>
                    <div class="vertical"></div>
                    <div class="stop">
                        <div class="stop-left">
                            <div class="circle"></div>
                            <h2>Slavija Square</h2>
                        </div>
                        <p>09:57</p>
                    </div>
                </div>
                </div>
            </div>
        </div>  
    </div>
</div>
@endsection