<?php
// config/database.php
$host = 'sql202.infinityfree.com';
$dbname = 'if0_42036044_portafolio_db';
$username = 'if0_42036044';
$password = 'KR8D3cYpbw2IXsJ';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>