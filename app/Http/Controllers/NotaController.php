<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotaController extends Controller
{
    public function index()
    {
        $notas = session('notas', []);

        $categorias = [];
        foreach ($notas as $nota) {
            if (!in_array($nota['categoria'], $categorias)) {
                $categorias[] = $nota['categoria'];
            }
        }

        return view('notas.index', [
            'notas' => $notas,
            'categorias' => $categorias
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'contenido' => 'required|string',
            'categoria' => 'required|string|max:100',
        ]);

        $notas = session('notas', []);

        $id = uniqid();

        $notas[$id] = [
            'id' => $id,
            'titulo' => $request->input('titulo'),
            'contenido' => $request->input('contenido'),
            'categoria' => $request->input('categoria'),
        ];

        session(['notas' => $notas]);

        return redirect()->route('notas.index');
    }

    public function buscar(Request $request)
    {
        $texto = $request->query('texto');
        $categoria = $request->query('categoria');

        $notas = session('notas', []);

        $resultados = [];

        foreach ($notas as $nota) {
            $coincideTexto = !$texto ||
                stripos($nota['titulo'], $texto) !== false ||
                stripos($nota['contenido'], $texto) !== false;

            $coincideCategoria = !$categoria || $nota['categoria'] === $categoria;

            if ($coincideTexto && $coincideCategoria) {
                $resultados[] = $nota;
            }
        }

        return view('notas.index', [
            'notas' => $resultados,
            'categorias' => array_values(array_unique(array_column($notas, 'categoria'))),
            'texto' => $texto,
            'categoriaSeleccionada' => $categoria
        ]);
    }

    public function destroy($id)
    {
        $notas = session('notas', []);

        if (isset($notas[$id])) {
            unset($notas[$id]);
            session(['notas' => $notas]);
        }

        return redirect()->route('notas.index');
    }
}
