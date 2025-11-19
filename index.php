<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beauty Style - Salón de Belleza</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #FFE5E5 0%, #FFD6E8 50%, #E5D4FF 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            max-width: 800px;
            width: 100%;
            text-align: center;
        }

        .logo-container {
            margin-bottom: 40px;
            animation: fadeInDown 1s ease-out;
        }
        .rotating-phrase{
           Position: relative;
        Min-height: 30px;
     }

        .phrase {
    Opacity: 1;
    Transition: opacity 0.5s ease-in-out;
    Position: absolute;
    Width: 100%;

            
        }
        .phrase{
            position: absolute;
            width: 100%;
            opacity; 3;
            transition: opacity 1s ease-in-out;
            font-size; 1.2em;
            color: #8B4789;
            font-style: italic;
            transform-style: preserve-3d;

        }
        .phrase.active{
            opacity: 1;
            animation: rotateText 3s ease-in-out forwards;
        }
        @keyframes rotaText {
            0%{
                opacity:1;
                transform: rotateX(-90deg);
            }
            20%{
                opacity: 1;
                transform: rotateX(0deg);
            }
            100{
                opacity: 0;
                transform: rotateX(90deg);
            }
        }

        .logo {
            width: 180px;
            height: 180px;
            border-radius: 50%;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
            font-size: 48px;
            color: #FF9ECD;
            font-weight: bold;
        }

        h1 {
            color: #8B4789;
            font-size: 3em;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }

        .tagline {
            color: #9B6B9E;
            font-size: 1.3em;
            margin-bottom: 50px;
            font-style: italic;
        }

        .options-container {
            display: flex;
            gap: 30px;
            justify-content: center;
            flex-wrap: wrap;
            animation: fadeInUp 1s ease-out;
        }

        .option-card {
            background: white;
            border-radius: 20px;
            padding: 50px 40px;
            width: 300px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
            color: inherit;
            display: block;
        }

        .option-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
        }

        .option-card.cliente {
            border-top: 5px solid #FFB3D9;
        }

        .option-card.admin {
            border-top: 5px solid #B5A8D9;
        }

        .option-icon {
            font-size: 4em;
            margin-bottom: 20px;
        }

        .option-card.cliente .option-icon {
            color: #FFB3D9;
        }

        .option-card.admin .option-icon {
            color: #B5A8D9;
        }

        .option-title {
            font-size: 1.8em;
            font-weight: bold;
            margin-bottom: 15px;
            color: #5A4A5B;
        }

        .option-description {
            color: #8B7B8C;
            font-size: 1em;
            line-height: 1.5;
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            h1 {
                font-size: 2em;
            }

            .tagline {
                font-size: 1.1em;
            }

            .logo {
                width: 130px;
                height: 150px;
                display: center;
                align-items: center;
            }

            .logo img {
                width: 100% !important;
                height: 100% !important;
                object-fit: contain !important;
            }

            .option-card {
                width: 100%;
                max-width: 350px;
            }

            .options-container {
                gap: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo-container">
         <img src="logo/logoo.jpg" alt="" style="width: 318px; height: 370px; border-radius: 50%; object-fit: contain; background-color: white; padding: 30px;">
            <h1>¡BIENVENIDOS! </h1>
            <div class="rotating-phrases">
                <p class="phrase "></p>
            </div>
            <p class="tagline">SALON BEAUTY STYLE</p>
            <p class="tagline"> TU BELLEZA NUESTRA PASIÓN</p>

         </div>

         <div class="options-container">
            <a href="cliente.php" class="option-card cliente">
                <div class="option-icon">✨</div>
                <div class="option-title">Cliente</div>
                <div class="option-description">
                    Reserva tu cita y descubre nuestros servicios de belleza
                </div>
            </a>

            <a href="admin-login.php" class="option-card admin">
                <div class="option-icon">🔐</div>
                <div class="option-title">Administrador</div>
                <img src="C:\xampp\htdocs\tokito-salon\im\lifttin de cejas.jpg" alt="">
                <div class="option-description">
                    Accede al panel de gestión de citas y servicios
                </div>
            </a>
        </div>
    </div>

    <script>
document.addEventListener('DOMContentLoaded', function() {
    const phrase = document.querySelectorAll('.phrase');
    let currentIndex = 0;
    
    function rotatePhrases() {
        phrase[currentIndex].classList.remove('active');
        currentIndex = (currentIndex + 1) % phrase.length;
        phrase[currentIndex].classList.add('active');
    }
    
    setInterval(rotatePhrase, 3000);
    phrase[0].classList.add('active');
});
</script>
<script>
Const frases = document.querySelectorAll(‘.phrase’);
Let indiceActual = 0;

// Mostrar solo la primera frase al inicio
Frases.forEach((frase, index) => {
    Frase.style.display = index === 0 ¿ ‘block’ : ‘none’;
});

Function rotarFrases() {
    // Ocultar frase actual
    Frases[indiceActual].style.opacity = ‘0’;
    
    setTimeout(() => {
        frases[indiceActual].style.display = ‘none’;
        
        // Siguiente frase
        indiceActual = (indiceActual + 1) % frases.length;
        
        // Mostrar nueva frase
        Frases[indiceActual].style.display = ‘block’;
        setTimeout(() => {
            frases[indiceActual].style.opacity = ‘1’;
        }, 50);
    }, 500);
}

// Rotar cada 3 segundos
setInterval(rotarFrases, 3000);
</script>


</body>
</html>