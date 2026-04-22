<?php
require 'db.php';
session_start();
if ($_SESSION['rol'] === 'admin' && isset($_GET['id'])) {
    // 1. Buscar la ruta de la imagen para borrarla físicamente
    $stmt = $pdo->prepare("SELECT imagen FROM eventos WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $evento = $stmt->fetch();

    if ($evento) {
        if (file_exists($evento->imagen)) { unlink($evento->imagen); } // Borra la foto
        
        // 2. Borrar el registro de la base de datos
        $del = $pdo->prepare("DELETE FROM eventos WHERE id = ?");
        $del->execute([$_GET['id']]);
    }
}
header("Location: admin_gestion_eventos.php");