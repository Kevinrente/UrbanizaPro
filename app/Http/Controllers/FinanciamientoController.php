<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FinanciamientoController extends Controller
{
    // Muestra el CRUD Admin
    public function index()
    {
        $planes = \App\Models\Financiamiento::orderBy('plazo_maximo_meses', 'desc')->paginate(10);
        // Asegúrate de que la vista exista: resources/views/admin/financiamiento/index.blade.php
        return view('admin.financiamiento.index', compact('planes'));
    }

    // Muestra el formulario de creación
    public function create()
    {
        return view('admin.financiamiento.create');
    }

    public function edit(\App\Models\Financiamiento $financiamiento)
    {
        // 1. El Model Binding (Plan $financiamiento) ya carga el registro
        
        // 2. Asegúrate de que esta vista exista: resources/views/admin/financiamiento/edit.blade.php
        return view('admin.financiamiento.edit', compact('financiamiento'));
    }

    // Procesa el formulario POST
    public function store(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'nombre_plan' => 'required|string|max:100',
            'tasa_interes' => 'required|numeric|min:0',
            'plazo_maximo_meses' => 'required|integer|min:12',
            'monto_minimo' => 'required|numeric|min:0',
            'descripcion' => 'nullable|string',
            'activo' => 'boolean',
        ]);

        \App\Models\Financiamiento::create($request->all());

        return redirect()->route('admin.financiamiento.index')->with('success', 'Plan de financiamiento creado exitosamente.');
    }

    public function indexPublic()
    {
        // Obtener solo planes activos
        $planes = \App\Models\Financiamiento::where('activo', true)
                                          ->orderBy('plazo_maximo_meses', 'desc')
                                          ->get();
                           
        // Carga la vista financiamiento.blade.php
        return view('financiamiento', compact('planes')); 
    }

    public function update(\Illuminate\Http\Request $request, \App\Models\Financiamiento $financiamiento)
    {
        // 1. Validar los datos (asegurando unicidad excepto para el registro actual)
        $request->validate([
            'nombre_plan' => ['required', 'string', 'max:100', \Illuminate\Validation\Rule::unique('financiamientos', 'nombre_plan')->ignore($financiamiento->id)],
            'tasa_interes' => 'required|numeric|min:0',
            'plazo_maximo_meses' => 'required|integer|min:12',
            'monto_minimo' => 'required|numeric|min:0',
            'descripcion' => 'nullable|string',
            'activo' => 'boolean',
        ]);

        // 2. Actualizar el registro
        $financiamiento->update($request->all());

        // 3. Redirigir al listado con un mensaje de éxito
        return redirect()->route('admin.financiamiento.index')->with('success', 'Plan de financiamiento actualizado exitosamente.');
    }

    /**
     * Elimina el recurso del almacenamiento (MÉTODO DELETE).
     */
    public function destroy(\App\Models\Financiamiento $financiamiento)
    {
        // Implementación del destroy (si deseas completarlo)
        $financiamiento->delete();
        return redirect()->route('admin.financiamiento.index')->with('success', 'Plan de financiamiento eliminado.');
    }
    
    // ... Implementar show, edit, update, destroy (similar al CRUD de Noticias)
}
