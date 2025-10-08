<?php

namespace App\Http\Controllers\Api;

use App\Models\Municipio;
use App\Models\Departamento;
use Illuminate\Http\Request;
use App\Models\TipoDocumento;
use App\Http\Controllers\Controller;
use Illuminate\Validation\ValidationException;

class ComplementosController extends Controller
{

    public function departamentos()
    {
        $departamentos = Departamento::all();
        return response()->json($departamentos);
    }

    public function municipios($departamentoId)
    {
        $municipios = Municipio::where('departamento_id', $departamentoId)->get();
        return response()->json($municipios);
    }

    public function generos()
    {
        $generos = \App\Models\Genero::all();
        return response()->json($generos);
    }

    public function tiposDocumento()
    {
        $tiposDocumento = TipoDocumento::all();
        return response()->json($tiposDocumento);
    }
}