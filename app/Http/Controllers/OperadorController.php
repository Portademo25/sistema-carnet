<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Persona;
use Illuminate\Support\Facades\Storage;
use App\Models\Configuracion;
use Barryvdh\DomPDF\Facade\Pdf;

class OperadorController extends Controller
{
public function index()
{
    $totalPersonas = Persona::count();
    $totalEmpleados = Persona::where('tipo_registro', 'empleado')->orWhereNull('tipo_registro')->count();
    $totalNinos = Persona::where('tipo_registro', 'nino')->count();

    // Agregamos esto para que el "foreach" de la vista tenga datos
    $personas = Persona::latest()->take(5)->get();

    return view('operador.dashboard', compact('totalPersonas', 'totalEmpleados', 'totalNinos', 'personas'));
}

    public function cargarPersonal()
    {
        return view('operador.cargar-personal');
    }

  public function guardarPersonal(Request $request)
{
    // 1. Validaciones base
    $rules = [
        'tipo_registro' => 'required|in:empleado,nino',
        'nombre'        => 'required|string|max:255',
        'apellido'      => 'required|string|max:255',
        'foto'          => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ];

    // 2. Validaciones específicas por tipo
    if ($request->tipo_registro === 'empleado') {
        $rules['cedula'] = 'required|string|max:255|unique:personas,cedula';
        $rules['cargo']  = 'required|string|max:255';
    } else {
        // Para niños, edad y datos de representante son obligatorios
        $rules['edad']                 = 'required|numeric';
        $rules['representante_nombre'] = 'required|string|max:255';
        $rules['telefono_emergencia']  = 'required|string';
    }

    $request->validate($rules);

    // 3. Selección de datos permitidos
    $data = $request->only([
        'tipo_registro', 'nombre', 'apellido', 'cedula', 'cargo',
        'departamento', 'edad', 'representante_nombre',
        'telefono_emergencia', 'alergias', 'grupo_sanguineo'
    ]);

    // 4. --- SOLUCIÓN AL ERROR SQLSTATE[23502] ---
    // Si es un niño, asignamos valores por defecto a los campos NOT NULL de la BD
    if ($request->tipo_registro === 'nino') {
        $data['cargo'] = 'PLAN VACACIONAL'; //
        $data['departamento'] = 'BIENESTAR SOCIAL'; //

        // Si la cédula también es obligatoria en BD, asignamos un valor temporal
        if (empty($data['cedula'])) {
            $data['cedula'] = 'PV-' . time(); //
        }
    }

    // 5. Procesar Fotografía
    if ($request->hasFile('foto')) {
        $data['foto'] = $request->file('foto')->store('fotos', 'public');
    }

    // 6. Guardar en BD con manejo de errores
    try {
        Persona::create($data); //
    } catch (\Exception $e) {
        return back()->with('error', 'Error al guardar en base de datos: ' . $e->getMessage());
    }

    // 7. Redirección dinámica
    $ruta = ($request->tipo_registro === 'empleado') ? 'operador.listado-personal' : 'operador.listado-vacacional';
    return redirect()->route($ruta)->with('status', 'Registro guardado exitosamente.');
}

   public function listadoPersonal()
{
    // Usamos 'personas' para que coincida con tu vista antigua
    $personas = Persona::where('tipo_registro', 'empleado')
                       ->orWhereNull('tipo_registro')
                       ->latest()
                       ->get();

    return view('operador.listado-personal', compact('personas'));
}

// Ver solo niños del plan vacacional
public function listadoVacacional()
{
    $participantes = Persona::where('tipo_registro', 'nino')->latest()->get();
    return view('operador.listado-vacacional', compact('participantes'));
}

    public function editarPersonal($id)
    {
        $persona = Persona::findOrFail($id);
        return view('operador.editar-personal', compact('persona'));
    }

