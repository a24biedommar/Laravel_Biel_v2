<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    //Mostrar totes les tasques
    public function index(Request $request)
    {
        if( $request->has('category_id') ){
            $tasks = Task::where('category_id', $request->category_id)->get();
        } else {
            $tasks = Task::all();
        }
        return TaskResource::collection($tasks);
    }

    //Crear una nova tasca
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id' // Comprueba que la categoría exista de verdad
        ]);

        $task = Task::create($request->all());

        return new TaskResource($task);
    }

    //Mostrar una tasca concreta
    public function show(string $id)
    {
        //
        $task = Task::findOrFail($id);
        return new TaskResource($task);
    }

    //Actualitzar una tasca concreta
    public function update(Request $request, string $id)
    {
        //
        $task = Task::findOrFail($id);

        $task->update($request->all());

        return new TaskResource($task);
    }

    //Eliminar una tasca concreta
    public function destroy(string $id)
    {
        //
        $task = Task::findOrFail($id);
        $task->delete();

        return response()->json(['message' => 'Tasca eliminada correctament'], 200);    
    }
}
