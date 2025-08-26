<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\todolist\TodoListController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('v1')->group(function () {

    // Authentication
    Route::post('api-login', [AuthController::class, 'login']);

    // TodoList API 
    Route::prefix('todolist')
        ->name('todolist.')
        ->middleware('auth:sanctum')
        ->controller(TodoListController::class)
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/', 'store')->name('store');
            Route::get('/{todoList}', 'show')->name('show');
            Route::put('/{todoList}', 'update')->name('update');
            Route::delete('/{todoList}', 'destroy')->name('destroy');
        });
});
