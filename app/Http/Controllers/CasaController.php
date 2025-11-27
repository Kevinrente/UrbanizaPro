<?php

namespace App\Http\Controllers;

use App\Models\Casa;
use App\Models\Noticia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // Importar Storage

class CasaController extends Controller
{
    /**
     * Muestra la lista de modelos de casas para el Administrador.
     */
    public function index()
    {
        // 1. Obtener y paginar los modelos de casas
        $casas = Casa::orderBy('modelo')->paginate(10);
        
        // 2. Cargar la vista de listado
        return view('admin.casas.index', compact('casas'));
    }

    /**
     * Muestra el formulario para crear un nuevo modelo de casa.
     */
    public function create()
    {
        return view('admin.casas.create');
    }

    /**
     * Almacena un nuevo modelo de casa (Incluye la lógica de subida de múltiples fotos).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'modelo' => 'required|string|max:100',
            'direccion' => 'nullable|string|max:255',
            'cuartos' => 'required|integer|min:1',
            'banos' => 'required|numeric|min:1',
            'area_construccion_m2' => 'required|numeric|min:1',
            'precio_total' => 'required|numeric|min:0',
            'estado' => 'required|string',
            'fotos' => 'nullable|array', // El campo espera un array de archivos
            'fotos.*' => 'image|max:2048', // Regla para cada archivo del array
        ]);

        $rutasFotos = [];

        // Lógica de Subida de Múltiples Imágenes
        if ($request->hasFile('fotos')) {
            foreach ($request->file('fotos') as $foto) {
                // Guarda en storage/app/public/casas/
                $ruta = $foto->store('casas', 'public');
                $rutasFotos[] = $ruta;
            }
        }

        // Crear el registro en la base de datos
        Casa::create(array_merge($validated, [
            // Guardar el array de rutas como una cadena JSON
            'rutas_fotos' => json_encode($rutasFotos),
        ]));

        return redirect()->route('admin.casas.index')->with('success', 'Modelo de casa registrado exitosamente.');
    }

    /**
     * Muestra el formulario para editar un modelo de casa.
     */
    public function edit(Casa $casa)
    {
        // El campo rutas_fotos se puede decodificar si se usa el Cast en el modelo Casa
        return view('admin.casas.edit', compact('casa'));
    }

    /**
     * Actualiza un modelo de casa (Incluye la lógica de gestión de fotos).
     */
    public function update(Request $request, Casa $casa)
    {
        $validated = $request->validate([
            'modelo' => 'required|string|max:100',
            'direccion' => 'nullable|string|max:255',
            'cuartos' => 'required|integer|min:1',
            'banos' => 'required|numeric|min:1',
            'area_construccion_m2' => 'required|numeric|min:1',
            'precio_total' => 'required|numeric|min:0',
            'estado' => 'required|string',
            'fotos' => 'nullable|array',
            'fotos.*' => 'image|max:2048',
            // Este campo oculto permitirá al usuario enviar qué fotos existentes quiere conservar
            'fotos_existentes' => 'nullable|array', 
        ]);
        
        $data = $validated;
        $rutasConservadas = $request->input('fotos_existentes', []); // Rutas que el usuario desea mantener
        $rutasNuevas = [];

        // Lógica de Subida de Nuevas Imágenes
        if ($request->hasFile('fotos')) {
            foreach ($request->file('fotos') as $foto) {
                $rutaNuevas[] = $foto->store('casas', 'public');
            }
        }

        // Obtener las rutas actuales (asumiendo que en el Modelo Casa hay un cast a 'array' para rutas_fotos)
        $rutasActuales = $casa->rutas_fotos ?: [];
        
        // Determinar qué fotos deben ser eliminadas del disco (las que están actuales pero no están en las conservadas)
        $rutasAEliminar = array_diff($rutasActuales, $rutasConservadas);

        foreach ($rutasAEliminar as $ruta) {
            Storage::disk('public')->delete($ruta);
        }

        // Combinar rutas conservadas y nuevas
        $rutasFinales = array_merge($rutasConservadas, $rutasNuevas);
        
        $data['rutas_fotos'] = json_encode($rutasFinales);
        
        // Actualizar el registro
        $casa->update($data);

        return redirect()->route('admin.casas.index')->with('success', 'Modelo de casa actualizado exitosamente.');
    }

    /**
     * Elimina un modelo de casa de la base de datos.
     */
    public function destroy(Casa $casa)
    {
        // Eliminar todas las fotos asociadas al modelo
        $rutas = json_decode($casa->rutas_fotos, true) ?? [];
        foreach ($rutas as $ruta) {
            Storage::disk('public')->delete($ruta);
        }

        $casa->delete();

        return redirect()->route('admin.casas.index')->with('success', 'Modelo de casa eliminado.');
    }

    public function publish(Casa $casa)
    {
        // 1. Obtener la primera foto (asumiendo que rutas_fotos es un array JSON)
        $rutas = json_decode($casa->rutas_fotos, true) ?? [];
        $photoPath = count($rutas) > 0 ? $rutas[0] : null;

        // 2. Generar Contenido
        $title = "¡NUEVO MODELO DE CASA! " . $casa->modelo;
        
        $content = "Se ha lanzado el nuevo modelo de casa '" . $casa->modelo . "' en " . config('app.name', 'UrbanizaPro') . ".\n\n";
        $content .= "Características:\n";
        $content .= "- Cuartos: " . $casa->cuartos . "\n";
        $content .= "- Baños: " . number_format($casa->banos, 1) . "\n";
        $content .= "- Área de Construcción: " . number_format($casa->area_construccion_m2, 2) . " m²\n";
        $content .= "- Precio Total desde: $" . number_format($casa->precio_total, 2) . "\n\n";
        $content .= "Disponible para entrega inmediata o en construcción. ¡Pregunta por planes de financiamiento!";

        // 3. Crear Noticia
        Noticia::create([
            'titulo' => $title,
            'contenido' => $content,
            'foto_principal' => $photoPath,
            'fecha_publicacion' => now(),
            
            // CORRECCIÓN CLAVE:
            'activo' => true, 
            
            'tipo_propiedad' => 'Casa',
            'propiedad_id' => $casa->id,
        ]);

        return redirect()->route('admin.casas.index')->with('success', 'Modelo de casa publicado exitosamente en la sección de Noticias.');
    }
}