  public function actualizarPersonal(Request $request, $id)
{
    $persona = Persona::findOrFail($id);

    $request->validate([
        'nombre'   => 'required|string|max:255',
        'apellido' => 'required|string|max:255',
        'cedula'   => 'required|numeric|unique:personas,cedula,' . $id,
        'cargo'    => 'required|string|max:255',
        'foto'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $persona->nombre = $request->nombre;
    $persona->apellido = $request->apellido;
    $persona->cedula = $request->cedula;
    $persona->cargo = $request->cargo;

    if ($request->hasFile('foto')) {
        // Opcional: Eliminar la foto vieja antes de guardar la nueva
        // Storage::delete('public/' . $persona->foto);
        $path = $request->file('foto')->store('fotos', 'public');
        $persona->foto = $path;
    }

    $persona->save();

    return redirect()->route('operador.listado-personal')
                     ->with('status', '¡Personal actualizado con éxito!');
}

public function verCarnet($id)
{
    $persona = Persona::findOrFail($id);

    // 1. Determinar el tipo de diseño según el registro
    // Si es 'nino' busca diseño 'vacacional', de lo contrario 'institucional'
    $tipoDiseno = ($persona->tipo_registro === 'nino') ? 'vacacional' : 'institucional';

    // 2. BUSCAMOS EL DISEÑO ACTIVO QUE COINCIDA CON EL TIPO
    $configuracion = Configuracion::where('tipo', $tipoDiseno)
                                  ->where('activo', true)
                                  ->first();

    // Si no hay ninguno activo de ese tipo, tomamos el último disponible de ese mismo tipo
    if (!$configuracion) {
        $configuracion = Configuracion::where('tipo', $tipoDiseno)
                                      ->latest()
                                      ->first();
    }

    // 3. SELECCIÓN DINÁMICA DE LA VISTA
    // Si es niño, usamos la vista que creamos para el plan vacacional
    $vista = ($persona->tipo_registro === 'nino') ? 'operador.ver-carnet-nino' : 'operador.ver-carnet';

    return view($vista, compact('persona', 'configuracion'));
}

   public function imprimirCarnet($id)
{
    // Aumentamos límites solo lo necesario
    ini_set('memory_limit', '256M');
    set_time_limit(30);

    $persona = Persona::findOrFail($id);

    $tipoConfig = ($persona->tipo_registro == 'nino') ? 'vacacional' : 'institucional';
    $configuracion = Configuracion::where('tipo', $tipoConfig)
                                  ->where('activo', true)
                                  ->first();

    if (!$configuracion) {
        return back()->with('error', "No hay una plantilla activa.");
    }

    // 3. PROCESAMIENTO OPTIMIZADO DE IMÁGENES
    // Reducimos la calidad/tamaño de la foto personal porque es lo que más pesa
    $fotoImage    = $this->getOptimizedImage($persona->foto, true, 300); // 300px es más que suficiente para 21mm

    // Los fondos suelen ser fijos, los cargamos normal pero validados
    $frontalImage = $this->getOptimizedImage($configuracion->frontal, true);
    $reversoImage = $this->getOptimizedImage($configuracion->reverso, true);
    $selloImage   = $this->getOptimizedImage('images/Firma.png', false);

    $vista = ($persona->tipo_registro == 'nino') ? 'operador.carnet-pdf-nino' : 'operador.carnet-pdf';

    $pdf = Pdf::loadView($vista, compact(
        'persona',
        'configuracion',
        'frontalImage',
        'reversoImage',
        'fotoImage',
        'selloImage'
    ));

    // Configuración específica para Zebra ZC300 (CR-80)
    $pdf->setPaper([0, 0, 153.07, 243.78], 'portrait')
        ->setOptions([
            'tempDir' => public_path('temp'),
            'logOutputFile' => storage_path('logs/dompdf.html.log'),
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => false, // Cambiado a false porque usamos Base64 (es más seguro y rápido)
            'defaultFont' => 'sans-serif'
        ]);

    return $pdf->stream('carnet-' . $persona->id . '.pdf');
}

/**
 * Función mejorada para obtener imágenes optimizadas
 */
private function getOptimizedImage($path, $enStorage = true, $maxWidth = null)
{
    if (!$path) return null;

    $fullPath = $enStorage ? public_path('storage/' . $path) : public_path($path);

    if (!file_exists($fullPath)) {
        return null;
    }

    // Obtener información de la imagen
    $type = pathinfo($fullPath, PATHINFO_EXTENSION);
    $data = file_get_contents($fullPath);

    // Si la imagen es muy grande y tenemos maxWidth, podrías usar Intervention Image aquí
    // Pero para mantenerlo simple y sin dependencias nuevas, validamos el peso:
    if (filesize($fullPath) > 500000 && $type == 'jpg') {
        // Opcional: Si el archivo es > 500kb, podrías registrar una advertencia
        Log::warning("Imagen pesada detectada para carnet: " . $fullPath);
    }

    return 'data:image/' . $type . ';base64,' . base64_encode($data);
}

    public function borrarPersonal($id)
    {
        $persona = Persona::findOrFail($id);

        // Borrar foto si existe
        if ($persona->foto) {
            Storage::disk('public')->delete($persona->foto);
        }

        $persona->delete();

        return redirect()->route('operador.listado-personal')->with('status', 'Personal borrado exitosamente.');
    }

    public function generarPdf($id)
{
    $persona = Persona::findOrFail($id);

    // Buscamos la plantilla activa según el tipo de persona
    $plantilla = Configuracion::where('activo', true)
        ->where('tipo', ($persona->tipo_registro == 'nino' ? 'vacacional' : 'institucional'))
        ->first();

    if (!$plantilla) {
        return back()->with('error', 'No hay una plantilla activa para este tipo de carnet.');
    }

    // Elegimos la vista PDF (la que tiene los cuadros de texto en distintas posiciones)
    $vista = ($persona->tipo_registro == 'nino') ? 'pdfs.vacacional' : 'pdfs.institucional';

    $pdf = PDF::loadView($vista, compact('persona', 'plantilla'));

    return $pdf->stream('carnet_' . $persona->cedula . '.pdf');
}


public function store(Request $request)
{
    // 1. Validar los datos (ajusta las reglas a lo que ya tienes)
    $datos = $request->except('_token');

    // 2. Lógica para registros de tipo "nino"
    if ($datos['tipo_registro'] == 'nino') {
        // Asignamos valores por defecto a los campos que exige la BD pero que un niño no tiene
        $datos['cargo'] = $datos['cargo'] ?? 'PLAN VACACIONAL';
        $datos['departamento'] = $datos['departamento'] ?? 'N/A';

        // Si la cédula también es obligatoria en la BD y el niño no tiene:
        $datos['cedula'] = $datos['cedula'] ?? 0;
    }

    // 3. Procesar la foto (como ya lo tienes)
    if ($request->hasFile('foto')) {
        $datos['foto'] = $request->file('foto')->store('fotos', 'public');
    }

    // 4. Guardar en la base de datos
    Persona::create($datos);

    return redirect()->route('operador.listado-personal')->with('success', 'Registro creado con éxito.');
}

public function storeNino(Request $request)
{
    // Validar datos específicos de niños
    $request->validate([
        'nombre' => 'required|string|max:255',
        'apellido' => 'required|string|max:255',
        'foto' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        'representante_nombre' => 'required|string',
        'telefono_emergencia' => 'required|string',
    ]);

    $datos = $request->all();

    // --- SOLUCIÓN AL ERROR SQLSTATE[23502] ---
    // Como la BD exige 'cargo' y 'cedula', los llenamos automáticamente
    $datos['tipo_registro'] = 'nino';
    $datos['cargo'] = 'PLAN VACACIONAL'; // Esto llenará la franja azul del carnet
    $datos['departamento'] = 'BIENESTAR SOCIAL';
    $datos['cedula'] = $datos['cedula'] ?? 0; // O un formato como 'HIJO-123'

    // Procesar la foto
    if ($request->hasFile('foto')) {
        $datos['foto'] = $request->file('foto')->store('fotos', 'public');
    }

    try {
        Persona::create($datos);
        return redirect()->route('operador.listado-vacacional')
                         ->with('success', 'Niño registrado exitosamente en el Plan Vacacional.');
    } catch (\Exception $e) {
        return back()->with('error', 'Error al guardar: ' . $e->getMessage());
    }
}

public function verCarnetNino($id)
{
    $persona = Persona::findOrFail($id);

    // Buscamos la configuración activa de tipo 'vacacional'
    $configuracion = Configuracion::where('tipo', 'vacacional')
                                  ->where('activo', true)
                                  ->first();

    // Respaldo si no hay una activa
    if (!$configuracion) {
        $configuracion = Configuracion::where('tipo', 'vacacional')->latest()->first();
    }

    return view('operador.ver-carnet-nino', compact('persona', 'configuracion'));
}

public function editarVacacional($id)
{
    $persona = Persona::findOrFail($id);

    // Verificamos que sea un niño para evitar errores
    if($persona->tipo_registro !== 'nino') {
        return redirect()->back()->with('error', 'Este registro no pertenece al Plan Vacacional.');
    }

    return view('operador.editar-vacacional', compact('persona'));
}

public function actualizarVacacional(Request $request, $id)
{
    $persona = Persona::findOrFail($id);

    $request->validate([
        'nombre' => 'required|string|max:255',
        'apellido' => 'required|string|max:255',
        'grupo_sanguineo' => 'nullable|string',
        'representante_nombre' => 'required|string|max:255',
        'telefono_emergencia' => 'required|string',
        'alergias' => 'nullable|string',
        'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    $data = $request->all();

    if ($request->hasFile('foto')) {
        // Borrar foto anterior si existe
        if ($persona->foto) {
            Storage::disk('public')->delete($persona->foto);
        }
        $data['foto'] = $request->file('foto')->store('fotos', 'public');
    }

    $persona->update($data);

    return redirect()->route('operador.ver-carnet-nino', $persona->id)
                     ->with('status', 'Datos del participante actualizados correctamente.');
}
}
