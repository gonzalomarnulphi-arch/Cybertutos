<?php
session_start();

// Verificar si el usuario ha iniciado sesión
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php"); // Redirigir si no hay sesión
    exit;
}

$nombreUsuario = $_SESSION['nombre'] ?? $_SESSION['usuario'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aprende Ciberseguridad</title>
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --accent-color: #e74c3c;
            --light-color: #ecf0f1;
            --dark-color: #2c3e50;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f7fa;
            color: #333;
        }
        
        .user-tag {
            position: fixed;
            top: 20px;
            right: 20px;
            background-color: var(--secondary-color);
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            font-weight: bold;
            z-index: 1000;
        }
        
        header {
            background-color: var(--primary-color);
            color: white;
            padding: 2rem 0;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .container {
            width: 85%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .main-title {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: white;
        }
        
        .subtitle {
            font-size: 1.2rem;
            color: var(--light-color);
            margin-bottom: 2rem;
        }
        
        .modules-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        
        .module-card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            cursor: pointer;
            text-align: center;
        }
        
        .module-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.15);
        }
        
        .module-card h2 {
            color: var(--primary-color);
            margin-top: 0;
        }
        
        .module-icon {
            font-size: 3rem;
            margin-bottom: 15px;
            color: var(--secondary-color);
        }
        
        .btn {
            display: inline-block;
            padding: 12px 25px;
            margin-top: 15px;
            background: var(--secondary-color);
            color: white;
            border: none;
            border-radius: 30px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
            transition: background 0.3s;
        }
        
        .btn:hover {
            background: var(--primary-color);
        }
        
        .hidden {
            display: none;
        }
        
        .module-content {
            background: white;
            border-radius: 10px;
            padding: 30px;
            margin-top: 30px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        .back-btn {
            background: var(--light-color);
            color: var(--dark-color);
            margin-right: 10px;
        }
        
        .back-btn:hover {
            background: #bdc3c7;
        }

        .user-tag {
            position: fixed;
            top: 20px;
            right: 20px;
            background-color: var(--secondary-color);
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            font-weight: bold;
            z-index: 1000;
            display: flex;
            align-items: center;
        }
        
        .user-tag a {
            color: white;
            text-decoration: none;
            font-size: 0.8em;
            margin-left: 10px;
            padding-left: 10px;
            border-left: 1px solid rgba(255,255,255,0.3);
        }
        
        .user-tag a:hover {
            text-decoration: underline;
        }
        
        @media (max-width: 768px) {
            .modules-grid {
                grid-template-columns: 1fr;
            }
            
            .main-title {
                font-size: 2rem;
            }
        }
        
    </style>
</head>
<body>
    <div class="user-tag">
        Usuario: <?php echo htmlspecialchars($nombreUsuario); ?>
        <a href="logout.php" style="color: white; margin-left: 10px;">(Cerrar sesión)</a>
    </div>
    <header>
        <div class="container">
            <h1 class="main-title">Aprende Ciberseguridad</h1>
            <p class="subtitle">Selecciona un módulo para comenzar tu aprendizaje</p>
        </div>
    </header>
    
    <div class="container" id="mainMenu">
        <div class="modules-grid">
            <div class="module-card" onclick="mostrarModulo('phishing')">
                <div class="module-icon">🔍</div>
                <h2>Phishing</h2>
                <p>Aprende a identificar y evitar ataques de phishing</p>
            </div>
            
            <div class="module-card" onclick="mostrarModulo('contrasenas')">
                <div class="module-icon">🔒</div>
                <h2>Contraseñas Seguras</h2>
                <p>Crea y gestiona contraseñas robustas</p>
            </div>
            
            <div class="module-card" onclick="mostrarModulo('malware')">
                <div class="module-icon">🦠</div>
                <h2>Malware</h2>
                <p>Protege tus dispositivos de software malicioso</p>
            </div>
            
            <div class="module-card" onclick="mostrarModulo('redes_publicas')">
                <div class="module-icon">📶</div>
                <h2>Redes Públicas</h2>
                <p>Conéctate de forma segura a redes Wi-Fi públicas</p>
            </div>
        </div>
    </div>
    
    <div id="phishing" class="container hidden">
        <div class="module-content">
            <h2>Phishing</h2>
            <p>El phishing es una técnica de fraude donde los atacantes se hacen pasar por entidades legítimas (como bancos, servicios populares o compañías conocidas) para robar información confidencial como contraseñas, datos de tarjetas de crédito o información personal.</p>
            
            <h3>¿Cómo protegerse?</h3>
            <ul>
                <li>Nunca hagas clic en enlaces de correos electrónicos sospechosos</li>
                <li>Verifica siempre la URL del sitio web antes de ingresar credenciales</li>
                <li>Habilita la autenticación de dos factores en tus cuentas importantes</li>
                <li>Desconfía de mensajes que crean urgencia o amenazas</li>
            </ul>
            
            <button class="btn back-btn" onclick="volverAlMenu()">Volver al menú</button>
            <button class="btn" onclick="iniciarQuiz('phishing')">Prueba tu conocimiento</button>
        </div>
    </div>
    
    <div id="contrasenas" class="container hidden">
        <div class="module-content">
            <h2>Contraseñas Seguras</h2>
            <p>Las contraseñas seguras son tu primera línea de defensa contra accesos no autorizados. Deben ser complejas, únicas para cada servicio y cambiadas regularmente.</p>
            
            <h3>Características de una buena contraseña:</h3>
            <ul>
                <li>Mínimo 12 caracteres</li>
                <li>Combinación de mayúsculas, minúsculas, números y símbolos</li>
                <li>No usar información personal (nombres, fechas, etc.)</li>
                <li>Evitar patrones comunes o palabras del diccionario</li>
            </ul>
            
            <h3>Consejos adicionales:</h3>
            <p>Considera usar un gestor de contraseñas para generar y almacenar contraseñas seguras de forma conveniente.</p>
            
            <button class="btn back-btn" onclick="volverAlMenu()">Volver al menú</button>
            <button class="btn" onclick="iniciarQuiz('contrasenas')">Prueba tu conocimiento</button>
        </div>
    </div>
    
    <div id="malware" class="container hidden">
        <div class="module-content">
            <h2>Malware</h2>
            <p>El malware es software malicioso diseñado para dañar sistemas, robar información o tomar control de dispositivos sin el consentimiento del usuario.</p>
            
            <h3>Tipos comunes de malware:</h3>
            <ul>
                <li><strong>Virus:</strong> Se adjunta a archivos limpios y se replica</li>
                <li><strong>Troyanos:</strong> Se disfrazan de software legítimo</li>
                <li><strong>Ransomware:</strong> Bloquea tu sistema y exige rescate</li>
                <li><strong>Spyware:</strong> Recopila información sin tu conocimiento</li>
            </ul>
            
            <h3>Protección básica:</h3>
            <ul>
                <li>Mantén tu sistema operativo y aplicaciones actualizadas</li>
                <li>Usa un antivirus confiable</li>
                <li>Descarga software solo de fuentes oficiales</li>
                <li>Realiza copias de seguridad periódicas</li>
            </ul>
            
            <button class="btn back-btn" onclick="volverAlMenu()">Volver al menú</button>
            <button class="btn" onclick="iniciarQuiz('malware')">Prueba tu conocimiento</button>
        </div>
    </div>
    
    <div id="redes_publicas" class="container hidden">
        <div class="module-content">
            <h2>Redes Públicas</h2>
            <p>Conectarse a redes Wi-Fi públicas sin seguridad puede ser peligroso, ya que los atacantes pueden interceptar tu tráfico, robar credenciales o inyectar malware en tus dispositivos.</p>
            
            <h3>Riesgos principales:</h3>
            <ul>
                <li>Man-in-the-Middle (MitM) attacks</li>
                <li>Redes Wi-Fi falsas (evil twins)</li>
                <li>Sniffing de paquetes</li>
                <li>Inyección de malware</li>
            </ul>
            
            <h3>¿Cómo conectarse de forma segura?</h3>
            <ul>
                <li>Evita realizar transacciones bancarias o acceder a información sensible</li>
                <li>Usa una VPN para cifrar tu conexión</li>
                <li>Asegúrate de que el sitio web use HTTPS</li>
                <li>Desactiva el compartir archivos y la conexión automática a redes Wi-Fi</li>
            </ul>
            
            <button class="btn back-btn" onclick="volverAlMenu()">Volver al menú</button>
            <button class="btn" onclick="iniciarQuiz('redes_publicas')">Prueba tu conocimiento</button>
        </div>
    </div>
    
    <script>
        // Esta función debería ser llamada cuando el usuario inicie sesión
        function setUserName(name) {
            document.getElementById('userTag').textContent = `Usuario: ${name}`;
        }
        
        // Ejemplo: establecer el nombre del usuario (deberías obtenerlo de tu sistema de login)
        // setUserName("JuanPerez");
        
        function mostrarModulo(modulo) {
            document.getElementById('mainMenu').classList.add('hidden');
            document.getElementById(modulo).classList.remove('hidden');
        }
        
        function volverAlMenu() {
            document.querySelectorAll('.container').forEach(el => {
                if (el.id !== 'mainMenu') {
                    el.classList.add('hidden');
                }
            });
            document.getElementById('mainMenu').classList.remove('hidden');
        }
        
        function iniciarQuiz(modulo) {
            alert("Cuestionario interactivo para el módulo de " + modulo + " (simulado)");
            // Aquí podrías redirigir a una página de quiz real
            // window.location.href = `quiz.html?module=${modulo}`;
        }
    </script>
</body>
</html>