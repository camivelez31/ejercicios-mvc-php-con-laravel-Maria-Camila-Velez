<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Evento</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        input, textarea { display: block; margin-bottom: 10px; }
    </style>
</head>
<body>

<h1>Editar Evento</h1>

<form action="{{ route('eventos.update', $evento['id']) }}" method="POST">
    @csrf

    <label>Título:</label>
    <input type="text" name="titulo" value="{{ $evento['titulo'] }}">

    <label>Descripción:</label>
    <textarea name="descripcion">{{ $evento['descripcion'] }}</textarea>

    <label>Día:</label>
    <input type="date" name="dia" value="{{ $evento['dia'] }}">

    <label>Hora:</label>
    <input type="time" name="hora" value="{{ $evento['hora'] }}">

    <label>Recordatorio:</label>
    <input type="text" name="recordatorio" value="{{ $evento['recordatorio'] }}">

    <button type="submit">Actualizar</button>
</form>

<a href="{{ route('eventos.index', ['dia' => $evento['dia']]) }}">Volver</a>

</body>
</html>
