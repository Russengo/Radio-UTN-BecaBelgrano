<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    // Ruta Pública: Obtener todos los programas
    public function index()
    {
        return Program::orderBy('title')->get();
    }

    // Ruta Pública: Obtener un programa específico
    public function show(Program $program)
    {
        return $program;
    }

    // Ruta Protegida: Crear un programa
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255|unique:programs',
            'description' => 'required|string',
            'host' => 'required|string|max:255',
            'image_url' => 'nullable|url',
        ]);

        $program = Program::create($validated);
        return response()->json($program, 201);
    }

    // Ruta Protegida: Actualizar un programa
    public function update(Request $request, Program $program)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255|unique:programs,title,' . $program->id,
            'description' => 'required|string',
            'host' => 'required|string|max:255',
            'image_url' => 'nullable|url',
        ]);

        $program->update($validated);
        return response()->json($program);
    }

    // Ruta Protegida: Eliminar un programa
    public function destroy(Program $program)
    {
        $program->delete();
        return response()->json(null, 204); // 204: Sin contenido
    }
}