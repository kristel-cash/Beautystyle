<?php
require_once 'config.php';
requireAdmin();

$conn = getConnection();
$stmt = $conn->query("SELECT * FROM servicios WHERE activo = TRUE ORDER BY nombre");
$servicios = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Servicios - Beauty Style</title>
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
            margin-bottom: 20px;
        }

        .btn-add {
            padding: 12px 25px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1em;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
        }

        .servicios-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }

        .servicio-card {
            border: 2px solid #E5D4FF;
            border-radius: 10px;
            padding: 20px;
            transition: transform 0.3s;
        }

        .servicio-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .servicio-card h3 {
            color: #8B4789;
            margin-bottom: 10px;
        }

        .servicio-card p {
            color: #666;
            margin-bottom: 15px;
            line-height: 1.5;
        }

        .servicio-precio {
            font-size: 1.5em;
            font-weight: bold;
            color: #FF9ECD;
            margin-bottom: 15px;
        }

        .servicio-actions {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 8px 15px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.9em;
            transition: transform 0.2s;
            flex: 1;
        }

        .btn:hover {
            transform: scale(1.05);
        }

        .btn-edit {
            background: #17a2b8;
            color: white;
        }

        .btn-delete {
            background: #dc3545;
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

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #5A4A5B;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #E5D4FF;
            border-radius: 8px;
            font-size: 1em;
            font-family: inherit;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 80px;
        }

        .btn-submit {
            width: 100%;
            padding: 12px;
            background: #8B4789;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1.1em;
            cursor: pointer;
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

            .servicios-grid {
                grid-template-columns: 1fr;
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
            <a href="admin-reservaciones.php" class="menu-item">
                <i class="fas fa-calendar-check"></i>
                <span>Reservaciones</span>
            </a>
            <a href="admin-servicios.php" class="menu-item active">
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
            <h1><i class="fas fa-concierge-bell"></i> Gestión de Servicios</h1>
            <a href="logout.php" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
            </a>
        </div>

        <div class="content-card">
            <button class="btn-add" onclick="nuevoServicio()">
                <i class="fas fa-plus"></i> Agregar Servicio
            </button>

            <div class="servicios-grid">
                <?php foreach($servicios as $servicio): ?>
                <div class="servicio-card">
                    <h3><?php echo htmlspecialchars($servicio['nombre']); ?></h3>
                    <p><?php echo htmlspecialchars($servicio['descripcion']); ?></p>
                    <div class="servicio-precio">Bs <?php echo number_format($servicio['precio'], 2); ?></div>
                    <div class="servicio-actions">
                        <button class="btn btn-edit" onclick='editarServicio(<?php echo json_encode($servicio); ?>)'>
                            <i class="fas fa-edit"></i> Editar
                        </button>
                        <button class="btn btn-delete" onclick="eliminarServicio(<?php echo $servicio['id']; ?>)">
                            <i class="fas fa-trash"></i> Eliminar
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Modal Formulario -->
    <div id="modalServicio" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modalTitulo">Nuevo Servicio</h2>
                <span class="close-modal" onclick="cerrarModal()">&times;</span>
            </div>
            <form id="formServicio" onsubmit="guardarServicio(event)">
                <input type="hidden" id="servicio_id" value="0">
                
                <div class="form-group">
                    <label for="nombre">Nombre del Servicio *</label>
                    <input type="text" id="nombre" required>
                </div>

                <div class="form-group">
                    <label for="descripcion">Descripción</label>
                    <textarea id="descripcion"></textarea>
                </div>

                <div class="form-group">
                    <label for="precio">Precio (Bs) *</label>
                    <input type="number" id="precio" step="0.01" min="0" required>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i> Guardar Servicio
                </button>
            </form>
        </div>
    </div>

    <script>
        function nuevoServicio() {
            document.getElementById('modalTitulo').textContent = 'Nuevo Servicio';
            document.getElementById('servicio_id').value = '0';
            document.getElementById('nombre').value = '';
            document.getElementById('descripcion').value = '';
            document.getElementById('precio').value = '';
            document.getElementById('modalServicio').classList.add('show');
        }

        function editarServicio(servicio) {
            document.getElementById('modalTitulo').textContent = 'Editar Servicio';
            document.getElementById('servicio_id').value = servicio.id;
            document.getElementById('nombre').value = servicio.nombre;
            document.getElementById('descripcion').value = servicio.descripcion;
            document.getElementById('precio').value = servicio.precio;
            document.getElementById('modalServicio').classList.add('show');
        }

        function guardarServicio(event) {
            event.preventDefault();
            
            const data = {
                action: 'guardar_servicio',
                id: parseInt(document.getElementById('servicio_id').value),
                nombre: document.getElementById('nombre').value,
                descripcion: document.getElementById('descripcion').value,
                precio: parseFloat(document.getElementById('precio').value)
            };

            fetch('admin-acciones.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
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

        function eliminarServicio(id) {
            if(!confirm('¿Estás seguro de eliminar este servicio?')) return;

            fetch('admin-acciones.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'eliminar_servicio', id: id })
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

        function cerrarModal() {
            document.getElementById('modalServicio').classList.remove('show');
        }

        window.onclick = function(event) {
            const modal = document.getElementById('modalServicio');
            if (event.target == modal) {
                cerrarModal();
            }
        }
    </script>
</body>
</html>