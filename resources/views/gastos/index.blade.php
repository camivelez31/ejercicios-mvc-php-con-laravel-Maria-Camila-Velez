<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestor de Gastos</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        h1, h2, h3 { margin-bottom: 10px; }
        form { margin-bottom: 20px; }
        label { display: block; margin-top: 8px; }
        input[type="number"] { width: 120px; }
        input[type="date"] { width: 160px; }
        select { width: 180px; }
        table { border-collapse: collapse; width: 100%; margin-top: 10px; }
        th, td { border: 1px solid #ccc; padding: 6px 8px; text-align: left; }
        .total { font-weight: bold; }
        .resumen { max-width: 400px; }
        .acciones form { display: inline; }
    </style>
</head>
<body>

<h1>Gestor de Gastos</h1>

@if ($errors->any())
    <div>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@php
    $months = [
        1 => 'Enero',
        2 => 'Febrero',
        3 => 'Marzo',
        4 => 'Abril',
        5 => 'Mayo',
        6 => 'Junio',
        7 => 'Julio',
        8 => 'Agosto',
        9 => 'Septiembre',
        10 => 'Octubre',
        11 => 'Noviembre',
        12 => 'Diciembre',
    ];
@endphp

<h2>Filtrar por mes</h2>

<form action="{{ route('gastos.index') }}" method="GET">
    <label>
        Mes:
        <select name="month">
            @foreach ($months as $num => $nombre)
                <option value="{{ $num }}" {{ $num == $selectedMonth ? 'selected' : '' }}>
                    {{ $nombre }}
                </option>
            @endforeach
        </select>
    </label>

    <label>
        Año:
        <select name="year">
            @for ($y = $selectedYear - 2; $y <= $selectedYear + 1; $y++)
                <option value="{{ $y }}" {{ $y == $selectedYear ? 'selected' : '' }}>
                    {{ $y }}
                </option>
            @endfor
        </select>
    </label>

    <button type="submit">Aplicar filtro</button>
</form>

<h2>Registrar nuevo gasto</h2>

<form action="{{ route('gastos.store') }}" method="POST">
    @csrf

    <label>
        Descripción:
        <input type="text" name="descripcion" value="{{ old('descripcion') }}">
    </label>

    <label>
        Monto:
        <input type="number" step="0.01" name="monto" value="{{ old('monto') }}">
    </label>

    <label>
        Categoría:
        <select name="categoria">
            <option value="Alimentación" {{ old('categoria') == 'Alimentación' ? 'selected' : '' }}>Alimentación</option>
            <option value="Transporte" {{ old('categoria') == 'Transporte' ? 'selected' : '' }}>Transporte</option>
            <option value="Vivienda" {{ old('categoria') == 'Vivienda' ? 'selected' : '' }}>Vivienda</option>
            <option value="Ocio" {{ old('categoria') == 'Ocio' ? 'selected' : '' }}>Ocio</option>
            <option value="Otros" {{ old('categoria') == 'Otros' ? 'selected' : '' }}>Otros</option>
        </select>
    </label>

    <label>
        Fecha:
        <input type="date" name="fecha" value="{{ old('fecha', now()->format('Y-m-d')) }}">
    </label>

    <button type="submit">Guardar gasto</button>
</form>

<h2>Resumen del mes</h2>

<div class="resumen">
    <p class="total">Total del mes: ${{ number_format($totalMes, 2) }}</p>

    @if (!empty($resumenCategorias))
        <h3>Por categoría</h3>
        <table>
            <thead>
                <tr>
                    <th>Categoría</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($resumenCategorias as $categoria => $total)
                    <tr>
                        <td>{{ $categoria }}</td>
                        <td>${{ number_format($total, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No hay gastos en este mes.</p>
    @endif
</div>

<h2>Gastos del mes</h2>

@if (count($gastosMes) > 0)
    <table>
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Descripción</th>
                <th>Categoría</th>
                <th>Monto</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($gastosMes as $gasto)
                <tr>
                    <td>{{ $gasto['fecha'] }}</td>
                    <td>{{ $gasto['descripcion'] }}</td>
                    <td>{{ $gasto['categoria'] }}</td>
                    <td>${{ number_format($gasto['monto'], 2) }}</td>
                    <td class="acciones">
                        <form action="{{ route('gastos.destroy', $gasto['id']) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@else
    <p>No hay gastos registrados para este mes.</p>
@endif

</body>
</html>
