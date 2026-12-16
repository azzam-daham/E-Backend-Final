<?php

use App\Http\Controllers\LandingPage\ContactUsController;
use App\Http\Controllers\LandingPage\ProductController;
use App\Http\Middleware\VerifyCsrfToken;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/products', [ProductController::class, 'index']);
Route::post('/contact-us', [ContactUsController::class, 'store'])->withoutMiddleware(VerifyCsrfToken::class);
