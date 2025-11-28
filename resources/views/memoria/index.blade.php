<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Juego de Memoria</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; text-align: center; }
        .panel { margin-bottom: 20px; }
        .grid { display: grid; gap: 10px; justify-content: center; margin: 0 auto; }
        .card {
            width: 70px;
            height: 70px;
            background: #2c3e50;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 32px;
            color: transparent;
            transition: background 0.2s, transform 0.2s, color 0.2s;
        }
        .card.revealed, .card.matched {
            background: #ecf0f1;
            color: #2c3e50;
            transform: scale(1.05);
        }
        .card.matched {
            background: #27ae60;
            color: #fff;
        }
        .stats { margin-top: 10px; }
        select, button { padding: 5px 10px; margin: 0 5px; }
    </style>
</head>
<body>

<h1>Juego de Memoria</h1>

<div class="panel">
    <form action="{{ route('memoria.index') }}" method="GET" style="display:inline-block;">
        <label for="nivel">Nivel:</label>
        <select name="nivel" id="nivel" onchange="this.form.submit()">
            <option value="facil" {{ $nivel === 'facil' ? 'selected' : '' }}>Fácil</option>
            <option value="medio" {{ $nivel === 'medio' ? 'selected' : '' }}>Medio</option>
            <option value="dificil" {{ $nivel === 'dificil' ? 'selected' : '' }}>Difícil</option>
        </select>
    </form>
    <button type="button" id="btn-reiniciar">Reiniciar</button>
</div>

<div class="stats">
    <span>Intentos: <span id="intentos">0</span></span> |
    <span>Parejas encontradas: <span id="parejas">0</span></span> |
    <span>Puntaje: <span id="puntaje">0</span></span>
</div>

<div id="grid" class="grid"></div>

<script>
    let nivelInicial = '{{ $nivel }}';

    const grid = document.getElementById('grid');
    const intentosEl = document.getElementById('intentos');
    const parejasEl = document.getElementById('parejas');
    const puntajeEl = document.getElementById('puntaje');
    const btnReiniciar = document.getElementById('btn-reiniciar');

    let primeraCarta = null;
    let bloqueado = false;
    let intentos = 0;
    let parejas = 0;
    let totalParejas = 0;

    function obtenerConfigNivel(nivel) {
        if (nivel === 'medio') {
            return { columnas: 4, filas: 4, parejas: 8 };
        }
        if (nivel === 'dificil') {
            return { columnas: 6, filas: 4, parejas: 12 };
        }
        return { columnas: 4, filas: 3, parejas: 6 };
    }

    function mezclar(arr) {
        for (let i = arr.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [arr[i], arr[j]] = [arr[j], arr[i]];
        }
        return arr;
    }

    function generarCartas(nivel) {
        const config = obtenerConfigNivel(nivel);
        const baseIconos = ['🍎','🍌','🍇','🍓','🍍','🥑','🍒','🍉','🥝','🍋','🍑','🥥','🍅','🌶️','🥕','🍔','🍕','🍟','🍩','🍪','🍰','🍣','🍤','🍿'];
        const iconos = baseIconos.slice(0, config.parejas);
        let cartas = [];
        iconos.forEach(icono => {
            cartas.push(icono);
            cartas.push(icono);
        });
        cartas = mezclar(cartas);
        totalParejas = config.parejas;
        grid.style.gridTemplateColumns = `repeat(${config.columnas}, 1fr)`;
        grid.innerHTML = '';
        cartas.forEach((icono, index) => {
            const div = document.createElement('div');
            div.className = 'card';
            div.dataset.icono = icono;
            div.dataset.index = index;
            div.textContent = icono;
            div.addEventListener('click', () => manejarClickCarta(div));
            grid.appendChild(div);
        });
        intentos = 0;
        parejas = 0;
        actualizarStats();
    }

    function manejarClickCarta(carta) {
        if (bloqueado) return;
        if (carta.classList.contains('revealed') || carta.classList.contains('matched')) return;

        carta.classList.add('revealed');

        if (!primeraCarta) {
            primeraCarta = carta;
            return;
        }

        bloqueado = true;
        intentos++;

        if (primeraCarta.dataset.icono === carta.dataset.icono) {
            primeraCarta.classList.add('matched');
            carta.classList.add('matched');
            parejas++;
            primeraCarta = null;
            bloqueado = false;
            actualizarStats();
            verificarFin();
        } else {
            setTimeout(() => {
                primeraCarta.classList.remove('revealed');
                carta.classList.remove('revealed');
                primeraCarta = null;
                bloqueado = false;
                actualizarStats();
            }, 800);
        }
    }

    function actualizarStats() {
        intentosEl.textContent = intentos;
        parejasEl.textContent = parejas;
        let base = totalParejas * 20;
        let penalizacion = Math.max(0, intentos - totalParejas) * 2;
        let puntaje = Math.max(0, base - penalizacion);
        puntajeEl.textContent = puntaje;
    }

    function verificarFin() {
        if (parejas === totalParejas) {
            setTimeout(() => {
                alert('¡Has encontrado todas las parejas! Puntaje: ' + puntajeEl.textContent);
            }, 300);
        }
    }

    btnReiniciar.addEventListener('click', () => {
        generarCartas(nivelInicial);
    });

    generarCartas(nivelInicial);
</script>

</body>
</html>
