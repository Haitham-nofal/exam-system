<?php

use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\Course\CourseController;
use App\Http\Controllers\Api\Laiha\LaihaController;
use App\Http\Controllers\Api\Level\LevelController;
// use App\Http\Controllers\Api\LaihaController as ApiLaihaController;
use App\Http\Controllers\Api\Section\SectionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

//Auth
Route::post("register",[AuthController::class,"register"]);
Route::post("login",[AuthController::class,"login"]);
Route::delete("logout",[AuthController::class,"logout"])->middleware("auth:sanctum");

//Section
Route::middleware('auth:sanctum')->group(function () {
    Route::get("section.all",[SectionController::class,"index"]);
    Route::get("section.show/{section}",[SectionController::class,"show"]);
    Route::post("section.store",[SectionController::class,"store"]);
    Route::post("section.update/{section}",[SectionController::class,"update"]);
    Route::delete("section.delete/{section}",[SectionController::class,"destroy"]);
});



Route::middleware('auth:sanctum')->group(function () {

    Route::get("laiha.all", [LaihaController::class, "index"]);
    Route::get("laiha.show/{laiha}", [LaihaController::class, "show"]);
    Route::post("laiha.store", [LaihaController::class, "store"]);
    Route::post("laiha.update/{laiha}", [LaihaController::class, "update"]);
    Route::delete("laiha.delete/{laiha}", [LaihaController::class, "destroy"]);
    });

    Route::middleware('auth:sanctum')->group(function () {

        Route::get("level.all", [LevelController::class, "index"]);
Route::get("level.show/{level}", [LevelController::class, "show"]);
Route::post("level.store", [LevelController::class, "store"]);
Route::post("level.update/{level}", [LevelController::class, "update"]);
Route::delete("level.delete/{level}", [LevelController::class, "destroy"]);
});

Route::middleware('auth:sanctum')->group(function () {

Route::get("course.all", [CourseController::class, "index"]);
Route::get("course.show/{course}", [CourseController::class, "show"]);
Route::post("course.store", [CourseController::class, "store"]);
Route::post("course.update/{course}", [CourseController::class, "update"]);
Route::delete("course.delete/{course}", [CourseController::class, "destroy"]);
    });
