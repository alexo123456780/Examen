<?php

use App\Http\Controllers\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('productos')->group(function(){

    Route::get('all', [ProductController::class,'all']);
    Route::get('find/{iid}', [ProductController::class,'findById']);
    Route::post('create', [ProductController::class,'create']);
    Route::put('update/{iid}', [ProductController::class,'update']);
    Route::patch('delete/{iid}', [ProductController::class,'delete']);
    
});