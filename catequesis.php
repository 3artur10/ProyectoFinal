<?php require 'db.php'; include 'nav.php'; $msg = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("INSERT INTO catequesis (dui, nombre_responsable, nombre_joven, telefono, edad, sacramento) VALUES (?,?,?,?,?,?)");
    $stmt->execute([$_POST['dui'], $_POST['nombre_responsable'], $_POST['nombre_joven'], $_POST['telefono'], $_POST['edad'], $_POST['sacramento']]);
    $msg = "<div style='background:#d4edda; color:#155724; padding:15px; border-radius:8px; margin-bottom:20px;'>Inscripción exitosa.</div>";
} ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; margin: 0; }
        .card { max-width: 600px; margin: 40px auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        input, select { width: 100%; padding: 12px; margin: 10px 0 20px 0; border: 1px solid #ddd; border-radius: 8px; }
        button { width: 100%; padding: 15px; background: #3498db; color: white; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; }
    </style>
</head>
<body>
    <div class="card">
        <h2 style="color:#2c3e50; border-bottom: 3px solid #3498db; padding-bottom:10px;">Inscripción de Sacramentos</h2>
        <?php echo $msg; ?>
        <form method="POST">
            <label>Sacramento:</label>
            <select name="sacramento" required>
                <option value="Bautizo">Bautizo</option>
                <option value="Primera Comunión">Primera Comunión</option>
                <option value="Confirmación">Confirmación</option>
            </select>
            <label>Nombre del Responsable:</label>
            <input type="text" name="nombre_responsable" required>
            <div style="display:flex; gap:10px;">
                <div style="flex:1;"><label>DUI (12345678-9):</label><input type="text" name="dui" pattern="[0-9]{8}-[0-9]{1}" placeholder="00000000-0" required></div>
                <div style="flex:1;"><label>Teléfono (7777-7777):</label><input type="text" name="telefono" pattern="[2,6,7]{1}[0-9]{3}-[0-9]{4}" placeholder="0000-0000" required></div>
            </div>
            <label>Nombre del Joven:</label>
            <input type="text" name="nombre_joven" required>
            <label>Edad:</label>
            <input type="number" name="edad" required>
            <button type="submit">Enviar Registro</button>
        </form>
    </div>
</body>
</html>