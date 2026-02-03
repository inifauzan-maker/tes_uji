<?php

use App\Http\Controllers\ContentPlanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('content-plans', ContentPlanController::class)->except(['show']);
