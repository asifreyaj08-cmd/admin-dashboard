<?php

use App\Http\Controllers\DashboardApiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
});

// Data for the dashboard page (the page's JavaScript calls these with fetch()).
// They live in web.php so the session + CSRF token that the page already sends keep working.
Route::prefix('api')->controller(DashboardApiController::class)->group(function () {
    Route::get('dashboard', 'dashboard');
    Route::get('stats', 'stats');
    Route::get('students', 'students');
    Route::post('students', 'store');
    Route::put('students/{code}', 'update');
    Route::get('changes', 'changes');
    Route::get('programs', 'programs');
    Route::get('report', 'report');
});
