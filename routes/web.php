<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TodoController;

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

Route::get('/todos/create', [TodoController::class, 'create']);
Route::post('/todos/store', [TodoController::class, 'store']);
Route::get('/', [App\Http\Controllers\TodoController::class, 'show']);
Route::post('/add', [TodoController::class, 'add']);
Route::get('edit/{edit_id}', 'App\\Http\\Controllers\\TodoController@getEdit');
Route::get('/edit/{id}', [TodoController::class, 'getEdit']);
Route::post('/update', [TodoController::class, 'update']);
Route::get('/sort/deadline', [TodoController::class, 'sortByDeadline']);
Route::get('/search', [TodoController::class, 'search']);
Route::get('/search/deadline', [TodoController::class, 'searchByDeadline']);
Route::post('/delete/{id}', [TodoController::class, 'delete']);