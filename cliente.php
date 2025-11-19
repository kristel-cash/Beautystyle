<?php
require_once 'config.php';

$conn = getConnection();

// Obtener servicios activos
$stmt = $conn->query("SELECT * FROM servicios ORDER BY id ASC");
$servicios = $stmt->fetchAll();

// Obtener estilistas activos
$stmt = $conn->query("SELECT * FROM estilistas ORDER BY nombre_completo");
$estilistas = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Obtener configuración
$stmt = $conn->query("SELECT * FROM configuracion");
$config = [];
while($row = $stmt->fetch()) {
    $config[$row['clave']] = $row['valor'];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beauty Style - Reserva tu Cita</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #FFF5F7 0%, #FFE8F0 100%);
            color: #5A4A5B;
        }

        /* Header */
        header {
            background: linear-gradient(135deg, #FFB3D9 0%, #D5A8E3 100%);
            padding: 15px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        nav {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
        }

        .logo-nav {
            font-size: 1.8em;
            font-weight: bold;
            color: white;
            text-decoration: none;
        }

        nav ul {
            display: flex;
            list-style: none;
            gap: 30px;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: opacity 0.3s;
        }

        nav a:hover {
            opacity: 0.8;
        }

        /* Hero Section */
        .hero {
            text-align: center;
            padding: 80px 20px;
            max-width: 800px;
            margin: 0 auto;
        }

        .logo-hero {
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
            font-size: 60px;
            color: #FF9ECD;
            font-weight: bold;
        }

        .hero h1 {
            font-size: 3em;
            color: #8B4789;
            margin-bottom: 20px;
        }

        .slogan {
            font-size: 1.5em;
            color: #9B6B9E;
            font-style: italic;
            min-height: 50px;
            animation: fadeIn 1s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        /* Secciones */
        section {
            max-width: 1200px;
            margin: 60px auto;
            padding: 0 20px;
        }

        h2 {
            text-align: center;
            font-size: 2.5em;
            color: #8B4789;
            margin-bottom: 40px;
        }

        /* Servicios */
        .servicios-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }

        .servicio-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }

        .servicio-card:hover {
            transform: translateY(-5px);
        }

        .servicio-imagen {
            width: 100%;
            height: 300px;
            background: linear-gradient(135deg, #FFD6E8 0%, #E5D4FF 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2em;
        }
        .servicio-imagen img{
            width:150%
            height: 100%;
            object-fit: cover;
        }

        .servicio-contenido {
            padding: 15px;
            background: white;
            color: #333;
        }

        .servicio-contenido h3 {
            color: white;
            background: linear-gradient(135deg, #8B4789 0%, #B5A8D9 100%);
            padding: 10px 15px;
            border-radius: 10px;
            margin: 0 0 12px 0;
            box-shadow: 0 3px 10px rgba(139, 71, 137, 0.3);
            font-size: 1.1em;
        }

        .servicio-contenido p {
            color: white;
            margin: 0 0 12px 0;
            font-size: 1.1em;
        }

        .servicio-precio {
            font-size: 1.2em;
            font-weight: bold;
            margin: 10px 0 0 0;
            color: white;
            background: linear-gradient(135deg, #FF9ECD 0%, #D5A8E3 100%);
            padding: 8px 15px;
            border-radius: 10px;
            display: inline-block;
            box-shadow: 0 3px 10px rgba(255, 158, 205, 0.3);
        }

        /* Personal */
        .personal-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }

        .personal-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .personal-foto {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            background: linear-gradient(135deg, #FFD6E8 0%, #E5D4FF 100%);
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3em;
            overflow: hidden;
        }
        .personal-foto img{
            width: 100%;
            height: 100;
            object-fit: cover;
            border-radius:50;
        }

        .personal-card h3 {
            color: #8B4789;
            margin-bottom: 10px;
        }

        .personal-card p {
            color: #9B6B9E;
            font-style: italic;
        }

        /* Formulario */
        .form-reserva {
            background: white;
            border-radius: 20px;
            padding: 40px;
            max-width: 600px;
            margin: 0 auto;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #8B4789;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #FFD6E8;
            border-radius: 10px;
            font-size: 1em;
            transition: border-color 0.3s;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #FFB3D9;
        }

        .btn-submit {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #FFB3D9 0%, #D5A8E3 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.2em;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.3s;
        }

        .btn-submit:hover {
            transform: scale(1.02);
        }

        /* Footer */
        footer {
            background: linear-gradient(135deg, #8B4789 0%, #B5A8D9 100%);
            color: white;
            padding: 40px 20px;
            text-align: center;
            margin-top: 80px;
        }

        .social-links {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin: 20px 0;
        }

        .social-links a {
            color: white;
            font-size: 2em;
            transition: transform 0.3s;
        }

        .social-links a:hover {
            transform: scale(1.2);
        }

        .mensaje-exito {
            background: #D4EDDA;
            color: #155724;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: none;
        }

        .mensaje-error {
            background: #F8D7DA;
            color: #721C24;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: none;
        }

        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2em;
            }

            .slogan {
                font-size: 1.2em;
            }

            nav ul {
                flex-direction: column;
                gap: 10px;
            }

            h2 {
                font-size: 2em;
            }
        }
    </style>
</head>
<body>
    <header>
        <nav>
            <a href="index.php" class="logo-nav">¡BIENVENIDOS !</a>
            <ul>
                <li><a href="#inicio">Inicio</a></li>
                <li><a href="#servicios">Servicios</a></li>
                <li><a href="#personal">Personal</a></li>
                <li><a href="#reservar">Reservar</a></li>
            </ul>
        </nav>
    </header>

    <section id="inicio" class="hero">
    <div class="logo-container">
         <img src="logo/logoo.jpg" alt="" style="width: 318px; height: 370px; border-radius: 50%; object-fit: contain; background-color: white; padding: 30px;">
            <h1>Beauty style</h1>
            <h3>Tu belleza nuesatra pasión</h3>
            <h3>Tu estilo, nuestra inspiración</h3>
            <div class="rotating-phrases">
                <p class="phrase "></p>
            </div>
            <p class="tagline"></p>
            <p class="tagline"> </p>

         </div>
    </section>

    <section id="servicios">
        <h2>Nuestros Servicios</h2>
        <div class="servicios-grid">
            <?php 
            $iconos = ['
            ', '🦶', '💄', '💇', '✨', '👁️', '🌸', '✂️'];
            foreach($servicios as $index => $servicio): 
            ?>
            <div class="servicio-card">
                <div class="servicio-imagen">
                    <img src="./im/img/<?php echo $servicio['imagen'];?>" alt="<?php echo $servicio['nombre'];?>">
                    <?php echo $iconos[$index % count($iconos)]; ?>
                </div>

                
                <div class="servicio-contenido">
                    <h3><?php echo htmlspecialchars($servicio['nombre']); ?></h3>
                    <p><?php echo htmlspecialchars($servicio['descripcion']); ?></p>
                    <div class="servicio-precio">Bs <?php echo number_format($servicio['precio'], 2); ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section id="personal">
        <h2>Nuestro Personal</h2>
        <div class="personal-grid">
            <?php 
            $iconosPersonal = ['👩', '👩‍🦰', '👩‍🦱', '👩‍🦳'];
            foreach($estilistas as $index => $estilista): 
            ?>
            <div class="personal-card">
                <div class="personal-foto">
                   <img src="estilistas/<?php echo $estilista['foto']; ?>" alt="<?php echo $estilista['nombre_completo']; ?>">       
                </div>
                <h3><?php echo htmlspecialchars($estilista['nombre_completo']); ?></h3>
                <p><?php echo htmlspecialchars($estilista['especialidad']); ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section id="reservar">
        <h2>Reserva tu Cita</h2>
        <div class="form-reserva">
            <div class="mensaje-exito" id="mensaje-exito">
                ¡Tu reserva ha sido enviada exitosamente! Nos pondremos en contacto contigo pronto.
            </div>
            <div class="mensaje-error" id="mensaje-error"></div>
            
            <form id="form-reservacion" method="POST" action="procesar_reserva.php">
                <div class="form-group">
                    <label for="nombre">Nombre Completo *</label>
                    <input type="text" id="nombre" name="nombre" required>
                </div>

                <div class="form-group">
                    <label for="celular">Número de Celular *</label>
                    <input type="tel" id="celular" name="celular" required placeholder="71234567">
                </div>

                <div class="form-group">
                    <label for="fecha">Fecha de la Cita *</label>
                    <input type="date" id="fecha" name="fecha" required min="<?php echo date('Y-m-d'); ?>">
                </div>

                <div class="form-group">
                    <label for="hora">Hora Deseada *</label>
                    <input type="time" id="hora" name="hora" required min="09:00" max="19:00">
                </div>

                <div class="form-group">
                    <label for="servicio">Servicio *</label>
                    <select id="servicio" name="servicio" required>
                        <option value="">Selecciona un servicio</option>
                        <?php foreach($servicios as $servicio): ?>
                        <option value="<?php echo $servicio['id']; ?>">
                            <?php echo htmlspecialchars($servicio['nombre']) . ' - Bs ' . number_format($servicio['precio'], 2); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="estilista">Estilista Preferida *</label>
                    <select id="estilista" name="estilista" required>
                        <option value="">Selecciona una estilista</option>
                        <?php foreach($estilistas as $estilista): ?>
                        <option value="<?php echo $estilista['id']; ?>">
                            <?php echo htmlspecialchars($estilista['nombre_completo']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit" class="btn-submit">Reservar Cita</button>
            </form>
        </div>
    </section>

    <footer>
        <h3>Contáctanos</h3>
        <div class="social-links">
            <a href="<?php echo $config['facebook'] ?? '#'; ?>" target="_blank"><i class="fab fa-facebook"></i></a>
            <a href="<?php echo $config['instagram'] ?? '#'; ?>" target="_blank"><i class="fab fa-instagram"></i></a>
            <a href="https://wa.me/<?php echo $config['whatsapp'] ?? ''; ?>" target="_blank"><i class="fab fa-whatsapp"></i></a>
        </div>
        <p><i class="fas fa-phone"></i> <?php echo $config['telefono'] ?? ''; ?></p>
        <p><i class="fas fa-map-marker-alt"></i> <?php echo $config['direccion'] ?? ''; ?>
    </footer>

    <script>
// Validación en tiempo real para el campo de nombre
document.getElementById('nombre').addEventListener('input', function(e) {
    this.value = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/g, '');
});

// Validación en tiempo real para el campo de celular
document.getElementById('celular').addEventListener('input', function(e) {
    this.value = this.value.replace(/[^0-9]/g, '');
    if (this.value.length > 8) {
        this.value = this.value.slice(0, 8);
    }
});

// Validación y envío del formulario
document.getElementById('form-reservacion').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const nombre = document.getElementById('nombre').value.trim();
    const celular = document.getElementById('celular').value.trim();
    
    // Validar nombre
    if (nombre.length < 3) {
        mostrarModal(false, 'El nombre debe tener al menos 3 caracteres');
        return false;
    }
    
    if (!/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/.test(nombre)) {
        mostrarModal(false, 'El nombre solo debe contener letras');
        return false;
    }
    
    // Validar celular
    if (celular.length !== 8) {
        mostrarModal(false, 'El celular debe tener exactamente 8 dígitos');
        return false;
    }
    
    if (!/^[0-9]{8}$/.test(celular)) {
        mostrarModal(false, 'El celular solo debe contener números');
        return false;
    }
    
    // Si pasa las validaciones, enviar el formulario
    const formData = new FormData(this);
    
    fetch('procesar_reserva.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        mostrarModal(data.success, data.message);
        
        if (data.success) {
            document.getElementById('form-reservacion').reset();
        }
    })
    .catch(error => {
        mostrarModal(false, 'Error al procesar la reserva. Por favor intenta nuevamente.');
    });
});

function mostrarModal(success, message) {
    const modal = document.createElement('div');
    modal.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        animation: fadeIn 0.3s;
    `;
    
    const modalContent = document.createElement('div');
    modalContent.style.cssText = `
        background: white;
        padding: 30px;
        border-radius: 20px;
        max-width: 400px;
        text-align: center;
        box-shadow: 0 10px 40px rgba(0,0,0,0.3);
        animation: slideIn 0.3s;
    `;
    
    const icon = success ? '✅' : '⚠️';
    const color = success ? '#28a745' : '#dc3545';
    
    modalContent.innerHTML = `
        <div style="font-size: 4em; margin-bottom: 20px;">${icon}</div>
        <h3 style="color: ${color}; margin-bottom: 15px;">
            ${success ? '¡Reserva Confirmada!' : 'Error de Validación'}
        </h3>
        <p style="color: #666; margin-bottom: 25px;">${message}</p>
        <button onclick="this.closest('[style*=fixed]').remove()" style="
            background: linear-gradient(135deg, #FFB3D9 0%, #D5A8E3 100%);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 10px;
            font-size: 1em;
            font-weight: bold;
            cursor: pointer;
        ">Aceptar</button>
    `;
    
    modal.appendChild(modalContent);
    document.body.appendChild(modal);
    
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            modal.remove();
        }
    });
}

const style = document.createElement('style');
style.textContent = `
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    
    @keyframes slideIn {
        from { 
            transform: translateY(-50px);
            opacity: 0;
        }
        to { 
            transform: translateY(0);
            opacity: 1;
        }
    }
`;
document.head.appendChild(style);
</script>

    