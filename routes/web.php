<?php

use App\Http\Controllers\SiteController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });


Route::get('/',[SiteController::class,'show_index_page'])->name('show_index');
Route::get('/register',[SiteController::class,'show_register_page'])->name('show_register');
Route::get('/login',[SiteController::class,'show_login_page'])->name('show_login');


// task crud routes
Route::get('/task_list',[TaskController::class,'show_task_list_page'])->name('show_task_list');
Route::get('/task_create',[TaskController::class,'show_task_create_page'])->name('show_task_create');
Route::get('/task_edit/{id}',[TaskController::class,'show_task_edit_page'])->name('show_task_edit');

Route::post('/store_task',[TaskController::class,'store_task'])->name('store_task');
