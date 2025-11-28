<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Tareas</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .completada { text-decoration: line-through; color: gray; }
        ul { list-style: none; padding: 0; }
        li { margin: 5px 0; }
        form { display: inline; }
        button { font-size: 0.9em; }
    </style>
</head>
<body>
    <h1>Lista de Tareas</h1>

    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('tareas.store') }}" method="POST">
        @csrf
        <input type="text" name="title" placeholder="Nueva tarea">
        <button type="submit">Agregar</button>
    </form>

    <h2>Tareas</h2>

    <ul>
        @forelse ($tasks as $task)
            <li>
                <span class="{{ $task['completed'] ? 'completada' : '' }}">
                    {{ $task['title'] }}
                </span>

                @if (! $task['completed'])
                    <form action="{{ route('tareas.complete', $task['id']) }}" method="POST">
                        @csrf
                        <button type="submit">Completar</button>
                    </form>
                @endif

                <form action="{{ route('tareas.destroy', $task['id']) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Eliminar</button>
                </form>
            </li>
        @empty
            <li>No hay tareas aún.</li>
        @endforelse
    </ul>
</body>
</html>
