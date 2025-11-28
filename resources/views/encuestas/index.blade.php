<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Encuestas</title>
</head>
<body>

<h1>Plataforma de Encuestas</h1>

<h2>Crear encuesta</h2>

<form action="{{ route('encuestas.store') }}" method="POST">
    @csrf
    <input type="text" name="titulo" placeholder="Título">
    <button type="submit">Crear</button>
</form>

<h2>Encuestas creadas</h2>

<ul>
@foreach($encuestas as $e)
    <li>
        {{ $e['titulo'] }} —
        <a href="{{ route('encuestas.ver', $e['id']) }}">Administrar</a> |
        <a href="{{ route('encuestas.responder', $e['id']) }}">Responder</a> |
        <a href="{{ route('encuestas.resultados', $e['id']) }}">Resultados</a>
    </li>
@endforeach
</ul>

</body>
</html>
