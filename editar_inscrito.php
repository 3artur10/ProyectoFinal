<?php
require 'db.php';
session_start();

if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM catequesis WHERE id = ?");
$stmt->execute([$id]);
$inscrito = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $joven = $_POST['nombre_joven'];
    $sacramento = $_POST['sacramento'];
    $edad = $_POST['edad'];
    $bautizado = $_POST['bautizado'];
    $responsable = $_POST['nombre_responsable'];
    $dui = $_POST['dui'];
    $tel = $_POST['telefono'];

    $update = $pdo->prepare("UPDATE catequesis SET nombre_joven=?, sacramento=?, edad=?, bautizado=?, nombre_responsable=?, dui=?, telefono=? WHERE id=?");
    $update->execute([$joven, $sacramento, $edad, $bautizado, $responsable, $dui, $tel, $id]);

    header("Location: admin_lista_catequesis.php");
    exit();
}
include 'nav.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Inscrito</title>
    <style>
        body { font-family: sans-serif; background: #f4f7f6; padding: 20px; }
        .edit-container { max-width: 500px; margin: auto; background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        input, select { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 4px; }
        button { width: 100%; padding: 12px; background: #3498db; color: white; border: none; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="edit-container">
        <h2>Editar Registro</h2>
        <form method="POST">
            <label>Nombre del Joven:</label>
            <input type="text" name="nombre_joven" value="<?php echo $inscrito->nombre_joven; ?>" required>
            
            <label>Sacramento:</label>
            <select name="sacramento">
                <option value="Bautizo" <?php if($inscrito->sacramento == 'Bautizo') echo 'selected'; ?>>Bautizo</option>
                <option value="Primera Comunión" <?php if($inscrito->sacramento == 'Primera Comunión') echo 'selected'; ?>>Primera Comunión</option>
                <option value="Confirmación" <?php if($inscrito->sacramento == 'Confirmación') echo 'selected'; ?>>Confirmación</option>
            </select>

            <label>Edad:</label>
            <input type="number" name="edad" value="<?php echo $inscrito->edad; ?>">

            <label>Responsable:</label>
            <input type="text" name="nombre_responsable" value="<?php echo $inscrito->nombre_responsable; ?>">

            <label>DUI:</label>
            <input type="text" name="dui" value="<?php echo $inscrito->dui; ?>">

            <label>Teléfono:</label>
            <input type="text" name="telefono" value="<?php echo $inscrito->telefono; ?>">

            <label>¿Bautizado?:</label>
            <select name="bautizado">
                <option value="Si" <?php if($inscrito->bautizado == 'Si') echo 'selected'; ?>>Si</option>
                <option value="No" <?php if($inscrito->bautizado == 'No') echo 'selected'; ?>>No</option>
            </select>

            <button type="submit">Actualizar Datos</button>
            <a href="admin_lista_catequesis.php" style="display:block; text-align:center; margin-top:10px; color:#666;">Cancelar</a>
        </form>
    </div>
</body>
</html>