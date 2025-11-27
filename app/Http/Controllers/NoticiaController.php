<?php

namespace App\Http\Controllers;

use App\Models\Noticia;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule; // Necesario para la validación 'unique' en update

class NoticiaController extends Controller
{
    // --- MÉTODOS PÚBLICOS ---

    /**
     * Muestra el listado de noticias activas para el público.
     */
    public function indexPublic()
    {
        $noticias = Noticia::where('activo', true)
                           ->orderBy('fecha_publicacion', 'desc')
                           ->paginate(9);
                           
        return view('noticias', compact('noticias'));
    }
    
    /**
     * Muestra una noticia individual para el público.
     */
    public function showPublic(Noticia $noticia)
    {
        return view('noticias-detalle', compact('noticia'));
    }

    // --- MÉTODOS DE ADMINISTRACIÓN (CRUD) ---

    public function indexAdmin()
    {
        // Obtener todas las noticias (activas e inactivas) para el CRUD
        $noticias = Noticia::orderBy('fecha_publicacion', 'desc')->paginate(10);
        return view('admin.noticias.index', compact('noticias'));
    }

    public function create()
    {
        return view('admin.noticias.create');
    }

    public function store(Request $request)
    {
        // 1. Validar y obtener solo los datos válidos y seguros
        $validatedData = $request->validate([
            'titulo' => 'required|string|max:150',
            'contenido' => 'required|string',
            'fecha_publicacion' => 'required|date',
            'activo' => 'boolean',
        ]);
        
        // 2. Usar solo los datos validados para la creación (más limpio y seguro)
        Noticia::create($validatedData);

        return redirect()->route('admin.noticias.index')->with('success', 'Noticia publicada exitosamente.');
    }
    
    /**
     * Muestra los detalles de una noticia específica.
     */
    public function show(Noticia $noticia)
    {
        // Reutilizamos la vista show.blade.php que creaste.
        return view('admin.noticias.show', compact('noticia'));
    }

    /**
     * Muestra el formulario para editar una noticia.
     */
    public function edit(Noticia $noticia)
    {
        return view('admin.noticias.edit', compact('noticia'));
    }

    /**
     * Actualiza la noticia en la base de datos.
     */
    public function update(Request $request, Noticia $noticia)
    {
        $request->validate([
            'titulo' => ['required', 'string', 'max:150', Rule::unique('noticias')->ignore($noticia->id)],
            'contenido' => 'required|string',
            'fecha_publicacion' => 'required|date',
            'activo' => 'boolean',
        ]);

        $noticia->update($request->all());

        return redirect()->route('admin.noticias.index')->with('success', 'Noticia actualizada exitosamente.');
    }

    /**
     * Elimina la noticia de la base de datos.
     */
    public function destroy(Noticia $noticia)
    {
        $noticia->delete();
        
        return redirect()->route('admin.noticias.index')->with('success', 'Noticia eliminada correctamente.');
    }
    
}