<?php
require_once __DIR__ . '/../conexion.php';

$mensaje = '';
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $tipo = trim($_POST['tipo'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');

    if ($nombre === '' || $tipo === '' || $descripcion === '') {
        $errores[] = 'Todos los campos son obligatorios.';
    }

    if (!$errores) {
        $stmt = $conexion->prepare(
            "INSERT INTO canchas (nombre, tipo, descripcion) VALUES (?, ?, ?)"
        );
        $stmt->bind_param("sss", $nombre, $tipo, $descripcion);

        if ($stmt->execute()) {
            $mensaje = 'Cancha agregada correctamente.';
        } else {
            $errores[] = 'Error al guardar la cancha.';
        }

        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar cancha | FutbolTurnos Pro</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>
    <header class="topbar">
        <h1>Agregar nueva cancha</h1>
        <nav>
            <a href="admin.php">Volver al panel</a>
        </nav>
    </header>

    <main class="contenedor">
        <section class="panel">
            <?php if ($mensaje): ?>
                <div class="alerta exito">
                    <?= htmlspecialchars($mensaje); ?>
                </div>
            <?php endif; ?>

            <?php if ($errores): ?>
                <div class="alerta error">
                    <ul>
                        <?php foreach ($errores as $error): ?>
                            <li><?= htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" class="formulario">
                <div class="campo">
                    <label for="nombre">Nombre de la cancha</label>
                    <input type="text" id="nombre" name="nombre" required
                           value="<?= isset($nombre) ? htmlspecialchars($nombre) : ''; ?>">
                </div>

                <div class="campo">
                    <label for="tipo">Tipo (F5, F6, F7, F9, F11)</label>
                    <select id="tipo" name="tipo" required>
                        <option value="">Seleccionar</option>
                        <option value="F5"  <?= (isset($tipo) && $tipo === 'F5') ? 'selected' : ''; ?>>F5</option>
                        <option value="F6"  <?= (isset($tipo) && $tipo === 'F6') ? 'selected' : ''; ?>>F6</option>
                        <option value="F7"  <?= (isset($tipo) && $tipo === 'F7') ? 'selected' : ''; ?>>F7</option>
                        <option value="F9"  <?= (isset($tipo) && $tipo === 'F9') ? 'selected' : ''; ?>>F9</option>
                        <option value="F11" <?= (isset($tipo) && $tipo === 'F11') ? 'selected' : ''; ?>>F11</option>
                    </select>
                </div>

                <div class="campo">
                    <label for="descripcion">Descripción / Superficie</label>
                    <select id="descripcion" name="descripcion" required>
                        <option value="">Seleccionar</option>
                        <option value="Césped sintético" <?= (isset($descripcion) && $descripcion === 'Césped sintético') ? 'selected' : ''; ?>>
                            Césped sintético
                        </option>
                        <option value="Césped natural" <?= (isset($descripcion) && $descripcion === 'Césped natural') ? 'selected' : ''; ?>>
                            Césped natural
                        </option>
                        <option value="Otra superficie" <?= (isset($descripcion) && $descripcion === 'Otra superficie') ? 'selected' : ''; ?>>
                            Otra superficie
                        </option>
                    </select>
                </div>

                <div class="acciones-form">
                    <button class="btn btn-primary" type="submit">Guardar</button>
                    <a class="btn btn-secondary" href="admin.php">Cancelar</a>
                </div>
            </form>
        </section>
    </main>
</body>
</html>
