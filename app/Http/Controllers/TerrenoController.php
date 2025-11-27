<?php

namespace App\Http\Controllers;

use App\Models\Terreno;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // Importar la clase Storage para manejo de archivos
use App\Models\Noticia; 


class TerrenoController extends Controller
{
    /**
     * Muestra la lista de terrenos para el Administrador.
     */
    public function index()
    {
        // 1. Obtener y paginar los terrenos ordenados por Manzana y Lote
        $terrenos = Terreno::orderBy('manzana')->orderBy('lote')->paginate(10);
        
        // 2. Cargar la vista de listado
        return view('admin.terrenos.index', compact('terrenos'));
    }

    /**
     * Muestra el formulario para crear un nuevo terreno.
     */
    public function create()
    {
        return view('admin.terrenos.create');
    }

    /**
     * Almacena un nuevo terreno en la base de datos (Incluye la lógica de subida de imagen).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'manzana' => 'required|string|max:10',
            'lote' => 'required|string|max:10',
            'area_m2' => 'required|numeric|min:1',
            'precio_m2' => 'required|numeric|min:0',
            'precio_total' => 'required|numeric|min:0',
            'estado' => 'required|string',
            'foto_principal' => 'nullable|image|max:2048', // Subida de archivo (máx 2MB)
        ]);

        $rutaFoto = null;

        // Lógica de Subida de Imagen
        if ($request->hasFile('foto_principal')) {
            // Guarda en storage/app/public/terrenos/ (usa el disco 'public')
            $rutaFoto = $request->file('foto_principal')->store('terrenos', 'public');
        }

        // Crear el registro en la base de datos, combinando datos validados y la ruta de la foto
        Terreno::create(array_merge($validated, [
            'ruta_foto_principal' => $rutaFoto,
        ]));

        return redirect()->route('admin.terrenos.index')->with('success', 'Terreno registrado exitosamente.');
    }

    /**
     * Muestra un terreno específico (Normalmente solo redirige a editar en CRUDs simples).
     */
    public function show(Terreno $terreno)
    {
        return redirect()->route('admin.terrenos.edit', $terreno);
    }

    /**
     * Muestra el formulario para editar un terreno.
     */
    public function edit(Terreno $terreno)
    {
        return view('admin.terrenos.edit', compact('terreno'));
    }

    /**
     * Actualiza un terreno en la base de datos (Incluye la lógica de actualización de imagen).
     */
    public function update(Request $request, Terreno $terreno)
    {
        $validated = $request->validate([
            'manzana' => 'required|string|max:10',
            'lote' => 'required|string|max:10',
            'area_m2' => 'required|numeric|min:1',
            'precio_m2' => 'required|numeric|min:0',
            'precio_total' => 'required|numeric|min:0',
            'estado' => 'required|string',
            'foto_principal' => 'nullable|image|max:2048', // Nueva imagen
        ]);

        $data = $validated;
        
        // Lógica de Actualización de Imagen
        if ($request->hasFile('foto_principal')) {
            // 1. Eliminar la foto anterior si existe
            if ($terreno->ruta_foto_principal) {
                Storage::disk('public')->delete($terreno->ruta_foto_principal);
            }
            // 2. Subir la nueva foto
            $data['ruta_foto_principal'] = $request->file('foto_principal')->store('terrenos', 'public');
        }

        // Actualizar el registro con los datos
        $terreno->update($data);

        return redirect()->route('admin.terrenos.index')->with('success', 'Terreno actualizado exitosamente.');
    }

    /**
     * Elimina un terreno de la base de datos (Incluye la lógica de eliminación de imagen).
     */
    public function destroy(Terreno $terreno)
    {
        // 1. Eliminar la foto del disco (si existe)
        if ($terreno->ruta_foto_principal) {
            Storage::disk('public')->delete($terreno->ruta_foto_principal);
        }

        // 2. Eliminar el registro de la base de datos
        $terreno->delete();

        return redirect()->route('admin.terrenos.index')->with('success', 'Terreno eliminado.');
    }

    public function publish(Terreno $terreno)
    {
        // 1. Verificar el estado (opcional, publicar solo si está Disponible)
        if ($terreno->estado !== 'Disponible') {
            return redirect()->route('admin.terrenos.index')->with('error', 'El terreno debe estar disponible para ser publicado como noticia.');
        }

        // 2. Generar Contenido
        $title = "¡NUEVO LOTE DISPONIBLE! Mz " . $terreno->manzana . ", Lote " . $terreno->lote;
        
        $content = "Se ha puesto a la venta un excelente lote en " . config('app.name', 'UrbanizaPro') . ".\n\n";
        $content .= "Detalles:\n";
        $content .= "- Manzana/Lote: " . $terreno->manzana . "/" . $terreno->lote . "\n";
        $content .= "- Área: " . number_format($terreno->area_m2, 2) . " m²\n";
        $content .= "- Precio (m²): $" . number_format($terreno->precio_m2, 2) . "\n";
        $content .= "- Precio Total: $" . number_format($terreno->precio_total, 2) . "\n\n";
        $content .= "¡Contáctanos para más información!";

        // 3. Crear Noticia
        Noticia::create([
            'titulo' => $title,
            'contenido' => $content,
            'foto_principal' => $terreno->ruta_foto_principal, 
            'fecha_publicacion' => now(),
            
            // CORRECCIÓN CLAVE: Usar 'activo' = true, en lugar del campo incorrecto.
            'activo' => true, 
            
            'tipo_propiedad' => 'Terreno',
            'propiedad_id' => $terreno->id,
        ]);

        return redirect()->route('admin.terrenos.index')->with('success', 'Terreno publicado exitosamente en la sección de Noticias.');
    }
}