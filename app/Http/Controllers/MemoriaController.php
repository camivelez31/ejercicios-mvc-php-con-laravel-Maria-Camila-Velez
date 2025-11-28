<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MemoriaController extends Controller
{
    public function index(Request $request)
    {
        $nivel = $request->query('nivel', 'facil');

        if (!in_array($nivel, ['facil', 'medio', 'dificil'])) {
            $nivel = 'facil';
        }

        return view('memoria.index', [
            'nivel' => $nivel
        ]);
    }
}
