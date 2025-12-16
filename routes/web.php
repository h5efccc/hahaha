<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
use App\Http\Controllers\AttendanceController;
use Illuminate\Support\Facades\Route;

Route::post('/attendance', [AttendanceController::class, 'store']);