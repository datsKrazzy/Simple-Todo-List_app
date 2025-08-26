<?php

use App\Http\Controllers\todolist\TodoListController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

//  Full CRUD routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/tasks', [TodoListController::class, 'index'])->name('tasks.index');
    //Route::get('/tasks/create', [TodoListController::class, 'create'])->name('tasks.create');
    Route::post('/tasks', [TodoListController::class, 'store'])->name('tasks.store');
    //Route::get('/tasks/{todoList}/edit', [TodoListController::class, 'edit'])->name('tasks.edit');
    Route::put('/tasks/{todoList}', [TodoListController::class, 'update'])->name('tasks.update');
    Route::delete('/tasks/{todoList}', [TodoListController::class, 'destroy'])->name('tasks.destroy');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';