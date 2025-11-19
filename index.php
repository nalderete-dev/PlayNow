<?php
require_once __DIR__ . '/conexion.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PlayNow</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <header class="hero">
        <div class="hero-text">
            <h1>PlayNow</h1>
            <p>Gestioná la reserva de tus canchas de manera ágil, profesional y desde cualquier dispositivo.</p>
            <div class="hero-actions">
                <a class="btn btn-primary" href="reservar.php">Reservar cancha</a>
                <a class="btn btn-secondary" href="disponibilidad.php">Consultar disponibilidad</a>
                <a class="btn btn-success" href="calendario.php" target="_blank">Calendario interactivo</a>
                <a class="btn btn-secondary" href="admin/login.php">Zona administrativa</a>
            </div>
        </div>
    </header>

    <main class="contenedor">
        <section class="panel">
    <h2>¿Cómo funciona PlayNow?</h2>
    <p>
        PlayNow es un sistema web diseñado para gestionar de manera rápida y organizada las reservas de canchas de fútbol.
        El usuario puede consultar la disponibilidad del día, visualizar un calendario interactivo y confirmar una reserva en pocos pasos.
        Todas las fechas, horarios y canchas se validan automáticamente para evitar errores, duplicados y reservas en días no permitidos.
    </p>

    <ul class="lista">
        <li>Sistema de validación automática que impide reservas duplicadas, fechas pasadas y domingos.</li>
        <li>Calendario interactivo con códigos de colores que muestra disponibilidad real por día.</li>
        <li>Turnos con horarios cerrados de 9:00 a 23:00, siempre exactos y uniformes.</li>
        <li>Modo oscuro moderno, diseño responsive y compatibilidad con cualquier dispositivo.</li>
        <li>Gestión centralizada de todas las reservas y canchas en una base de datos MySQL.</li>
        <li>Panel administrativo con acceso seguro para administrar canchas, reservas y estadísticas.</li>
    </ul>
</section>


        <section class="panel">
            <h2>Canchas disponibles</h2>

            <div class="tarjetas">
                <?php
                $query = "SELECT tipo, nombre, descripcion AS superficie FROM canchas ORDER BY tipo, nombre";
                $resultado = $conexion->query($query);

                if ($resultado && $resultado->num_rows > 0):
                    while ($cancha = $resultado->fetch_assoc()):
                ?>
                    <article class="tarjeta">
                        <h3><?= htmlspecialchars($cancha['nombre']); ?></h3>
                        <p>Formato: <?= htmlspecialchars($cancha['tipo']); ?></p>
                        <p>Superficie: <?= htmlspecialchars($cancha['superficie']); ?></p>
                    </article>
                <?php
                    endwhile;
                else:
                ?>
                    <p>No hay canchas cargadas.</p>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <footer class="footer">
        <p>© <?= date('Y'); ?> FutbolTurnos Pro. Sistema integral de reservas.</p>
    </footer>
</body>
</html>
