<?php
require_once 'config.php';
requireAdmin();

header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
$password_actual = $input['password_actual'] ?? '';
$password_nueva = $input['password_nueva'] ?? '';

try {
    if(empty($password_actual) || empty($password_nueva)) {
        throw new Exception('Todos los campos son obligatorios');
    }
    
    if(strlen($password_nueva) < 6) {
        throw new Exception('La nueva contraseña debe tener al menos 6 caracteres');
    }
    
    $conn = getConnection();
    
    // Verificar contraseña actual
    $stmt = $conn->prepare("SELECT password FROM administradores WHERE id = ?");
    $stmt->execute([$_SESSION['admin_id']]);
    $admin = $stmt->fetch();
    
    if(!$admin || !verifyPassword($password_actual, $admin['password'])) {
        throw new Exception('La contraseña actual es incorrecta');
    }
    
    // Actualizar contraseña
    $nueva_hash = hashPassword($password_nueva);
    $stmt = $conn->prepare("UPDATE administradores SET password = ? WHERE id = ?");
    $stmt->execute([$nueva_hash, $_SESSION['admin_id']]);
    
    echo json_encode([
        'success' => true, 
        'message' => 'Contraseña actualizada exitosamente'
    ]);
    
} catch(Exception $e) {
    echo json_encode([
        'success' => false, 
        'message' => $e->getMessage()
    ]);
}
?>