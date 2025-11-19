<?php
require_once __DIR__ . '/conexion.php';


$sql = "
    SELECT id, nombre, tipo, descripcion
    FROM canchas
    ORDER BY FIELD(tipo, 'F5','F6','F7','F9','F11'), nombre
";
$canchas = $conexion->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservar cancha | PlayNow</title>
    <link rel="stylesheet" href="css/estilos.css">
    <script defer src="js/validar.js"></script>
</head>
<body>
    <header class="topbar">
        <h1>Reservar cancha</h1>
        <nav>
            <a href="index.php">Inicio</a>
            <a href="disponibilidad.php">Disponibilidad</a>
            <a href="calendario.php" target="_blank">Abrir calendario</a>
        </nav>
    </header>

    <main class="contenedor">
        <section class="panel form-panel" style="max-width: 600px; margin: 0 auto; padding: 30px 40px; border-radius: 20px;">
    <h2 style="text-align: center; margin-bottom: 25px; font-size: 28px;">Reservar una cancha</h2>

    <form class="form-reserva" method="POST" action="guardar_reserva.php" onsubmit="return validar();">

        <div class="campo" style="margin-bottom: 20px;">
            <label for="nombre" style="font-weight: 600; margin-bottom: 6px; display: block;">Nombre</label>
            <input type="text" id="nombre" name="nombre" 
                style="width: 100%; padding: 12px 15px; background: #0e1423; border: 1px solid #2e3a55; 
                border-radius: 10px; color: white; font-size: 16px;" required>
        </div>

        <div class="campo" style="margin-bottom: 20px;">
            <label for="telefono" style="font-weight: 600; margin-bottom: 6px; display: block;">Teléfono</label>
            <input type="text" id="telefono" name="telefono"
                style="width: 100%; padding: 12px 15px; background: #0e1423; border: 1px solid #2e3a55; 
                border-radius: 10px; color: white; font-size: 16px;" required>
        </div>

        <div class="campo" style="margin-bottom: 20px;">
            <label for="cancha_id" style="font-weight: 600; margin-bottom: 6px; display: block;">Cancha</label>
            <select id="cancha_id" name="cancha_id"
                style="width: 100%; padding: 12px 15px; background: #0e1423; border: 1px solid #2e3a55;
                border-radius: 10px; color: white; font-size: 16px;" required>
                <option value="">Seleccionar</option>
                <?php while ($c = $canchas->fetch_assoc()): ?>
                    <option value="<?= $c['id']; ?>">
                        <?= htmlspecialchars($c['nombre']); ?> (<?= $c['tipo']; ?>)
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="campo" style="margin-bottom: 20px;">
            <label for="fecha" style="font-weight: 600; margin-bottom: 6px; display: block;">Fecha</label>
            <input type="date" id="fecha" name="fecha"
                style="width: 100%; padding: 12px 15px; background: #0e1423; border: 1px solid #2e3a55;
                border-radius: 10px; color: white; font-size: 16px;" required>
            <small style="color: #9db2d1; margin-top: 3px; display: block;">
                Podés consultar la disponibilidad en el calendario interactivo.
            </small>
        </div>

        <div class="campo" style="margin-bottom: 25px;">
    <label for="hora" style="font-weight: 600; margin-bottom: 6px; display: block;">Hora</label>
    <select id="hora" name="hora"
        style="width: 100%; padding: 12px 15px; background: #0e1423; border: 1px solid #2e3a55;
        border-radius: 10px; color: white; font-size: 16px;" required>
        
        <option value="">Seleccionar hora</option>

        <?php
        for ($h = 9; $h <= 23; $h++) {
            $hora = str_pad($h, 2, "0", STR_PAD_LEFT) . ":00";
            echo "<option value='$hora'>$hora</option>";
        }
        ?>
    </select>
</div>

        <div style="text-align: center;">
            <button type="submit" class="btn btn-primary"
                style="background: #2d7dff; padding: 12px 25px; border: none; border-radius: 12px;
                font-size: 17px; color: white; cursor: pointer; transition: .2s ease;">
                Confirmar reserva
            </button>
        </div>

    </form>
</section>

    </main>
</body>
</html>
