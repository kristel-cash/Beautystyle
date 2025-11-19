<?php
require_once 'config.php';
requireAdmin();

$conn = getConnection();

// Filtros
$filtro_estado = $_GET['estado'] ?? 'todos';
$filtro_fecha = $_GET['fecha'] ?? '';

$where = "WHERE 1=1";
$params = [];

if($filtro_estado !== 'todos') {
    $where .= " AND r.estado = ?";
    $params[] = $filtro_estado;
}

if(!empty($filtro_fecha)) {
    $where .= " AND r.fecha_cita = ?";
    $params[] = $filtro_fecha;
}

$stmt = $conn->prepare("
    SELECT r.*, s.nombre as servicio_nombre, s.precio as servicio_precio,
           e.nombre_completo as estilista_nombre
    FROM reservaciones r
    LEFT JOIN servicios s ON r.servicio_id = s.id
    LEFT JOIN estilistas e ON r.estilista_id = e.id
    $where
    ORDER BY r.fecha_cita DESC, r.hora_cita DESC
");
$stmt->execute($params);
$reservaciones = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Reservaciones - Beauty Style</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #F5F7FA;
            color: #333;
        }

        .sidebar {
            width: 260px;
            height: 100vh;
            background: linear-gradient(180deg, #8B4789 0%, #B5A8D9 100%);
            position: fixed;
            left: 0;
            top: 0;
            color: white;
            overflow-y: auto;
        }

        .sidebar-header {
            padding: 30px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.2);
        }

        .sidebar-header h2 {
            font-size: 1.5em;
            margin-bottom: 5px;
        }

        .sidebar-menu {
            padding: 20px 0;
        }

        .menu-item {
            padding: 15px 25px;
            display: flex;
            align-items: center;
            gap: 15px;
            color: white;
            text-decoration: none;
            transition: background 0.3s;
        }

        .menu-item:hover, .menu-item.active {
            background: rgba(255,255,255,0.15);
        }

        .main-content {
            margin-left: 260px;
            padding: 30px;
        }

        .top-bar {
            background: white;
            padding: 20px 30px;
            border-radius: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .top-bar h1 {
            color: #8B4789;
            font-size: 1.8em;
        }

        .logout-btn {
            padding: 10px 20px;
            background: #8B4789;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .content-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .filters {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .filter-group label {
            font-weight: 600;
            color: #5A4A5B;
            font-size: 0.9em;
        }

        .filter-group select,
        .filter-group input {
            padding: 10px 15px;
            border: 2px solid #E5D4FF;
            border-radius: 8px;
            font-size: 1em;
        }

        .btn-filter {
            padding: 10px 20px;
            background: #8B4789;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            align-self: flex-end;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: #F8F9FA;
        }

        th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #5A4A5B;
            border-bottom: 2px solid #E5D4FF;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #f0f0f0;
        }

        tbody tr:hover {
            background: #F8F9FA;
        }

        .badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85em;
            font-weight: 600;
            display: inline-block;
        }

        .badge.pendiente {
            background: #FFF3CD;
            color: #856404;
        }

        .badge.aceptada {
            background: #D4EDDA;
            color: #155724;
        }

        .badge.rechazada {
            background: #F8D7DA;
            color: #721C24;
        }

        .badge.completada {
            background: #CCE5FF;
            color: #004085;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 8px 15px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.9em;
            transition: transform 0.2s;
        }

        .btn:hover {
            transform: scale(1.05);
        }

        .btn-success {
            background: #28a745;
            color: white;
        }

        .btn-danger {
            background: #dc3545;
            color: white;
        }

        .btn-info {
            background: #17a2b8;
            color: white;
        }

        .btn-warning {
            background: #ffc107;
            color: #333;
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            align-items: center;
            justify-content: center;
        }

        .modal.show {
            display: flex;
        }

        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 15px;
            max-width: 500px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #E5D4FF;
        }

        .modal-header h2 {
            color: #8B4789;
        }

        .close-modal {
            font-size: 1.5em;
            cursor: pointer;
            color: #999;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .detail-label {
            font-weight: 600;
            color: #5A4A5B;
        }

        .detail-value {
            color: #666;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main-content {
                margin-left: 0;
            }

            table {
                font-size: 0.85em;
            }

            .filters {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <h2>Beauty Style</h2>
            <p>Panel de Administración</p>
        </div>
        <nav class="sidebar-menu">
            <a href="admin-panel.php" class="menu-item">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
            <a href="admin-reservaciones.php" class="menu-item active">
                <i class="fas fa-calendar-check"></i>
                <span>Reservaciones</span>
            </a>
            <a href="admin-servicios.php" class="menu-item">
                <i class="fas fa-concierge-bell"></i>
                <span>Servicios</span>
            </a>
            <a href="admin-estilistas.php" class="menu-item">
                <i class="fas fa-users"></i>
                <span>Personal</span>
            </a>
            <a href="admin-config.php" class="menu-item">
                <i class="fas fa-cog"></i>
                <span>Configuración</span>
            </a>
        </nav>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <h1><i class="fas fa-calendar-check"></i> Gestión de Reservaciones</h1>
            <a href="logout.php" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
            </a>
        </div>

        <div class="content-card">
            <form method="GET" class="filters">
                <div class="filter-group">
                    <label>Estado</label>
                    <select name="estado">
                        <option value="todos" <?php echo $filtro_estado === 'todos' ? 'selected' : ''; ?>>Todos</option>
                        <option value="pendiente" <?php echo $filtro_estado === 'pendiente' ? 'selected' : ''; ?>>Pendiente</option>
                        <option value="aceptada" <?php echo $filtro_estado === 'aceptada' ? 'selected' : ''; ?>>Aceptada</option>
                        <option value="rechazada" <?php echo $filtro_estado === 'rechazada' ? 'selected' : ''; ?>>Rechazada</option>
                        <option value="completada" <?php echo $filtro_estado === 'completada' ? 'selected' : ''; ?>>Completada</option>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label>Fecha</label>
                    <input type="date" name="fecha" value="<?php echo htmlspecialchars($filtro_fecha); ?>">
                </div>
                
                <button type="submit" class="btn-filter">
                    <i class="fas fa-filter"></i> Filtrar
                </button>
            </form>

            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Cliente</th>
                            <th>Celular</th>
                            <th>Fecha/Hora</th>
                            <th>Servicio</th>
                            <th>Precio</th>
                            <th>Estilista</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($reservaciones as $reserva): ?>
                        <tr>
                            <td>#<?php echo $reserva['id']; ?></td>
                            <td><?php echo htmlspecialchars($reserva['nombre_cliente']); ?></td>
                            <td>
                                <a href="https://wa.me/591<?php echo $reserva['celular']; ?>" target="_blank" style="color: #25D366;">
                                    <i class="fab fa-whatsapp"></i> <?php echo htmlspecialchars($reserva['celular']); ?>
                                </a>
                            </td>
                            <td>
                                <?php 
                                echo date('d/m/Y', strtotime($reserva['fecha_cita'])) . '<br>';
                                echo date('H:i', strtotime($reserva['hora_cita']));
                                ?>
                            </td>
                            <td><?php echo htmlspecialchars($reserva['servicio_nombre']); ?></td>
                            <td>Bs <?php echo number_format($reserva['servicio_precio'], 2); ?></td>
                            <td><?php echo htmlspecialchars($reserva['estilista_nombre']); ?></td>
                            <td>
                                <span class="badge <?php echo $reserva['estado']; ?>">
                                    <?php echo ucfirst($reserva['estado']); ?>
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <?php if($reserva['estado'] == 'pendiente'): ?>
                                    <button class="btn btn-success" onclick="cambiarEstado(<?php echo $reserva['id']; ?>, 'aceptada')" title="Aceptar">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <button class="btn btn-danger" onclick="cambiarEstado(<?php echo $reserva['id']; ?>, 'rechazada')" title="Rechazar">
                                        <i class="fas fa-times"></i>
                                    </button>
                                    <?php endif; ?>
                                    <?php if($reserva['estado'] == 'aceptada'): ?>
                                    <button class="btn btn-info" onclick="cambiarEstado(<?php echo $reserva['id']; ?>, 'completada')" title="Marcar completada">
                                        <i class="fas fa-check-double"></i>
                                    </button>
                                    <?php endif; ?>
                                    <button class="btn btn-secondary" onclick="verDetalle(<?php echo $reserva['id']; ?>)" title="Ver detalle">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-warning" onclick="eliminarReserva(<?php echo $reserva['id']; ?>)" title="Eliminar">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($reservaciones)): ?>
                        <tr>
                            <td colspan="9" style="text-align: center; padding: 30px; color: #999;">
                                No hay reservaciones que coincidan con los filtros
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Detalle -->
    <div id="modalDetalle" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Detalle de Reservación</h2>
                <span class="close-modal" onclick="cerrarModal()">&times;</span>
            </div>
            <div id="detalleContenido"></div>
        </div>
    </div>

    <script>
        function cambiarEstado(id, estado) {
    fetch('admin-acciones.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'cambiar_estado', id: id, estado: estado })
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    });
}

        function eliminarReserva(id) {
            if(!confirm('¿Estás seguro de eliminar esta reserva? Esta acción no se puede deshacer.')) return;

            fetch('admin-acciones.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'eliminar_reserva', id: id })
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            });
        }

        function verDetalle(id) {
            fetch('admin-detalle-reserva.php?id=' + id)
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    const r = data.reserva;
                    document.getElementById('detalleContenido').innerHTML = `
                        <div class="detail-row">
                            <span class="detail-label">ID:</span>
                            <span class="detail-value">#${r.id}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Cliente:</span>
                            <span class="detail-value">${r.nombre_cliente}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Celular:</span>
                            <span class="detail-value">${r.celular}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Fecha:</span>
                            <span class="detail-value">${r.fecha_formato}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Hora:</span>
                            <span class="detail-value">${r.hora_formato}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Servicio:</span>
                            <span class="detail-value">${r.servicio_nombre}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Precio:</span>
                            <span class="detail-value">Bs ${r.servicio_precio}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Estilista:</span>
                            <span class="detail-value">${r.estilista_nombre}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Estado:</span>
                            <span class="detail-value"><span class="badge ${r.estado}">${r.estado_formato}</span></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Registrado:</span>
                            <span class="detail-value">${r.fecha_registro_formato}</span>
                        </div>
                    `;
                    document.getElementById('modalDetalle').classList.add('show');
                } else {
                    alert('Error al cargar el detalle');
                }
            });
        }

        function cerrarModal() {
            document.getElementById('modalDetalle').classList.remove('show');
        }

        // Cerrar modal al hacer clic fuera
        window.onclick = function(event) {
            const modal = document.getElementById('modalDetalle');
            if (event.target == modal) {
                cerrarModal();
            }
        }
    </script>
</body>
</html>