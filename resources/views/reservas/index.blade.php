<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Reservas</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        h1, h2 { margin-bottom: 15px; }
        form { margin-bottom: 20px; }
        label { display: block; margin-top: 10px; }
        select, input { padding: 5px; }
        table { border-collapse: collapse; width: 100%; margin-top: 15px; }
        th, td { border: 1px solid #ccc; padding: 8px; }
        .ocupado { color: red; }
        .libre { color: green; }
    </style>
</head>
<body>

<h1>Sistema de Reservas</h1>

<h2>Seleccionar día</h2>

<form action="{{ route('reservas.index') }}" method="GET">
    <input type="date" name="dia" value="{{ $diaSeleccionado }}">
    <button type="submit">Ver disponibilidad</button>
</form>

<h2>Disponibilidad para {{ $diaSeleccionado }}</h2>

<table>
    <thead>
        <tr>
            <th>Hora</th>
            <th>Estado</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($horarios as $hora)
            <tr>
                <td>{{ $hora }}</td>
                <td>
                    @if (in_array($hora, $horariosOcupados))
                        <span class="ocupado">Ocupado</span>
                    @else
                        <span class="libre">Disponible</span>
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

<h2>Reservar hora</h2>

<form action="{{ route('reservas.store') }}" method="POST">
    @csrf

    <label>
        Nombre:
        <input type="text" name="nombre">
    </label>

    <label>
        Día:
        <input type="date" name="dia" value="{{ $diaSeleccionado }}">
    </label>

    <label>
        Hora:
        <select name="hora">
            @foreach ($horarios as $hora)
                @if (!in_array($hora, $horariosOcupados))
                    <option value="{{ $hora }}">{{ $hora }}</option>
                @endif
            @endforeach
        </select>
    </label>

    <button type="submit">Reservar</button>
</form>

<h2>Reservas realizadas</h2>

@if (count($reservas) > 0)
    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Día</th>
                <th>Hora</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($reservas as $reserva)
                <tr>
                    <td>{{ $reserva['nombre'] }}</td>
                    <td>{{ $reserva['dia'] }}</td>
                    <td>{{ $reserva['hora'] }}</td>
                    <td>
                        <form action="{{ route('reservas.destroy', $reserva['id']) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Cancelar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@else
    <p>No hay reservas aún.</p>
@endif

</body>
</html>
