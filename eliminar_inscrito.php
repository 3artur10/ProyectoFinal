<?php
require 'db.php';
session_start();

// Seguridad: Solo admin
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: index.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("DELETE FROM catequesis WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: admin_lista_catequesis.php");
exit();