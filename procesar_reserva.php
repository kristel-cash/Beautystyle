<?php
require_once 'config.php';

header('Content-Type: application/json');

try {
    $conn = getConnection();
    
    // Recibir datos del formulario
    $nombre = $_POST['nombre'] ?? '';
    $celular = $_POST['celular'] ?? '';
    $fecha = $_POST['fecha'] ?? '';
    $hora = $_POST['hora'] ?? '';
    $servicio_id = $_POST['servicio'] ?? '';
    $estilista_id = $_POST['estilista'] ?? '';
    
    // Validar que no estén vacíos
    if (empty($nombre) || empty($celular) || empty($fecha) || empty($hora) || empty($servicio_id) || empty($estilista_id)) {
        echo json_encode([
            'success' => false,
            'message' => 'Por favor completa todos los campos requeridos'
        ]);
        exit;
    }
    
    // Verificar si ya existe una reserva para esa fecha, hora y estilista
    $stmt = $conn->prepare("
        SELECT COUNT(*) as total 
        FROM reservaciones 
        WHERE fecha_cita = ? 
        AND hora_cita = ? 
        AND estilista_id = ? 
        AND estado != 'rechazada'
    ");
    $stmt->execute([$fecha, $hora, $estilista_id]);
    $resultado = $stmt->fetch();
    
    if ($resultado['total'] > 0) {
        echo json_encode([
            'success' => false,
            'message' => '⚠️ Lo sentimos, ese horario ya está ocupado. Por favor selecciona otra hora.'
        ]);
        exit;
    }
    
    // Insertar la reserva
    $stmt = $conn->prepare("
        INSERT INTO reservaciones (nombre_cliente, celular, fecha_cita, hora_cita, servicio_id, estilista_id, estado, fecha_registro)
        VALUES (?, ?, ?, ?, ?, ?, 'pendiente', NOW())
    ");
    
    if ($stmt->execute([$nombre, $celular, $fecha, $hora, $servicio_id, $estilista_id])) {
        echo json_encode([
            'success' => true,
            'message' => '✅ ¡Reserva confirmada exitosamente! Nos pondremos en contacto contigo pronto.'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Error al guardar la reserva. Por favor intenta nuevamente.'
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
}
?>