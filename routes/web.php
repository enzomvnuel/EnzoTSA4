<?php
use App\Http\Controllers\{PageController, TaskController, CustomerController, UserController, ProfileController};
use Illuminate\Support\Facades\Route;
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/profile', [PageController::class, 'profile'])->name('profile');
Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
Route::get('/customers', [CustomerController::class, 'index'])->name('customers');
Route::get('/users', [UserController::class, 'index'])->name('users');
Route::middleware('auth')->group(function () {
 Route::get('/dashboard', fn () => redirect()->route('tasks.index'))->name('dashboard');
 Route::get('/tasks/create', [TaskController::class, 'create'])->name('tasks.create');
 Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
 Route::get('/tasks/archived', [TaskController::class, 'archived'])->name('tasks.archived');
 Route::get('/tasks/{task}/edit', [TaskController::class, 'edit'])->name('tasks.edit');
 Route::patch('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
 Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');
 Route::patch('/tasks/{task}/restore', [TaskController::class, 'restore'])->name('tasks.restore');
 Route::get('/notifications', [TaskController::class, 'notifications'])->name('notifications');
 Route::get('/settings', [ProfileController::class, 'edit'])->name('profile.edit');
 Route::patch('/settings', [ProfileController::class, 'update'])->name('profile.update');
 Route::delete('/settings', [ProfileController::class, 'destroy'])->name('profile.destroy');
 Route::get('/customers/create', [CustomerController::class, 'create'])->name('customers.create');
 Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');
 Route::get('/customers/{customer}/edit', [CustomerController::class, 'edit'])->name('customers.edit');
 Route::patch('/customers/{customer}', [CustomerController::class, 'update'])->name('customers.update');
 // Logged-in managers may create user accounts without switching sessions.
 Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
 Route::post('/users', [UserController::class, 'store'])->name('users.store');
 Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
 Route::patch('/users/{user}', [UserController::class, 'update'])->name('users.update');
});
Route::get('/tasks/{task}', [TaskController::class, 'show'])->whereNumber('task')->name('tasks.show');
require __DIR__.'/auth.php';
