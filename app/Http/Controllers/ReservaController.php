<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;

class ReservaController extends Controller
{
    public function index(Request $request)
    {
        $reservas = session('reservas', []);

        $dia = $request->query('dia', Carbon::now()->format('Y-m-d'));

        $horarios = [
            '09:00',
            '10:00',
            '11:00',
            '14:00',
            '15:00',
            '16:00',
        ];

        $horariosOcupados = [];

        foreach ($reservas as $reserva) {
            if ($reserva['dia'] === $dia) {
                $horariosOcupados[] = $reserva['hora'];
            }
        }

        return view('reservas.index', [
            'reservas' => $reservas,
            'diaSeleccionado' => $dia,
            'horarios' => $horarios,
            'horariosOcupados' => $horariosOcupados,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'dia' => 'required|date',
            'hora' => 'required|string',
        ]);

        $reservas = session('reservas', []);

        $id = uniqid();

        $reservas[$id] = [
            'id' => $id,
            'nombre' => $request->input('nombre'),
            'dia' => $request->input('dia'),
            'hora' => $request->input('hora'),
        ];

        session(['reservas' => $reservas]);

        return redirect()->route('reservas.index', ['dia' => $request->input('dia')]);
    }

    public function destroy($id)
    {
        $reservas = session('reservas', []);

        if (isset($reservas[$id])) {
            $dia = $reservas[$id]['dia'];
            unset($reservas[$id]);
            session(['reservas' => $reservas]);

            return redirect()->route('reservas.index', ['dia' => $dia]);
        }

        return redirect()->route('reservas.index');
    }
}
