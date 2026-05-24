<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;



/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/


Route::post('register', [AuthController::class, 'register']);
Route::post('login',    [AuthController::class, 'login']);

Route::middleware('auth:api')->group(function () {

    Route::get('profile', [AuthController::class, 'profile']);
    Route::post('logout', [AuthController::class, 'logout']);

     // BOOKS API
    Route::post('storeBooks', [BookController::class, 'storeBooks']);
    Route::post('books', [BookController::class, 'getBooks']);
    Route::post('bookdetailsShow', [BookController::class, 'bookdetailsShow']);
    Route::post('updateBooks', [BookController::class, 'updateBooks']);
    Route::post('deleteBooks', [BookController::class, 'deleteBooks']);


});
