<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instituto Educativo César Vallejo</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #0e1a55;
            --secondary-color: #0e1a55;
            --accent-color: #f5576c;
            --whatsapp: #25d366;
            --text-color: #333;
            --light-bg: #f8f9fa;
            --white: #ffffff;
            --shadow: 0 10px 30px rgba(0,0,0,0.1);
            --shadow-sm: 0 5px 15px rgba(0,0,0,0.08);
        }

        * { margin:0; padding:0; box-sizing:border-box; }
        html { scroll-behavior:smooth; }

        body {
            font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;
            color:var(--text-color);
            line-height:1.6;
            background:var(--white);
        }

        /* ===== NAVBAR ===== */
        .navbar {
            position:fixed; top:0; width:100%;
            background:linear-gradient(90deg,var(--primary-color),var(--secondary-color));
            box-shadow:var(--shadow); z-index:1000; padding:0.5rem 0;
        }
        .navbar-container {
            max-width:1200px; margin:0 auto; padding:0 20px;
            display:flex; justify-content:space-between; align-items:center;
        }
        .navbar-logo { display:flex; align-items:center; gap:10px; color:white; font-size:1.5rem; font-weight:bold; }
        .navbar-logo-img { height:50px; width:auto; object-fit:contain; }
        .navbar-logo i { font-size:2rem; }
        .navbar-logo a { color:white; text-decoration:none; }
        .nav-menu { display:flex; list-style:none; gap:30px; }
        .nav-link { color:white; text-decoration:none; font-weight:500; position:relative; transition:opacity .3s; }
        .nav-link::after { content:''; position:absolute; bottom:-5px; left:0; width:0; height:2px; background:white; transition:width .3s; }
        .nav-link:hover::after { width:100%; }
        .hamburger { display:none; flex-direction:column; cursor:pointer; }
        .hamburger span { width:25px; height:3px; background:white; margin:5px 0; transition:.3s; }
        .nav-item { position:relative; }
        .dropdown-toggle { display:flex; align-items:center; gap:8px; }
        .dropdown-menu {
            position:absolute; top:100%; left:0; background:white;
            list-style:none; min-width:220px; border-radius:8px;
            box-shadow:var(--shadow-sm); opacity:0; visibility:hidden;
            transform:translateY(-10px); transition:.3s; z-index:1001; margin-top:10px;
        }
        .nav-item.dropdown:hover .dropdown-menu,
        .nav-item.dropdown.active .dropdown-menu { opacity:1; visibility:visible; transform:translateY(0); }
        .dropdown-item { display:block; padding:12px 20px; color:#333; text-decoration:none; transition:.3s; font-weight:500; }
        .dropdown-item:hover { background:var(--light-bg); color:var(--accent-color); padding-left:26px; }

        /* ===== SLIDER ===== */
        .slider-container {
            margin-top:60px; position:relative; height:600px; overflow:hidden;
        }
        .slide {
            position:absolute; width:100%; height:100%;
            display:flex; align-items:center; justify-content:center;
            padding:0; opacity:0; transition:opacity .8s ease-in-out; top:0; left:0;
            background-size:cover; background-position:center;
        }
        .slide.active { opacity:1; }
        .slide-content { display:none; }
        .slide-image { display:none; }
        .slider-btn {
            position:absolute; top:50%; transform:translateY(-50%);
            background:rgba(255,255,255,.3); color:white; border:none;
            width:60px; height:60px; border-radius:50%; cursor:pointer;
            font-size:1.5rem; transition:.3s; z-index:10;
        }
        .slider-btn:hover { background:rgba(255,255,255,.6); transform:translateY(-50%) scale(1.1); }
        .slider-btn.prev { left:30px; }
        .slider-btn.next { right:30px; }
        .slider-indicators {
            position:absolute; bottom:30px; left:50%; transform:translateX(-50%);
            display:flex; gap:15px; z-index:10;
        }
        .indicator { width:12px; height:12px; border-radius:50%; background:rgba(255,255,255,.5); cursor:pointer; transition:.3s; }
        .indicator.active { background:white; transform:scale(1.3); }

        /* ===== GENERAL ===== */
        .container { max-width:1200px; margin:0 auto; padding:0 20px; }
        .section { padding:80px 0; }
        .section-header { text-align:center; margin-bottom:60px; }
        .section-header h2 { font-size:2.5rem; color:var(--primary-color); margin-bottom:10px; }
        .section-header p  { font-size:1.1rem; color:#666; }

        /* ===== BOTONES ===== */
        .btn {
            display:inline-flex; align-items:center; gap:8px;
            padding:12px 28px; border:none; border-radius:50px;
            font-size:.95rem; cursor:pointer; transition:.3s;
            font-weight:600; text-decoration:none;
        }
        .btn-primary {
            background:linear-gradient(135deg,var(--primary-color),#1a2f7a);
            color:white;
        }
        .btn-primary:hover { transform:translateY(-3px); box-shadow:0 8px 20px rgba(14,26,85,.35); }
        .btn-outline {
            background:transparent; color:var(--primary-color);
            border:2px solid var(--primary-color);
        }
        .btn-outline:hover { background:var(--primary-color); color:white; transform:translateY(-3px); }
        .btn-accent {
            background:linear-gradient(135deg,var(--accent-color),#ff7b54);
            color:white;
        }
        .btn-accent:hover { transform:translateY(-3px); box-shadow:0 8px 20px rgba(245,87,108,.35); }
        .btn-wsp {
            background:linear-gradient(135deg,#25d366,#128c7e);
            color:white;
        }
        .btn-wsp:hover { transform:translateY(-3px); box-shadow:0 8px 20px rgba(37,211,102,.35); }

        /* ===== SECCIÓN NOSOTROS ===== */
        .nosotros-section { background:var(--light-bg); }
        .nosotros-layout {
            display:grid; grid-template-columns:1fr 1fr; gap:60px; align-items:center;
        }
        .nosotros-img-wrap { position:relative; }
        .nosotros-img-wrap img {
            width:100%; height:380px; object-fit:cover;
            border-radius:16px; box-shadow:var(--shadow); display:block;
        }
        .nosotros-badge {
            position:absolute; bottom:-18px; right:-18px;
            background:linear-gradient(135deg,var(--primary-color),#1a2f7a);
            color:white; padding:18px 22px; border-radius:12px;
            text-align:center; box-shadow:0 5px 15px rgba(0,0,0,.2);
        }
        .nosotros-badge strong { font-size:2rem; display:block; line-height:1; }
        .nosotros-badge span   { font-size:.8rem; opacity:.9; }
        .nosotros-text h3 { color:var(--primary-color); font-size:1.8rem; margin-bottom:18px; }
        .nosotros-text p  { color:#666; line-height:1.9; margin-bottom:16px; }
        .nosotros-valores { list-style:none; margin:20px 0 30px; }
        .nosotros-valores li {
            padding:10px 0; display:flex; align-items:center;
            gap:12px; color:#555; border-bottom:1px solid #eee;
        }
        .nosotros-valores li:last-child { border-bottom:none; }
        .nosotros-valores i { color:var(--accent-color); font-size:1.1rem; width:20px; }

        /* ===== SECCIÓN LOGROS ===== */
        .logros-section { background:var(--white); }
        .logros-grid {
            display:grid; grid-template-columns:repeat(auto-fit,minmax(240px,1fr)); gap:24px;
            margin-bottom:50px;
        }
        .logro-card {
            background:white; border-radius:16px; padding:32px 24px;
            box-shadow:var(--shadow-sm); text-align:center;
            transition:.3s; border-top:4px solid var(--primary-color);
        }
        .logro-card:hover { transform:translateY(-8px); box-shadow:var(--shadow); }
        .logro-icon {
            width:70px; height:70px; border-radius:50%; margin:0 auto 18px;
            background:linear-gradient(135deg,var(--primary-color),#1a2f7a);
            display:flex; align-items:center; justify-content:center;
            color:white; font-size:1.8rem;
        }
        .logro-num { font-size:2.5rem; font-weight:800; color:var(--primary-color); line-height:1; }
        .logro-card h4 { color:var(--text-color); margin:8px 0 10px; font-size:1rem; }
        .logro-card p  { color:#888; font-size:.88rem; }
        .logros-center { text-align:center; }

        /* ===== SECCIÓN PROPUESTA EDUCATIVA ===== */
        .propuesta-section { background:var(--light-bg); }
        .propuesta-grid {
            display:grid; grid-template-columns:repeat(auto-fit,minmax(260px,1fr)); gap:28px;
            margin-bottom:20px;
        }
        .propuesta-card {
            background:white; border-radius:16px; overflow:hidden;
            box-shadow:var(--shadow-sm); transition:.3s;
        }
        .propuesta-card:hover { transform:translateY(-8px); box-shadow:var(--shadow); }
        .propuesta-header {
            padding:0;
            background-size:cover; background-position:center;
            color:white; text-align:center; position:relative; min-height:280px;
            display:flex; flex-direction:column; justify-content:flex-end; align-items:center;
        }
        .propuesta-header::before {
            content:''; position:absolute; top:0; left:0; right:0; bottom:0;
            background:linear-gradient(to top,rgba(14,26,85,0.2),rgba(14,26,85,0.05) 50%,transparent);
            z-index:1;
        }
        .propuesta-header h3,
        .propuesta-header small {
            position:relative; z-index:2; padding-bottom:20px;
        }
        .propuesta-header h3 { font-size:1.25rem; margin:0; }
        .propuesta-header small { opacity:1; font-size:.85rem; margin:0; padding-top:0; }
        .propuesta-body { padding:24px 28px; }
        .propuesta-body p { color:#666; font-size:.93rem; line-height:1.7; margin-bottom:18px; }
        .propuesta-tags { display:flex; flex-wrap:wrap; gap:8px; margin-bottom:20px; }
        .tag {
            background:var(--light-bg); color:var(--primary-color);
            padding:4px 12px; border-radius:50px; font-size:.78rem; font-weight:600;
        }
        .propuesta-link {
            display:inline-flex; align-items:center; gap:6px;
            color:var(--primary-color); font-weight:700; font-size:.9rem;
            text-decoration:none; transition:.3s;
        }
        .propuesta-link:hover { color:var(--accent-color); gap:10px; }

        /* ===== SECCIÓN CONTACTO CTA ===== */
        .contacto-cta {
            background:linear-gradient(135deg,var(--primary-color),#1a2f7a);
            color:white; padding:80px 0; text-align:center;
        }
        .contacto-cta h2 { font-size:2.3rem; margin-bottom:16px; }
        .contacto-cta p  { font-size:1.1rem; opacity:.9; max-width:620px; margin:0 auto 40px; }
        .cta-botones { display:flex; gap:20px; justify-content:center; flex-wrap:wrap; }

        /* ===== SECCIÓN HISTORIA ===== */
        .historia-section { background:white; }
        .historia-layout { display:grid; grid-template-columns:1fr 1fr; gap:60px; align-items:center; }
        .historia-img-wrap { position:relative; }
        .historia-img-wrap img {
            width:100%; height:420px; object-fit:cover;
            border-radius:12px; box-shadow:0 10px 30px rgba(0,0,0,.15); display:block;
        }
        .historia-badge {
            position:absolute; bottom:-20px; right:-20px;
            background:linear-gradient(135deg,var(--primary-color),var(--secondary-color));
            color:white; padding:20px 25px; border-radius:10px;
            text-align:center; box-shadow:0 5px 15px rgba(0,0,0,.2);
        }
        .historia-badge strong { font-size:2rem; display:block; line-height:1; }
        .historia-badge span   { font-size:.85rem; opacity:.9; }
        .historia-text h3 { color:var(--primary-color); font-size:1.8rem; margin-bottom:20px; }
        .historia-text p  { color:#666; line-height:1.9; margin-bottom:18px; }
        .hitos { border-left:3px solid var(--primary-color); padding-left:20px; display:flex; flex-direction:column; gap:14px; }
        .hito strong { font-weight:700; color:var(--primary-color); }
        .hito span   { color:#666; margin-left:10px; }

        /* ===== SECCIÓN GALERÍA ===== */
        .galeria-section { background:var(--light-bg); }
        .galeria-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(280px,1fr)); gap:24px; }
        .galeria-item { text-align:center; }
        .foto-galeria {
            width:100%; height:220px; object-fit:cover;
            border-radius:12px; transition:.3s; cursor:pointer; display:block;
        }
        .foto-galeria:hover { transform:scale(1.04); box-shadow:0 15px 30px rgba(0,0,0,.2); }
        .galeria-descripcion { margin-top:14px; color:#555; font-size:.95rem; font-weight:500; }

        /* ===== FOOTER ===== */
        .footer { background:#222; color:white; padding:50px 0 20px; margin-top:0; }
        .footer-content {
            display:grid; grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
            gap:40px; margin-bottom:40px;
        }
        .footer-section h5 { margin-bottom:20px; color:white; }
        .footer-section p  { color:#ccc; line-height:1.8; }
        .footer-section ul { list-style:none; }
        .footer-section ul li { margin-bottom:10px; }
        .footer-section a { color:#ccc; text-decoration:none; transition:color .3s; }
        .footer-section a:hover { color:var(--accent-color); }
        .social-links { display:flex; gap:15px; margin-top:20px; }
        .social-links a {
            width:40px; height:40px; display:flex; align-items:center;
            justify-content:center; border-radius:50%;
            background:rgba(255,255,255,.1); color:white; transition:.3s;
        }
        .social-links a:hover { background:var(--accent-color); transform:translateY(-5px); }
        .footer-bottom { border-top:1px solid #444; padding-top:20px; text-align:center; color:#999; }

        /* ===== ANIMACIONES ===== */
        @keyframes slideInDown { from{opacity:0;transform:translateY(-30px)} to{opacity:1;transform:translateY(0)} }
        @keyframes slideInUp   { from{opacity:0;transform:translateY(30px)}  to{opacity:1;transform:translateY(0)} }
        @keyframes float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-20px)} }

        /* ===== RESPONSIVE ===== */
        @media(max-width:768px){
            .navbar-container { padding:0 16px; }
            .hamburger { display:flex; }
            .nav-menu {
                position:fixed; left:-100%; top:70px; flex-direction:column;
                background:rgba(0,0,0,.96); width:100%;
                text-align:center; transition:.3s; padding:24px 0; gap:10px;
                min-height:calc(100vh - 70px);
            }
            .nav-menu.active { left:0; }
            .nav-menu li { width:100%; }
            .nav-menu li a { display:block; padding:14px 0; font-size:1rem; }
            .nav-item.dropdown .dropdown-menu {
                position:static; transform:none;
                background:transparent; box-shadow:none; margin:0; min-width:auto;
            }
            .dropdown-item { background:rgba(255,255,255,.08); border-radius:8px; margin:0 16px; }
            .slider-container { height:360px; margin-top:70px; }
            .slide { padding:24px 16px; }
            .slide-content h1 { font-size:2rem; }
            .slide-content p  { font-size:1rem; max-width:100%; }
            .slider-btn { width:45px; height:45px; font-size:1.2rem; }
            .slider-btn.prev { left:10px; }
            .slider-btn.next { right:10px; }
            .section { padding:50px 0; }
            .section-header { margin-bottom:40px; }
            .section-header h2 { font-size:2rem; }
            .section-header p { font-size:1rem; max-width:680px; margin:0 auto; }
            .nosotros-layout,
            .historia-layout { grid-template-columns:1fr; gap:40px; }
            .nosotros-img-wrap img,
            .historia-img-wrap img { height:auto; min-height:280px; }
            .nosotros-badge,
            .historia-badge { bottom:-10px; right:10px; }
            .cta-botones { flex-direction:column; align-items:center; gap:16px; }
            .propuesta-grid { gap:20px; }
            .propuesta-body { padding:22px; }
            .contacto-cta { padding:60px 0; }
            .galeria-grid { grid-template-columns:1fr; }
            .footer { padding:40px 0 20px; }
        }
        @media(max-width:480px){
            .navbar-logo span { display:none; }
            .slider-container { height:300px; }
            .slide-content h1 { font-size:1.6rem; }
            .slide-content p  { font-size:.95rem; }
            .section-header h2 { font-size:1.6rem; }
            .section-header p { font-size:.95rem; }
            .btn { padding:10px 22px; font-size:.95rem; }
            .nosotros-badge,
            .historia-badge { right:8px; }
            .historia-text p,
            .nosotros-text p,
            .propuesta-body p { font-size:.95rem; }
            .logro-card { padding:24px 18px; }
            .propuesta-header { min-height:200px; }
            .footer-content { gap:30px; }
            .footer-section ul li { margin-bottom:8px; }
            .footer-bottom { font-size:.95rem; }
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
            <span></span><span></span><span></span>
        </div>
        <ul class="nav-menu" id="navMenu">
            <li><a href="/" class="nav-link">Inicio</a></li>
            <li class="nav-item dropdown">
                <a  class="nav-link dropdown-toggle">Nosotros <i class="fas fa-chevron-down"></i></a>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="/nosotros">Sobre Nosotros</a></li>
                    <li><a class="dropdown-item" href="/logros">Logros</a></li>
                </ul>
            </li>
            <li class="nav-item dropdown">
                <a  class="nav-link dropdown-toggle">Propuesta Educativa <i class="fas fa-chevron-down"></i></a>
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

<!-- SLIDER -->
<section id="inicio" class="slider-container">
    <div class="slider">
        <div class="slide active" style="background:url('/images/colegio.jpg') center/cover;"></div>
        <div class="slide" style="background:url('/images/formacion.jpg') center/cover;"></div>
        <div class="slide" style="background:url('/images/6.jpg') center/cover;"></div>
    </div>
    <button class="slider-btn prev" id="prevBtn"><i class="fas fa-chevron-left"></i></button>
    <button class="slider-btn next" id="nextBtn"><i class="fas fa-chevron-right"></i></button>
    <div class="slider-indicators">
        <span class="indicator active" data-slide="0"></span>
        <span class="indicator" data-slide="1"></span>
        <span class="indicator" data-slide="2"></span>
    </div>
</section>

<!-- ========== NOSOTROS ========== -->
<section id="nosotros" class="section nosotros-section">
    <div class="container">
        <div class="section-header">
            <h2>Sobre Nosotros</h2>
            <p>Más de 50 años formando ciudadanos íntegros y comprometidos con el Perú</p>
        </div>

        <div class="nosotros-layout">
            <!-- Imagen -->
            <div class="nosotros-img-wrap">
                <img src="images/desfile.jpg"
                     alt="Instituto César Vallejo">
                <div class="nosotros-badge">
                    <strong>+50</strong>
                    <span>Años de excelencia</span>
                </div>
            </div>

            <!-- Texto -->
            <div class="nosotros-text">
                <h3>Un legado educativo que trasciende generaciones</h3>
                <p>
                    El Instituto Educativo César Vallejo nació en 1974 con una misión clara: brindar
                    educación de calidad accesible para todos los estudiantes de la región La Libertad.
                    Hoy somos una institución de referencia con más de 2,500 alumnos en primaria y secundaria.
                </p>
                <p>
                    Nuestro nombre rinde homenaje al gran poeta peruano César Vallejo, cuya obra nos inspira
                    a cultivar el pensamiento crítico, la creatividad y el amor por el conocimiento.
                </p>

                <ul class="nosotros-valores">
                    <li><i class="fas fa-check-circle"></i> Formación integral académica y humana</li>
                    <li><i class="fas fa-check-circle"></i> Docentes comprometidos y capacitados</li>
                    <li><i class="fas fa-check-circle"></i> Valores, ética y responsabilidad social</li>
                    <li><i class="fas fa-check-circle"></i> Alineados al Currículo Nacional (MINEDU)</li>
                </ul>

                <a href="/nosotros" class="btn btn-primary">
                    Ver más <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ========== LOGROS ========== -->
<section id="logros" class="section logros-section">
    <div class="container">
        <div class="section-header">
            <h2>Nuestros Logros</h2>
            <p>Resultados que reflejan el compromiso de nuestra comunidad educativa</p>
        </div>

        <div class="logros-grid">
            <div class="logro-card">
                <div style="width:100%; height:180px; overflow:hidden; border-radius:8px 8px 0 0;">
                    <img src="/images/logro 1.jpg" alt="Concurso División de Policía" style="width:100%; height:100%; object-fit:cover;" onerror="this.parentElement.style.background='#e8e8e8'">
                </div>
                <div class="logro-icon"><i class="fas fa-trophy"></i></div>
                <h4>Concurso División de Policía</h4>
                <p>¡Felicitamos al alumno ganador del concurso organizado por la División de Policía de Chimbote! Su dedicación y talento son el reflejo del esfuerzo de nuestra institución.</p>
            </div>
            <div class="logro-card">
                <div style="width:100%; height:180px; overflow:hidden; border-radius:8px 8px 0 0;">
                    <img src="/images/logro 2.jpg" alt="Concurso Escolar de Ensayo" style="width:100%; height:100%; object-fit:cover;" onerror="this.parentElement.style.background='#e8e8e8'">
                </div>
                <div class="logro-icon"><i class="fas fa-pen-fancy"></i></div>
                <h4>Concurso Escolar de Ensayo</h4>
                <p>Participación destacada en el concurso escolar de ensayo "Vida y Legado", demostrando habilidades de pensamiento crítico y expresión literaria de nuestros estudiantes.</p>
            </div>
            <div class="logro-card">
                <div style="width:100%; height:180px; overflow:hidden; border-radius:8px 8px 0 0;">
                    <img src="/images/logro 3.jpg" alt="Mi Primera Tesis" style="width:100%; height:100%; object-fit:cover;" onerror="this.parentElement.style.background='#e8e8e8'">
                </div>
                <div class="logro-icon"><i class="fas fa-book"></i></div>
                <h4>Primer Puesto Concurso Regional</h4>
                <p>Reconocimiento al primer puesto en el concurso regional "Mi Primera Tesis", evidenciando la excelencia académica y investigativa de nuestros estudiantes.</p>
            </div>
        </div>

        <div class="logros-center">
            <a href="/logros" class="btn btn-outline">
                Ver todos los logros <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<!-- ========== PROPUESTA EDUCATIVA ========== -->
<section id="propuesta" class="section propuesta-section">
    <div class="container">
        <div class="section-header">
            <h2>Propuesta Educativa</h2>
            <p>Tres pilares que conforman nuestra oferta académica integral</p>
        </div>

        <div class="propuesta-grid">

            <!-- Primaria -->
            <div class="propuesta-card">
                <div class="propuesta-header" style="background-image:url('/images/primaria.jpg');">
                    <h3>Nivel Primaria</h3>
                    <small>1° a 6° grado</small>
                </div>
                <div class="propuesta-body">
                    <p>
                        Brindamos una educación cálida y creativa que despierta la curiosidad
                        de los niños, fortalece sus bases en lectura, escritura y matemáticas,
                        y forma valores para una vida plena.
                    </p>
                    <div class="propuesta-tags">
                        <span class="tag">Aprendizaje lúdico</span>
                        <span class="tag">Valores</span>
                        <span class="tag">Arte y música</span>
                    </div>
                    <a href="/primaria" class="propuesta-link">
                        Ver más <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <!-- Secundaria -->
            <div class="propuesta-card">
                <div class="propuesta-header" style="background-image:url('/images/secundaria.jpg');">
                    <h3>Nivel Secundaria</h3>
                    <small>1° a 5° año</small>
                </div>
                <div class="propuesta-body">
                    <p>
                        Formamos estudiantes con pensamiento crítico, liderazgo y preparación
                        académica sólida para enfrentar los retos universitarios
                        y profesionales del futuro.
                    </p>
                    <div class="propuesta-tags">
                        <span class="tag">Preuniversitario</span>
                        <span class="tag">STEAM</span>
                        <span class="tag">Liderazgo</span>
                    </div>
                    <a href="/secundaria" class="propuesta-link">
                        Ver más <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <!-- Áreas -->
            <div class="propuesta-card">
                <div class="propuesta-header" style="background-image:url('/images/cuadernos.png');">
                    <h3>Áreas Curriculares</h3>
                    <small>Currículo Nacional MINEDU</small>
                </div>
                <div class="propuesta-body">
                    <p>
                        Implementamos las 10 áreas del Currículo Nacional: Comunicación,
                        Matemática, Ciencia y Tecnología, Ciencias Sociales, Inglés, Arte,
                        Educación Física y más.
                    </p>
                    <div class="propuesta-tags">
                        <span class="tag">10 áreas</span>
                        <span class="tag">CNEB</span>
                        <span class="tag">Competencias</span>
                    </div>
                    <a href="/areas" class="propuesta-link">
                        Ver más <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ========== HISTORIA ========== -->
<section id="historia" class="section historia-section">
    <div class="container">
        <div class="section-header">
            <h2>Nuestra Historia</h2>
            <p>Más de cinco décadas construyendo el futuro educativo del Perú</p>
        </div>
        <div class="historia-layout">
            <div class="historia-img-wrap">
                <img src="{{ asset('images/1.jpg') }}"
                     alt="Historia del Instituto César Vallejo">
                <div class="historia-badge">
                    <strong>1974</strong>
                    <span>Año de fundación</span>
                </div>
            </div>
            <div class="historia-text">
                <h3>Un legado de excelencia</h3>
                <p>El Instituto Educativo César Vallejo fue fundado en 1974 con una visión clara: ofrecer una educación de calidad accesible para todos los estudiantes de la región.</p>
                <p>Lo que comenzó con 80 estudiantes, hoy alberga a más de 2,500 alumnos con docentes altamente capacitados e infraestructura moderna.</p>
                <div class="hitos">
                    <div class="hito"><strong>1974</strong><span>Fundación con nivel primario</span></div>
                    <div class="hito"><strong>1985</strong><span>Incorporación del nivel secundario</span></div>
                    <div class="hito"><strong>2000</strong><span>Modernización de infraestructura</span></div>
                    <div class="hito"><strong>2015</strong><span>Reconocimiento regional por excelencia educativa</span></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========== GALERÍA ========== -->
<section id="eventos" class="section galeria-section">
    <div class="container">
        <div class="section-header">
            <h2>Eventos de la Institución</h2>
            <p>Momentos especiales de nuestra comunidad educativa</p>
        </div>
        <div class="galeria-grid">
            <div class="galeria-item">
                <img src="/images/fesstivo1.jpg" alt="Día de las Madres" class="foto-galeria">
                <p class="galeria-descripcion">🌸 Día de las Madres</p>
            </div>
            <div class="galeria-item">
                <img src="/images/festivo2.jpg" alt="28 de Julio" class="foto-galeria">
                <p class="galeria-descripcion">Día de la Independencia del Perú ❤️</p>
            </div>
            <div class="galeria-item">
                <img src="/images/2.jpg" alt="Día de los Valores" class="foto-galeria">
                <p class="galeria-descripcion">💎 Día de los Valores</p>
            </div>
        </div>
    </div>
</section>

<!-- ========== CTA CONTACTO ========== -->
<section class="contacto-cta">
    <div class="container">
        <h2>¿Tienes alguna consulta?</h2>
        <p>
            Estamos aquí para ayudarte. Escríbenos y un representante del colegio
            te responderá a la brevedad por WhatsApp.
        </p>
        <div class="cta-botones">
            <a href="/contacto" class="btn btn-accent">
                <i class="fas fa-envelope"></i> Contáctanos
            </a>
            <a href="https://wa.me/51943605435" target="_blank" class="btn btn-wsp">
                <i class="fab fa-whatsapp"></i> WhatsApp directo
            </a>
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
                    <a href="https://wa.me/51943605435" target="_blank" rel="noopener noreferrer"><i class="fab fa-whatsapp"></i></a>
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
                    <li><a href="https://wa.me/51943605435" target="_blank" rel="noopener noreferrer">WhatsApp</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 Instituto Educativo César Vallejo. Todos los derechos reservados.</p>
        </div>
    </div>
</footer>

<script>
    // ── SLIDER ──────────────────────────────────────────────────────
    const slides      = document.querySelectorAll('.slide');
    const indicators  = document.querySelectorAll('.indicator');
    const prevBtn     = document.getElementById('prevBtn');
    const nextBtn     = document.getElementById('nextBtn');
    let currentSlide  = 0;
    let autoSlideTimer;

    function showSlide(n) {
        clearInterval(autoSlideTimer);
        currentSlide = (n + slides.length) % slides.length;
        slides.forEach(s => s.classList.remove('active'));
        indicators.forEach(i => i.classList.remove('active'));
        slides[currentSlide].classList.add('active');
        indicators[currentSlide].classList.add('active');
        startAutoSlide();
    }

    function startAutoSlide() {
        autoSlideTimer = setInterval(() => showSlide(currentSlide + 1), 5000);
    }

    prevBtn.addEventListener('click', () => showSlide(currentSlide - 1));
    nextBtn.addEventListener('click', () => showSlide(currentSlide + 1));
    indicators.forEach((ind, i) => ind.addEventListener('click', () => showSlide(i)));

    const sliderEl = document.querySelector('.slider-container');
    sliderEl.addEventListener('mouseenter', () => clearInterval(autoSlideTimer));
    sliderEl.addEventListener('mouseleave', startAutoSlide);
    showSlide(0);

    // ── NAVBAR ──────────────────────────────────────────────────────
    const hamburger = document.getElementById('hamburger');
    const navMenu   = document.getElementById('navMenu');
    hamburger.addEventListener('click', () => {
        navMenu.classList.toggle('active');
        hamburger.classList.toggle('active');
    });

    document.querySelectorAll('.dropdown-toggle').forEach(toggle => {
        toggle.addEventListener('click', e => {
            e.preventDefault();
            const item = toggle.closest('.nav-item.dropdown');
            document.querySelectorAll('.nav-item.dropdown').forEach(i => {
                if(i !== item) i.classList.remove('active');
            });
            item.classList.toggle('active');
        });
    });

    document.addEventListener('click', e => {
        if(!e.target.closest('.nav-item.dropdown'))
            document.querySelectorAll('.nav-item.dropdown').forEach(i => i.classList.remove('active'));
    });

    window.addEventListener('scroll', () => {
        document.querySelector('.navbar').style.boxShadow =
            window.scrollY > 50
                ? '0 10px 30px rgba(0,0,0,0.25)'
                : '0 10px 30px rgba(0,0,0,0.1)';
    });

    // ── SCROLL SUAVE ────────────────────────────────────────────────
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e){
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if(target) target.scrollIntoView({ behavior:'smooth', block:'start' });
        });
    });

    console.log('✓ Instituto Educativo César Vallejo - Página de inicio cargada');
</script>
</body>
</html>