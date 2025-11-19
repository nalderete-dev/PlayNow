<?php
require_once __DIR__ . '/conexion.php';

$errores = [];
$nombre   = trim($_POST['nombre'] ?? '');
$telefono = trim($_POST['telefono'] ?? '');
$cancha_id = $_POST['cancha_id'] ?? '';
$fecha    = $_POST['fecha'] ?? '';
$hora     = $_POST['hora'] ?? '';

if ($nombre === '' || $telefono === '' || $cancha_id === '' || $fecha === '' || $hora === '') {
    $errores[] = 'Todos los campos son obligatorios.';
}


$fechaObj = DateTime::createFromFormat('Y-m-d', $fecha);
$hoy = new DateTime('today');

if (!$fechaObj) {
    $errores[] = 'La fecha seleccionada no es válida.';
} else {
    if ($fechaObj < $hoy) {
        $errores[] = 'La fecha debe ser futura.';
    }
    if ((int)$fechaObj->format('w') === 0) {
        $errores[] = 'No se permiten reservas los domingos.';
    }
}


if (!$errores) {

    $stmt = $conexion->prepare(
        "SELECT COUNT(*) FROM reservas WHERE cancha_id = ? AND fecha = ? AND hora = ?"
    );
    $stmt->bind_param("iss", $cancha_id, $fecha, $hora);
    $stmt->execute();
    $stmt->bind_result($cantidad);
    $stmt->fetch();
    $stmt->close();

    if ($cantidad > 0) {
        $errores[] = "Ya existe una reserva para esa cancha en ese día y horario.";
    }
}


if (!$errores) {
    $stmt = $conexion->prepare(
        "INSERT INTO reservas (cancha_id, nombre, telefono, fecha, hora)
         VALUES (?, ?, ?, ?, ?)"
    );
    $stmt->bind_param("issss", $cancha_id, $nombre, $telefono, $fecha, $hora);

    if ($stmt->execute()) {
        $mensaje = "Reserva realizada con éxito. Por favor presentarse 15 minutos antes del horario pactado.";
    } else {
        $errores[] = "Error al guardar la reserva.";
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmación de reserva | PlayNow</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <main class="contenedor">
        <section class="panel">
            <h1>Estado de la reserva</h1>

            <?php if ($errores): ?>
                <div class="alerta error">
                    <ul>
                        <?php foreach ($errores as $error): ?>
                            <li><?= htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php else: ?>
                <div class="alerta exito">
                    <p><?= htmlspecialchars($mensaje); ?></p>
                    <p><strong>Nombre:</strong> <?= htmlspecialchars($nombre); ?></p>
                    <p><strong>Cancha:</strong> <?= htmlspecialchars($cancha_id); ?></p>
                    <p><strong>Fecha:</strong> <?= htmlspecialchars($fecha); ?></p>
                    <p><strong>Hora:</strong> <?= htmlspecialchars($hora); ?></p>
                </div>
            <?php endif; ?>

            <div class="acciones-form">
                <a class="btn btn-secondary" href="reservar.php">Volver</a>
                <a class="btn btn-primary" href="index.php">Inicio</a>
            </div>
        </section>
    </main>
</body>
</html>
