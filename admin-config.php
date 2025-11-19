<?php
require_once 'config.php';
requireAdmin();

$conn = getConnection();
$stmt = $conn->query("SELECT * FROM configuracion");
$configuraciones = [];
while($row = $stmt->fetch()) {
    $configuraciones[$row['clave']] = $row['valor'];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configuración - Beauty Style</title>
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

        .content-card h2 {
            color: #8B4789;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-group {
            margin-bottom: 25px;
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

        .form-group small {
            display: block;
            margin-top: 5px;
            color: #999;
            font-size: 0.9em;
        }

        .btn-save {
            padding: 12px 30px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1em;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-save:hover {
            background: #218838;
        }

        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: none;
        }

        .alert.success {
            background: #D4EDDA;
            color: #155724;
            border: 1px solid #C3E6CB;
        }

        .alert.error {
            background: #F8D7DA;
            color: #721C24;
            border: 1px solid #F5C6CB;
        }

        .alert.show {
            display: block;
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
            <a href="admin-servicios.php" class="menu-item">
                <i class="fas fa-concierge-bell"></i>
                <span>Servicios</span>
            </a>
            <a href="admin-estilistas.php" class="menu-item">
                <i class="fas fa-users"></i>
                <span>Personal</span>
            </a>
            <a href="admin-config.php" class="menu-item active">
                <i class="fas fa-cog"></i>
                <span>Configuración</span>
            </a>
        </nav>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <h1><i class="fas fa-cog"></i> Configuración del Sitio</h1>
            <a href="logout.php" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
            </a>
        </div>

        <div class="alert" id="alert"></div>

        <div class="content-card">
            <h2><i class="fas fa-phone"></i> Información de Contacto</h2>
            <form id="formContacto">
                <div class="form-group">
                    <label for="telefono">Teléfono de Contacto</label>
                    <input type="text" id="telefono" value="<?php echo htmlspecialchars($configuraciones['telefono'] ?? ''); ?>" placeholder="+ 59177372040">
                    <small>Número de teléfono que aparecerá en el sitio</small>
                </div>

                <div class="form-group">
                    <label for="whatsapp">WhatsApp (con código de país)</label>
                    <input type="text" id="whatsapp" value="<?php echo htmlspecialchars($configuraciones['whatsapp'] ?? ''); ?>" placeholder="59177372040">
                    <small>Número de WhatsApp con código de país (591 para Bolivia)</small>
                </div>

                <div class="form-group">
                    <label for="direccion">Dirección</label>
                    <input type="text" id="direccion" value="<?php echo htmlspecialchars($configuraciones['direccion'] ?? ''); ?>" placeholder="Av.centeno/atras del mercado 12 de marzo">
                </div>

                <div class="form-group">
                    <label for="horario">Horario de Atención</label>
                    <input type="text" id="horario" value="<?php echo htmlspecialchars($configuraciones['horario'] ?? ''); ?>" placeholder="Lunes a Sábado: 9:00 AM - 7:00 PM">
                </div>

                <button type="button" class="btn-save" onclick="guardarContacto()">
                    <i class="fas fa-save"></i> Guardar Cambios
                </button>
            </form>
        </div>

        <div class="content-card">
            <h2><i class="fas fa-share-alt"></i> Redes Sociales</h2>
            <form id="formRedes">
                <div class="form-group">
                    <label for="facebook">URL de Facebook</label>
                    <input type="url" id="facebook" value="<?php echo htmlspecialchars($configuraciones['facebook'] ?? ''); ?>" placeholder="https://facebook.com/beautystyle">
                    <small>Página completa de Facebook (incluye https://)</small>
                </div>

                <div class="form-group">
                    <label for="instagram">URL de Instagram</label>
                    <input type="url" id="instagram" value="<?php echo htmlspecialchars($configuraciones['instagram'] ?? ''); ?>" placeholder="https://instagram.com/beautystyle">
                    <small>Perfil completo de Instagram (incluye https://)</small>
                </div>

                <button type="button" class="btn-save" onclick="guardarRedes()">
                    <i class="fas fa-save"></i> Guardar Cambios
                </button>
            </form>
        </div>

        <div class="content-card">
            <h2><i class="fas fa-user-shield"></i> Cambiar Contraseña</h2>
            <form id="formPassword">
                <div class="form-group">
                    <label for="password_actual">Contraseña Actual</label>
                    <input type="password" id="password_actual" placeholder="••••••••">
                </div>

                <div class="form-group">
                    <label for="password_nueva">Nueva Contraseña</label>
                    <input type="password" id="password_nueva" placeholder="••••••••">
                    <small>Mínimo 6 caracteres</small>
                </div>

                <div class="form-group">
                    <label for="password_confirmar">Confirmar Nueva Contraseña</label>
                    <input type="password" id="password_confirmar" placeholder="••••••••">
                </div>

                <button type="button" class="btn-save" onclick="cambiarPassword()">
                    <i class="fas fa-key"></i> Cambiar Contraseña
                </button>
            </form>
        </div>
    </div>

    <script>
        function mostrarAlerta(mensaje, tipo) {
            const alert = document.getElementById('alert');
            alert.textContent = mensaje;
            alert.className = 'alert ' + tipo + ' show';
            
            setTimeout(() => {
                alert.classList.remove('show');
            }, 5000);
            
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function guardarConfiguracion(clave, valor) {
            return fetch('admin-acciones.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ 
                    action: 'guardar_configuracion', 
                    clave: clave, 
                    valor: valor 
                })
            }).then(response => response.json());
        }

        async function guardarContacto() {
            const telefono = document.getElementById('telefono').value;
            const whatsapp = document.getElementById('whatsapp').value;
            const direccion = document.getElementById('direccion').value;
            const horario = document.getElementById('horario').value;

            try {
                await guardarConfiguracion('telefono', telefono);
                await guardarConfiguracion('whatsapp', whatsapp);
                await guardarConfiguracion('direccion', direccion);
                await guardarConfiguracion('horario', horario);
                
                mostrarAlerta('Información de contacto guardada exitosamente', 'success');
            } catch(error) {
                mostrarAlerta('Error al guardar la configuración', 'error');
            }
        }

        async function guardarRedes() {
            const facebook = document.getElementById('facebook').value;
            const instagram = document.getElementById('instagram').value;

            try {
                await guardarConfiguracion('facebook', facebook);
                await guardarConfiguracion('instagram', instagram);
                
                mostrarAlerta('Redes sociales guardadas exitosamente', 'success');
            } catch(error) {
                mostrarAlerta('Error al guardar las redes sociales', 'error');
            }
        }

        function cambiarPassword() {
            const actual = document.getElementById('password_actual').value;
            const nueva = document.getElementById('password_nueva').value;
            const confirmar = document.getElementById('password_confirmar').value;

            if(!actual || !nueva || !confirmar) {
                mostrarAlerta('Por favor, completa todos los campos', 'error');
                return;
            }

            if(nueva.length < 6) {
                mostrarAlerta('La nueva contraseña debe tener al menos 6 caracteres', 'error');
                return;
            }

            if(nueva !== confirmar) {
                mostrarAlerta('Las contraseñas no coinciden', 'error');
                return;
            }

            fetch('admin-cambiar-password.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ 
                    password_actual: actual,
                    password_nueva: nueva
                })
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    mostrarAlerta('Contraseña cambiada exitosamente', 'success');
                    document.getElementById('formPassword').reset();
                } else {
                    mostrarAlerta(data.message, 'error');
                }
            })
            .catch(() => {
                mostrarAlerta('Error al cambiar la contraseña', 'error');
            });
        }
    </script>
</body>
</html>