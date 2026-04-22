<?php 
require 'db.php'; 
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') { header("Location: login.php"); exit(); }
include 'nav.php'; 
?>

<div style="max-width: 1000px; margin: 40px auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h2>Gestión de Eventos</h2>
        <a href="admin_eventos.php" style="background:#27ae60; color:white; padding:10px 15px; border-radius:5px; text-decoration:none; font-weight:bold;">+ Nuevo Evento</a>
    </div>

    <table width="100%" style="border-collapse: collapse; margin-top: 20px;">
        <thead>
            <tr style="background: #34495e; color: white;">
                <th style="padding:12px;">Imagen</th>
                <th>Título</th>
                <th>Descripción</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $stmt = $pdo->query("SELECT * FROM eventos ORDER BY fecha_creacion DESC");
            while ($e = $stmt->fetch()) {
                echo "<tr style='border-bottom: 1px solid #eee;'>";
                echo "<td><img src='{$e->imagen}' width='80' style='border-radius:5px; margin:5px;'></td>";
                echo "<td><b>" . htmlspecialchars($e->titulo) . "</b></td>";
                echo "<td>" . substr(htmlspecialchars($e->descripcion), 0, 80) . "...</td>";
                echo "<td>
                        <a href='editar_evento.php?id={$e->id}' style='color:#3498db; text-decoration:none;'>Editar</a> | 
                        <a href='eliminar_evento.php?id={$e->id}' style='color:#e74c3c; text-decoration:none;' onclick='return confirm(\"¿Borrar evento?\")'>Eliminar</a>
                      </td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</div>