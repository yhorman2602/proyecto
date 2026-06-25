<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nosotros - Instituto Educativo César Vallejo</title>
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

        /* Historia */
        .historia-section {
            background: var(--light-bg);
        }

        .historia-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }

        .historia-text h3 {
            color: var(--primary-color);
            font-size: 2rem;
            margin-bottom: 20px;
        }

        .historia-text p {
            color: #666;
            margin-bottom: 15px;
            line-height: 1.8;
            text-align: justify;
        }

        .historia-image {
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            padding: 40px;
            border-radius: 10px;
            text-align: center;
            color: var(--white);
        }

        .historia-image i {
            font-size: 120px;
            opacity: 0.8;
            margin-bottom: 20px;
        }

        .year-badge {
            background: var(--accent-color);
            color: var(--white);
            padding: 15px 25px;
            border-radius: 50px;
            font-size: 1.2rem;
            font-weight: bold;
            display: inline-block;
        }

        /* Misión, Visión, Valores */
        .valores-section {
            background: var(--white);
        }

        .valores-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 40px;
        }

        .valor-card {
            background: var(--light-bg);
            padding: 40px;
            border-radius: 10px;
            text-align: center;
            transition: all 0.3s ease;
            border-top: 4px solid var(--primary-color);
        }

        .valor-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow);
        }

        .valor-card i {
            font-size: 3rem;
            color: var(--accent-color);
            margin-bottom: 20px;
        }

        .valor-card h3 {
            color: var(--primary-color);
            margin-bottom: 15px;
            font-size: 1.5rem;
        }

        .valor-card p {
            color: #666;
            line-height: 1.8;
        }

        /* Equipo Directivo */
        .equipo-section {
            background: var(--light-bg);
        }

        .equipo-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }

        .miembro-card {
            background: var(--white);
            border-radius: 10px;
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            transition: all 0.3s ease;
            text-align: center;
        }

        .miembro-card:hover {
            transform: scale(1.05);
            box-shadow: var(--shadow);
        }

        .miembro-avatar {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: var(--white);
            padding: 40px 20px;
            font-size: 80px;
        }

        .miembro-info {
            padding: 30px;
        }

        .miembro-info h4 {
            color: var(--primary-color);
            margin-bottom: 8px;
            font-size: 1.3rem;
        }

        .miembro-info p {
            color: var(--accent-color);
            font-size: 0.95rem;
            margin-bottom: 10px;
        }

        .miembro-info small {
            color: #666;
            display: block;
            line-height: 1.6;
        }

        /* Logros */
        .logros-section {
            background: var(--white);
        }

        .logros-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }

        .logro-card {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: var(--white);
            padding: 40px 30px;
            border-radius: 10px;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .logro-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow);
        }

        .logro-number {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .logro-card h4 {
            margin-bottom: 10px;
            font-size: 1.1rem;
        }

        .logro-card p {
            font-size: 0.9rem;
            opacity: 0.9;
        }

        /* Infraestructura */
        .infraestructura-section {
            background: var(--light-bg);
        }

        .infra-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }

        .infra-item {
            background: var(--white);
            padding: 40px 30px;
            border-radius: 10px;
            text-align: center;
            box-shadow: var(--shadow-sm);
            transition: all 0.3s ease;
        }

        .infra-item:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow);
        }

        .infra-item i {
            font-size: 3rem;
            color: var(--accent-color);
            margin-bottom: 20px;
        }

        .infra-item h4 {
            color: var(--primary-color);
            margin-bottom: 15px;
            font-size: 1.3rem;
        }

        .infra-item p {
            color: #666;
            line-height: 1.8;
        }

        /* Estilos para imágenes del equipo */
        .director-img,
        .profesores-img {
            transition: transform 0.3s ease, filter 0.3s ease;
        }

        .director-img:hover,
        .profesores-img:hover {
            transform: scale(1.05);
            filter: brightness(1.1);
        }

        /* Responsive equipo */
        @media (max-width: 768px) {
            #equipo > .container > div {
                grid-template-columns: 1fr !important;
            }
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

        /* Responsive */
        @media (max-width: 768px) {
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
                padding: 22px 0;
                gap: 0;
                min-height: calc(100vh - 70px);
                overflow-y: auto;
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

            .hamburger {
                display: flex;
            }

            .hero-section {
                padding: 70px 20px 60px;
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

            .historia-content,
            .valores-grid,
            .equipo-grid,
            .infra-grid {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .historia-image,
            .miembro-card,
            .infra-item {
                min-height: auto;
            }

            .year-badge,
            .valor-card,
            .logro-card,
            .infra-item {
                padding: 30px 20px;
            }

            .logro-card {
                margin-bottom: 10px;
            }

            .footer {
                padding: 40px 0 20px;
            }
        }

        @media (max-width: 480px) {
            .navbar-logo span {
                display: none;
            }

            .hero-section {
                padding: 50px 16px 50px;
            }

            .hero-section h1 {
                font-size: 1.8rem;
            }

            .hero-section p,
            .section-header p,
            .historia-text p,
            .valor-card p,
            .miembro-info small,
            .infra-item p,
            .footer-section p,
            .footer-section a {
                font-size: 0.95rem;
            }

            .section {
                padding: 50px 0;
            }

            .valor-card {
                padding: 25px;
            }

            .valor-card i {
                font-size: 2rem;
            }

            .miembro-card {
                padding-bottom: 20px;
            }

            .miembro-avatar {
                padding: 30px 20px;
                font-size: 60px;
            }

            .logro-card,
            .infra-item {
                padding: 25px 18px;
            }

            .footer-content {
                gap: 30px;
            }

            .footer-section ul li {
                margin-bottom: 8px;
            }

            .footer-bottom {
                font-size: 0.95rem;
            }
        }
    </style>
</head>

<body>
   <!-- NAVBAR ESTÁTICO -->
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
            <h1>Conoce Nuestro Instituto</h1>
            <p>Más de 50 años formando líderes, profesionales y ciudadanos comprometidos con la excelencia educativa</p>
        </div>
    </section>

    <!-- HISTORIA -->
    <section id="historia" class="section historia-section">
        <div class="container">
            <div class="section-header">
                <h2>Nuestra Historia</h2>
                <p>Una trayectoria de excelencia y compromiso educativo</p>
            </div>
            <div class="historia-content">
                <div class="historia-text">
                    <h3>Fundación y Trayectoria</h3>
                    <p>
                        El Instituto Educativo César Vallejo fue fundado en 1974 con la visión de transformar la educación en nuestra región. 
                        Desde nuestros inicios, nos hemos comprometido con la formación integral de nuestros estudiantes.
                    </p>
                    <p>
                        A lo largo de más de cinco décadas, hemos crecido de una pequeña institución a una de las más reconocidas en el ámbito educativo. 
                        Nuestro crecimiento se debe al esfuerzo constante de maestros dedicados y el apoyo de familias que confían en nuestro modelo educativo.
                    </p>
                    <p>
                        Hoy en día, contamos con modernos espacios, docentes capacitados y un currículo actualizado que prepara a nuestros estudiantes 
                        para los retos del mundo contemporáneo.
                    </p>
                    <div style="margin-top: 30px;">
                        <span class="year-badge">Desde 1974</span>
                    </div>
                </div>
                <div class="historia-image">
                    <i class="fas fa-book-open"></i>
                    <h4 style="margin-top: 20px;">50+ Años de Historia</h4>
                    <p style="margin-top: 10px;">Educando generaciones, transformando vidas</p>
                </div>
            </div>
        </div>
    </section>

    <!-- MISIÓN, VISIÓN Y VALORES -->
    <section class="section valores-section">
        <div class="container">
            <div class="section-header">
                <h2>Misión, Visión y Valores</h2>
                <p>Los pilares que guían nuestro quehacer educativo</p>
            </div>
            <div class="valores-grid">
                <div class="valor-card">
                    <i class="fas fa-bullseye"></i>
                    <h3>Misión</h3>
                    <p>
                        Formar estudiantes íntegros, críticos y competentes, que contribuyan de manera positiva 
                        a la construcción de una sociedad más justa, democrática y sostenible a través de una 
                        educación de calidad y pertinencia.
                    </p>
                </div>
                <div class="valor-card">
                    <i class="fas fa-telescope"></i>
                    <h3>Visión</h3>
                    <p>
                        Ser un instituto educativo de excelencia, reconocido por la formación de líderes transformadores, 
                        la calidad de sus docentes y el desarrollo de competencias que permitan a nuestros egresados 
                        insertarse exitosamente en la educación superior y el mundo laboral.
                    </p>
                </div>
                <div class="valor-card">
                    <i class="fas fa-heart"></i>
                    <h3>Valores</h3>
                    <p>
                        <strong>Excelencia:</strong> Búsqueda constante de la calidad<br>
                        <strong>Integridad:</strong> Actuamos con honestidad y transparencia<br>
                        <strong>Inclusión:</strong> Respeto por la diversidad<br>
                        <strong>Compromiso:</strong> Dedicación a la educación
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- EQUIPO DIRECTIVO -->
    <section id="equipo" class="section equipo-section">
        <div class="container">
            <div class="section-header">
                <h2>Nuestro Equipo Directivo</h2>
                <p>Profesionales comprometidos con la educación de calidad</p>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center; margin-top: 50px;">
                <!-- DIRECTOR GENERAL -->
                <div>
                    <div style="
                        border-radius: 15px;
                        overflow: hidden;
                        box-shadow: var(--shadow);
                        margin-bottom: 30px;
                        height: 500px;">
                        <img src="{{ asset('images/director.png') }}" alt="Director General" style="
                            width: 100%;
                            height: 100%;
                            object-fit: cover;
                            display: block;
                            transition: transform 0.3s ease;
                        " class="director-img">
                    </div>
                    <h3 style="color: var(--primary-color); font-size: 1.8rem; margin-bottom: 10px;">Dr. Gilmer Robinson López Martiínez </h3>
                    <p style="color: var(--accent-color); font-size: 1.1rem; font-weight: 600; margin-bottom: 12px;">Director General</p>
                    <p style="color: #666; line-height: 1.8; font-size: 0.95rem;">
                        Con más de 25 años de experiencia en gestión educativa, el Dr. Gilmer Robinson López Martiínez lidera nuestra institución 
                        con visión estratégica y compromiso con la excelencia académica.
                    </p>
                </div>

                <!-- EQUIPO DE PROFESORES -->
                <div>
                    <div style="
                        border-radius: 15px;
                        overflow: hidden;
                        box-shadow: var(--shadow);
                        margin-bottom: 30px;
                        height: 500px;
                    ">
                        <img src="{{ asset('images/profesores.png') }}" alt="Equipo de Profesores" style="
                            width: 100%;
                            height: 100%;
                            object-fit: cover;
                            display: block;
                            transition: transform 0.3s ease;
                        " class="profesores-img">
                    </div>
                    <h3 style="color: var(--primary-color); font-size: 1.8rem; margin-bottom: 10px;">Equipo Docente</h3>
                    <p style="color: var(--accent-color); font-size: 1.1rem; font-weight: 600; margin-bottom: 12px;">25+ Profesionales Capacitados</p>
                    <p style="color: #666; line-height: 1.8; font-size: 0.95rem;">
                        Nuestro equipo está compuesto por profesores especializados, dedicados y comprometidos con la formación integral 
                        y el desarrollo académico de cada estudiante.
                    </p>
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

        // Animación de números al cargar
        const observerOptions = {
            threshold: 0.5,
            rootMargin: '0px 0px -100px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting && !entry.target.classList.contains('animated')) {
                    entry.target.classList.add('animated');
                    entry.target.style.animation = 'fadeIn 0.6s ease forwards';
                }
            });
        }, observerOptions);

        document.querySelectorAll('.logro-card, .valor-card, .infra-item').forEach(el => {
            observer.observe(el);
        });

        console.log('✓ Página Nosotros - Sitio web cargado correctamente');
    </script>
</body>
</html>
