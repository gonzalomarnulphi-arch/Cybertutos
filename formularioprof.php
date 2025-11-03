<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Postular como Profesor - CyberMasters Academy</title>
    <style>
        :root {
            --primary-color: #00ff96;
            --dark-bg: #121212;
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
            padding: 20px;
            background-image: linear-gradient(to bottom right, #0a0a0a, #1e1e1e);
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
        }
        
        header {
            text-align: center;
            margin-bottom: 30px;
            padding: 20px;
        }
        
        .logo {
            font-size: 28px;
            font-weight: bold;
            color: var(--primary-color);
            margin-bottom: 10px;
            letter-spacing: 1px;
        }
        
        h1 {
            color: var(--primary-color);
            margin-bottom: 10px;
            font-size: 32px;
        }
        
        .subtitle {
            color: #cccccc;
            margin-bottom: 30px;
        }
        
        .form-container {
            background-color: var(--card-bg);
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 255, 150, 0.4);
            border: 1px solid var(--primary-color);
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #cccccc;
            font-weight: 500;
        }
        
        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--border-color);
            border-radius: 5px;
            background-color: #2c2c2c;
            color: var(--text-color);
            font-size: 16px;
        }
        
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 5px rgba(0, 255, 150, 0.5);
        }
        
        textarea {
            min-height: 120px;
            resize: vertical;
        }
        
        .btn {
            display: block;
            width: 100%;
            padding: 14px;
            background-color: var(--primary-color);
            color: #000;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s;
            margin-top: 10px;
        }
        
        .btn:hover {
            background-color: #00cc7a;
        }
        
        .btn-secondary {
            background-color: transparent;
            border: 1px solid var(--primary-color);
            color: var(--primary-color);
            margin-top: 15px;
        }
        
        .btn-secondary:hover {
            background-color: rgba(0, 255, 150, 0.1);
        }
        
        .error {
            color: var(--error-color);
            font-size: 14px;
            margin-top: 5px;
            display: none;
        }
        
        .required {
            color: var(--error-color);
        }
        
        .form-row {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .form-row .form-group {
            flex: 1;
            margin-bottom: 0;
        }
        
        .success-message {
            display: none;
            background-color: rgba(0, 255, 150, 0.1);
            border: 1px solid var(--primary-color);
            padding: 20px;
            border-radius: 5px;
            text-align: center;
            margin-top: 20px;
        }
        
        @media (max-width: 768px) {
            .form-row {
                flex-direction: column;
                gap: 0;
            }
            
            .form-container {
                padding: 20px;
            }
            
            h1 {
                font-size: 26px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div class="logo">CYBERMASTERS ACADEMY</div>
            <h1>Postular como Instructor</h1>
            <p class="subtitle">Únete a nuestro equipo de expertos en ciberseguridad</p>
        </header>
        
        <div class="form-container">
            <form id="teacherApplicationForm">
                <div class="form-row">
                    <div class="form-group">
                        <label for="firstName">Nombre <span class="required">*</span></label>
                        <input type="text" id="firstName" name="firstName" required>
                        <div class="error" id="firstNameError">Por favor ingresa tu nombre</div>
                    </div>
                    
                    <div class="form-group">
                        <label for="lastName">Apellido <span class="required">*</span></label>
                        <input type="text" id="lastName" name="lastName" required>
                        <div class="error" id="lastNameError">Por favor ingresa tu apellido</div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="email">Correo Electrónico <span class="required">*</span></label>
                    <input type="email" id="email" name="email" required>
                    <div class="error" id="emailError">Por favor ingresa un correo electrónico válido</div>
                </div>
                
                <div class="form-group">
                    <label for="phone">Teléfono de Contacto</label>
                    <input type="tel" id="phone" name="phone">
                </div>
                
                <div class="form-group">
                    <label for="specialty">Especialidad en Ciberseguridad <span class="required">*</span></label>
                    <select id="specialty" name="specialty" required>
                        <option value="">Selecciona tu especialidad</option>
                        <option value="hacking-etico">Hacking Ético</option>
                        <option value="forensia-digital">Forensia Digital</option>
                        <option value="seguridad-redes">Seguridad de Redes</option>
                        <option value="auditoria-seguridad">Auditoría de Seguridad</option>
                        <option value="malware-analysis">Análisis de Malware</option>
                        <option value="cloud-security">Seguridad en la Nube</option>
                        <option value="otra">Otra especialidad</option>
                    </select>
                    <div class="error" id="specialtyError">Por favor selecciona una especialidad</div>
                </div>
                
                <div class="form-group">
                    <label for="experience">Años de Experiencia <span class="required">*</span></label>
                    <input type="number" id="experience" name="experience" min="0" max="50" required>
                    <div class="error" id="experienceError">Por favor ingresa tus años de experiencia</div>
                </div>
                
                <div class="form-group">
                    <label for="certifications">Certificaciones (separadas por coma)</label>
                    <input type="text" id="certifications" name="certifications" placeholder="Ej: CISSP, CEH, OSCP, Security+">
                </div>
                
                <div class="form-group">
                    <label for="motivation">¿Por qué quieres ser instructor? <span class="required">*</span></label>
                    <textarea id="motivation" name="motivation" required placeholder="Explícanos tu motivación para enseñar..."></textarea>
                    <div class="error" id="motivationError">Por favor comparte tu motivación con nosotros</div>
                </div>
                
                <div class="form-group">
                    <label for="cv">Adjuntar CV (PDF, máximo 5MB) <span class="required">*</span></label>
                    <input type="file" id="cv" name="cv" accept=".pdf" required>
                    <div class="error" id="cvError">Por favor adjunta tu CV</div>
                </div>
                
                <button type="submit" class="btn">Enviar Solicitud</button>
                <button type="button" class="btn btn-secondary" onclick="window.location.href='index.html'">Volver al Inicio</button>
            </form>
            
            <div class="success-message" id="successMessage">
                <h3>¡Solicitud Enviada Exitosamente!</h3>
                <p>Hemos recibido tu solicitud para ser instructor. Nos pondremos en contacto contigo en un plazo de 3-5 días hábiles.</p>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('teacherApplicationForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Reset errors
            const errorElements = document.querySelectorAll('.error');
            errorElements.forEach(el => el.style.display = 'none');
            
            let isValid = true;
            
            // Validate required fields
            const firstName = document.getElementById('firstName');
            if (!firstName.value.trim()) {
                document.getElementById('firstNameError').style.display = 'block';
                isValid = false;
            }
            
            const lastName = document.getElementById('lastName');
            if (!lastName.value.trim()) {
                document.getElementById('lastNameError').style.display = 'block';
                isValid = false;
            }
            
            const email = document.getElementById('email');
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!email.value.match(emailRegex)) {
                document.getElementById('emailError').style.display = 'block';
                isValid = false;
            }
            
            const specialty = document.getElementById('specialty');
            if (!specialty.value) {
                document.getElementById('specialtyError').style.display = 'block';
                isValid = false;
            }
            
            const experience = document.getElementById('experience');
            if (!experience.value || experience.value < 0) {
                document.getElementById('experienceError').style.display = 'block';
                isValid = false;
            }
            
            const motivation = document.getElementById('motivation');
            if (!motivation.value.trim()) {
                document.getElementById('motivationError').style.display = 'block';
                isValid = false;
            }
            
            const cv = document.getElementById('cv');
            if (!cv.value) {
                document.getElementById('cvError').style.display = 'block';
                isValid = false;
            }
            
            if (isValid) {
                // Guardar datos en las tablas persona y usuario
                const formData = new FormData();
                formData.append('firstName', firstName.value);
                formData.append('lastName', lastName.value);
                formData.append('email', email.value);
                formData.append('phone', document.getElementById('phone').value);
                formData.append('specialty', specialty.value);
                formData.append('experience', experience.value);
                formData.append('certifications', document.getElementById('certifications').value);
                formData.append('motivation', motivation.value);
                formData.append('cv', cv.files[0]);
                
                // Enviar datos al servidor
                fetch('guardar_postulacion.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('teacherApplicationForm').style.display = 'none';
                        document.getElementById('successMessage').style.display = 'block';
                    } else {
                        alert('Error al enviar la solicitud: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error al enviar la solicitud. Por favor, inténtalo de nuevo.');
                });
            }
        });
    </script>
</body>
</html>