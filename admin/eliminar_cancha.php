<?php
require_once __DIR__ . '/../conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);

    if ($id > 0) {
        // Primero eliminar reservas asociadas a esa cancha
        $stmt = $conexion->prepare("DELETE FROM reservas WHERE cancha_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();

        // Luego eliminar la cancha
        $stmt2 = $conexion->prepare("DELETE FROM canchas WHERE id = ?");
        $stmt2->bind_param("i", $id);
        $stmt2->execute();
        $stmt2->close();
    }
}

header('Location: admin.php');
exit;
