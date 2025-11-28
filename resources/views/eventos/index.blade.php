<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Calendario de Eventos</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        input, select, textarea { margin: 5px 0; display: block; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { padding: 8px; border: 1px solid #ccc; }
        .acciones form { display: inline; }
    </style>
</head>
<body>

<h1>Calendario de Eventos</h1>

<h2>Seleccionar día</h2>

<form action="{{ route('eventos.index') }}" method="GET">
    <input type="date" name="dia" value="{{ $diaSeleccionado }}">
    <button type="submit">Ver eventos</button>
</form>

<h2>Agregar evento</h2>

<form action="{{ route('eventos.store') }}" method="POST">
    @csrf

    <label>Título:</label>
    <input type="text" name="titulo">

    <label>Descripción:</label>
    <textarea name="descripcion"></textarea>

    <label>Día:</label>
    <input type="date" name="dia" value="{{ $diaSeleccionado }}">

    <label>Hora:</label>
    <input type="time" name="hora">

    <label>Recordatorio:</label>
    <input type="text" name="recordatorio" placeholder="Ej: 10 minutos antes">

    <button type="submit">Guardar</button>
</form>

<h2>Eventos del día</h2>

@if (count($eventos) > 0)
    <table>
        <thead>
            <tr>
                <th>Título</th>
                <th>Descripción</th>
                <th>Hora</th>
                <th>Recordatorio</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($eventos as $e)
                <tr>
                    <td>{{ $e['titulo'] }}</td>
                    <td>{{ $e['descripcion'] }}</td>
                    <td>{{ $e['hora'] }}</td>
                    <td>{{ $e['recordatorio'] }}</td>
                    <td class="acciones">
                        <a href="{{ route('eventos.edit', $e['id']) }}">Editar</a>

                        <form action="{{ route('eventos.destroy', $e['id']) }}" method="POST">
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
    <p>No hay eventos en este día.</p>
@endif

</body>
</html>
