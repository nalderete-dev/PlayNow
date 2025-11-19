<?php
require_once __DIR__ . '/conexion.php';


if (isset($_GET['accion']) && $_GET['accion'] === 'datos') {

    $mes = (int)($_GET['mes'] ?? date('n'));
    $anio = (int)($_GET['anio'] ?? date('Y'));

    if ($mes < 1 || $mes > 12) {
        $mes = date('n');
    }

    $inicio = new DateTime(sprintf('%04d-%02d-01', $anio, $mes));
    $fin = clone $inicio;
    $fin->modify('last day of this month');

   
    $sql = "
        SELECT fecha, COUNT(DISTINCT cancha_id) AS ocupadas
        FROM reservas
        WHERE fecha BETWEEN ? AND ?
        GROUP BY fecha
    ";
    $stmt = $conexion->prepare($sql);
    $f_ini = $inicio->format('Y-m-d');
    $f_fin = $fin->format('Y-m-d');
    $stmt->bind_param("ss", $f_ini, $f_fin);
    $stmt->execute();
    $res = $stmt->get_result();

    $ocupacion = [];
    while ($fila = $res->fetch_assoc()) {
        $ocupacion[$fila['fecha']] = (int)$fila['ocupadas'];
    }
    $stmt->close();


    $stmtTotal = $conexion->prepare("SELECT COUNT(*) AS total FROM canchas");
    $stmtTotal->execute();
    $total = $stmtTotal->get_result()->fetch_assoc();
    $totalCanchas = (int)$total['total'];
    $stmtTotal->close();
    $dias = [];
    $cursor = clone $inicio;
    $hoy = new DateTime('today');

    while ($cursor <= $fin) {
        $fecha = $cursor->format('Y-m-d');
        $estado = 'verde';

        if ($cursor < $hoy) {
            $estado = 'gris';
        } elseif ((int)$cursor->format('w') === 0) {
            $estado = 'rojo';
        } else {
            $ocupadas = $ocupacion[$fecha] ?? 0;
            if ($ocupadas >= $totalCanchas) {
                $estado = 'amarillo';
            }
        }

        $dias[] = [
            'fecha' => $fecha,
            'dia' => (int)$cursor->format('j'),
            'estado' => $estado
        ];

        $cursor->modify('+1 day');
    }

    header('Content-Type: application/json');
    echo json_encode([
        'mes'  => (int)$inicio->format('n'),
        'anio' => (int)$inicio->format('Y'),
        'dias' => $dias,
        'primerDiaSemana' => (int)$inicio->format('N')
    ]);
    exit;
}



