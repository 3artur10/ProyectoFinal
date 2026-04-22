<?php require 'db.php'; session_start(); 
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') { header("Location: index.php"); exit(); }
include 'nav.php'; 

function dibujarTabla($pdo, $titulo, $color) {
    $stmt = $pdo->prepare("SELECT * FROM catequesis WHERE sacramento = ?");
    $stmt->execute([$titulo]);
    echo "<div style='background:white; padding:25px; border-radius:12px; box-shadow:0 4px 10px rgba(0,0,0,0.05); margin-bottom:40px; border-top: 5px solid $color;'>";
    echo "<h2 style='color:#2c3e50;'>Lista de $titulo</h2>";
    echo "<table width='100%' style='border-collapse:collapse; margin-top:15px;'>";
    echo "<thead style='background:#f8f9fa; color:#7f8c8d; font-size:0.8rem;'><tr><th style='padding:12px; text-align:left;'>JOVEN</th><th>EDAD</th><th>RESPONSABLE</th><th>TELÉFONO</th><th>ACCIONES</th></tr></thead><tbody>";
    while ($c = $stmt->fetch()) {
        echo "<tr style='border-bottom:1px solid #eee; text-align:center;'>";
        echo "<td style='padding:12px; text-align:left;'><b>".htmlspecialchars($c->nombre_joven)."</b></td>";
        echo "<td>{$c->edad} años</td>";
        echo "<td>".htmlspecialchars($c->nombre_responsable)."</td>";
        echo "<td>{$c->telefono}</td>";
        echo "<td><a href='editar_inscrito.php?id={$c->id}' style='color:#3498db; text-decoration:none;'>Editar</a> | <a href='eliminar_inscrito.php?id={$c->id}' style='color:#e74c3c; text-decoration:none;'>Borrar</a></td>";
        echo "</tr>";
    }
    echo "</tbody></table></div>";
}
?>
<!DOCTYPE html>
<html lang="es">
<head><style>body{font-family:'Segoe UI',sans-serif; background:#f4f7f6; padding:20px;}</style></head>
<body>
    <div style="max-width:1200px; margin:auto;">
        <h1 style="color:#2c3e50; text-align:center;">Gestión de Sacramentos</h1>
        <?php 
            dibujarTabla($pdo, 'Bautizo', '#3498db');
            dibujarTabla($pdo, 'Primera Comunión', '#27ae60');
            dibujarTabla($pdo, 'Confirmación', '#e67e22');
        ?>
    </div>
</body>
</html>