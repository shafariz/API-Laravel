<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\NovelController;

Route::get('/novels', [NovelController::class, 'index']);