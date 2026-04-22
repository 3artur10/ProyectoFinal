<?php
$host = '127.0.0.1'; // Usar IP en lugar de localhost es más rápido y estable
$db   = 'sistema_parroquia';
$user = 'root';
$pass = '';
$port = '8081'; // Puerto por defecto de MySQL
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;port=$port;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
    PDO::ATTR_EMULATE_PREPARES   => false,
    // Este tiempo de espera evita que la página se quede cargando infinito
    PDO::ATTR_TIMEOUT            => 5, 
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
     // Esto te dirá el error real sin que la página colapse
     die("Error crítico de conexión: " . $e->getMessage());
}
?>