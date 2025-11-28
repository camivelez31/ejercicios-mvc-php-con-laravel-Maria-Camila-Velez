<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestor de Notas</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        form { margin-bottom: 20px; }
        textarea { width: 100%; height: 80px; }
        input[type="text"] { width: 300px; }
        select { width: 200px; }
        table { width: 100%; margin-top: 20px; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 8px; }
        .acciones form { display: inline; }
    </style>
</head>
<body>

<h1>Gestor de Notas</h1>

<h2>Buscar notas</h2>

<form action="{{ route('notas.buscar') }}" method="GET">
    <input type="text" name="texto" placeholder="Buscar..." value="{{ $texto ?? '' }}">

    <select name="categoria">
        <option value="">Todas</option>
        @foreach ($categorias as $cat)
            <option value="{{ $cat }}" {{ ($categoriaSeleccionada ?? '') == $cat ? 'selected' : '' }}>
                {{ $cat }}
            </option>
        @endforeach
    </select>

    <button type="submit">Buscar</button>
</form>

<h2>Nueva nota</h2>

@if ($errors->any())
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form action="{{ route('notas.store') }}" method="POST">
    @csrf

    <label>
        Título:
        <input type="text" name="titulo">
    </label>

    <label>
        Contenido:
        <textarea name="contenido"></textarea>
    </label>

    <label>
        Categoría:
        <input type="text" name="categoria" placeholder="Ej: Trabajo, Personal...">
    </label>

    <button type="submit">Guardar nota</button>
</form>

<h2>Notas guardadas</h2>

@if (count($notas) > 0)
    <table>
        <thead>
            <tr>
                <th>Título</th>
                <th>Categoría</th>
                <th>Contenido</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($notas as $nota)
                <tr>
                    <td>{{ $nota['titulo'] }}</td>
                    <td>{{ $nota['categoria'] }}</td>
                    <td>{{ $nota['contenido'] }}</td>
                    <td class="acciones">
                        <form action="{{ route('notas.destroy', $nota['id']) }}" method="POST">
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
    <p>No hay notas registradas.</p>
@endif

</body>
</html>
