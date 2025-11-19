<?php
require_once 'config.php';
requireAdmin();

header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
$action = $input['action'] ?? '';

$conn = getConnection();

try {
    switch($action) {
        case 'cambiar_estado':
            $id = (int)($input['id'] ?? 0);
            $estado = $input['estado'] ?? '';
            
            if(!in_array($estado, ['pendiente', 'aceptada', 'rechazada', 'completada'])) {
                throw new Exception('Estado no válido');
            }
            
            $stmt = $conn->prepare("UPDATE reservaciones SET estado = ? WHERE id = ?");
            $stmt->execute([$estado, $id]);
            
            echo json_encode(['success' => true, 'message' => 'Estado actualizado']);
            break;
            
        case 'eliminar_reserva':
            $id = (int)($input['id'] ?? 0);
            
            $stmt = $conn->prepare("DELETE FROM reservaciones WHERE id = ?");
            $stmt->execute([$id]);
            
            echo json_encode(['success' => true, 'message' => 'Reserva eliminada']);
            break;
            
        case 'guardar_servicio':
            $id = (int)($input['id'] ?? 0);
            $nombre = cleanInput($input['nombre'] ?? '');
            $descripcion = cleanInput($input['descripcion'] ?? '');
            $precio = (float)($input['precio'] ?? 0);
            
            if(empty($nombre) || $precio <= 0) {
                throw new Exception('Datos incompletos');
            }
            
            if($id > 0) {
                $stmt = $conn->prepare("UPDATE servicios SET nombre = ?, descripcion = ?, precio = ? WHERE id = ?");
                $stmt->execute([$nombre, $descripcion, $precio, $id]);
            } else {
                $stmt = $conn->prepare("INSERT INTO servicios (nombre, descripcion, precio) VALUES (?, ?, ?)");
                $stmt->execute([$nombre, $descripcion, $precio]);
            }
            
            echo json_encode(['success' => true, 'message' => 'Servicio guardado']);
            break;
            
            case 'eliminar_servicio':
                $id = (int)($input['id'] ?? 0);
                
                // Eliminar permanentemente
                $stmt = $conn->prepare("DELETE FROM servicios WHERE id = ?");
                $stmt->execute([$id]);
                
                echo json_encode(['success' => true, 'message' => 'Servicio eliminado']);
                break;
            
        case 'guardar_estilista':
            $id = (int)($input['id'] ?? 0);
            $nombre = cleanInput($input['nombre'] ?? '');
            $especialidad = cleanInput($input['especialidad'] ?? '');
            
            if(empty($nombre)) {
                throw new Exception('El nombre es obligatorio');
            }
            
            if($id > 0) {
                $stmt = $conn->prepare("UPDATE estilistas SET nombre_completo = ?, especialidad = ? WHERE id = ?");
                $stmt->execute([$nombre, $especialidad, $id]);
            } else {
                $stmt = $conn->prepare("INSERT INTO estilistas (nombre_completo, especialidad) VALUES (?, ?)");
                $stmt->execute([$nombre, $especialidad]);
            }
            
            echo json_encode(['success' => true, 'message' => 'Estilista guardada']);
            break;
            
        case 'eliminar_estilista':
            $id = (int)($input['id'] ?? 0);
            
            $stmt = $conn->prepare("UPDATE estilistas SET activo = FALSE WHERE id = ?");
            $stmt->execute([$id]);
            
            echo json_encode(['success' => true, 'message' => 'Estilista eliminada']);
            break;
            
        case 'guardar_configuracion':
            $clave = cleanInput($input['clave'] ?? '');
            $valor = cleanInput($input['valor'] ?? '');
            
            if(empty($clave)) {
                throw new Exception('Clave no válida');
            }
            
            $stmt = $conn->prepare("INSERT INTO configuracion (clave, valor) VALUES (?, ?) 
                                   ON DUPLICATE KEY UPDATE valor = ?");
            $stmt->execute([$clave, $valor, $valor]);
            
            echo json_encode(['success' => true, 'message' => 'Configuración guardada']);
            break;
            
        default:
            throw new Exception('Acción no válida');
    }
    
} catch(Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>