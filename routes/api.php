<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    AuthController, ProjectController, TaskController, CommentController
};

Route::post('/register',[AuthController::class,'register']);
Route::post('/login',[AuthController::class,'login']);

Route::middleware('auth:sanctum')->group(function() {
    Route::post('/logout',[AuthController::class,'logout']);
    Route::get('/me',[AuthController::class,'me']);

    // Projects (admin only on write)
    Route::get('/projects',[ProjectController::class,'index']);
    Route::get('/projects/{id}',[ProjectController::class,'show']);
    Route::post('/projects',[ProjectController::class,'store'])->middleware('can:admin');
    Route::put('/projects/{id}',[ProjectController::class,'update'])->middleware('can:admin');
    Route::delete('/projects/{id}',[ProjectController::class,'destroy'])->middleware('can:admin');

    // Tasks
    Route::get('/projects/{project}/tasks',[TaskController::class,'byProject']);
    Route::get('/tasks/{task}',[TaskController::class,'show']);
    Route::post('/projects/{project}/tasks',[TaskController::class,'store'])->middleware('can:manager');
    Route::put('/tasks/{task}',[TaskController::class,'update'])->middleware('can:task-update,task');
    Route::delete('/tasks/{task}',[TaskController::class,'destroy'])->middleware('can:manager');

    // Comments
    Route::post('/tasks/{task}/comments',[CommentController::class,'store']);
    Route::get('/tasks/{task}/comments',[CommentController::class,'index']);
});
