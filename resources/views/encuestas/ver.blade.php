<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ $encuesta['titulo'] }}</title>
</head>
<body>

<h1>{{ $encuesta['titulo'] }}</h1>

<h2>Agregar pregunta</h2>

<form action="{{ route('encuestas.preguntas.agregar', $encuesta['id']) }}" method="POST">
    @csrf
    <input type="text" name="pregunta" placeholder="Pregunta">
    <input type="text" name="opciones" placeholder="Opciones separadas por coma">
    <button type="submit">Agregar</button>
</form>

<h2>Preguntas</h2>

<ul>
@foreach($encuesta['preguntas'] as $p)
    <li>
        {{ $p['pregunta'] }}
        <br> Opciones: {{ implode(', ', $p['opciones']) }}
    </li>
@endforeach
</ul>

</body>
</html>
