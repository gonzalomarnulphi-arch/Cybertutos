<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Cursos de Ciberseguridad</title>
  <style>
    body {
      background-color: #121212;
      color: #ffffff;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
      background-image: linear-gradient(to bottom right, #0a0a0a, #1e1e1e);
    }
    .login-container {
      background-color: #1e1e1e;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 20px rgba(0, 255, 150, 0.4);
      width: 320px;
      border: 1px solid #00ff96;
    }
    h2 {
      text-align: center;
      color: #00ff96;
      margin-bottom: 25px;
      font-size: 24px;
    }
    label {
      display: block;
      margin-top: 15px;
      font-size: 14px;
      color: #cccccc;
    }
    input {
      width: 100%;
      padding: 10px;
      border: 1px solid #333;
      border-radius: 5px;
      background-color: #2c2c2c;
      color: #fff;
      margin-top: 5px;
      box-sizing: border-box;
    }
    input:focus {
      outline: none;
      border-color: #00ff96;
      box-shadow: 0 0 5px rgba(0, 255, 150, 0.5);
    }
    button {
      margin-top: 20px;
      padding: 12px;
      width: 100%;
      background-color: #00ff96;
      color: #000;
      border: none;
      border-radius: 5px;
      font-weight: bold;
      cursor: pointer;
      transition: background-color 0.3s;
    }
    button:hover {
      background-color: #00cc7a;
    }
    .register-btn {
      background-color: transparent;
      border: 1px solid #00ff96;
      color: #00ff96;
      margin-top: 10px;
    }
    .register-btn:hover {
      background-color: rgba(0, 255, 150, 0.1);
    }
    .error {
      color: #ff6b6b;
      text-align: center;
      margin-top: 10px;
      font-size: 14px;
    }
    .divider {
      display: flex;
      align-items: center;
      text-align: center;
      margin: 20px 0;
      color: #666;
      font-size: 12px;
    }
    .divider::before,
    .divider::after {
      content: '';
      flex: 1;
      border-bottom: 1px solid #333;
    }
    .divider::before {
      margin-right: .5em;
    }
    .divider::after {
      margin-left: .5em;
    }
    .logo {
      text-align: center;
      margin-bottom: 20px;
    }
    .logo-text {
      font-size: 22px;
      font-weight: bold;
      color: #00ff96;
      letter-spacing: 1px;
    }
    .additional-options {
      display: flex;
      justify-content: space-between;
      margin-top: 15px;
      font-size: 13px;
    }
    .additional-options a {
      color: #00aaff;
      text-decoration: none;
    }
    .additional-options a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="login-container">
    <div class="logo">
      <div class="logo-text">CYBERMASTERS</div>
    </div>
    
    <h2>Iniciar Sesión</h2>
    
    <form id="loginForm" method="POST" action="procesar_login.php">
      <label for="correo">Usuario</label>
      <input type="text" id="correo" name="correo" required placeholder="Ingresa tu usuario">
      
      <label for="contrasena">Contraseña</label>
      <input type="password" id="contrasena" name="contrasena" required placeholder="Ingresa tu contraseña">

      <button type="submit">Ingresar</button>
      
      <div class="divider">o</div>
      
      <button type="button" class="register-btn" onclick="window.location.href='registro.php'">Crear una cuenta nueva</button>
    </form>
    
    <div class="additional-options">
      <a href="#">¿Olvidaste tu contraseña?</a>
      <a href="#">Ayuda</a>
    </div>
  </div>
</body>
</html>