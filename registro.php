<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - CyberMasters Academy</title>
    <style>
        :root {
            --primary-green: #00ff96;
            --dark-green: #007a4a;
            --dark-bg: #121212;
            --darker-bg: #0a0a0a;
            --card-bg: #1e1e1e;
            --text-color: #ffffff;
            --error-color: #ff6b6b;
            --border-color: #333;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: var(--dark-bg);
            color: var(--text-color);
            line-height: 1.6;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
            background-image: 
                radial-gradient(circle at 10% 20%, var(--darker-bg) 0%, var(--dark-bg) 90%),
                linear-gradient(45deg, var(--dark-green) 0%, transparent 50%),
                linear-gradient(135deg, var(--primary-green) 0%, transparent 50%);
        }
        
        .contenedor {
            background-color: var(--card-bg);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5), 0 0 20px rgba(0, 255, 150, 0.3);
            width: 100%;
            max-width: 500px;
            border: 1px solid var(--primary-green);
            position: relative;
            overflow: hidden;
        }
        
        .contenedor::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, var(--primary-green), var(--dark-green));
        }
        
        h2 {
            text-align: center;
            color: var(--primary-green);
            margin-bottom: 30px;
            font-size: 28px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            position: relative;
        }
        
        h2::after {
            content: '';
            display: block;
            width: 60px;
            height: 3px;
            background: var(--primary-green);
            margin: 10px auto;
            border-radius: 2px;
        }
        
        .campo {
            margin-bottom: 20px;
            position: relative;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #cccccc;
            font-weight: 500;
            font-size: 14px;
        }
        
        input {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            background-color: #2c2c2c;
            color: var(--text-color);
            font-size: 16px;
            transition: all 0.3s ease;
        }
        
        input:focus {
            outline: none;
            border-color: var(--primary-green);
            box-shadow: 0 0 0 3px rgba(0, 255, 150, 0.2);
        }
        
        input:not(:placeholder-shown) {
            background-color: #2a2a2a;
        }
        
        button {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, var(--primary-green), var(--dark-green));
            color: #000;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 255, 150, 0.4);
        }
        
        button:active {
            transform: translateY(0);
        }
        
        .error {
            color: var(--error-color);
            font-size: 14px;
            margin-top: 5px;
            display: block;
            padding: 5px 10px;
            background-color: rgba(255, 107, 107, 0.1);
            border-radius: 4px;
            border-left: 3px solid var(--error-color);
        }
        
        .login-link {
            text-align: center;
            margin-top: 25px;
            color: #cccccc;
            font-size: 15px;
        }
        
        .login-link a {
            color: var(--primary-green);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }
        
        .login-link a:hover {
            text-decoration: underline;
            color: #00cc7a;
        }
        
        .password-strength {
            height: 5px;
            background-color: #333;
            border-radius: 3px;
            margin-top: 8px;
            overflow: hidden;
            position: relative;
        }
        
        .password-strength-fill {
            height: 100%;
            width: 0%;
            transition: width 0.3s ease;
            border-radius: 3px;
        }
        
        .password-strength-text {
            font-size: 12px;
            margin-top: 5px;
            text-align: right;
            color: #888;
        }
        
        @media (max-width: 576px) {
            .contenedor {
                padding: 30px 20px;
            }
            
            h2 {
                font-size: 24px;
            }
            
            input {
                padding: 12px;
            }
        }
    </style>
