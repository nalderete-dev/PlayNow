<?php
session_start();


if (isset($_SESSION['admin']) && $_SESSION['admin'] === 'admin') {
    header('Location: admin.php');
    exit;
}

$errores = [];
$usuarioIngresado = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuarioIngresado = trim($_POST['usuario'] ?? '');
    $passwordIngresada = trim($_POST['password'] ?? '');

    
    $USUARIO_CORRECTO = 'admin';
    $PASSWORD_CORRECTA = '1234';

    if ($usuarioIngresado === '' || $passwordIngresada === '') {
        $errores[] = 'Debe completar usuario y contraseña.';
    } else {
        if ($usuarioIngresado === $USUARIO_CORRECTO && $passwordIngresada === $PASSWORD_CORRECTA) {
            $_SESSION['admin'] = $USUARIO_CORRECTO;
            header('Location: admin.php');
            exit;
        } else {
            $errores[] = 'Usuario o contraseña incorrectos.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login administrador | PlayNow</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>
    <main class="contenedor">
        <section class="panel" style="max-width: 480px; margin: 3rem auto;">
            <h1>Acceso administrativo</h1>
            <p class="texto-suave">Ingrese con sus credenciales para gestionar canchas y reservas.</p>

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
                    <label for="usuario">Usuario</label>
                    <input type="text"
                           id="usuario"
                           name="usuario"
                           value="<?= htmlspecialchars($usuarioIngresado); ?>"
                           required>
                </div>

                <div class="campo">
                    <label for="password">Contraseña</label>
                    <input type="password"
                           id="password"
                           name="password"
                           required>
                </div>

                <div class="acciones-form">
                    <button type="submit" class="btn btn-primary">Ingresar</button>
                    <a href="../index.php" class="btn btn-secondary">Volver al inicio</a>
                </div>
            </form>

            <p style="margin-top:1rem; font-size:0.85rem; color:var(--texto-suave);">
                Usuario: <code>admin</code> &nbsp;|&nbsp;
                Contraseña: <code>1234</code>
            </p>
        </section>
    </main>
</body>
</html>
