<?php

use App\Http\Controllers\FilmController;
use App\Models\Film;
use Illuminate\Support\Facades\Route;


Route::redirect("/","/films"); 
Route::get("/films",[FilmController::class , "index"]); 
Route::get("/films/create",[FilmController::class , "create"]);   
Route::post("/films/store",[FilmController::class , "store"]); 
Route::get("/films/{film}",[FilmController::class , "show"]) ; 
Route::get("films/edit/{film}",[FilmController::class , "edit"]);  
Route::put("/films/update/{film}",[FilmController::class , "update"]);
Route::delete("/films/destroy/{film}",[FilmController::class , "destroy"]);   
Route::post("/films/filter",[FilmController::class , "index"]); 

