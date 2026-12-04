<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\LangController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\SituationController;
use App\Http\Controllers\WelcomeController;
use App\Http\Middleware\LangMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/{lang}', [LangController::class, ('langController')])->where('lang', 'hu|en');

Route::middleware(LangMiddleware::class)->group(function () {

    Route::get('/', [WelcomeController::class, ('index')]);
    Route::get('/about', [AboutController::class, ('index')]);

    Route::resource('/situation/index', SituationController::class);
    Route::resource("/contact", ContactController::class);

    Route::get("/register/verify/{emailvalidated_token}", [RegisterController::class, ("emailValdate")]);
    Route::resource("register", RegisterController::class);

    Route::resource("/login" , LoginController::class);
});
