<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Film;
use Illuminate\Http\Request;

class FilmController extends Controller
{
    public static function index()
    {
        $films = Film::all(); 
        if(request()->categories){ 
          $films = $films->filter(fn($film)=>$film->categories->contains("id",request()->categories));  
        }
        return view("films.index",["films"=>$films,"categories"=>Category::all()]); 
        
    } 

    public static function show(Film $film) 
    { 
        return view("films.show",["film"=>$film]); 
    } 

    public static function edit(Film $film) 
    {  
        return view("films.edit",["film"=>$film,"categories"=>Category::all()]);
    } 

    public function update(Film $film) 
    {   
        request()->validate([ 
            "Title" => "required|string" ,
            "Year" => "required|numeric" ,
            "Description" => "required" , 
            "categories" => "required"
        ]); 
        $film->categories()->sync(request()->categories); 
        return redirect("/films"); 
    } 

    public function destroy(Film $film) 
    { 
        $film->categories()->detach();
        $film->delete();  
        return redirect("/films"); 
    } 

    public static function create()
    { 
        return view("films.create",["categories"=>Category::all()]); 
    } 

    public function store() 
    { 
        $attributes = request()->validate([ 
            "Title" => "required|string" , 
            "Year" => "required|numeric" ,
            "Description" => "required"  ,  
            "categories" => "required"
        ]); 
        $film = Film::create($attributes); 
        $film->categories()->attach(request()->categories);  
        return redirect("/films");   
    } 

}
