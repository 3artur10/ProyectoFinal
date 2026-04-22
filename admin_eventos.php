<?php 
require 'db.php'; 
session_start();

if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titulo = $_POST['titulo'];
    $desc = $_POST['descripcion'];
    
    // Procesar la Imagen
    $nombre_img = $_FILES['imagen']['name'];
    $ruta_temporal = $_FILES['imagen']['tmp_name'];
    $carpeta_destino = "uploads/" . time() . "_" . $nombre_img; // Evita nombres duplicados

    if (move_uploaded_file($ruta_temporal, $carpeta_destino)) {
        $stmt = $pdo->prepare("INSERT INTO eventos (titulo, descripcion, imagen) VALUES (?, ?, ?)");
        $stmt->execute([$titulo, $desc, $carpeta_destino]);
        $mensaje = "<p style='color:green;'>Evento publicado con éxito.</p>";
    } else {
        $mensaje = "<p style='color:red;'>Error al subir la imagen.</p>";
    }
}

include 'nav.php';
?>

<div style="max-width: 600px; margin: 40px auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
    <h2>Publicar Nuevo Evento</h2>
    <?php echo $mensaje; ?>
    <form method="POST" enctype="multipart/form-data">
        <label>Título del Evento:</label>
        <input type="text" name="titulo" required style="width:100%; padding:10px; margin:10px 0;">

        <label>Descripción:</label>
        <textarea name="descripcion" rows="5" required style="width:100%; padding:10px; margin:10px 0;"></textarea>

        <label>Seleccionar Imagen:</label>
        <input type="file" name="imagen" accept="image/*" required style="margin:10px 0;">

        <button type="submit" style="width:100%; padding:12px; background:#27ae60; color:white; border:none; cursor:pointer; font-weight:bold;">Publicar Evento</button>
    </form>
</div>