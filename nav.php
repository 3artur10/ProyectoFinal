<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
// Si no hay sesión, redirigir al login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<nav style="background: #2c3e50; padding: 15px; display: flex; justify-content: space-between; align-items: center; font-family: sans-serif; color: white;">
    <div style="display: flex; gap: 20px;">
        <a href="index.php" style="color: white; text-decoration: none; font-weight: bold;">Inicio</a>
        <a href="catequesis.php" style="color: white; text-decoration: none;">Catequesis</a>
        <a href="horarios.php" style="color: white; text-decoration: none;">Horarios</a>
        <a href="eventos.php" style="color: white; text-decoration: none;">Eventos</a>
        
        <?php if ($_SESSION['rol'] === 'admin'): ?>
            <a href="gestion_admin.php" style="color: #f1c40f; text-decoration: none; font-weight: bold;"> PANEL CONTROL</a>
        <?php endif; ?>
    </div>
    <div>
        <span>Hola, <b><?php echo $_SESSION['username']; ?></b> (<?php echo $_SESSION['rol']; ?>)</span>
        <a href="logout.php" style="margin-left: 15px; color: #e74c3c; text-decoration: none; font-weight: bold;">Salir</a>
    </div>
</nav>