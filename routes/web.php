<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\RequestsController;
use App\Http\Controllers\VehicleController;
use App\Models\Station;
use Illuminate\Support\Facades\Route;

Route::get('/register',[AuthController::class,'showRegister'])->name('register');
Route::post('/register',[AuthController::class,'register']);

Route::get('/login',[AuthController::class,'showLogIn'])->name('login');
Route::post('/login',[AuthController::class,'LogIn']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/dispatcher/requests',[RequestsController::class,'index'])->name('requests.index');
Route::post('/dispatcher/requests/{id}/approve',[RequestsController::class,'approve'])->name('requests.approve');
Route::post('/dispatcher/requests/{id}/reject',[RequestsController::class,'reject']);
Route::get('/', function () {
    return view('passenger.mainview');
});
Route::get('/tickets', function () {
    return view('passenger.tickets');
})->middleware('auth');
Route::get('/schedules', function () {
    return view('passenger.schedules');
});
Route::get('/controller/dashboard', function () {
    return view('controller.controllerdashboard');
})->middleware('auth');
Route::get('/controller/scan', function () {
    return view('controller.controllerscan');
})->middleware('auth');
Route::get('/liveMap', function () {
    return view('passenger.livemap');
});
Route::get('/driver/dashboard', function () {
    return view('driver.driverdashboard');
});
Route::get('/driver/triporder', function () {
    return view('driver.drivertriporder');
});
Route::get('/driver/predeparture', function () {
    return view('driver.predeparture');
});
Route::get('/driver/myshift', function () {
    return view('driver.myshift');
});
Route::get('/driver/reportfault', function () {
    return view('driver.reportfault');
});
Route::get('/mechanic/workorders', function () {
    return view('mechanic.mechanicworkorders');
});
Route::get('/mechanic/inspections', function () {
    return view('mechanic.mechanicinspections');
});
Route::get('/login', function () {
    return view('auth.login');
});
Route::get('/register/role', function () {
    return view('auth.registerrole');
});
Route::get('/register', function () {
    return view('auth.register');
});
Route::get('/dispatcher/fleet',[VehicleController::class, 'index']);
Route::post('/dispatcher/fleet/add-vehicle', [VehicleController::class, 'addVehicle'])
    ->name('fleet.store');

Route::get('/api/stations', function () {
    return Station::all();
});