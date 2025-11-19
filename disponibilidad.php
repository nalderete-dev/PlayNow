<?php
require_once __DIR__ . '/conexion.php';

$fecha = $_GET['fecha'] ?? date('Y-m-d');
$fechaObj = DateTime::createFromFormat('Y-m-d', $fecha);

if (!$fechaObj) {
    $fecha = date('Y-m-d');
}


$stmt = $conexion->prepare(
    "SELECT r.id, r.fecha, r.hora, r.nombre, r.telefono, c.nombre AS cancha
     FROM reservas r
     INNER JOIN canchas c ON c.id = r.cancha_id
     WHERE r.fecha = ?
     ORDER BY r.hora"
);

$stmt->bind_param("s", $fecha);
$stmt->execute();
$reservas = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Disponibilidad | PlayNow</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <header class="topbar">
        <h1>Disponibilidad diaria</h1>
        <nav>
            <a href="index.php">Inicio</a>
            <a href="reservar.php">Reservar</a>
            <button class="btn btn-secondary" onclick="window.open('calendario.php', 'calendario', 'width=600,height=600');">
                Ver calendario
            </button>
        </nav>
    </header>

    <main class="contenedor">
        <section class="panel">
            <form class="form-inline" method="GET">
                <label for="fecha">Seleccioná la fecha:</label>
                <input type="date" id="fecha" name="fecha" value="<?= htmlspecialchars($fecha); ?>">
                <button class="btn btn-primary" type="submit">Consultar</button>
            </form>

            <div class="tabla-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Hora</th>
                            <th>Cancha</th>
                            <th>Nombre</th>
                            <th>Teléfono</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($reservas->num_rows === 0): ?>
                            <tr>
                                <td colspan="4">No hay reservas registradas para esta fecha.</td>
                            </tr>
                        <?php else: ?>
                            <?php while ($reserva = $reservas->fetch_assoc()): ?>
                                <tr>
                                    <td><?= htmlspecialchars(substr($reserva['hora'], 0, 5)); ?></td>
                                    <td><?= htmlspecialchars($reserva['cancha']); ?></td>
                                    <td><?= htmlspecialchars($reserva['nombre']); ?></td>
                                    <td><?= htmlspecialchars($reserva['telefono']); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>
