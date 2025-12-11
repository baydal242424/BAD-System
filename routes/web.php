<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
// Resource routes for all billing system models
Route::resource('payments', App\Http\Controllers\PaymentController::class)->only(['index','create','store','destroy']);
Route::resource('plans', App\Http\Controllers\PlanController::class)->only(['index','create','store','destroy','edit','update']);
Route::resource('customers', App\Http\Controllers\CustomerController::class)->only(['index','create','store','destroy','edit','update']);
Route::resource('subscriptions', App\Http\Controllers\SubscriptionController::class)->only(['index','create','store','destroy','edit','update']);
Route::resource('billing_histories', App\Http\Controllers\BillingHistoryController::class)->only(['index','create','store','destroy']);
Route::resource('renewal_notifications', App\Http\Controllers\RenewalNotificationController::class)->only(['index','create','store','destroy']);
