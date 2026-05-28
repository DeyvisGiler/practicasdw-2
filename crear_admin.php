<?php
require_once 'config/database.php';

// Datos del administrador
$username = 'admin';
$plain_password = 'Admin123';

// Generar hash seguro
$password_hash = password_hash($plain_password, PASSWORD_DEFAULT);

try {
    // Verificar si ya existe
    $check = $pdo->prepare("SELECT id FROM admin_users WHERE username = :username");
    $check->execute([':username' => $username]);
    
    if ($check->fetch()) {
        // Actualizar contraseña
        $stmt = $pdo->prepare("UPDATE admin_users SET password_hash = :hash WHERE username = :username");
        $stmt->execute([':hash' => $password_hash, ':username' => $username]);
        echo "✅ Contraseña actualizada para el usuario 'admin'<br>";
    } else {
        // Crear nuevo admin
        $stmt = $pdo->prepare("INSERT INTO admin_users (username, password_hash) VALUES (:username, :hash)");
        $stmt->execute([':username' => $username, ':hash' => $password_hash]);
        echo "✅ Usuario 'admin' creado correctamente<br>";
    }
    
    echo "<strong>Credenciales:</strong><br>";
    echo "Usuario: admin<br>";
    echo "Contraseña: " . $plain_password . "<br>";
    echo "<hr>";
    echo "Hash generado: " . $password_hash . "<br>";
    echo "<br><a href='admin/login.php'>Ir al login</a>";
    
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>