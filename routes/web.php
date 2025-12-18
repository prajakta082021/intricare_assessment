<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ContactController;

Route::get('/', function () {
    return view('login');
}); 
Route::post('/user-login', [UserController::class, 'userlogin'])->name('user-login');
Route::get('/user-logout', [UserController::class, 'logout'])->name('user.logout'); 
Route::middleware('auth')->group(function () {
    Route::get('/contacts', [ContactController::class, 'index'])->name('contacts.list');
    Route::get('/contacts-filter', [ContactController::class, 'filterContact'])->name('contacts.list-filter');
    Route::get('/contacts-create', [ContactController::class, 'create'])->name('contacts.create');
    Route::post('/contacts-store', [ContactController::class, 'store'])->name('contacts.store'); 
    Route::get('/contacts-edit/{id}', [ContactController::class, 'edit'])->name('contacts.edit');
    Route::post('/contacts-delete', [ContactController::class, 'delete'])->name('contacts.delete');
    Route::post('/contacts-merge', [ContactController::class, 'mergeContact'])->name('contacts.merge');
});

