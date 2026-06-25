<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logros - Instituto Educativo César Vallejo</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #0e1a55;
            --secondary-color: #0e1a55;
            --accent-color: #f5576c;
            --text-color: #333;
            --light-bg: #f8f9fa;
            --white: #ffffff;
            --shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            --shadow-sm: 0 5px 15px rgba(0, 0, 0, 0.08);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--text-color);
            line-height: 1.6;
            background-color: var(--white);
            margin-top: 60px;
        }

        /* NAVBAR */
        .navbar {
            position: fixed;
            top: 0;
            width: 100%;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            box-shadow: var(--shadow);
            z-index: 1000;
            padding: 0.5rem 0;
        }

        .navbar-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--white);
            font-size: 1.5rem;
            font-weight: bold;
        }

        .navbar-logo-img {
            height: 50px;
            width: auto;
            object-fit: contain;
        }

        .navbar-logo i {
            font-size: 2rem;
        }

        .nav-menu {
            display: flex;
            list-style: none;
            gap: 30px;
        }

        .nav-link {
            color: var(--white);
            text-decoration: none;
            font-weight: 500;
            transition: opacity 0.3s;
            position: relative;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--white);
            transition: width 0.3s;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .hamburger {
            display: none;
            flex-direction: column;
            cursor: pointer;
        }

        .hamburger span {
            width: 25px;
            height: 3px;
            background: var(--white);
            margin: 5px 0;
            transition: 0.3s;
        }

        /* Dropdown */
        .nav-item.dropdown {
            position: relative;
        }

        .dropdown-toggle {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .dropdown-menu {
            position: absolute;
            top: 100%;
            left: 0;
            background: var(--white);
            list-style: none;
            min-width: 220px;
            border-radius: 5px;
            box-shadow: var(--shadow-sm);
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
            z-index: 1001;
            margin-top: 10px;
        }

        .nav-item.dropdown:hover .dropdown-menu,
        .nav-item.dropdown.active .dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-item {
            display: block;
            padding: 12px 20px;
            color: var(--text-color);
            text-decoration: none;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .dropdown-item:hover {
            background: var(--light-bg);
            color: var(--accent-color);
            padding-left: 25px;
        }

        .dropdown-item:first-child {
            border-radius: 5px 5px 0 0;
        }

        .dropdown-item:last-child {
            border-radius: 0 0 5px 5px;
        }

        /* SECCIONES */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .section {
            padding: 80px 0;
            position: relative;
        }

        .section-header {
            text-align: center;
            margin-bottom: 60px;
        }

        .section-header h2 {
            font-size: 2.5rem;
            color: var(--primary-color);
            margin-bottom: 15px;
            animation: slideInDown 0.6s ease;
        }

        .section-header p {
            font-size: 1.1rem;
            color: #666;
            animation: slideInUp 0.6s ease;
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: var(--white);
            padding: 100px 0 80px;
            text-align: center;
        }

        .hero-section h1 {
            font-size: 3rem;
            margin-bottom: 20px;
            animation: slideInDown 0.8s ease;
        }

        .hero-section p {
            font-size: 1.3rem;
            opacity: 0.95;
            max-width: 700px;
            margin: 0 auto;
            animation: slideInUp 0.8s ease;
        }

        /* Logros Grid */
        .logros-section {
            background: var(--white);
        }

        .logros-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-bottom: 60px;
        }

        .logro-item {
            background: var(--white);
            border-radius: 12px;
            box-shadow: var(--shadow-sm);
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            border-top: 5px solid var(--accent-color);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .logro-imagen {
            width: 100%;
            height: 250px;
            background: linear-gradient(135deg, var(--light-bg) 0%, #e8e8e8 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #999;
            font-size: 14px;
            text-align: center;
            padding: 20px;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .logro-imagen img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        /* Logo pequeño sobre la imagen (ej. persona bailando) */
        .logro-logo {
            position: absolute;
            top: 12px;
            left: 12px;
            z-index: 3;
            background: rgba(255,255,255,0.92);
            padding: 6px;
            border-radius: 8px;
            box-shadow: 0 6px 14px rgba(0,0,0,0.08);
            display: flex;
            align-items: center;
            justify-content: center;
            width: 48px;
            height: 48px;
        }

        .logro-logo svg {
            width: 28px;
            height: 28px;
            color: var(--accent-color);
            display: block;
        }

        .logro-item:hover .logro-imagen img {
            transform: scale(1.08);
        }

        .logro-contenido {
            padding: 30px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .logro-item::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, rgba(245, 87, 108, 0.1) 0%, transparent 70%);
            transition: all 0.6s ease;
        }

        .logro-item:hover {
            transform: translateY(-15px);
            box-shadow: var(--shadow);
            border-top-color: var(--primary-color);
        }

        .logro-item:hover::before {
            top: -30%;
            right: -30%;
        }

        .logro-numero {
            font-size: 2.5rem;
            font-weight: bold;
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 15px;
            font-family: 'Arial Black';
        }

        .logro-item h3 {
            color: var(--primary-color);
            margin-bottom: 15px;
            font-size: 1.4rem;
            position: relative;
            z-index: 1;
        }

        .logro-item p {
            color: #666;
            line-height: 1.8;
            margin-bottom: 15px;
            position: relative;
            z-index: 1;
        }

        .logro-icon {
            font-size: 2rem;
            color: var(--accent-color);
            margin-bottom: 10px;
            transition: transform 0.3s ease;
        }

        .logro-item:hover .logro-icon {
            transform: scale(1.2) rotate(-10deg);
        }

        /* FOOTER */
        .footer {
            background: #222;
            color: var(--white);
            padding: 50px 0 20px;
            margin-top: 80px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-section h5 {
            margin-bottom: 20px;
            color: var(--white);
        }

        .footer-section p {
            color: #ccc;
            line-height: 1.8;
        }

        .footer-section ul {
            list-style: none;
        }

        .footer-section ul li {
            margin-bottom: 10px;
        }

        .footer-section a {
            color: #ccc;
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer-section a:hover {
            color: var(--accent-color);
        }

        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .social-links a {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(102, 126, 234, 0.2);
            border-radius: 50%;
            transition: all 0.3s;
            color: var(--white);
        }

        .social-links a:hover {
            background: var(--accent-color);
            transform: translateY(-5px);
        }

        .footer-bottom {
            border-top: 1px solid #444;
            padding-top: 20px;
            text-align: center;
            color: #999;
        }

        /* Animaciones */
        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        @keyframes countUp {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            body {
                margin-top: 70px;
            }

            .navbar-container {
                padding: 0 16px;
            }

            .nav-menu {
                position: fixed;
                left: -100%;
                top: 70px;
                flex-direction: column;
                background-color: rgba(0, 0, 0, 0.96);
                width: 100%;
                text-align: center;
                transition: 0.3s;
                padding: 20px 0;
                gap: 0;
                min-height: calc(100vh - 70px);
            }

            .nav-menu.active {
                left: 0;
            }

            .nav-menu li {
                width: 100%;
            }

            .nav-menu li a {
                display: block;
                padding: 14px 0;
                font-size: 1rem;
            }

            .nav-item.dropdown .dropdown-menu {
                position: static;
                transform: none;
                opacity: 0;
                visibility: hidden;
                max-height: 0;
                overflow: hidden;
                background: transparent;
                box-shadow: none;
                margin: 0;
            }

            .nav-item.dropdown.active .dropdown-menu {
                opacity: 1;
                visibility: visible;
                max-height: 400px;
            }

            .dropdown-item {
                background: rgba(255, 255, 255, 0.08);
                border-radius: 8px;
                margin: 6px 16px;
            }

            .dropdown-toggle {
                justify-content: center;
                width: 100%;
            }

            .hero-section {
                padding: 80px 20px 60px;
            }

            .hero-section h1 {
                font-size: 2.2rem;
            }

            .hero-section p {
                font-size: 1.05rem;
            }

            .section {
                padding: 60px 0;
            }

            .section-header {
                margin-bottom: 40px;
            }

            .section-header h2 {
                font-size: 2rem;
            }

            .section-header p {
                font-size: 1rem;
                max-width: 680px;
                margin: 0 auto;
            }

            .logros-grid {
                grid-template-columns: 1fr;
                gap: 24px;
            }

            .logro-imagen {
                height: 220px;
            }

            .logro-contenido {
                padding: 24px;
            }

            .logro-item {
                border-radius: 14px;
            }
        }

        @media (max-width: 480px) {
            .navbar-logo span {
                display: none;
            }

            .hero-section {
                padding: 70px 16px 50px;
            }

            .hero-section h1 {
                font-size: 1.8rem;
            }

            .hero-section p {
                font-size: 0.95rem;
            }

            .section {
                padding: 50px 0;
            }

            .section-header h2 {
                font-size: 1.6rem;
            }

            .section-header p {
                font-size: 0.95rem;
            }

            .logro-numero {
                font-size: 1.9rem;
            }

            .logro-item {
                padding: 20px 16px;
            }

            .logro-imagen {
                height: 180px;
            }

            .logro-contenido {
                padding: 18px;
            }

            .logro-icon {
                font-size: 1.8rem;
            }
        }
    </style>
</head>

<body>
    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="navbar-container">
            <div class="navbar-logo">
                <a href="/" class="nav-link">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo César Vallejo" class="navbar-logo-img">
                </a>
                <span><a href="/" class="nav-link">César Vallejo</a></span>
            </div>
            <div class="hamburger" id="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
            <ul class="nav-menu" id="navMenu">
                <li><a href="/" class="nav-link">Inicio</a></li>
                <li class="nav-item dropdown">
                    <a  class="nav-link dropdown-toggle" role="button">
                        Nosotros <i class="fas fa-chevron-down"></i>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="/nosotros">Sobre Nosotros</a></li>
                        <li><a class="dropdown-item" href="/logros">Logros</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a  class="nav-link dropdown-toggle" role="button">
                        Propuesta Educativa <i class="fas fa-chevron-down"></i>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="/primaria">Nivel Primaria</a></li>
                        <li><a class="dropdown-item" href="/secundaria">Nivel Secundaria</a></li>
                        <li><a class="dropdown-item" href="/areas">Áreas</a></li>
                    </ul>
                </li>
                <li><a href="/noticias" class="nav-link">Noticias</a></li>
                <li><a href="/contacto" class="nav-link">Contacto</a></li>
            </ul>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <section class="hero-section">
        <div class="container">
            <h1>Nuestros Logros</h1>
            <p>Una historia de éxito, dedicación y compromiso con la excelencia educativa</p>
        </div>
    </section>

    <!-- LOGROS PRINCIPALES -->
    <section class="section logros-section">
        <div class="container">
            <div class="section-header">
                <h2>Logros Destacados</h2>
                <p>Hitos importantes que definen nuestra trayectoria institucional</p>
            </div>
            
            <div class="logros-grid">
                <!-- Logro 1 -->
                <div class="logro-item">
                    <div class="logro-imagen">
                        <img src="/images/logro 1.jpg" alt="Concurso División de Policía" onerror="this.parentElement.innerHTML='<div>Imagen: policia.jpg</div>'">
                    </div>
                    <div class="logro-contenido">
                        <div class="logro-numero">01</div>
                        <div class="logro-icon">
                            <i class="fas fa-trophy"></i>
                        </div>
                        <h3>Concurso División de Policía</h3>
                        <p>¡Felicitamos al alumno ganador del concurso organizado por la División de Policía de Chimbote! Su dedicación y talento son el reflejo del esfuerzo de nuestra institución.</p>
                    </div>
                </div>

                <!-- Logro 2 -->
                <div class="logro-item">
                    <div class="logro-imagen">
                        <img src="/images/logro 2.jpg" alt="Concurso Vida y Legado" onerror="this.parentElement.innerHTML='<div>Imagen: ensayo.jpg</div>'">
                    </div>
                    <div class="logro-contenido">
                        <div class="logro-numero">02</div>
                        <div class="logro-icon">
                            <i class="fas fa-pen-fancy"></i>
                        </div>
                        <h3>Concurso Escolar de Ensayo</h3>
                        <p>Participación destacada en el concurso escolar de ensayo "Vida y Legado", demostrando habilidades de pensamiento crítico y expresión literaria de nuestros estudiantes.</p>
                    </div>
                </div>

                <!-- Logro 3 -->
                <div class="logro-item">
                    <div class="logro-imagen">
                        <img src="/images/logro 3.jpg" alt="Mi Primera Tesis" onerror="this.parentElement.innerHTML='<div>Imagen: tesis.jpg</div>'">
                    </div>
                    <div class="logro-contenido">
                        <div class="logro-numero">03</div>
                        <div class="logro-icon">
                            <i class="fas fa-book"></i>
                        </div>
                        <h3>Primer Puesto Concurso Regional</h3>
                        <p>Reconocimiento al primer puesto en el concurso regional "Mi Primera Tesis", evidenciando la excelencia académica y investigativa de nuestros estudiantes.</p>
                    </div>
                </div>

                <!-- Logro 4 -->
                <div class="logro-item">
                    <div class="logro-imagen">
                        <img src="/images/logro 4.jpg" alt="Municipio Escolar" onerror="this.parentElement.innerHTML='<div>Imagen: municipio.jpg</div>'">
                    </div>
                    <div class="logro-contenido">
                        <div class="logro-numero">04</div>
                        <div class="logro-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3>Juramentación del Municipio Escolar</h3>
                        <p>Celebración de la juramentación de nuestro municipio escolar en la Municipalidad Provincial del Santa, reforzando los valores de ciudadanía y responsabilidad social.</p>
                    </div>
                </div>

                <!-- Logro 5 -->
                <div class="logro-item">
                    <div class="logro-imagen">
                        <img src="images\logro 5 .jpg" alt="Concurso de Bandas" onerror="this.parentElement.innerHTML='<div>Imagen: bandas.jpg</div>'">
                    </div>
                    <div class="logro-contenido">
                        <div class="logro-numero">05</div>
                        <div class="logro-icon">
                            <i class="fas fa-music"></i>
                        </div>
                        <h3>Logro en Concurso de Bandas</h3>
                        <p>Destacada participación de nuestra banda de música en concursos locales y regionales, demostrando talento artístico y disciplina musical de excelente nivel.</p>
                    </div>
                </div>

                <!-- Logro 6 -->
                <div class="logro-item">
                    <div class="logro-imagen">
                        <img src="/images/logro 6.jpg" alt="Concurso de Declamación" onerror="this.parentElement.innerHTML='<div>Imagen: declamacion.jpg</div>'">
                    </div>
                    <div class="logro-contenido">
                        <div class="logro-numero">06</div>
                        <div class="logro-icon">
                            <i class="fas fa-microphone"></i>
                        </div>
                        <h3>Primer Lugar en Declamación</h3>
                        <p>Primer lugar en el concurso de declamación, reconociendo a nuestros estudiantes por su elocuencia, expresión oral y dominio del arte de la palabra.</p>
                    </div>
                </div>


                <!-- Logro 7 - Concurso de Danza -->
                <div class="logro-item">
                    <div class="logro-imagen">
                        <img src="/images/logro 7.jpg" alt="Concurso de Danza" onerror="this.parentElement.innerHTML='<div style=\'display:flex; align-items:center; justify-content:center; height:100%; background:#e8e8e8;\'><div style=\'text-align:center; color:#999;\'><i class=\'fas fa-person-dancing\' style=\'font-size:3rem; margin-bottom:10px; display:block;\'></i><div>Imagen no disponible</div></div></div>'">
                    </div>
                    <div class="logro-contenido">
                        <div class="logro-numero">07</div>
                        <h3>Concurso de Danza</h3>
                        <p>Nuestra delegación obtuvo reconocimientos en el Concurso de Danza regional, destacando creatividad, técnica y trabajo en equipo.</p>
                    </div>
                </div>
                    </div>
                </div>
            </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="container">
             <div class="footer-content">
            <div class="footer-section">
                <h5>Instituto César Vallejo</h5>
                <p>Formando líderes del mañana con educación de calidad.</p>
                <div class="social-links">
                    <a href="https://web.facebook.com/profile.php?id=100093454330668&rdid=vqNnt3MDiRN87wGu&share_url=https%3A%2F%2Fweb.facebook.com%2Fshare%2F18wuzCSn9Z%2F%3F_rdc%3D1%26_rdr#" target="_blank" rel="noopener noreferrer"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://wa.me/51999999999" target="_blank" rel="noopener noreferrer"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
            <div class="footer-section">
                <h5>Enlaces Rápidos</h5>
                <ul>
                    <li><a href="/">Inicio</a></li>
                    <li><a href="/nosotros">Nosotros</a></li>
                   <li><a href="/logros">Logros</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h5>Académico</h5>
                <ul>
                    <li><a href="/primaria">Primaria</a></li>
                    <li><a href="/secundaria">Secundaria</a></li>
                    <li><a href="/areas">Áreas</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h5>Contactanos</h5>
                <ul>
                    <li><a href="https://web.facebook.com/profile.php?id=100093454330668&rdid=vqNnt3MDiRN87wGu&share_url=https%3A%2F%2Fweb.facebook.com%2Fshare%2F18wuzCSn9Z%2F%3F_rdc%3D1%26_rdr#" target="_blank" rel="noopener noreferrer">Facebook</a></li>
                    <li><a href="https://wa.me/51999999999" target="_blank" rel="noopener noreferrer">WhatsApp</a></li>
                </ul>
            </div>
        </div>
            <div class="footer-bottom">
                <p>&copy; 2026 Instituto Educativo César Vallejo. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <script>
        // Hamburger Menu
        const hamburger = document.getElementById('hamburger');
        const navMenu = document.getElementById('navMenu');

        hamburger.addEventListener('click', () => {
            navMenu.classList.toggle('active');
            hamburger.classList.toggle('active');
        });

        // Cerrar menu al hacer click en un link
        const navLinks = document.querySelectorAll('.nav-link');
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                navMenu.classList.remove('active');
                hamburger.classList.remove('active');
            });
        });

        // Dropdown menu
        const dropdownToggles = document.querySelectorAll('.dropdown-toggle');
        
        dropdownToggles.forEach(toggle => {
            toggle.addEventListener('click', (e) => {
                e.preventDefault();
                const dropdownItem = toggle.closest('.nav-item.dropdown');
                
                document.querySelectorAll('.nav-item.dropdown').forEach(item => {
                    if (item !== dropdownItem) {
                        item.classList.remove('active');
                    }
                });
                
                dropdownItem.classList.toggle('active');
            });
        });

        // Cerrar dropdown al hacer click fuera
        document.addEventListener('click', (e) => {
            if (!e.target.closest('.nav-item.dropdown')) {
                document.querySelectorAll('.nav-item.dropdown').forEach(item => {
                    item.classList.remove('active');
                });
            }
        });

        // Smooth scroll para links internos
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                const href = this.getAttribute('href');
                if (href !== '#') {
                    e.preventDefault();
                    const target = document.querySelector(href);
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                }
            });
        });

        // Efecto de sombra al hacer scroll
        window.addEventListener('scroll', () => {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.style.boxShadow = '0 10px 30px rgba(0, 0, 0, 0.2)';
            } else {
                navbar.style.boxShadow = '0 10px 30px rgba(0, 0, 0, 0.1)';
            }
        });

        // Animación de elementos al scrollear
        const observerOptions = {
            threshold: 0.3,
            rootMargin: '0px 0px -100px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting && !entry.target.classList.contains('animated')) {
                    entry.target.classList.add('animated');
                    entry.target.style.animation = 'slideInUp 0.6s ease forwards';
                }
            });
        }, observerOptions);

        document.querySelectorAll('.logro-item').forEach(el => {
            observer.observe(el);
        });

        console.log('✓ Página Logros - Sitio web cargado correctamente');
    </script>
</body>
</html>
