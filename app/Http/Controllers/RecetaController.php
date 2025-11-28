<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RecetaController extends Controller
{
    public function index()
    {
        $recetas = session('recetas', []);

        $tipos = [];
        foreach ($recetas as $r) {
            if (!in_array($r['tipo'], $tipos)) {
                $tipos[] = $r['tipo'];
            }
        }

        return view('recetas.index', [
            'recetas' => $recetas,
            'tipos' => $tipos
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'ingredientes' => 'required|string',
            'preparacion' => 'required|string',
            'tipo' => 'required|string|max:100',
        ]);

        $recetas = session('recetas', []);

        $id = uniqid();

        $recetas[$id] = [
            'id' => $id,
            'nombre' => $request->input('nombre'),
            'ingredientes' => $request->input('ingredientes'),
            'preparacion' => $request->input('preparacion'),
            'tipo' => $request->input('tipo'),
        ];

        session(['recetas' => $recetas]);

        return redirect()->route('recetas.index');
    }

    public function buscar(Request $request)
    {
        $texto = $request->query('texto');
        $tipo = $request->query('tipo');

        $recetas = session('recetas', []);

        $resultados = [];

        foreach ($recetas as $r) {
            $coincideTexto =
                !$texto ||
                stripos($r['nombre'], $texto) !== false ||
                stripos($r['ingredientes'], $texto) !== false;

            $coincideTipo =
                !$tipo || $r['tipo'] === $tipo;

            if ($coincideTexto && $coincideTipo) {
                $resultados[] = $r;
            }
        }

        return view('recetas.index', [
            'recetas' => $resultados,
            'tipos' => array_values(array_unique(array_column($recetas, 'tipo'))),
            'texto' => $texto,
            'tipoSeleccionado' => $tipo
        ]);
    }

    public function destroy($id)
    {
        $recetas = session('recetas', []);

        if (isset($recetas[$id])) {
            unset($recetas[$id]);
            session(['recetas' => $recetas]);
        }

        return redirect()->route('recetas.index');
    }
}
