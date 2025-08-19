<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DemoController;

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

Route::prefix('demo')->group(function () {
	Route::get('n-plus-one', [DemoController::class, 'nPlusOne']);
	Route::get('eager', [DemoController::class, 'eagerLoaded']);
	Route::get('query-log', [DemoController::class, 'queryLog']);
	Route::get('explain', [DemoController::class, 'explain']);
	Route::get('macros', [DemoController::class, 'macros']);
});
