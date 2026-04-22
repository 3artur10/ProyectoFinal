<?php 
require 'db.php'; 
include 'nav.php'; // Esto ya trae el session_start() y la seguridad
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Horarios de Actividades - Parroquia</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; margin: 0; }
        
        .container { 
            max-width: 900px; 
            margin: 40px auto; 
            padding: 20px; 
        }

        .header-horarios {
            text-align: center;
            margin-bottom: 30px;
        }

        .header-horarios h1 { color: #2c3e50; margin-bottom: 10px; }
        .header-horarios p { color: #7f8c8d; font-size: 1.1rem; }

        /* Diseño de tarjetas de horario */
        .horarios-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .horario-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            border-left: 5px solid #3498db;
            transition: transform 0.2s;
        }

        .horario-card:hover { transform: translateY(-3px); }

        .horario-card h3 { 
            margin: 0 0 10px 0; 
            color: #2c3e50; 
            font-size: 1.3rem;
        }

        .dia-tag {
            display: inline-block;
            background: #e1f5fe;
            color: #0288d1;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .hora-tag {
            display: block;
            color: #27ae60;
            font-weight: bold;
            font-size: 1.1rem;
            margin-top: 5px;
        }

        .no-data {
            text-align: center;
            grid-column: 1 / -1;
            padding: 40px;
            color: #95a5a6;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header-horarios">
        <h1>Horarios de Actividades</h1>
        <p>Consulta nuestras misas, reuniones y formaciones programadas.</p>
    </div>

    <div class="horarios-grid">
        <?php
        try {
            // Consultamos todos los horarios ordenados por día
            $stmt = $pdo->query("SELECT * FROM horarios ORDER BY FIELD(dia, 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'), hora ASC");
            $count = 0;

            while ($h = $stmt->fetch()) {
                $count++;
                echo "<div class='horario-card'>";
                echo "<span class='dia-tag'>" . htmlspecialchars($h->dia) . "</span>";
                echo "<h3>" . htmlspecialchars($h->actividad) . "</h3>";
                echo "<span class='hora-tag'>" . date("g:i A", strtotime($h->hora)) . "</span>";
                echo "</div>";
            }

            if ($count === 0) {
                echo "<div class='no-data'>
                        <img src='https://cdn-icons-png.flaticon.com/512/4076/4076432.png' width='80' style='opacity:0.5'><br><br>
                        Aún no se han programado horarios para esta semana.
                      </div>";
            }

        } catch (PDOException $e) {
            echo "<p class='no-data'>Error al conectar con la base de datos.</p>";
        }
        ?>
    </div>
</div>

</body>
</html>