<?php 
require 'db.php'; 
include 'nav.php'; 

// BLOQUEO DE SEGURIDAD: Si no es admin, lo saca de la página
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Administración</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; margin: 0; }
        .admin-container { max-width: 1000px; margin: 50px auto; padding: 20px; text-align: center; }
        .grid-admin { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 25px; margin-top: 30px; }
        .admin-card { 
            background: white; 
            padding: 30px; 
            border-radius: 15px; 
            box-shadow: 0 10px 20px rgba(0,0,0,0.05); 
            transition: transform 0.3s;
        }
        .admin-card:hover { transform: translateY(-5px); }
        .admin-card h3 { color: #2c3e50; margin-bottom: 15px; }
        .btn-admin { 
            display: inline-block; 
            padding: 12px 25px; 
            background: #3498db; 
            color: white; 
            text-decoration: none; 
            border-radius: 8px; 
            font-weight: bold; 
        }
        .btn-admin.green { background: #2ecc71; }
        .btn-admin.orange { background: #e67e22; }
    </style>
</head>
<body>

<div class="admin-container">
    <h1> Panel de Control Administrativo</h1>
    <p>Bienvenido, administrador. Desde aquí puedes gestionar toda la plataforma.</p>

    <div class="grid-admin">
        <div class="admin-card">
            <h3>Horarios</h3>
            <p>Agregar, modificar o eliminar los horarios de actividades.</p>
            <a href="admin_horarios.php" class="btn-admin">Gestionar Horarios</a>
        </div>

        <div class="admin-card">
            <h3>Contenido Inicio</h3>
            <p>Cambia el título y el texto de bienvenida de la página principal.</p>
            <a href="admin_info.php" class="btn-admin orange">Editar Textos</a>
        </div>

        <div class="admin-card">
            <h3>Inscripciones</h3>
            <p>Revisa la lista completa de jóvenes inscritos en catequesis.</p>
            <a href="admin_lista_catequesis.php" class="btn-admin green">Ver Inscritos</a>
        </div>
        <div class="admin-card">
            <h3>Eventos</h3>
            <p>Publicar, modificar o eliminar eventos y noticias con imágenes.</p>
            <a href="admin_gestion_eventos.php" class="btn-admin orange">Gestionar Eventos</a>
        </div>
    </div>
</div>

</body>
</html>