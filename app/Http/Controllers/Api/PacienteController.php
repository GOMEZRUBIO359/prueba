<?php

namespace App\Http\Controllers\Api;


use App\Http\Controllers\Controller;
use App\Models\Paciente;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PacienteController extends Controller
{


    /**
     *  lista todos los pacientes
     * @author Andres Gomez 
     */
    public function index()
    {
        $pacientes = Paciente::with(['tipoDocumento', 'genero', 'departamento', 'municipio'])->get();
        return response()->json($pacientes);
    }


    /**
     *  permite crear un nuevo paciente
     * @author Andres Gomez 
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'tipo_documento_id' => 'required|exists:tipo_documentos,id',
                'numero_documento' => 'required|string|max:13|unique:pacientes,numero_documento',
                'nombre1' => 'required|string|max:100',
                'nombre2' => 'nullable|string|max:100',
                'apellido1' => 'required|string|max:100',
                'apellido2' => 'nullable|string|max:100',
                'genero_id' => 'required|exists:generos,id',
                'departamento_id' => 'required|exists:departamentos,id',
                'municipio_id' => 'required|exists:municipios,id',
                'correo' => 'nullable|email|max:255|unique:pacientes,correo',
            ], [
                'tipo_documento_id.required' => 'El tipo de documento es obligatorio',
                'numero_documento.required' => 'El número de documento es obligatorio',
                'numero_documento.unique' => 'Este número de documento ya está registrado',
                'nombre1.required' => 'El primer nombre es obligatorio',
                'apellido1.required' => 'El primer apellido es obligatorio',
                'genero_id.required' => 'El género es obligatorio',
                'departamento_id.required' => 'El departamento es obligatorio',
                'municipio_id.required' => 'El municipio es obligatorio',
                'correo.email' => 'El correo electrónico no es válido',
            ]);

            $paciente = Paciente::create($validated);

            return response()->json([
                'message' => 'Paciente creado correctamente',
                'data' => $paciente
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'message' => 'Error de validación',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al crear paciente',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    /**
     * permite ver un paciente por su ID
     * @author Andres Gomez
     */
    public function show($id)
    {
        try {
            $paciente = Paciente::with(['tipoDocumento', 'genero', 'departamento', 'municipio'])->findOrFail($id);
            return response()->json($paciente);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['message' => 'Paciente no encontrado'], 404);
        }
    }
    /**
     * permite actualizar un paciente por su ID
     * @author Andres Gomez
     */
    public function update(Request $request, $id)
    {
        try {
            $paciente = Paciente::findOrFail($id);

            $validated = $request->validate([
                'tipo_documento_id' => 'required|exists:tipo_documentos,id',
                'numero_documento' => 'required|string|max:13|unique:pacientes,numero_documento,' . $paciente->id,
                'nombre1' => 'required|string|max:100',
                'nombre2' => 'nullable|string|max:100',
                'apellido1' => 'required|string|max:100',
                'apellido2' => 'nullable|string|max:100',
                'genero_id' => 'required|exists:generos,id',
                'departamento_id' => 'required|exists:departamentos,id',
                'municipio_id' => 'required|exists:municipios,id',
                'correo' => 'nullable|email|max:255|unique:pacientes,correo,' . $paciente->id,
            ]);

            $paciente->update($validated);

            return response()->json([
                'message' => 'Paciente actualizado correctamente',
                'data' => $paciente
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'message' => 'Error de validación',
                'errors' => $e->errors()
            ], 422);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['message' => 'Paciente no encontrado'], 404);
        }
    }

    /**
     * permite eliminar un paciente por su ID
     * @author Andres Gomez
     */
    public function destroy($id)
    {
        try {
            $paciente = Paciente::findOrFail($id);
            $paciente->delete();
            return response()->json(['message' => 'Paciente eliminado'], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['message' => 'Paciente no encontrado'], 404);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error al eliminar el paciente'], 500);
        }
    }
}
