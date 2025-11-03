<?php
    session_start();  // Corregido: Agregado punto y coma
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cursos de Ciberseguridad</title>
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
        
        header {
            background-color: var(--primary-color);
            color: white;
            padding: 1rem 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            font-size: 1.8rem;
            font-weight: bold;
            color: white;
            text-decoration: none;
        }
        
        .nav-links a {
            color: white;
            text-decoration: none;
            margin-left: 1.5rem;
            font-weight: 500;
            transition: color 0.3s;
        }
        
        .nav-links a:hover {
            color: var(--secondary-color);
        }
        
        .hero {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 4rem 0;
            text-align: center;
        }
        
        .hero h1 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        
        .hero p {
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto 2rem;
        }
        
        .btn {
            display: inline-block;
            background-color: var(--accent-color);
            color: white;
            padding: 0.8rem 1.5rem;
            border-radius: 4px;
            text-decoration: none;
            font-weight: bold;
            transition: background-color 0.3s;
        }
        
        .btn:hover {
            background-color: #c0392b;
        }
        
        .courses {
            padding: 4rem 0;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 3rem;
            color: var(--dark-color);
        }
        
        .course-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
        }
        
        .course-card {
            background-color: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        
        .course-card:hover {
            transform: translateY(-5px);
        }
        
        .course-img {
            height: 180px;
            background-color: #ddd;
            background-size: cover;
            background-position: center;
        }
        
        .course-info {
            padding: 1.5rem;
        }
        
        .course-info h3 {
            margin-top: 0;
            color: var(--primary-color);
        }
        
        .course-meta {
            display: flex;
            justify-content: space-between;
            margin-top: 1rem;
            color: #666;
            font-size: 0.9rem;
        }
        
        footer {
            background-color: var(--dark-color);
            color: white;
            text-align: center;
            padding: 2rem 0;
            margin-top: 2rem;
        }
        
        /* Nueva sección para postulación de profesores */
        .become-teacher {
            background: linear-gradient(135deg, #00ff96, #00cc7a);
            color: #000;
            padding: 4rem 0;
            text-align: center;
        }
        
        .become-teacher h2 {
            font-size: 2.2rem;
            margin-bottom: 1.5rem;
        }
        
        .become-teacher p {
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto 2rem;
        }
        
        .btn-teacher {
            display: inline-block;
            background-color: #000;
            color: #00ff96;
            padding: 1rem 2rem;
            border-radius: 4px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s;
            font-size: 1.1rem;
            border: 2px solid #000;
        }
        
        .btn-teacher:hover {
            background-color: transparent;
            color: #000;
        }
        
        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }
            
            .hero h1 {
                font-size: 2rem;
            }
            
            .become-teacher h2 {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>
    <header>
        <?php include 'header.php'; ?>
    </header>
    
    <section class="hero">
        <div class="container">
            <h1>Domina el Arte de la Ciberseguridad</h1>
            <p>Aprende las técnicas más avanzadas de seguridad informática con nuestros expertos y conviértete en un profesional altamente demandado.</p>
            <a href="cursos.php" class="btn">Explorar Cursos</a>
        </div>
    </section>
    
    <section class="courses">
        <div class="container">
            <h2 class="section-title">Nuestros Cursos Destacados</h2>
            <div class="course-grid">
                <!-- Curso 1 -->
                <div class="course-card">
                    <div class="course-img" style="background-image: url('https://images.unsplash.com/photo-1550751827-4bd374c3f58b?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60');"></div>
                    <div class="course-info">
                        <h3>Hacking Ético</h3>
                        <p>Aprende a pensar como un hacker para defender sistemas contra ataques maliciosos.</p>
                        <div class="course-meta">
                            <span>8 semanas</span>
                            <span>Avanzado</span>
                        </div>
                    </div>
                </div>
                
                <!-- Curso 2 -->
                <div class="course-card">
                    <div class="course-img" style="background-image: url('https://images.unsplash.com/photo-1563986768609-322da13575f3?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60');"></div>
                    <div class="course-info">
                        <h3>Seguridad en Redes</h3>
                        <p>Protege infraestructuras de red contra intrusiones y ataques.</p>
                        <div class="course-meta">
                            <span>6 semanas</span>
                            <span>Intermedio</span>
                        </div>
                    </div>
                </div>
                
                <!-- Curso 3 -->
                <div class="course-card">
                    <div class="course-img" style="background-image: url('https://images.unsplash.com/photo-1563206767-5b18f218e8de?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60');"></div>
                    <div class="course-info">
                        <h3>Forensia Digital</h3>
                        <p>Aprende a investigar incidentes de seguridad y recopilar evidencia digital.</p>
                        <div class="course-meta">
                            <span>10 semanas</span>
                            <span>Avanzado</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <section class="features" style="background-color: var(--light-color); padding: 4rem 0;">
        <div class="container">
            <h2 class="section-title">¿Por qué elegirnos?</h2>
            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem; text-align: center;">
                <div>
                    <h3>Expertos Certificados</h3>
                    <p>Nuestros tutores son profesionales con amplia experiencia en el campo.</p>
                </div>
                <div>
                    <h3>Aprendizaje Práctico</h3>
                    <p>Laboratorios reales y ejercicios basados en situaciones del mundo real.</p>
                </div>
                <div>
                    <h3>Certificación</h3>
                    <p>Obtén certificados reconocidos en la industria al completar los cursos.</p>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Nueva sección para postulación de profesores -->
    <section class="become-teacher">
        <div class="container">
            <h2>¿Eres un experto en ciberseguridad?</h2>
            <p>Únete a nuestro equipo de instructores y comparte tus conocimientos con la próxima generación de profesionales de la seguridad informática.</p>
            <a href="formularioprof.php" class="btn-teacher">Postular como Instructor</a>
        </div>
    </section>
    
    <footer>
        <div class="container">
            <p>&copy; 2025 CyberAcademy. Todos los derechos reservados.</p>
            <div style="margin-top: 1rem;">
                <a href="#" style="color: white; margin: 0 10px;">Términos de Servicio</a>
                <a href="#" style="color: white; margin: 0 10px;">Política de Privacidad</a>
                <a href="etica.php" style="color: white; margin: 0 10px;">Ética de la Empresa</a>  <!-- Enlace agregado -->
                <a href="#" style="color: white; margin: 0 10px;">Contacto</a>
            </div>
        </div>
    </footer>
</body>
</html>