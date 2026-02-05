<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\TaskController;

//RUTES DE CATEGORIES
//-------------------
Route::apiResource('categories', CategoryController::class);

//RUTES DE TASKS
//--------------
Route::apiResource('tasks', TaskController::class);

//RUTA PER LLISTAR TASQUES D'UNA CATEGORIA ESPECÍFICA
//---------------------------------------------------
Route::get('categories/{category}/tasks', [CategoryController::class, 'tasks']);
