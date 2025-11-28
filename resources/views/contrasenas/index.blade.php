<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Generador de Contraseñas</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        form { margin-bottom: 20px; }
        label { display: block; margin-top: 10px; }
        input[type="number"] { width: 80px; }
        button { margin-top: 10px; }
        .resultado { margin-top: 20px; padding: 10px; background: #f0f0f0; width: 400px; word-break: break-all; }
    </style>
</head>
<body>

<h1>Generador de Contraseñas Seguras</h1>

@if ($errors->any())
    <div>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('contrasenas.generate') }}" method="POST">
    @csrf

    <label>
        Longitud:
        <input type="number" name="length" min="4" max="64" value="{{ old('length', 12) }}">
    </label>

    <label>
        <input type="checkbox" name="lowercase" {{ old('lowercase', true) ? 'checked' : '' }}>
        Incluir minúsculas
    </label>

    <label>
        <input type="checkbox" name="uppercase" {{ old('uppercase', true) ? 'checked' : '' }}>
        Incluir mayúsculas
    </label>

    <label>
        <input type="checkbox" name="numbers" {{ old('numbers', true) ? 'checked' : '' }}>
        Incluir números
    </label>

    <label>
        <input type="checkbox" name="symbols" {{ old('symbols') ? 'checked' : '' }}>
        Incluir símbolos
    </label>

    <button type="submit">Generar contraseña</button>
</form>

@if (isset($password))
    <div class="resultado">
        <strong>Contraseña generada:</strong>
        <p>{{ $password }}</p>
    </div>
@endif

</body>
</html>
