<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cronómetro Online</title>
    <style>
        body { font-family: Arial; padding: 20px; text-align: center; }
        #tiempo { font-size: 50px; margin: 20px 0; }
        button { padding: 10px 20px; margin: 5px; font-size: 16px; }
        table { width: 300px; margin: 20px auto; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 8px; }
    </style>
</head>
<body>

<h1>Cronómetro Online</h1>

<div id="tiempo">00:00:00.000</div>

<button id="btn-iniciar">Iniciar</button>
<button id="btn-pausar">Pausar</button>
<button id="btn-reiniciar">Reiniciar</button>
<button id="btn-vuelta">Vuelta</button>

<h2>Vueltas</h2>
<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Tiempo</th>
        </tr>
    </thead>
    <tbody id="lista-vueltas"></tbody>
</table>

<script>
    let inicio = null;
    let intervalo = null;
    let pausado = 0;
    let vueltas = 0;

    const tiempoEl = document.getElementById('tiempo');
    const listaVueltas = document.getElementById('lista-vueltas');

    function actualizarCronometro() {
        const ahora = Date.now();
        const tiempo = ahora - inicio + pausado;

        const ms = tiempo % 1000;
        const s = Math.floor((tiempo / 1000) % 60);
        const m = Math.floor((tiempo / 1000 / 60) % 60);
        const h = Math.floor(tiempo / 1000 / 60 / 60);

        tiempoEl.textContent =
            String(h).padStart(2, '0') + ":" +
            String(m).padStart(2, '0') + ":" +
            String(s).padStart(2, '0') + "." +
            String(ms).padStart(3, '0');
    }

    document.getElementById('btn-iniciar').onclick = () => {
        if (!intervalo) {
            inicio = Date.now();
            intervalo = setInterval(actualizarCronometro, 10);
        }
    };

    document.getElementById('btn-pausar').onclick = () => {
        if (intervalo) {
            clearInterval(intervalo);
            intervalo = null;
            pausado += Date.now() - inicio;
        }
    };

    document.getElementById('btn-reiniciar').onclick = () => {
        clearInterval(intervalo);
        intervalo = null;
        inicio = null;
        pausado = 0;
        vueltas = 0;
        tiempoEl.textContent = "00:00:00.000";
        listaVueltas.innerHTML = "";
    };

    document.getElementById('btn-vuelta').onclick = () => {
        if (!intervalo) return;

        vueltas++;

        const fila = document.createElement('tr');
        const colNum = document.createElement('td');
        const colTiempo = document.createElement('td');

        colNum.textContent = vueltas;
        colTiempo.textContent = tiempoEl.textContent;

        fila.appendChild(colNum);
        fila.appendChild(colTiempo);
        listaVueltas.appendChild(fila);
    };
</script>

</body>
</html>
