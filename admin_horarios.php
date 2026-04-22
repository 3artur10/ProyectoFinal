<?php 
require 'db.php'; 
include 'nav.php'; 

if ($_SESSION['rol'] !== 'admin') { header("Location: index.php"); exit(); }

// Lógica para AGREGAR
if (isset($_POST['agregar'])) {
    $act = $_POST['actividad'];
    $dia = $_POST['dia'];
    $hora = $_POST['hora'];
    $stmt = $pdo->prepare("INSERT INTO horarios (actividad, dia, hora) VALUES (?, ?, ?)");
    $stmt->execute([$act, $dia, $hora]);
}

// Lógica para ELIMINAR
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    $stmt = $pdo->prepare("DELETE FROM horarios WHERE id = ?");
    $stmt->execute([$id]);
}
?>

<div style="max-width: 800px; margin: 40px auto; background: white; padding: 25px; border-radius: 10px;">
    <h3>Agregar Nuevo Horario</h3>
    <form method="POST" style="display: flex; gap: 10px; margin-bottom: 30px;">
        <input type="text" name="actividad" placeholder="Actividad" required style="flex:2; padding: 8px;">
        <input type="text" name="dia" placeholder="Día" required style="flex:1; padding: 8px;">
        <input type="time" name="hora" required style="flex:1; padding: 8px;">
        <button type="submit" name="agregar" style="background: #27ae60; color: white; border: none; padding: 8px 15px; cursor: pointer;">Añadir</button>
    </form>

    <h3>Lista Actual</h3>
    <table width="100%" border="1" style="border-collapse: collapse;">
        <tr style="background: #eee;">
            <th>Actividad</th>
            <th>Día</th>
            <th>Hora</th>
            <th>Acción</th>
        </tr>
        <?php
        $stmt = $pdo->query("SELECT * FROM horarios");
        while ($h = $stmt->fetch()) {
            echo "<tr>
                <td>{$h->actividad}</td>
                <td>{$h->dia}</td>
                <td>{$h->hora}</td>
                <td align='center'><a href='?eliminar={$h->id}' style='color:red;'>Eliminar</a></td>
            </tr>";
        }
        ?>
    </table>
</div>