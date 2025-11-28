<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PasswordController extends Controller
{
    public function index()
    {
        return view('contrasenas.index');
    }

    public function generate(Request $request)
    {
        $request->validate([
            'length' => 'required|integer|min:4|max:64',
        ]);

        $length = (int) $request->input('length');

        $useLower = $request->has('lowercase');
        $useUpper = $request->has('uppercase');
        $useNumbers = $request->has('numbers');
        $useSymbols = $request->has('symbols');

        $characters = '';

        if ($useLower) {
            $characters .= 'abcdefghijklmnopqrstuvwxyz';
        }

        if ($useUpper) {
            $characters .= 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        }

        if ($useNumbers) {
            $characters .= '0123456789';
        }

        if ($useSymbols) {
            $characters .= '!@#$%^&*()-_=+[]{};:,.<>?';
        }

        if ($characters === '') {
            $characters = 'abcdefghijklmnopqrstuvwxyz';
        }

        $password = '';
        $maxIndex = strlen($characters) - 1;

        for ($i = 0; $i < $length; $i++) {
            $index = random_int(0, $maxIndex);
            $password .= $characters[$index];
        }

        return view('contrasenas.index', [
            'password' => $password,
            'length' => $length,
            'useLower' => $useLower,
            'useUpper' => $useUpper,
            'useNumbers' => $useNumbers,
            'useSymbols' => $useSymbols,
        ]);
    }
}
