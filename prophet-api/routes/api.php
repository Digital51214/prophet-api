<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\PriceBookController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\Api\PasswordResetController;


/*
|--------------------------------------------------------------------------
| Public Routes (No Token Required)
|--------------------------------------------------------------------------
*/

Route::post('/signup', [AuthController::class, 'signup']);
Route::post('/signin', [AuthController::class, 'signin']);

Route::post('/forgot-password/send-code', [PasswordResetController::class, 'sendCode']);
Route::post('/forgot-password/verify-code', [PasswordResetController::class, 'verifyCode']);


/*
|--------------------------------------------------------------------------
| Protected Routes (Sanctum Token Required)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {
    
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::post('/store-appointment', [AppointmentController::class, 'storeAppointment']);
    Route::get('/dashboard/upcoming', [AppointmentController::class, 'getUpcomingAppointment']); 
    Route::get('/appointments/schedule', [AppointmentController::class, 'getScheduledAppointments']);

    Route::post('/teams/create', [TeamController::class, 'createTeam']);
Route::post('/teams/update', [TeamController::class, 'updateTeam']);
    Route::post('/teams/join', [TeamController::class, 'joinTeam']);
    Route::get('/teams/my-team', [TeamController::class, 'getMyTeam']);
    Route::get('/teams/members', [TeamController::class, 'getTeamMembers']);
    Route::delete('/teams/remove-member/{id}', [TeamController::class, 'removeMember']);

    Route::get('/price-book', [PriceBookController::class, 'getPriceBook']);
    Route::post('/price-book/add', [PriceBookController::class, 'addService']);
    Route::post('/user/update', [AuthController::class, 'updateProfile']);   
    Route::get('/services', [ServiceController::class, 'index']);
    Route::post('/services/add', [ServiceController::class, 'store']); 
    
});