<?php
// Código PHP si necesitas sesiones o lógica
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ética de la Empresa - CyberMasters</title>
    <link rel="stylesheet" href="styles.css"> <!-- Asume que tienes un CSS -->
</head>
<body>
    <header>
        <h1>El Valor de la Ética en CyberMasters</h1>
        <nav>
            <a href="index_modificado.php">Volver al Inicio</a>
        </nav>
    </header>

    <main>
        <section>
            <h2>Introducción</h2>
            <p>En CyberMasters, la ética es el pilar fundamental de nuestras operaciones. Creemos que una empresa exitosa no solo se mide por sus ganancias, sino por su compromiso con principios morales que benefician a empleados, clientes y la sociedad.</p>
        </section>

        <section>
            <h2>Principios Éticos</h2>
            <ul>
                <li><strong>Integridad:</strong> Actuamos con honestidad y transparencia en todas nuestras interacciones.</li>
                <li><strong>Responsabilidad:</strong> Asumimos la responsabilidad de nuestras acciones y sus impactos en el entorno.</li>
                <li><strong>Respeto:</strong> Valoramos la diversidad y tratamos a todos con dignidad.</li>
                <li><strong>Sostenibilidad:</strong> Comprometidos con prácticas que protegen el medio ambiente y promueven el desarrollo sostenible.</li>
            </ul>
        </section>

        <section>
            <h2>Compromiso con la Ética</h2>
            <p>Nuestros empleados y líderes están capacitados para identificar y resolver dilemas éticos. Implementamos códigos de conducta y canales de reporte confidenciales para fomentar una cultura de confianza.</p>
            <p>Basado en el documento "El Valor de la Ética en Mi Empresa CyberMasters", reafirmamos nuestro compromiso con estos valores para construir un futuro mejor.</p>
        </section>
    </main>

    <footer>
        <p>&copy; 2023 CyberMasters. <a href="politica_privacidad.php">Política y Privacidad</a></p>
    </footer>
</body>
</html>