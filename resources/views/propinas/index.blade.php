<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Calculadora de Propinas</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        input, select, button { padding: 5px; margin: 5px; }
        .resultado { margin-top: 20px; background: #f0f0f0; padding: 10px; width: 300px; }
    </style>
</head>
<body>

<h1>Calculadora de Propinas</h1>

<form action="{{ route('propinas.calcular') }}" method="POST">
    @csrf

    <label>Monto total:</label>
    <input type="number" name="monto" step="0.01" required>

    <label>Porcentaje:</label>
    <select name="porcentaje">
        <option value="5">5%</option>
        <option value="10">10%</option>
        <option value="15">15%</option>
        <option value="20">20%</option>
        <option value="25">25%</option>
    </select>

    <button type="submit">Calcular</button>
</form>

@if (isset($propina))
    <div class="resultado">
        <p>Monto: ${{ number_format($monto, 2) }}</p>
        <p>Propina ({{ $porcentaje }}%): ${{ number_format($propina, 2) }}</p>
        <p><strong>Total a pagar: ${{ number_format($total, 2) }}</strong></p>
    </div>
@endif

</body>
</html>
