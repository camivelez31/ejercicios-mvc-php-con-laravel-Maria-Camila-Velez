<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;

class EventoController extends Controller
{
    public function index(Request $request)
    {
        $eventos = session('eventos', []);

        $dia = $request->query('dia', Carbon::now()->format('Y-m-d'));

        $eventosDia = [];

        foreach ($eventos as $evento) {
            if ($evento['dia'] === $dia) {
                $eventosDia[] = $evento;
            }
        }

        return view('eventos.index', [
            'eventos' => $eventosDia,
            'diaSeleccionado' => $dia
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'dia' => 'required|date',
            'hora' => 'required',
            'recordatorio' => 'nullable|string'
        ]);

        $eventos = session('eventos', []);

        $id = uniqid();

        $eventos[$id] = [
            'id' => $id,
            'titulo' => $request->input('titulo'),
            'descripcion' => $request->input('descripcion'),
            'dia' => $request->input('dia'),
            'hora' => $request->input('hora'),
            'recordatorio' => $request->input('recordatorio')
        ];

        session(['eventos' => $eventos]);

        return redirect()->route('eventos.index', ['dia' => $request->input('dia')]);
    }

    public function edit($id)
    {
        $eventos = session('eventos', []);

        if (!isset($eventos[$id])) {
            return redirect()->route('eventos.index');
        }

        return view('eventos.editar', [
            'evento' => $eventos[$id]
        ]);
    }

    public function update(Request $request, $id)
    {
        $eventos = session('eventos', []);

        if (!isset($eventos[$id])) {
            return redirect()->route('eventos.index');
        }

        $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'dia' => 'required|date',
            'hora' => 'required',
            'recordatorio' => 'nullable|string'
        ]);

        $eventos[$id] = [
            'id' => $id,
            'titulo' => $request->input('titulo'),
            'descripcion' => $request->input('descripcion'),
            'dia' => $request->input('dia'),
            'hora' => $request->input('hora'),
            'recordatorio' => $request->input('recordatorio')
        ];

        session(['eventos' => $eventos]);

        return redirect()->route('eventos.index', ['dia' => $request->input('dia')]);
    }

    public function destroy($id)
    {
        $eventos = session('eventos', []);

        if (isset($eventos[$id])) {
            $dia = $eventos[$id]['dia'];
            unset($eventos[$id]);
            session(['eventos' => $eventos]);
            return redirect()->route('eventos.index', ['dia' => $dia]);
        }

        return redirect()->route('eventos.index');
    }
}
