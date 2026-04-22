<?php 
require 'db.php'; 
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') { header("Location: index.php"); exit(); }

$mensaje = "";
// Obtener datos actuales
$stmt = $pdo->query("SELECT * FROM configuracion WHERE seccion = 'inicio'");
$config = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titulo = $_POST['titulo'];
    $contenido = $_POST['contenido'];
    $ruta_img = $config->imagen; // Mantener la actual por defecto

    // Procesar nueva imagen si se sube una
    if (!empty($_FILES['foto']['name'])) {
        $nombre_archivo = time() . "_" . $_FILES['foto']['name'];
        $destino = "uploads/" . $nombre_archivo;
        
        if (!file_exists('uploads')) { mkdir('uploads', 0777, true); }
        
        if (move_uploaded_file($_FILES['foto']['tmp_name'], $destino)) {
            $ruta_img = $destino;
        }
    }

    $update = $pdo->prepare("UPDATE configuracion SET titulo = ?, contenido = ?, imagen = ? WHERE seccion = 'inicio'");
    $update->execute([$titulo, $contenido, $ruta_img]);
    $mensaje = "<div style='color:#27ae60; margin-bottom:15px;'> Inicio actualizado correctamente.</div>";
    // Recargar datos
    $stmt = $pdo->query("SELECT * FROM configuracion WHERE seccion = 'inicio'");
    $config = $stmt->fetch();
}
include 'nav.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; margin: 0; }
        .card { max-width: 700px; margin: 40px auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        input, textarea { width: 100%; padding: 12px; margin: 10px 0 20px 0; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        .btn-save { width: 100%; padding: 15px; background: #3498db; color: white; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; }
    </style>
</head>
<body>
    <div class="card">
        <h2 style="color:#2c3e50; border-bottom: 3px solid #3498db; padding-bottom:10px;">Configurar Página de Inicio</h2>
        <?php echo $mensaje; ?>
        <form method="POST" enctype="multipart/form-data">
            <label>Título Principal:</label>
            <input type="text" name="titulo" value="<?php echo htmlspecialchars($config->titulo); ?>" required>

            <label>Contenido / Descripción:</label>
            <textarea name="contenido" rows="6" required><?php echo htmlspecialchars($config->contenido); ?></textarea>

            <label>Imagen de Portada:</label>
            <?php if($config->imagen): ?>
                <img src="<?php echo $config->imagen; ?>" style="width:100px; display:block; margin:10px 0; border-radius:5px;">
            <?php endif; ?>
            <input type="file" name="foto" accept="image/*">

            <button type="submit" class="btn-save">Guardar Cambios</button>
        </form>
    </div>
</body>
</html>