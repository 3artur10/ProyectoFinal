<?php 
require 'db.php'; 
include 'nav.php'; 

$stmt_info = $pdo->query("SELECT * FROM configuracion WHERE seccion = 'inicio'");
$info = $stmt_info->fetch();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inicio - iglesia</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; margin: 0; }
        .container { display: flex; max-width: 1300px; margin: 40px auto; gap: 20px; padding: 0 20px; }
        
        /* Sección Principal (80%) */
        .info-80 { flex: 0 0 78%; background: white; padding: 40px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); box-sizing: border-box; }
        .img-header { width: 100%; height: 380px; object-fit: cover; border-radius: 10px; margin-bottom: 25px; }
        
        /* Estilo para los cuadros de la derecha */
        .sidebar { flex: 1; display: flex; flex-direction: column; gap: 20px; }
        
        .side-card { 
            background: white; 
            padding: 25px; 
            border-radius: 15px; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.05); 
            border-left: 4px solid #3498db; 
        }

        .horario-item { margin-bottom: 12px; border-bottom: 1px solid #f1f1f1; padding-bottom: 8px; }
        .horario-item b { color: #3498db; font-size: 0.9rem; display: block; }
        
        /* Cuadro de Ubicación */
        .location-card { border-left-color: #4285F4; text-align: center; }
        .btn-maps {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            background: #4285F4;
            color: white;
            text-decoration: none;
            padding: 12px;
            border-radius: 8px;
            font-weight: bold;
            margin-top: 15px;
            transition: 0.3s;
        }
        .btn-maps:hover { background: #3367D6; }

        @media (max-width: 900px) {
            .container { flex-direction: column; }
            .info-80 { width: 100%; }
        }
    </style>
</head>
<body>

<div class="container">
    <main class="info-80">
        <?php if(!empty($info->imagen)): ?>
            <img src="<?php echo $info->imagen; ?>" class="img-header" alt="Portada">
        <?php endif; ?>
        
        <h1 style="color:#2c3e50; border-bottom:3px solid #3498db; display:inline-block; margin-bottom:20px;">
            <?php echo htmlspecialchars($info->titulo); ?>
        </h1>
        <div style="line-height:1.8; color:#444; text-align: justify;">
            <?php echo nl2br(htmlspecialchars($info->contenido)); ?>
        </div>
    </main>

    <aside class="sidebar">
        
        <div class="side-card">
            <h3 style="color:#2c3e50; margin-top:0;"> Horarios</h3>
            <?php 
            $stmt_h = $pdo->query("SELECT * FROM horarios ORDER BY id DESC LIMIT 5");
            while ($h = $stmt_h->fetch()) {
                echo "<div class='horario-item'>";
                echo "<b>" . htmlspecialchars($h->actividad) . "</b>";
                echo "<small style='color:#7f8c8d;'>" . htmlspecialchars($h->dia) . " | " . date("g:i A", strtotime($h->hora)) . "</small>";
                echo "</div>";
            }
            ?>
        </div>

        <div class="side-card location-card">
            <h3 style="color:#2c3e50; margin-top:0;"> Ubicación</h3>
            <p style="font-size: 0.85rem; color: #7f8c8d;">Visítanos en nuestra sede parroquial:</p>
            
            <a href="https://share.google/QsjJVaoFdVh5ePUBh" target="_blank" class="btn-maps">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="white">
                    <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                </svg>
                Google Maps
            </a>
        </div>

    </aside>
</div>

</body>
</html>