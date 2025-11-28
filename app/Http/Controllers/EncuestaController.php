<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EncuestaController extends Controller
{
    public function index()
    {
        $encuestas = session('encuestas', []);
        return view('encuestas.index', compact('encuestas'));
    }

    public function store(Request $request)
    {
        $request->validate(['titulo' => 'required|string|max:255']);

        $encuestas = session('encuestas', []);
        $id = uniqid();

        $encuestas[$id] = [
            'id' => $id,
            'titulo' => $request->input('titulo'),
            'preguntas' => [],
            'respuestas' => []
        ];

        session(['encuestas' => $encuestas]);

        return redirect()->route('encuestas.ver', $id);
    }

    public function ver($id)
    {
        $encuestas = session('encuestas', []);
        if (!isset($encuestas[$id])) return redirect()->route('encuestas.index');

        return view('encuestas.ver', [
            'encuesta' => $encuestas[$id]
        ]);
    }

    public function agregarPregunta(Request $request, $id)
    {
        $request->validate([
            'pregunta' => 'required|string|max:255',
            'opciones' => 'required|string'
        ]);

        $encuestas = session('encuestas', []);
        if (!isset($encuestas[$id])) return redirect()->route('encuestas.index');

        $opciones = array_map('trim', explode(',', $request->input('opciones')));

        $encuestas[$id]['preguntas'][] = [
            'pregunta' => $request->input('pregunta'),
            'opciones' => $opciones
        ];

        session(['encuestas' => $encuestas]);

        return redirect()->route('encuestas.ver', $id);
    }

    public function responder($id)
    {
        $encuestas = session('encuestas', []);
        if (!isset($encuestas[$id])) return redirect()->route('encuestas.index');

        return view('encuestas.responder', [
            'encuesta' => $encuestas[$id]
        ]);
    }

    public function guardarRespuesta(Request $request, $id)
    {
        $encuestas = session('encuestas', []);
        if (!isset($encuestas[$id])) return redirect()->route('encuestas.index');

        foreach ($encuestas[$id]['preguntas'] as $index => $pregunta) {
            $respuesta = $request->input('pregunta-'.$index);
            if ($respuesta) {
                $encuestas[$id]['respuestas'][] = [
                    'pregunta' => $pregunta['pregunta'],
                    'respuesta' => $respuesta
                ];
            }
        }

        session(['encuestas' => $encuestas]);

        return redirect()->route('encuestas.resultados', $id);
    }

    public function resultados($id)
    {
        $encestas = session('encuestas', []);
        if (!isset($encestas[$id])) return redirect()->route('encuestas.index');

        $encuesta = $encestas[$id];
        $resumen = [];

        foreach ($encuesta['preguntas'] as $p) {
            $resumen[$p['pregunta']] = [];

            foreach ($p['opciones'] as $op) {
                $resumen[$p['pregunta']][$op] = 0;
            }
        }

        foreach ($encuesta['respuestas'] as $resp) {
            $p = $resp['pregunta'];
            $r = $resp['respuesta'];
            if (isset($resumen[$p][$r])) {
                $resumen[$p][$r]++;
            }
        }

        return view('encuestas.resultados', compact('encuesta', 'resumen'));
    }
}
