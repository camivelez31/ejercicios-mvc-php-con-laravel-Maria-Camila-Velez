<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Responder encuesta</title>
</head>
<body>

<h1>{{ $encuesta['titulo'] }}</h1>

<form action="{{ route('encuestas.responder.guardar', $encuesta['id']) }}" method="POST">
    @csrf

    @foreach($encuesta['preguntas'] as $index => $p)
        <h3>{{ $p['pregunta'] }}</h3>

        @foreach($p['opciones'] as $op)
            <label>
                <input type="radio" name="pregunta-{{ $index }}" value="{{ $op }}">
                {{ $op }}
            </label><br>
        @endforeach
    @endforeach

    <button type="submit">Enviar</button>
</form>

</body>
</html>
