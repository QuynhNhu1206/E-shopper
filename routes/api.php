<?php

use App\Http\Controllers\Api\BlogController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CountryController;
use App\Http\Controllers\Api\MemberController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::group([
    'namespace' => 'api'
], function(){
    //member
    Route::post('/login',[MemberController::class, 'login']);

    Route::get('/blog', [BlogController::class, 'list']);
    Route::get('/country', [CountryController::class, 'list']);
    Route::get('/category', [CategoryController::class, 'list']);
});
