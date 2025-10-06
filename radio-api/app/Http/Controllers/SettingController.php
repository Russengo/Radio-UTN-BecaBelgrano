<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    // Ruta Pública: Obtener un ajuste específico (ej: 'NOW_PLAYING_INFO')
    public function show($key)
    {
        $setting = Setting::where('key', $key)->first();

        if (!$setting) {
            return response()->json(['value' => 'Información no disponible'], 404);
        }

        return response()->json($setting);
    }

    // Ruta Protegida: Crear o actualizar un ajuste
    public function update(Request $request)
    {
        $validated = $request->validate([
            'key' => 'required|string|max:255',
            'value' => 'required|string',
        ]);
        
        // Busca por 'key' y actualiza o crea si no existe
        $setting = Setting::updateOrCreate(
            ['key' => $validated['key']],
            ['value' => $validated['value']]
        );

        return response()->json($setting);
    }
}