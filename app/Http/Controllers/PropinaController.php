<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PropinaController extends Controller
{
    public function index()
    {
        return view('propinas.index');
    }

    public function calcular(Request $request)
    {
        $request->validate([
            'monto' => 'required|numeric|min:0',
            'porcentaje' => 'required|numeric|min:0',
        ]);

        $monto = $request->input('monto');
        $porcentaje = $request->input('porcentaje');

        $propina = $monto * ($porcentaje / 100);
        $total = $monto + $propina;

        return view('propinas.index', [
            'monto' => $monto,
            'porcentaje' => $porcentaje,
            'propina' => $propina,
            'total' => $total
        ]);
    }
}