if (isset($_GET['accion']) && $_GET['accion'] === 'resumen') {

    $fecha = $_GET['fecha'] ?? '';
    $fechaObj = DateTime::createFromFormat('Y-m-d', $fecha);

    if (!$fechaObj) {
        echo json_encode(['error' => 'Fecha inválida']);
        exit;
    }


    $sql = "
        SELECT r.hora, c.nombre AS cancha, r.nombre AS cliente
        FROM reservas r
        INNER JOIN canchas c ON c.id = r.cancha_id
        WHERE r.fecha = ?
        ORDER BY r.hora
    ";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $fecha);
    $stmt->execute();
    $res = $stmt->get_result();

    $reservas = [];
    while ($fila = $res->fetch_assoc()) {
        $reservas[] = $fila;
    }
    $stmt->close();

    $listaCanchas = [];
    $all = $conexion->query("SELECT nombre FROM canchas ORDER BY id");
    while ($row = $all->fetch_assoc()) {
        $listaCanchas[] = $row['nombre'];
    }

    $ocupadasHoy = array_column($reservas, 'cancha');
    $libres = array_values(array_diff($listaCanchas, $ocupadasHoy));

    header('Content-Type: application/json');
    echo json_encode([
        'fecha'    => $fecha,
        'reservas' => $reservas,
        'libres'   => $libres
    ]);
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calendario interactivo | PlayNow</title>
    <link rel="stylesheet" href="css/estilos.css">
    
</head>


<div id="popup-resumen" class="modal-overlay popup-oculto">
    <div class="modal">
        <h2 id="popup-titulo"></h2>

        <h3>Canchas libres</h3>
        <div id="popup-libres"></div>

        <h3>Reservas del día</h3>
        <div id="popup-reservas"></div>

        <button id="popup-cerrar">Cerrar</button>
    </div>
</div>

<body>
    <main class="contenedor calendario">
        <section class="panel">
            <header class="cal-header">
                <button id="mes-anterior" class="btn btn-secondary">◀</button>
                <div>
                    <h1 id="titulo-calendario"></h1>
                    <p>Seleccioná un día para usarlo en el formulario de reservas.</p>
                </div>
                <button id="mes-siguiente" class="btn btn-secondary">▶</button>
            </header>

            <div class="leyenda">
                <span class="badge verde">Disponible</span>
                <span class="badge amarillo">Completo</span>
                <span class="badge rojo">Domingo</span>
                <span class="badge gris">Pasado</span>
            </div>

            <div id="calendario"
                 class="grid-calendario"
                 data-return="<?= isset($_GET['from']) ? htmlspecialchars($_GET['from']) : ''; ?>">
            </div>
        </section>
    </main>
    <script>
document.addEventListener("DOMContentLoaded", () => {

    const calContainer = document.getElementById("calendario");
    const titulo = document.getElementById("titulo-calendario");

    const popup = document.getElementById("popup-resumen");
    const popupTitulo = document.getElementById("popup-titulo");
    const popupReservas = document.getElementById("popup-reservas");
    const popupLibres = document.getElementById("popup-libres");
    const popupCerrar = document.getElementById("popup-cerrar");

    let mesActual, anioActual;

    const nombresMes = [
        "", "ENERO", "FEBRERO", "MARZO", "ABRIL", "MAYO", "JUNIO",
        "JULIO", "AGOSTO", "SEPTIEMBRE", "OCTUBRE", "NOVIEMBRE", "DICIEMBRE"
    ];

    function cargarMes(mes, anio) {
        fetch(`calendario.php?accion=datos&mes=${mes}&anio=${anio}`)
            .then(r => r.json())
            .then(data => {
                mesActual = data.mes;
                anioActual = data.anio;

                titulo.textContent = `${nombresMes[data.mes]} ${data.anio}`;

                calContainer.innerHTML = "";
                calContainer.style.gridTemplateColumns = `repeat(7, 1fr)`;

                for (let i = 1; i < data.primerDiaSemana; i++) {
                    const div = document.createElement("div");
                    div.className = "dia vacio";
                    calContainer.appendChild(div);
                }

                data.dias.forEach(d => {
                    const div = document.createElement("div");
                    div.className = `dia ${d.estado}`;
                    div.textContent = d.dia;

                    if (d.estado !== "gris") {
                        div.addEventListener("click", () => abrirPopup(d.fecha));
                    }

                    calContainer.appendChild(div);
                });
            });
    }

    function abrirPopup(fecha) {

        fetch(`calendario.php?accion=resumen&fecha=${fecha}`)
            .then(r => r.json())
            .then(data => {

                popupTitulo.textContent = `Reservas del ${data.fecha}`;
                popupReservas.innerHTML = "";
                popupLibres.innerHTML = "";

                if (data.reservas.length === 0) {
                    popupReservas.innerHTML = `<li>No hay reservas hechas.</li>`;
                } else {
                    data.reservas.forEach(r => {
                        popupReservas.innerHTML += `
                            <li><strong>${r.cancha}</strong> — ${r.hora} (${r.cliente})</li>
                        `;
                    });
                }

                if (data.libres.length === 0) {
                    popupLibres.innerHTML = "<li>No queda ninguna libre.</li>";
                } else {
                    data.libres.forEach(c => {
                        popupLibres.innerHTML += `<li>${c}</li>`;
                    });
                }

                popup.classList.remove("popup-oculto");
            });
    }

    popupCerrar.addEventListener("click", () => {
        popup.classList.add("popup-oculto");
    });

    document.getElementById("mes-anterior").addEventListener("click", () => {
        let nuevoMes = mesActual - 1;
        let nuevoAnio = anioActual;
        if (nuevoMes === 0) {
            nuevoMes = 12;
            nuevoAnio--;
        }
        cargarMes(nuevoMes, nuevoAnio);
    });

    document.getElementById("mes-siguiente").addEventListener("click", () => {
        let nuevoMes = mesActual + 1;
        let nuevoAnio = anioActual;
        if (nuevoMes === 13) {
            nuevoMes = 1;
            nuevoAnio++;
        }
        cargarMes(nuevoMes, nuevoAnio);
    });

    const hoy = new Date();
    cargarMes(hoy.getMonth() + 1, hoy.getFullYear());
});
</script>

</body>
</html>
