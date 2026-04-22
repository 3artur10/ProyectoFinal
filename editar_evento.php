<?php
require 'db.php';
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') { header("Location: login.php"); exit(); }

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM eventos WHERE id = ?");
$stmt->execute([$id]);
$evento = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titulo = $_POST['titulo'];
    $desc = $_POST['descripcion'];
    $ruta_final = $evento->imagen; // Por defecto la vieja

    if (!empty($_FILES['imagen']['name'])) {
        if (file_exists($evento->imagen)) { unlink($evento->imagen); } // Borra la anterior
        $ruta_final = "uploads/" . time() . "_" . $_FILES['imagen']['name'];
        move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta_final);
    }

    $update = $pdo->prepare("UPDATE eventos SET titulo=?, descripcion=?, imagen=? WHERE id=?");
    $update->execute([$titulo, $desc, $ruta_final, $id]);
    header("Location: admin_gestion_eventos.php");
}
include 'nav.php';
?>

<div style="max-width: 600px; margin: 40px auto; background: white; padding: 30px; border-radius: 10px;">
    <h2>Editar Evento</h2>
    <form method="POST" enctype="multipart/form-data">
        <label>Título:</label>
        <input type="text" name="titulo" value="<?php echo htmlspecialchars($evento->titulo); ?>" required style="width:100%; padding:10px; margin:10px 0;">
        
        <label>Descripción:</label>
        <textarea name="descripcion" rows="5" required style="width:100%; padding:10px; margin:10px 0;"><?php echo htmlspecialchars($evento->descripcion); ?></textarea>

        <p>Imagen actual:</p>
        <img src="<?php echo $evento->imagen; ?>" width="150" style="display:block; margin-bottom:10px;">
        
        <label>Cambiar imagen (opcional):</label>
        <input type="file" name="imagen" accept="image/*">

        <button type="submit" style="width:100%; padding:12px; background:#3498db; color:white; border:none; margin-top:20px; cursor:pointer;">Actualizar Evento</button>
    </form>
</div>