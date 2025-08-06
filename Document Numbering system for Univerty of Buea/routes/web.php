<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DocumentController;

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

//viewing documents
Route::get('/', [DocumentController::class, 'index']);
Route::get('/documents', [DocumentController::class, 'index']);

// creating a new document
Route::get('/documents/create', [DocumentController::class, 'create']);
Route::post('/documents', [DocumentController::class, 'store']);
