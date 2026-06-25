<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nivel Secundaria - Instituto Educativo César Vallejo</title>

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
            background: var(--white);
            line-height: 1.6;
            margin-top: 70px;
        }

        /* =========================
           NAVBAR
        ========================== */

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
            margin: auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            color: white;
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

        .navbar-logo a {
            color: white;
            text-decoration: none;
        }

        .nav-menu {
            display: flex;
            list-style: none;
            gap: 30px;
        }

        .nav-link {
            color: white;
            text-decoration: none;
            font-weight: 500;
            position: relative;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -5px;
            width: 0;
            height: 2px;
            background: white;
            transition: 0.3s;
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
            background: white;
            margin: 4px 0;
        }

        /* Dropdown */

        .nav-item {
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
            background: white;
            min-width: 220px;
            list-style: none;
            border-radius: 8px;
            box-shadow: var(--shadow-sm);
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: 0.3s;
            margin-top: 10px;
            z-index: 999;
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
            color: #333;
            text-decoration: none;
            transition: 0.3s;
        }

        .dropdown-item:hover {
            background: var(--light-bg);
            color: var(--accent-color);
            padding-left: 28px;
        }

        /* =========================
           HERO
        ========================== */

        .hero {
            background:
                linear-gradient(rgba(14, 26, 85, 0.75), rgba(14, 26, 85, 0.75)),
                url('https://images.unsplash.com/photo-1509062522246-3755977927d7?q=80&w=1600&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            min-height: 550px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            padding: 40px 20px;
        }

        .hero-content {
            max-width: 900px;
        }

        .hero-content h1 {
            font-size: 3.5rem;
            margin-bottom: 20px;
            animation: slideDown .8s ease;
        }

        .hero-content p {
            font-size: 1.2rem;
            opacity: 0.95;
            margin-bottom: 30px;
            animation: slideUp .8s ease;
        }

        .btn {
            display: inline-block;
            background: linear-gradient(135deg, var(--accent-color), #ff7b54);
            color: white;
            text-decoration: none;
            padding: 15px 35px;
            border-radius: 50px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow);
        }

        /* =========================
           GENERAL
        ========================== */

        .container {
            max-width: 1200px;
            margin: auto;
            padding: 0 20px;
        }

        .section {
            padding: 80px 0;
        }

        .section-header {
            text-align: center;
            margin-bottom: 60px;
        }

        .section-header h2 {
            color: var(--primary-color);
            font-size: 2.5rem;
            margin-bottom: 15px;
        }

        .section-header p {
            color: #666;
            font-size: 1.1rem;
        }

        /* =========================
           INFO
        ========================== */

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        .info-card {
            background: white;
            border-radius: 15px;
            padding: 35px;
            box-shadow: var(--shadow-sm);
            transition: 0.3s;
        }

        .info-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow);
        }

        .info-card i {
            width: 80px;
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            font-size: 2rem;
            margin-bottom: 25px;
        }

        .info-card h3 {
            margin-bottom: 15px;
            color: var(--primary-color);
        }

        .info-card p {
            color: #666;
        }

        /* =========================
           ACORDEON
        ========================== */

        .accordion {
            max-width: 1000px;
            margin: auto;
        }

        .accordion-item {
            margin-bottom: 20px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--shadow-sm);
        }

        .accordion-header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 22px;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 600;
            font-size: 1.1rem;
        }

        .accordion-content {
            max-height: 0;
            overflow: hidden;
            transition: max-height .4s ease;
            background: white;
        }

        .accordion-item.active .accordion-content {
            max-height: 1000px;
        }

        .accordion-text {
            padding: 30px;
        }

        .accordion-text h4 {
            color: var(--primary-color);
            margin-bottom: 15px;
        }

        .accordion-text p {
            color: #666;
            margin-bottom: 18px;
        }

        .accordion-text ul {
            list-style: none;
            margin-top: 15px;
        }

        .accordion-text li {
            margin: 12px 0;
            padding-left: 25px;
            position: relative;
            color: #666;
        }

        .accordion-text li::before {
            content: '✓';
            position: absolute;
            left: 0;
            color: var(--accent-color);
            font-weight: bold;
        }

        /* =========================
           FOOTER
        ========================== */

        .footer {
            background: #222;
            color: white;
            padding: 50px 0 20px;
            margin-top: 60px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-section h5 {
            margin-bottom: 20px;
        }

        .footer-section p,
        .footer-section a {
            color: #ccc;
            text-decoration: none;
        }

        .footer-section ul {
            list-style: none;
        }

        .footer-section ul li {
            margin-bottom: 10px;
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

        /* =========================
           POPUP VACANTES
        ========================== */

        .popup-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.6);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            animation: fadeOverlay .3s ease;
        }

        .popup-overlay.hidden {
            display: none;
        }

        @keyframes fadeOverlay {
            from { opacity: 0; }
            to   { opacity: 1; }
        }

        .popup-modal {
            background: #fff;
            border-radius: 16px;
            max-width: 500px;
            width: 100%;
            overflow: hidden;
            box-shadow: 0 25px 70px rgba(0, 0, 0, 0.35);
            animation: popIn .4s cubic-bezier(.175, .885, .32, 1.275);
        }

        @keyframes popIn {
            from { transform: scale(.8); opacity: 0; }
            to   { transform: scale(1); opacity: 1; }
        }

        .popup-header {
            background: linear-gradient(135deg, var(--primary-color), #1a2d8a);
            padding: 18px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .popup-header-left {
            display: flex;
            align-items: center;
            gap: 10px;
            color: white;
            font-weight: 600;
            font-size: 15px;
        }

        .popup-header-left i {
            font-size: 1.4rem;
            opacity: .9;
        }

        .popup-close {
            background: none;
            border: none;
            color: rgba(255, 255, 255, .7);
            font-size: 26px;
            line-height: 1;
            cursor: pointer;
            padding: 0;
            transition: .2s;
        }

        .popup-close:hover {
            color: white;
            transform: rotate(90deg);
        }

        .popup-body {
            padding: 30px 30px 24px;
        }

        .popup-badge {
            display: inline-block;
            background: linear-gradient(135deg, var(--primary-color), #1a2d8a);
            color: white;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            padding: 5px 14px;
            border-radius: 20px;
            margin-bottom: 18px;
        }

        .popup-body h2 {
            font-size: 26px;
            font-weight: 800;
            color: var(--primary-color);
            line-height: 1.2;
            margin-bottom: 8px;
        }

        .popup-body h2 span {
            color: var(--accent-color);
        }

        .popup-body > p {
            font-size: 14px;
            color: #666;
            margin-bottom: 0;
        }

        .popup-date-strip {
            display: flex;
            align-items: center;
            gap: 12px;
            background: #f0f3ff;
            border-radius: 10px;
            padding: 14px 16px;
            margin: 20px 0;
            border-left: 4px solid var(--primary-color);
        }

        .popup-date-strip i {
            color: var(--primary-color);
            font-size: 1.6rem;
            flex-shrink: 0;
        }

        .popup-date-strip p {
            margin: 0 0 2px;
            font-size: 12px;
            color: #888;
        }

        .popup-date-strip strong {
            font-size: 16px;
            color: var(--primary-color);
            font-weight: 700;
        }

        .popup-features {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 24px;
        }

        .popup-feat {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13.5px;
            color: #444;
        }

        .popup-feat i {
            color: var(--accent-color);
            font-size: 15px;
        }

        .popup-cta {
            display: block;
            width: 100%;
            background: linear-gradient(135deg, var(--accent-color), #ff7b54);
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 50px;
            padding: 15px;
            text-align: center;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: .25s;
            letter-spacing: .02em;
        }

        .popup-cta:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(245, 87, 108, .4);
            color: white;
        }

        .popup-skip {
            display: block;
            width: 100%;
            background: none;
            border: none;
            color: #aaa;
            font-size: 12.5px;
            margin-top: 14px;
            cursor: pointer;
            transition: .2s;
            text-align: center;
        }

        .popup-skip:hover {
            color: #666;
        }

        /* =========================
           ANIMACIONES
        ========================== */

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-30px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* =========================
           RESPONSIVE
        ========================== */

        @media (max-width: 768px) {

            .navbar-container {
                padding: 0 16px;
            }

            .hamburger {
                display: flex;
            }

            .nav-menu {
                position: fixed;
                top: 70px;
                left: -100%;
                width: 100%;
                flex-direction: column;
                background: rgba(0, 0, 0, 0.96);
                text-align: center;
                padding: 22px 0;
                transition: 0.3s;
                min-height: calc(100vh - 70px);
                overflow-y: auto;
                gap: 0;
                z-index: 999;
            }

            .nav-menu.active {
                left: 0;
            }

            .nav-menu li {
                width: 100%;
            }

            .nav-menu li a,
            .nav-menu .dropdown-toggle {
                display: block;
                width: 100%;
                padding: 14px 0;
                font-size: 1rem;
            }

            .nav-item.dropdown {
                width: 100%;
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

            .hero {
                padding: 40px 16px;
                min-height: 500px;
            }

            .hero-content h1 {
                font-size: 2.4rem;
            }

            .hero-content p {
                font-size: 1.05rem;
            }

            .section-header h2 {
                font-size: 2rem;
            }

            .section {
                padding: 70px 0;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }

            .info-card {
                padding: 30px;
            }

            .accordion-header {
                padding: 18px 20px;
            }

            .accordion-text {
                padding: 24px;
            }

            .footer-content {
                gap: 30px;
            }

            .popup-body {
                padding: 22px 20px 18px;
            }

            .popup-body h2 {
                font-size: 22px;
            }

            .popup-features {
                grid-template-columns: 1fr;
                gap: 8px;
            }
        }

        @media (max-width: 480px) {

            .navbar-logo span {
                display: none;
            }

            .hero {
                min-height: 420px;
            }

            .hero-content h1 {
                font-size: 1.8rem;
            }

            .hero-content p {
                font-size: 1rem;
            }

            .section {
                padding: 60px 0;
            }

            .section-header {
                margin-bottom: 40px;
            }

            .section-header h2 {
                font-size: 1.8rem;
            }

            .section-header p,
            .accordion-text p,
            .accordion-text li,
            .footer-section p,
            .footer-section a,
            .footer-bottom p {
                font-size: 0.95rem;
            }

            .info-card {
                padding: 25px;
            }

            .accordion-item {
                margin-bottom: 18px;
            }

            .accordion-text {
                padding: 20px;
            }

            .footer {
                padding: 40px 0 20px;
            }
        }
    </style>
</head>

<body>

    <!-- =====================
         POPUP VACANTES
    ====================== -->

    <div class="popup-overlay" id="popupOverlay" role="dialog" aria-modal="true" aria-labelledby="popupTitle">

        <div class="popup-modal">

            <div class="popup-header">
                <div class="popup-header-left">
                    <i class="fas fa-bullhorn"></i>
                    Instituto César Vallejo
                </div>
                <button class="popup-close" id="popupClose" aria-label="Cerrar">×</button>
            </div>

            <div class="popup-body">

                <span class="popup-badge">Inscripciones abiertas</span>

                <h2 id="popupTitle">
                    ¡Vacantes disponibles<br>
                    <span>para el 2026!</span>
                </h2>

                <p>Asegura el futuro de tu hijo en nuestra institución.</p>

                <div class="popup-date-strip">
                    <i class="fas fa-calendar-alt"></i>
                    <div>
                        <p>Período de inscripción</p>
                        <strong>Del 2 al 11 de enero</strong>
                    </div>
                </div>

                <div class="popup-features">
                    <div class="popup-feat">
                        <i class="fas fa-check-circle"></i> Nivel Primaria
                    </div>
                    <div class="popup-feat">
                        <i class="fas fa-check-circle"></i> Nivel Secundaria
                    </div>
                    <div class="popup-feat">
                        <i class="fas fa-check-circle"></i> Cupos limitados
                    </div>
                    <div class="popup-feat">
                        <i class="fas fa-check-circle"></i> Atención personalizada
                    </div>
                </div>

                <a href="/contacto" class="popup-cta">
                    Solicitar información &rarr;
                </a>

                <button class="popup-skip" id="popupSkip">
                    No me interesa por ahora
                </button>

            </div>

        </div>

    </div>

    <!-- =====================
         NAVBAR
    ====================== -->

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

                <li>
                    <a href="/" class="nav-link">Inicio</a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle">
                        Nosotros <i class="fas fa-chevron-down"></i>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="/nosotros">Sobre Nosotros</a></li>
                        <li><a class="dropdown-item" href="/logros">Logros</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle">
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

    <!-- =====================
         HERO
    ====================== -->

    <section class="hero">
        <div class="hero-content">
            <h1>Nivel Secundaria</h1>
            <p>
                Formamos estudiantes con pensamiento crítico, liderazgo,
                compromiso social y preparación académica para enfrentar
                los retos universitarios y profesionales del futuro.
            </p>
            <a href="#programa" class="btn">Conocer Programa</a>
        </div>
    </section>

    <!-- =====================
         INFORMACIÓN
    ====================== -->

    <section class="section">
        <div class="container">

            <div class="section-header">
                <h2>Formación Integral</h2>
                <p>Una educación moderna orientada al desarrollo académico, humano y tecnológico.</p>
            </div>

            <div class="info-grid">

                <div class="info-card">
                    <i class="fas fa-laptop-code"></i>
                    <h3>Tecnología Educativa</h3>
                    <p>
                        Incorporamos herramientas digitales, plataformas
                        virtuales y metodologías innovadoras que fortalecen
                        el aprendizaje dinámico y colaborativo.
                    </p>
                </div>

                <div class="info-card">
                    <i class="fas fa-brain"></i>
                    <h3>Pensamiento Crítico</h3>
                    <p>
                        Impulsamos la investigación, el análisis y la solución
                        de problemas mediante proyectos interdisciplinarios.
                    </p>
                </div>

                <div class="info-card">
                    <i class="fas fa-users"></i>
                    <h3>Liderazgo Juvenil</h3>
                    <p>
                        Promovemos valores, trabajo en equipo y participación
                        activa en actividades culturales, deportivas y sociales.
                    </p>
                </div>

            </div>

        </div>
    </section>

    <!-- =====================
         ACORDEON
    ====================== -->

    <section class="section" id="programa" style="background: var(--light-bg);">
        <div class="container">

            <div class="section-header">
                <h2>Programa Académico</h2>
                <p>Conoce nuestra propuesta educativa para el nivel secundaria</p>
            </div>

            <div class="accordion">

                <!-- ITEM 1 -->
                <div class="accordion-item active">
                    <div class="accordion-header">
                        <span><i class="fas fa-book-open"></i> Introducción</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="accordion-content">
                        <div class="accordion-text">
                            <h4>Educación orientada al futuro</h4>
                            <p>
                                Nuestro nivel secundaria está diseñado para fortalecer las
                                competencias académicas, científicas y humanísticas de los
                                estudiantes, preparándolos para los desafíos universitarios
                                y profesionales.
                            </p>
                            <ul>
                                <li>Desarrollo de habilidades analíticas</li>
                                <li>Formación ética y ciudadana</li>
                                <li>Aprendizaje basado en competencias</li>
                                <li>Preparación preuniversitaria</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- ITEM 2 -->
                <div class="accordion-item">
                    <div class="accordion-header">
                        <span><i class="fas fa-chalkboard-teacher"></i> Metodología</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="accordion-content">
                        <div class="accordion-text">
                            <h4>Metodologías activas e innovadoras</h4>
                            <p>
                                Aplicamos estrategias pedagógicas centradas en el estudiante,
                                integrando investigación, trabajo colaborativo y tecnología educativa.
                            </p>
                            <ul>
                                <li>Aprendizaje Basado en Proyectos</li>
                                <li>Educación STEAM</li>
                                <li>Gamificación educativa</li>
                                <li>Uso de plataformas virtuales</li>
                                <li>Laboratorios y talleres prácticos</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- ITEM 3 -->
                <div class="accordion-item">
                    <div class="accordion-header">
                        <span><i class="fas fa-cogs"></i> Estrategias de Implementación</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="accordion-content">
                        <div class="accordion-text">
                            <h4>Aplicación del modelo educativo institucional</h4>
                            <p>
                                Nuestro programa de secundaria se implementa mediante una
                                planificación académica integral que articula la enseñanza
                                teórica con experiencias prácticas, promoviendo un aprendizaje
                                significativo y contextualizado.
                            </p>
                            <p>
                                Los docentes desarrollan sesiones dinámicas enfocadas en la
                                resolución de problemas, investigación y participación activa
                                del estudiante, fortaleciendo su autonomía y capacidad de liderazgo.
                            </p>
                            <ul>
                                <li>Uso de aulas digitales e interactivas</li>
                                <li>Seguimiento académico personalizado mediante tutorías permanentes</li>
                                <li>Programas de reforzamiento y nivelación académica</li>
                                <li>Desarrollo de ferias científicas, debates y exposiciones</li>
                                <li>Integración de proyectos interdisciplinarios</li>
                                <li>Actividades deportivas, artísticas y culturales</li>
                                <li>Orientación vocacional y preparación preuniversitaria</li>
                                <li>Participación activa de padres de familia en el proceso educativo</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- ITEM 4 -->
                <div class="accordion-item">
                    <div class="accordion-header">
                        <span><i class="fas fa-chart-line"></i> Evaluación</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="accordion-content">
                        <div class="accordion-text">
                            <h4>Evaluación continua y formativa</h4>
                            <p>
                                La evaluación busca medir el progreso académico, actitudinal
                                y competencial del estudiante de manera integral.
                            </p>
                            <ul>
                                <li>Evaluaciones permanentes</li>
                                <li>Rúbricas por competencias</li>
                                <li>Retroalimentación continua</li>
                                <li>Seguimiento del rendimiento académico</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- ITEM 5 -->
                <div class="accordion-item">
                    <div class="accordion-header">
                        <span><i class="fas fa-lightbulb"></i> Conclusiones</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="accordion-content">
                        <div class="accordion-text">
                            <h4>Compromiso con la excelencia educativa</h4>
                            <p>
                                El nivel secundaria del Instituto Educativo César Vallejo representa
                                una etapa fundamental en la formación integral de nuestros estudiantes,
                                ya que consolida conocimientos, fortalece valores y desarrolla
                                capacidades necesarias para afrontar con éxito los retos académicos
                                y sociales del siglo XXI.
                            </p>
                            <p>
                                Nuestra propuesta educativa prioriza el desarrollo de ciudadanos
                                críticos, responsables y comprometidos con su entorno, promoviendo
                                una educación basada en la innovación, la investigación y la
                                formación humana.
                            </p>
                            <ul>
                                <li>Estudiantes preparados para el ingreso universitario</li>
                                <li>Formación sólida en ciencias, letras y tecnología</li>
                                <li>Desarrollo de liderazgo y responsabilidad social</li>
                                <li>Capacidad para resolver problemas y trabajar en equipo</li>
                                <li>Formación ética y compromiso con la sociedad</li>
                                <li>Preparación para enfrentar desafíos profesionales y personales</li>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- =====================
         FOOTER
    ====================== -->

    <footer class="footer">
        <div class="container">

            <div class="footer-content">

                <div class="footer-section">
                    <h5>Instituto César Vallejo</h5>
                    <p>Formando líderes del mañana con educación de calidad.</p>
                    <div class="social-links">
                        <a href="https://web.facebook.com/profile.php?id=100093454330668" target="_blank" rel="noopener noreferrer">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://wa.me/51999999999" target="_blank" rel="noopener noreferrer">
                            <i class="fab fa-whatsapp"></i>
                        </a>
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
                    <h5>Contáctanos</h5>
                    <ul>
                        <li><a href="https://web.facebook.com/profile.php?id=100093454330668" target="_blank" rel="noopener noreferrer">Facebook</a></li>
                        <li><a href="https://wa.me/51999999999" target="_blank" rel="noopener noreferrer">WhatsApp</a></li>
                    </ul>
                </div>

            </div>

            <div class="footer-bottom">
                <p>&copy; 2026 Instituto Educativo César Vallejo. Todos los derechos reservados.</p>
            </div>

        </div>
    </footer>

    <!-- =====================
         JAVASCRIPT
    ====================== -->

    <script>

        /* ---- POPUP VACANTES ---- */

        const popupOverlay = document.getElementById('popupOverlay');
        const popupClose   = document.getElementById('popupClose');
        const popupSkip    = document.getElementById('popupSkip');

        // Mostrar solo una vez por sesión
        if (!sessionStorage.getItem('popupVacantesCerrado')) {
            popupOverlay.classList.remove('hidden');
        } else {
            popupOverlay.classList.add('hidden');
        }

        function cerrarPopup() {
            popupOverlay.classList.add('hidden');
            sessionStorage.setItem('popupVacantesCerrado', '1');
        }

        popupClose.addEventListener('click', cerrarPopup);
        popupSkip.addEventListener('click', cerrarPopup);

        // Cerrar al hacer clic fuera del modal
        popupOverlay.addEventListener('click', function (e) {
            if (e.target === popupOverlay) cerrarPopup();
        });

        // Cerrar con tecla Escape
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') cerrarPopup();
        });

        /* ---- MENU RESPONSIVE ---- */

        const hamburger = document.getElementById('hamburger');
        const navMenu   = document.getElementById('navMenu');

        hamburger.addEventListener('click', () => {
            navMenu.classList.toggle('active');
        });

        /* ---- DROPDOWN ---- */

        const dropdownToggles = document.querySelectorAll('.dropdown-toggle');

        dropdownToggles.forEach(toggle => {
            toggle.addEventListener('click', (e) => {
                e.preventDefault();
                const dropdownItem = toggle.closest('.nav-item.dropdown');
                document.querySelectorAll('.nav-item.dropdown').forEach(item => {
                    if (item !== dropdownItem) item.classList.remove('active');
                });
                dropdownItem.classList.toggle('active');
            });
        });

        document.addEventListener('click', (e) => {
            if (!e.target.closest('.nav-item.dropdown')) {
                document.querySelectorAll('.nav-item.dropdown').forEach(item => {
                    item.classList.remove('active');
                });
            }
        });

        /* ---- ACORDEON ---- */

        const accordionHeaders = document.querySelectorAll('.accordion-header');

        accordionHeaders.forEach(header => {
            header.addEventListener('click', () => {
                const item     = header.parentElement;
                const isActive = item.classList.contains('active');
                document.querySelectorAll('.accordion-item').forEach(acc => acc.classList.remove('active'));
                if (!isActive) item.classList.add('active');
            });
        });

        /* ---- EFECTO NAVBAR ---- */

        window.addEventListener('scroll', () => {
            const navbar = document.querySelector('.navbar');
            navbar.style.boxShadow = window.scrollY > 50
                ? '0 10px 30px rgba(0,0,0,0.2)'
                : '0 10px 30px rgba(0,0,0,0.1)';
        });

        /* ---- SCROLL SUAVE ---- */

        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        });

        console.log('✓ Página Secundaria cargada correctamente');

    </script>

</body>
</html>