</head>
<body>
    <div class="contenedor">
        <h2>Registro de Usuario</h2>
        <form action="procesar_registro.php" method="POST" id="registroForm">
            <!-- Campos Persona -->
            <div class="campo">
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="nombre" required placeholder="Ingresa tu nombre">
                <?php if(isset($errores['nombre'])) echo "<p class='error'>".$errores['nombre']."</p>"; ?>
            </div>
            
            <div class="campo">
                <label for="apellido">Apellido:</label>
                <input type="text" id="apellido" name="apellido" required placeholder="Ingresa tu apellido">
                <?php if(isset($errores['apellido'])) echo "<p class='error'>".$errores['apellido']."</p>"; ?>
            </div>
            
            <div class="campo">
                <label for="fecha_nacimiento">Fecha de Nacimiento:</label>
                <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" required>
                <?php if(isset($errores['fecha'])) echo "<p class='error'>".$errores['fecha']."</p>"; ?>
            </div>
            
            <div class="campo">
                <label for="correo">Correo Electrónico:</label>
                <input type="email" id="correo" name="correo" required placeholder="tu.email@ejemplo.com">
                <?php if(isset($errores['correo'])) echo "<p class='error'>".$errores['correo']."</p>"; ?>
            </div>
            
            <!-- Campos Usuario -->
            <div class="campo">
                <label for="usuario">Usuario:</label>
                <input type="text" id="usuario" name="usuario" required placeholder="Elige un nombre de usuario">
                <?php if(isset($errores['usuario'])) echo "<p class='error'>".$errores['usuario']."</p>"; ?>
            </div>
            
            <div class="campo">
                <label for="contrasena">Contraseña:</label>
                <input type="password" id="contrasena" name="contrasena" required placeholder="Crea una contraseña segura">
                <div class="password-strength">
                    <div class="password-strength-fill" id="passwordStrengthFill"></div>
                </div>
                <div class="password-strength-text" id="passwordStrengthText">Seguridad de la contraseña</div>
                <?php if(isset($errores['contrasena'])) echo "<p class='error'>".$errores['contrasena']."</p>"; ?>
            </div>
            
            <div class="campo">
                <label for="confirmar_contrasena">Confirmar Contraseña:</label>
                <input type="password" id="confirmar_contrasena" name="confirmar_contrasena" required placeholder="Repite tu contraseña">
                <?php if(isset($errores['confirmacion'])) echo "<p class='error'>".$errores['confirmacion']."</p>"; ?>
            </div>
            
            <button type="submit">Crear Cuenta</button>
            
            <div class="login-link">
                ¿Ya tienes una cuenta? <a href="login.php">Inicia sesión aquí</a>
            </div>
        </form>
    </div>

    <script>
        // Validación de contraseña en tiempo real
        const passwordInput = document.getElementById('contrasena');
        const strengthFill = document.getElementById('passwordStrengthFill');
        const strengthText = document.getElementById('passwordStrengthText');
        
        passwordInput.addEventListener('input', function() {
            const password = passwordInput.value;
            let strength = 0;
            let message = '';
            let color = '';
            
            // Verificar longitud
            if (password.length >= 8) strength += 20;
            
            // Verificar mayúsculas
            if (/[A-Z]/.test(password)) strength += 20;
            
            // Verificar números
            if (/[0-9]/.test(password)) strength += 20;
            
            // Verificar caracteres especiales
            if (/[^A-Za-z0-9]/.test(password)) strength += 20;
            
            // Verificar seguridad adicional
            if (password.length >= 10) strength += 20;
            
            // Ajustar si supera 100%
            strength = Math.min(strength, 100);
            
            // Establecer color y mensaje según la fuerza
            if (strength === 0) {
                color = '#ff6b6b';
                message = 'Muy débil';
            } else if (strength <= 40) {
                color = '#ff9f43';
                message = 'Débil';
            } else if (strength <= 70) {
                color = '#feca57';
                message = 'Moderada';
            } else if (strength <= 90) {
                color = '#48dbfb';
                message = 'Fuerte';
            } else {
                color = '#00ff96';
                message = 'Muy fuerte';
            }
            
            // Actualizar la barra y el texto
            strengthFill.style.width = strength + '%';
            strengthFill.style.backgroundColor = color;
            strengthText.textContent = message;
            strengthText.style.color = color;
        });
        
        // Validación de coincidencia de contraseñas
        const confirmPasswordInput = document.getElementById('confirmar_contrasena');
        
        confirmPasswordInput.addEventListener('input', function() {
            const password = passwordInput.value;
            const confirmPassword = confirmPasswordInput.value;
            
            if (confirmPassword && password !== confirmPassword) {
                confirmPasswordInput.style.borderColor = '#ff6b6b';
            } else {
                confirmPasswordInput.style.borderColor = password ? '#00ff96' : '#333';
            }
        });
    </script>
</body>
</html>