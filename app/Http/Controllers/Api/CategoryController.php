<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Http\Resources\CategoryResource;
use Illuminate\Http\Request;
use App\Http\Resources\TaskResource;

class CategoryController extends Controller
{
    //Mostrar totes les categories
    public function index()
    {
        $categories = Category::all();
        return CategoryResource::collection($categories);
    }

    //Crear una nova categoria
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);
        $category = Category::create($request->all());
        return new CategoryResource($category);
    }

    //Mostrar una categoria concreta
    public function show(string $id)
    {
        $category = Category::findOrFail($id);
        return new CategoryResource($category);
    }

    //Actualitzar una categoria concreta
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);
        $category = Category::findOrFail($id);
        $category->update($request->all());
        return new CategoryResource($category);
    }

    //Eliminar una categoria concreta
    public function destroy(string $id)
    {
        $category = Category::findOrFail($id);
        if($category->tasks()->count() > 0){
            return response()->json(['message' => 'No es pot eliminar una categoria que té tasques associades'], 422);
        }
        $category->delete();
        return response()->json(['message' => 'Categoria eliminada correctament'], 200);
    }

    //Llistar tasques d'una categoria específica
    public function tasks(string $id)
    {
        $category = Category::findOrFail($id);
        return TaskResource::collection($category->tasks);
    }
}
