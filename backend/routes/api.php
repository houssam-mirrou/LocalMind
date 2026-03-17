<?php

use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\FavoriteController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\QuestionsController;
use App\Http\Controllers\Api\ResponseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/register',[AuthController::class,'register'])->name('register');
Route::post('/login',[AuthController::class,'login'])->name('login');
Route::get('/user',[AuthController::class,'fetchUser'])->name('fetchUser')->middleware('auth:sanctum');
Route::post('/logout',[AuthController::class,'logout'])->name('logout');

Route::get('/questions',[QuestionsController::class , 'index'])->name('questions.index');
Route::post('/questions/store',[QuestionsController::class , 'store'])->middleware('auth:sanctum')->name('questions.store');

Route::get('/questions/{id}',[QuestionsController::class,'show'])->name('questions.show');
Route::post('/questions/{id}/update',[QuestionsController::class,'update'])->middleware('auth:sanctum')->name('questions.update');
Route::post('/questions/{id}/delete',[QuestionsController::class,'destroy'])->middleware('auth:sanctum')->name('questions.delete');

Route::get('/favorites', [FavoriteController::class,'index'])->middleware('auth:sanctum')->name('favorites.index');
Route::post('/favorites/{question_id}/toggle',[FavoriteController::class,'toggle'])->middleware('auth:sanctum')->name('favorites.toggle');

Route::post('/questions/{questionId}/response',[ResponseController::class,'store'])->middleware('auth:sanctum')->name('response.store');
Route::delete('/responses/{id}',[ResponseController::class,'destroy'])->middleware('auth:sanctum')->name('response.destroy');

Route::get('/admin',[AdminController::class,'inde'])->middleware('auth:sanctum')->name('admin.index');
Route::post('/admin/{id}/delete-user',[AdminController::class,'destroy'])->middleware('auth:sanctum')->name('admin.delete');
Route::get('/profile',[ProfileController::class,'index'])->name('profile.index')->middleware('auth:sanctum');
