<?php
require_once 'config.php';
requireAdmin();

$conn = getConnection();

// Obtener estadísticas
$stmt = $conn->query("SELECT COUNT(*) as total FROM reservaciones WHERE estado = 'pendiente'");
$pendientes = $stmt->fetch()['total'];

$stmt = $conn->query("SELECT COUNT(*) as total FROM reservaciones WHERE estado = 'aceptada'");
$aceptadas = $stmt->fetch()['total'];

$stmt = $conn->query("SELECT COUNT(*) as total FROM reservaciones WHERE fecha_cita = CURDATE()");
$hoy = $stmt->fetch()['total'];

// Obtener reservaciones recientes
$stmt = $conn->query("
    SELECT r.*, s.nombre as servicio_nombre, e.nombre_completo as estilista_nombre
    FROM reservaciones r
    LEFT JOIN servicios s ON r.servicio_id = s.id
    LEFT JOIN estilistas e ON r.estilista_id = e.id
    ORDER BY r.fecha_registro DESC
    LIMIT 10
");
$reservaciones = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - Beauty Style</title>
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

        /* Sidebar */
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

        .sidebar-header p {
            opacity: 0.8;
            font-size: 0.9em;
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

        .menu-item i {
            font-size: 1.2em;
            width: 25px;
        }

        /* Main Content */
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

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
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
            transition: background 0.3s;
        }

        .logout-btn:hover {
            background: #6F3569;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8em;
        }

        .stat-icon.pendiente {
            background: #FFF3CD;
            color: #856404;
        }

        .stat-icon.aceptada {
            background: #D4EDDA;
            color: #155724;
        }

        .stat-icon.hoy {
            background: #CCE5FF;
            color: #004085;
        }

        .stat-info h3 {
            font-size: 2em;
            color: #333;
            margin-bottom: 5px;
        }

        .stat-info p {
            color: #666;
        }

        /* Table */
        .content-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .content-card h2 {
            color: #8B4789;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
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
        }

        .btn {
            padding: 8px 15px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.9em;
            transition: transform 0.2s;
            text-decoration: none;
            display: inline-block;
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

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main-content {
                margin-left: 0;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            table {
                font-size: 0.9em;
            }

            .action-buttons {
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
            <a href="admin-panel.php" class="menu-item active">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
            <a href="admin-reservaciones.php" class="menu-item">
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
            <h1><i class="fas fa-chart-line"></i> Dashboard</h1>
            <div class="user-info">
                <span>Bienvenido, <?php echo htmlspecialchars($_SESSION['admin_nombre']); ?></span>
                <a href="logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i>
                    Cerrar Sesión
                </a>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon pendiente">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $pendientes; ?></h3>
                    <p>Citas Pendientes</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon aceptada">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $aceptadas; ?></h3>
                    <p>Citas Aceptadas</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon hoy">
                    <i class="fas fa-calendar-day"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $hoy; ?></h3>
                    <p>Citas para Hoy</p>
                </div>
            </div>
        </div>

        <div class="content-card">
            <h2>
                <i class="fas fa-list"></i>
                Reservaciones Recientes
            </h2>
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Cliente</th>
                            <th>Celular</th>
                            <th>Fecha/Hora</th>
                            <th>Servicio</th>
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
                            <td><?php echo htmlspecialchars($reserva['celular']); ?></td>
                            <td>
                                <?php 
                                echo date('d/m/Y', strtotime($reserva['fecha_cita'])) . '<br>';
                                echo date('H:i', strtotime($reserva['hora_cita']));
                                ?>
                            </td>
                            <td><?php echo htmlspecialchars($reserva['servicio_nombre']); ?></td>
                            <td><?php echo htmlspecialchars($reserva['estilista_nombre']); ?></td>
                            <td>
                                <span class="badge <?php echo $reserva['estado']; ?>">
                                    <?php echo ucfirst($reserva['estado']); ?>
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <?php if($reserva['estado'] == 'pendiente'): ?>
                                    <button class="btn btn-success" onclick="cambiarEstado(<?php echo $reserva['id']; ?>, 'aceptada')">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <button class="btn btn-danger" onclick="cambiarEstado(<?php echo $reserva['id']; ?>, '
    <?php endif; ?>
     </div>
     </td>
     </tr>
     <?php endforeach;?>
     </tbody>
     </table>
