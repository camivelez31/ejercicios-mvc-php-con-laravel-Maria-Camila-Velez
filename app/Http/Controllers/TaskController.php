<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = session('tasks', []);
        return view('tareas.index', ['tasks' => $tasks]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $tasks = session('tasks', []);

        $id = uniqid();

        $tasks[$id] = [
            'id' => $id,
            'title' => $request->input('title'),
            'completed' => false,
        ];

        session(['tasks' => $tasks]);

        return redirect()->route('tareas.index');
    }

    public function complete($id)
    {
        $tasks = session('tasks', []);

        if (isset($tasks[$id])) {
            $tasks[$id]['completed'] = true;
            session(['tasks' => $tasks]);
        }

        return redirect()->route('tareas.index');
    }

    public function destroy($id)
    {
        $tasks = session('tasks', []);

        if (isset($tasks[$id])) {
            unset($tasks[$id]);
            session(['tasks' => $tasks]);
        }

        return redirect()->route('tareas.index');
    }
}
