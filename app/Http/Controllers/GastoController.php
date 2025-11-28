<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;

class GastoController extends Controller
{
    public function index(Request $request)
    {
        $gastos = session('gastos', []);

        $now = Carbon::now();
        $month = (int) $request->query('month', $now->month);
        $year = (int) $request->query('year', $now->year);

        $gastosMes = [];
        $totalMes = 0;
        $resumenCategorias = [];

        foreach ($gastos as $gasto) {
            $fecha = Carbon::parse($gasto['fecha']);

            if ($fecha->month === $month && $fecha->year === $year) {
                $gastosMes[] = $gasto;
                $totalMes += $gasto['monto'];

                $cat = $gasto['categoria'];
                if (!isset($resumenCategorias[$cat])) {
                    $resumenCategorias[$cat] = 0;
                }
                $resumenCategorias[$cat] += $gasto['monto'];
            }
        }

        return view('gastos.index', [
            'gastosMes' => $gastosMes,
            'totalMes' => $totalMes,
            'resumenCategorias' => $resumenCategorias,
            'selectedMonth' => $month,
            'selectedYear' => $year,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'descripcion' => 'required|string|max:255',
            'monto' => 'required|numeric|min:0',
            'categoria' => 'required|string|max:100',
            'fecha' => 'required|date',
        ]);

        $gastos = session('gastos', []);

        $id = uniqid();

        $gastos[$id] = [
            'id' => $id,
            'descripcion' => $request->input('descripcion'),
            'monto' => (float) $request->input('monto'),
            'categoria' => $request->input('categoria'),
            'fecha' => $request->input('fecha'),
        ];

        session(['gastos' => $gastos]);

        $fecha = Carbon::parse($request->input('fecha'));

        return redirect()->route('gastos.index', [
            'month' => $fecha->month,
            'year' => $fecha->year,
        ]);
    }

    public function destroy($id)
    {
        $gastos = session('gastos', []);

        $month = null;
        $year = null;

        if (isset($gastos[$id])) {
            $fecha = Carbon::parse($gastos[$id]['fecha']);
            $month = $fecha->month;
            $year = $fecha->year;
            unset($gastos[$id]);
            session(['gastos' => $gastos]);
        }

        return redirect()->route('gastos.index', [
            'month' => $month,
            'year' => $year,
        ]);
    }
}
