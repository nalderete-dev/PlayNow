<?php
session_start();
require_once __DIR__ . '/../conexion.php';


if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== 'admin') {
    header('Location: login.php');
    exit;
}


$fechaFiltro = $_GET['fecha'] ?? '';

$resTotalCanchas = $conexion->query("SELECT COUNT(*) AS total FROM canchas");
$totalCanchas = (int)$resTotalCanchas->fetch_assoc()['total'];


$resHoy = $conexion->query("SELECT COUNT(*) AS total FROM reservas WHERE fecha = CURDATE()");
$totalHoy = (int)$resHoy->fetch_assoc()['total'];

$resMes = $conexion->query("
    SELECT COUNT(*) AS total 
    FROM reservas 
    WHERE YEAR(fecha) = YEAR(CURDATE()) 
      AND MONTH(fecha) = MONTH(CURDATE())
");
$totalMes = (int)$resMes->fetch_assoc()['total'];


$canchas = $conexion->query(
    "SELECT id, nombre, tipo, descripcion 
     FROM canchas 
     ORDER BY FIELD(tipo,'F5','F6','F7','F9','F11'), nombre"
);


if ($fechaFiltro !== '') {
    $stmtReservas = $conexion->prepare("
        SELECT r.id, r.fecha, r.hora, r.nombre, r.telefono, c.nombre AS cancha
        FROM reservas r
        INNER JOIN canchas c ON c.id = r.cancha_id
        WHERE r.fecha = ?
        ORDER BY r.fecha DESC, r.hora ASC
    ");
    $stmtReservas->bind_param("s", $fechaFiltro);
    $stmtReservas->execute();
    $reservas = $stmtReservas->get_result();
    $stmtReservas->close();
} else {
    $reservas = $conexion->query("
        SELECT r.id, r.fecha, r.hora, r.nombre, r.telefono, c.nombre AS cancha
        FROM reservas r
        INNER JOIN canchas c ON c.id = r.cancha_id
        ORDER BY r.fecha DESC, r.hora ASC
    ");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel administrativo | PlayNow</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>
    <header class="topbar">
        <h1>Panel administrativo</h1>
        <nav>
            <a href="../index.php">Inicio</a>
            <a href="agregar_cancha.php" class="btn btn-success">Agregar cancha</a>
            <a href="logout.php" class="btn btn-secondary">Cerrar sesión</a>
        </nav>
    </header>

    <main class="contenedor">

 
        <section class="panel">
            <h2>Resumen general</h2>
            <div class="tarjetas">
                <article class="tarjeta">
                    <h3>Total de canchas</h3>
                    <p style="font-size:2rem; font-weight:bold;"><?= $totalCanchas; ?></p>
                </article>
                <article class="tarjeta">
                    <h3>Reservas de hoy</h3>
                    <p style="font-size:2rem; font-weight:bold;"><?= $totalHoy; ?></p>
                </article>
                <article class="tarjeta">
                    <h3>Reservas del mes</h3>
                    <p style="font-size:2rem; font-weight:bold;"><?= $totalMes; ?></p>
                </article>
            </div>
        </section>


        <section class="panel">
            <h2>Canchas registradas</h2>
            <div class="tabla-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Tipo</th>
                            <th>Descripción / Superficie</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($canchas && $canchas->num_rows > 0): ?>
                            <?php while ($cancha = $canchas->fetch_assoc()): ?>
                                <tr>
                                    <td><?= (int)$cancha['id']; ?></td>
                                    <td><?= htmlspecialchars($cancha['nombre']); ?></td>
                                    <td><?= htmlspecialchars($cancha['tipo']); ?></td>
                                    <td><?= htmlspecialchars($cancha['descripcion']); ?></td>
                                    <td>
                                        <form method="POST" action="eliminar_cancha.php"
                                              onsubmit="return confirm('¿Eliminar esta cancha? Se borrarán también sus reservas.');">
                                            <input type="hidden" name="id" value="<?= (int)$cancha['id']; ?>">
                                            <button class="btn btn-secondary" type="submit">Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5">No hay canchas cargadas.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

 
        <section class="panel">
            <h2>Reservas</h2>

           
            <form method="GET" class="form-inline" style="margin-bottom: 1rem;">
                <label for="fecha">Filtrar por fecha:</label>
                <input type="date" id="fecha" name="fecha" value="<?= htmlspecialchars($fechaFiltro); ?>">
                <button class="btn btn-primary" type="submit">Aplicar filtro</button>
                <a href="admin.php" class="btn btn-secondary">Limpiar filtro</a>
            </form>

            <div class="tabla-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Fecha</th>
                            <th>Hora</th>
                            <th>Cancha</th>
                            <th>Nombre</th>
                            <th>Teléfono</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($reservas && $reservas->num_rows > 0): ?>
                            <?php while ($reserva = $reservas->fetch_assoc()): ?>
                                <tr>
                                    <td><?= (int)$reserva['id']; ?></td>
                                    <td><?= htmlspecialchars($reserva['fecha']); ?></td>
                                    <td><?= htmlspecialchars(substr($reserva['hora'], 0, 5)); ?></td>
                                    <td><?= htmlspecialchars($reserva['cancha']); ?></td>
                                    <td><?= htmlspecialchars($reserva['nombre']); ?></td>
                                    <td><?= htmlspecialchars($reserva['telefono']); ?></td>
                                    <td>
                                        <form method="POST" action="eliminar_reserva.php"
                                              onsubmit="return confirm('¿Eliminar esta reserva?');">
                                            <input type="hidden" name="id" value="<?= (int)$reserva['id']; ?>">
                                            <button class="btn btn-secondary" type="submit">Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7">No hay reservas para los criterios seleccionados.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>
