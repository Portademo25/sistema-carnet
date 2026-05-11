<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Configuracion;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index()
    {
        $totalTemplates = Configuracion::count();
        return view('admin.dashboard', compact('totalTemplates'));
    }

    public function configurarCarnet()
    {
        return view('admin.configurar-carnet');
    }

    /**
     * Guarda un NUEVO diseño especificando si es Institucional o Vacacional
     */
    public function guardarConfiguracion(Request $request)
    {
        $request->validate([
            'nombre'  => 'required|string|max:255',
            'tipo'    => 'required|in:institucional,vacacional', // Validación de tipo
            'frontal' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'reverso' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = [
            'nombre' => $request->nombre,
            'tipo'   => $request->tipo, // Guardamos el tipo
            'activo' => false,
        ];

        if ($request->hasFile('frontal')) {
            $data['frontal'] = $request->file('frontal')->store('carnet', 'public');
        }

        if ($request->hasFile('reverso')) {
            $data['reverso'] = $request->file('reverso')->store('carnet', 'public');
        }

        Configuracion::create($data);

        return redirect()->route('admin.templates.index')
            ->with('status', 'Nuevo diseño agregado a la galería exitosamente.');
    }

    public function indexTemplates()
    {
        $templates = Configuracion::orderBy('created_at', 'desc')->get();
        return view('admin.templates.index', compact('templates'));
    }

    /**
     * Activa un diseño y desactiva el resto PERO SOLO DEL MISMO TIPO
     */
    public function activarTemplate($id)
    {
        try {
            DB::beginTransaction();

            $template = Configuracion::findOrFail($id);

            // Desactivar solo los que pertenecen al mismo tipo (institucional o vacacional)
            Configuracion::where('tipo', $template->tipo)
                        ->update(['activo' => false]);

            // Activar el seleccionado
            $template->activo = true;
            $template->save();

            DB::commit();
            return back()->with('status', "El diseño '{$template->nombre}' ({$template->tipo}) ha sido activado.");

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al cambiar el diseño activo.');
        }
    }

    public function destroyTemplate($id)
    {
        $template = Configuracion::findOrFail($id);

        if ($template->activo) {
            return back()->with('error', 'No puedes eliminar el diseño que está activo.');
        }

        if ($template->frontal) Storage::disk('public')->delete($template->frontal);
        if ($template->reverso) Storage::disk('public')->delete($template->reverso);

        $template->delete();

        return back()->with('status', 'Diseño eliminado correctamente.');
    }
}
