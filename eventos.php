<?php 
require 'db.php'; 
include 'nav.php'; 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Eventos Parroquiales</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; margin: 0; }
        .eventos-container { max-width: 1000px; margin: 40px auto; padding: 0 20px; }
        .evento-card { background: white; border-radius: 12px; overflow: hidden; margin-bottom: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); display: flex; }
        .evento-img { width: 40%; object-fit: cover; height: 300px; }
        .evento-info { padding: 30px; width: 60%; }
        .evento-info h2 { color: #2c3e50; margin-top: 0; }
        .evento-info p { color: #555; line-height: 1.6; }
        @media (max-width: 768px) {
            .evento-card { flex-direction: column; }
            .evento-img, .evento-info { width: 100%; }
        }
    </style>
</head>
<body>

<div class="eventos-container">
    <h1 style="text-align: center; color: #2c3e50; margin-bottom: 40px;">Próximos Eventos</h1>

    <?php
    $stmt = $pdo->query("SELECT * FROM eventos ORDER BY fecha_creacion DESC");
    while ($e = $stmt->fetch()) {
        echo "<div class='evento-card'>";
        echo "<img src='{$e->imagen}' class='evento-img' alt='Imagen del evento'>";
        echo "<div class='evento-info'>";
        echo "<h2>" . htmlspecialchars($e->titulo) . "</h2>";
        echo "<p>" . nl2br(htmlspecialchars($e->descripcion)) . "</p>";
        echo "</div>";
        echo "</div>";
    }
    ?>
</div>

</body>
</html>