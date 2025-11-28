<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Plataforma de Recetas</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        textarea { width: 100%; height: 80px; }
        input[type="text"] { width: 300px; }
        select { width: 200px; }
        table { width: 100%; margin-top: 20px; border-collapse: collapse; }
        th, td { padding: 8px; border: 1px solid #ccc; }
        .acciones form { display: inline; }
    </style>
</head>
<body>

<h1>Plataforma de Recetas</h1>

<h2>Buscar recetas</h2>

<form action="{{ route('recetas.buscar') }}" method="GET">
    <input type="text" name="texto" placeholder="Buscar..." value="{{ $texto ?? '' }}">

    <select name="tipo">
        <option value="">Todos los tipos</option>
        @foreach ($tipos as $t)
            <option value="{{ $t }}" {{ ($tipoSeleccionado ?? '') == $t ? 'selected' : '' }}>
                {{ $t }}
            </option>
        @endforeach
    </select>

    <button type="submit">Buscar</button>
</form>

<h2>Nueva receta</h2>

@if ($errors->any())
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form action="{{ route('recetas.store') }}" method="POST">
    @csrf

    <label>Nombre:</label>
    <input type="text" name="nombre">

    <label>Ingredientes:</label>
    <textarea name="ingredientes"></textarea>

    <label>Preparación:</label>
    <textarea name="preparacion"></textarea>

    <label>Tipo de comida:</label>
    <input type="text" name="tipo" placeholder="Ej: Postre, Desayuno, Vegano...">

    <button type="submit">Guardar receta</button>
</form>

<h2>Resultados / Recetas guardadas</h2>

@if (count($recetas) > 0)
    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Tipo</th>
                <th>Ingredientes</th>
                <th>Preparación</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($recetas as $r)
                <tr>
                    <td>{{ $r['nombre'] }}</td>
                    <td>{{ $r['tipo'] }}</td>
                    <td>{{ $r['ingredientes'] }}</td>
                    <td>{{ $r['preparacion'] }}</td>
                    <td class="acciones">
                        <form action="{{ route('recetas.destroy', $r['id']) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button>Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@else
    <p>No hay recetas registradas.</p>
@endif

</body>
</html>
