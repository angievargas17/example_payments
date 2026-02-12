<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaymentsController;

Route::get('/', function () {
    return view('welcome');
});


Route::post('payments', [PaymentsController::class, 'payments']);

