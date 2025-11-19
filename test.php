<?php
require_once 'config.php';

try {
    $conn = getConnection();
    $stmt = $conn->prepare("SELECT * FROM administradores WHERE email = ?");
    $stmt->execute(['elianevasquez58@gmail.com']);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);
    
    echo "<h2>Datos en la base de datos:</h2>";
    echo "<pre>";
    print_r($admin);
    echo "</pre>";
    
    echo "<hr>";
    echo "<h2>Prueba de login:</h2>";
    
    $password_ingresado = 'liane-mv25';
    
    if ($admin && $password_ingresado === $admin['password']) {
        echo "✅ LOGIN CORRECTO";
    } else {
        echo "❌ LOGIN INCORRECTO<br>";
        echo "Password en BD: '" . $admin['password'] . "'<br>";
        echo "Password ingresado: '" . $password_ingresado . "'<br>";
    }
    
} catch(Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
?>