<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TaskManager;

Route::get("/login",[AuthController::class,"login"])->name("login");
Route::get("/logout",[AuthController::class,"logout"])->name("logout");
Route::post("/login",[AuthController::class,"loginPost"])->name("login.post");
Route::get("/register",[AuthController::class,"register"])->name("register");
Route::post("/register",[AuthController::class,"registerPost"])->name("register.post");

Route::middleware('auth')->group(function(){
    Route::get("/",[TaskManager::class,"list"])->name('welcome');
    Route::get("task/add",[TaskManager::class,"add"])->name('task.add');
    Route::post("task/add",[TaskManager::class,"addTaskPost"])->name('task.add.post');
    Route::get("task/status/{id}",[TaskManager::class,"updateStatus"])->name('task.update.status');
    Route::get("task/delete/{id}",[TaskManager::class,"delete"])->name('delete');
    });