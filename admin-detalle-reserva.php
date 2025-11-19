<?php
require_once 'config.php';
requireAdmin();

header('Content-Type: application/json');

$id = (int)($_GET['id'] ?? 0);

if($id <= 0) {
    echo json_encode(['success' => false, 'message' => 'ID no válido']);
    exit();
}

$conn = getConnection();

try {
    $stmt = $conn->prepare("
        SELECT r.*, s.nombre as servicio_nombre, s.precio as servicio_precio,
               e.nombre_completo as estilista_nombre
        FROM reservaciones r
        LEFT JOIN servicios s ON r.servicio_id = s.id
        LEFT JOIN estilistas e ON r.estilista_id = e.id
        WHERE r.id = ?
    ");
    $stmt->execute([$id]);
    $reserva = $stmt->fetch();
    
    if(!$reserva) {
        throw new Exception('Reservación no encontrada');
    }
    
    // Formatear datos
    $reserva['fecha_formato'] = date('d/m/Y', strtotime($reserva['fecha_cita']));
    $reserva['hora_formato'] = date('H:i', strtotime($reserva['hora_cita']));
    $reserva['fecha_registro_formato'] = date('d/m/Y H:i', strtotime($reserva['fecha_registro']));
    $reserva['estado_formato'] = ucfirst($reserva['estado']);
    $reserva['servicio_precio'] = number_format($reserva['servicio_precio'], 2);
    
    echo json_encode(['success' => true, 'reserva' => $reserva]);
    
} catch(Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>