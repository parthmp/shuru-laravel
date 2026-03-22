<?php

use App\Http\Controllers\ApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function(){

	// Route::get('/', function () {
	// 	return 'welcome';
	// });
	
	Route::resource('/items', ApiController::class);

});

