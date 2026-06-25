<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Áreas Curriculares - Instituto Educativo César Vallejo</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #0e1a55;
            --secondary-color: #0e1a55;
            --accent-color: #f5576c;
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
            background:var(--white);
            line-height:1.6;
            margin-top:70px;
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

        /* ===== HERO ===== */
        .hero {
            background:
                linear-gradient(rgba(14,26,85,0.78),rgba(14,26,85,0.78)),
                url('https://images.unsplash.com/photo-1427504494785-3a9ca7044f45?q=80&w=1600&auto=format&fit=crop');
            background-size:cover; background-position:center;
            min-height:480px; display:flex; align-items:center;
            justify-content:center; text-align:center; color:white; padding:40px 20px;
        }
        .hero-content { max-width:900px; }
        .hero-content h1 { font-size:3.5rem; margin-bottom:20px; animation:slideDown .8s ease; }
        .hero-content p { font-size:1.2rem; opacity:0.95; margin-bottom:30px; animation:slideUp .8s ease; }
        .btn {
            display:inline-block;
            background:linear-gradient(135deg,var(--accent-color),#ff7b54);
            color:white; text-decoration:none; padding:15px 35px;
            border-radius:50px; font-weight:600; transition:0.3s;
        }
        .btn:hover { transform:translateY(-5px); box-shadow:var(--shadow); }

        /* ===== GENERAL ===== */
        .container { max-width:1200px; margin:auto; padding:0 20px; }
        .section { padding:80px 0; }
        .section-header { text-align:center; margin-bottom:60px; }
        .section-header h2 { color:var(--primary-color); font-size:2.5rem; margin-bottom:15px; }
        .section-header p { color:#666; font-size:1.1rem; }

        /* ===== FILTROS ===== */
        .filtros {
            display:flex; flex-wrap:wrap; justify-content:center;
            gap:12px; margin-bottom:50px;
        }
        .filtro-btn {
            padding:10px 24px; border:2px solid var(--primary-color);
            border-radius:50px; background:white; color:var(--primary-color);
            font-weight:600; cursor:pointer; transition:0.3s; font-size:0.95rem;
        }
        .filtro-btn:hover, .filtro-btn.active {
            background:var(--primary-color); color:white;
        }

        /* ===== GRID DE ÁREAS ===== */
        .areas-grid {
            display:grid;
            grid-template-columns:repeat(auto-fill, minmax(300px,1fr));
            gap:30px;
        }

        .area-card {
            background:white; border-radius:16px;
            box-shadow:var(--shadow-sm); overflow:hidden;
            transition:transform 0.3s, box-shadow 0.3s;
            display:flex; flex-direction:column;
        }
        .area-card:hover { transform:translateY(-8px); box-shadow:var(--shadow); }

        .area-card-header {
            padding:28px 28px 20px;
            display:flex; align-items:center; gap:16px;
        }
        .area-icon {
            width:64px; height:64px; border-radius:14px;
            display:flex; align-items:center; justify-content:center;
            font-size:1.7rem; color:white; flex-shrink:0;
        }
        .area-card-header h3 { color:var(--primary-color); font-size:1.15rem; }
        .area-card-header span { font-size:0.85rem; color:#888; }

        .area-card-body { padding:0 28px 28px; flex:1; }
        .area-card-body p { color:#666; font-size:0.95rem; margin-bottom:16px; }

        .area-tags { display:flex; flex-wrap:wrap; gap:8px; margin-bottom:16px; }
        .tag {
            background:var(--light-bg); color:var(--primary-color);
            padding:4px 12px; border-radius:50px; font-size:0.8rem; font-weight:500;
        }

        .area-competencias { list-style:none; }
        .area-competencias li {
            padding:6px 0 6px 22px; position:relative;
            color:#555; font-size:0.9rem; border-bottom:1px dashed #eee;
        }
        .area-competencias li:last-child { border-bottom:none; }
        .area-competencias li::before {
            content:'›'; position:absolute; left:4px;
            color:var(--accent-color); font-weight:bold; font-size:1.1rem;
        }

        /* ===== COLORES POR ÁREA ===== */
        .color-com   { background: linear-gradient(135deg,#e74c3c,#c0392b); }
        .color-mat   { background: linear-gradient(135deg,#2980b9,#1a5276); }
        .color-cta   { background: linear-gradient(135deg,#27ae60,#1e8449); }
        .color-soc   { background: linear-gradient(135deg,#d35400,#a04000); }
        .color-ing   { background: linear-gradient(135deg,#8e44ad,#6c3483); }
        .color-ed    { background: linear-gradient(135deg,#16a085,#0e6655); }
        .color-art   { background: linear-gradient(135deg,#f39c12,#d68910); }
        .color-rel   { background: linear-gradient(135deg,#2c3e50,#1a252f); }
        .color-tuto  { background: linear-gradient(135deg,#c0392b,#922b21); }
        .color-eps   { background: linear-gradient(135deg,#1abc9c,#148f77); }

        /* ===== BANNER CURRÍCULO ===== */
        .banner-curriculo {
            background:linear-gradient(135deg,var(--primary-color),#1a2f7a);
            color:white; padding:60px 0; text-align:center; margin:0;
        }
        .banner-curriculo h2 { font-size:2rem; margin-bottom:15px; }
        .banner-curriculo p { opacity:0.9; font-size:1.05rem; max-width:700px; margin:0 auto 30px; }
        .banner-stats {
            display:flex; justify-content:center; gap:60px;
            flex-wrap:wrap; margin-top:40px;
        }
        .stat { text-align:center; }
        .stat-num { font-size:3rem; font-weight:800; color:var(--accent-color); }
        .stat-label { font-size:0.95rem; opacity:0.85; margin-top:4px; }

        /* ===== FOOTER ===== */
        .footer { background:#222; color:white; padding:50px 0 20px; margin-top:60px; }
        .footer-content {
            display:grid; grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
            gap:40px; margin-bottom:40px;
        }
        .footer-section h5 { margin-bottom:20px; }
        .footer-section p, .footer-section a { color:#ccc; text-decoration:none; }
        .footer-section ul { list-style:none; }
        .footer-section ul li { margin-bottom:10px; }
        .footer-section a:hover { color:var(--accent-color); }
        .social-links { display:flex; gap:15px; margin-top:20px; }
        .social-links a {
            width:40px; height:40px; display:flex; align-items:center;
            justify-content:center; border-radius:50%;
            background:rgba(255,255,255,0.1); color:white; transition:0.3s;
        }
        .social-links a:hover { background:var(--accent-color); transform:translateY(-5px); }
        .footer-bottom { border-top:1px solid #444; padding-top:20px; text-align:center; color:#999; }

        /* ===== ANIMACIONES ===== */
        @keyframes slideDown { from{opacity:0;transform:translateY(-30px)} to{opacity:1;transform:translateY(0)} }
        @keyframes slideUp   { from{opacity:0;transform:translateY(30px)}  to{opacity:1;transform:translateY(0)} }

        .area-card.hidden { display:none; }

        /* ===== RESPONSIVE ===== */
        @media(max-width:768px){
            .navbar-container { padding:0 16px; }
            .hamburger { display:flex; }
            .nav-menu {
                position:fixed; top:70px; left:-100%; width:100%;
                flex-direction:column; background:rgba(0,0,0,0.95);
                text-align:center; padding:20px 0; transition:0.3s;
                min-height:calc(100vh - 70px);
            }
            .nav-menu.active { left:0; }
            .nav-menu li { width:100%; }
            .nav-menu li a { display:block; padding:14px 0; font-size:1rem; }
            .nav-item.dropdown .dropdown-menu {
                position:static; transform:none; opacity:0; visibility:hidden;
                background:transparent; box-shadow:none; margin:0; max-height:0; overflow:hidden;
            }
            .nav-item.dropdown.active .dropdown-menu {
                opacity:1; visibility:visible; max-height:500px;
            }
            .dropdown-item { background:rgba(255,255,255,.08); border-radius:8px; margin:6px 16px; }
            .hero { min-height:420px; }
            .hero-content h1 { font-size:2.4rem; }
            .hero-content p { font-size:1rem; max-width:100%; }
            .section { padding:60px 0; }
            .section-header { margin-bottom:40px; }
            .section-header h2 { font-size:2rem; }
            .banner-stats { gap:24px; flex-wrap:wrap; justify-content:center; }
            .banner-stats .stat { flex:1 1 180px; }
            .filtros { justify-content:center; gap:10px; }
            .filtro-btn { padding:10px 18px; }
            .areas-grid { grid-template-columns:repeat(auto-fit,minmax(260px,1fr)); }
            .area-card-header { gap:12px; }
            .area-card-body { padding:0 22px 22px; }
            .area-tags { gap:6px; }
            .banner-curriculo { padding:50px 0; }
            .footer { padding:40px 0 20px; }
        }
        @media(max-width:480px){
            .navbar-logo span { display:none; }
            .hero { min-height:360px; }
            .hero-content h1 { font-size:1.9rem; }
            .hero-content p { font-size:.95rem; }
            .section { padding:50px 0; }
            .section-header h2 { font-size:1.7rem; }
            .section-header p { font-size:.95rem; }
            .filtros { flex-direction:column; align-items:center; }
            .filtro-btn { width:100%; max-width:260px; }
            .areas-grid { grid-template-columns:1fr; }
            .area-card { width:100%; }
            .area-card-header { flex-direction:column; align-items:flex-start; }
            .area-card-header h3 { font-size:1.05rem; }
            .area-card-body p { font-size:.95rem; }
            .area-tags { justify-content:flex-start; }
            .banner-curriculo { padding:40px 20px; }
            .banner-stats { flex-direction:column; gap:18px; }
            .stat-num { font-size:2rem; }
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
                <a class="nav-link dropdown-toggle">Propuesta Educativa <i class="fas fa-chevron-down"></i></a>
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

<!-- HERO -->
<section class="hero">
    <div class="hero-content">
        <h1>Áreas Curriculares</h1>
        <p>
            Ofrecemos una formación integral basada en el Currículo Nacional
            del Perú, desarrollando competencias en todas las áreas del
            conocimiento para que nuestros estudiantes alcancen su máximo potencial.
        </p>
        <a href="#areas" class="btn">Ver todas las áreas</a>
    </div>
</section>

<!-- BANNER ESTADÍSTICAS -->
<div class="banner-curriculo">
    <div class="container">
        <h2>Currículo Nacional — MINEDU</h2>
        <p>
            Nuestra institución implementa íntegramente el Currículo Nacional
            de la Educación Básica, garantizando una formación de calidad
            alineada a los estándares nacionales.
        </p>
        <div class="banner-stats">
            <div class="stat">
                <div class="stat-num">10</div>
                <div class="stat-label">Áreas Curriculares</div>
            </div>
            <div class="stat">
                <div class="stat-num">31</div>
                <div class="stat-label">Competencias</div>
            </div>
            <div class="stat">
                <div class="stat-num">2</div>
                <div class="stat-label">Niveles Educativos</div>
            </div>
            <div class="stat">
                <div class="stat-num">100%</div>
                <div class="stat-label">Alineado al CNEB</div>
            </div>
        </div>
    </div>
</div>

<!-- ÁREAS -->
<section class="section" id="areas">
    <div class="container">
        <div class="section-header">
            <h2>Nuestras Áreas de Aprendizaje</h2>
            <p>Explora las áreas curriculares que conforman nuestra propuesta educativa</p>
        </div>

        <!-- FILTROS -->
        <div class="filtros">
            <button class="filtro-btn active" data-filter="all">Todas</button>
            <button class="filtro-btn" data-filter="comunicacion">Comunicación</button>
            <button class="filtro-btn" data-filter="ciencias">Ciencias</button>
            <button class="filtro-btn" data-filter="humanidades">Humanidades</button>
            <button class="filtro-btn" data-filter="complementarias">Complementarias</button>
        </div>

        <div class="areas-grid" id="areasGrid">

            <!-- COMUNICACIÓN -->
            <div class="area-card" data-categoria="comunicacion">
                <div class="area-card-header">
                    <div class="area-icon color-com"><i class="fas fa-comments"></i></div>
                    <div>
                        <h3>Comunicación</h3>
                        <span>Área obligatoria · Primaria y Secundaria</span>
                    </div>
                </div>
                <div class="area-card-body">
                    <p>Desarrolla las competencias comunicativas orales y escritas en lengua materna, fortaleciendo la comprensión lectora, la producción de textos y la expresión creativa.</p>
                    <div class="area-tags">
                        <span class="tag">Lectura</span>
                        <span class="tag">Escritura</span>
                        <span class="tag">Oralidad</span>
                        <span class="tag">Literatura</span>
                    </div>
                    <ul class="area-competencias">
                        <li>Se comunica oralmente en lengua materna</li>
                        <li>Lee diversos tipos de textos escritos</li>
                        <li>Escribe diversos tipos de textos</li>
                    </ul>
                </div>
            </div>

            <!-- MATEMÁTICA -->
            <div class="area-card" data-categoria="ciencias">
                <div class="area-card-header">
                    <div class="area-icon color-mat"><i class="fas fa-calculator"></i></div>
                    <div>
                        <h3>Matemática</h3>
                        <span>Área obligatoria · Primaria y Secundaria</span>
                    </div>
                </div>
                <div class="area-card-body">
                    <p>Promueve el pensamiento lógico, el razonamiento matemático y la resolución de problemas en contextos reales, desarrollando el pensamiento abstracto y cuantitativo.</p>
                    <div class="area-tags">
                        <span class="tag">Álgebra</span>
                        <span class="tag">Geometría</span>
                        <span class="tag">Estadística</span>
                        <span class="tag">Aritmética</span>
                    </div>
                    <ul class="area-competencias">
                        <li>Resuelve problemas de cantidad</li>
                        <li>Resuelve problemas de regularidad, equivalencia y cambio</li>
                        <li>Resuelve problemas de forma, movimiento y localización</li>
                        <li>Resuelve problemas de gestión de datos e incertidumbre</li>
                    </ul>
                </div>
            </div>

            <!-- CIENCIA Y TECNOLOGÍA -->
            <div class="area-card" data-categoria="ciencias">
                <div class="area-card-header">
                    <div class="area-icon color-cta"><i class="fas fa-flask"></i></div>
                    <div>
                        <h3>Ciencia y Tecnología</h3>
                        <span>Área obligatoria · Primaria y Secundaria</span>
                    </div>
                </div>
                <div class="area-card-body">
                    <p>Fomenta la indagación científica, la comprensión del mundo natural y el uso responsable de la tecnología, desarrollando el pensamiento crítico y experimental.</p>
                    <div class="area-tags">
                        <span class="tag">Biología</span>
                        <span class="tag">Física</span>
                        <span class="tag">Química</span>
                        <span class="tag">Ecología</span>
                    </div>
                    <ul class="area-competencias">
                        <li>Indaga mediante métodos científicos</li>
                        <li>Explica el mundo físico basándose en conocimientos científicos</li>
                        <li>Diseña y construye soluciones tecnológicas</li>
                    </ul>
                </div>
            </div>

            <!-- CIENCIAS SOCIALES -->
            <div class="area-card" data-categoria="humanidades">
                <div class="area-card-header">
                    <div class="area-icon color-soc"><i class="fas fa-globe-americas"></i></div>
                    <div>
                        <h3>Ciencias Sociales</h3>
                        <span>Área obligatoria · Secundaria</span>
                    </div>
                </div>
                <div class="area-card-body">
                    <p>Desarrolla la comprensión del tiempo, el espacio geográfico y los procesos históricos, formando ciudadanos con identidad, sentido crítico y compromiso social.</p>
                    <div class="area-tags">
                        <span class="tag">Historia</span>
                        <span class="tag">Geografía</span>
                        <span class="tag">Ciudadanía</span>
                        <span class="tag">Economía</span>
                    </div>
                    <ul class="area-competencias">
                        <li>Construye interpretaciones históricas</li>
                        <li>Gestiona responsablemente el espacio y el ambiente</li>
                        <li>Gestiona responsablemente los recursos económicos</li>
                    </ul>
                </div>
            </div>

            <!-- PERSONAL SOCIAL (Primaria) -->
            <div class="area-card" data-categoria="humanidades">
                <div class="area-card-header">
                    <div class="area-icon color-soc"><i class="fas fa-users"></i></div>
                    <div>
                        <h3>Personal Social</h3>
                        <span>Área obligatoria · Primaria</span>
                    </div>
                </div>
                <div class="area-card-body">
                    <p>Favorece el desarrollo de la identidad personal, la convivencia democrática y la comprensión del entorno social, histórico y geográfico en los estudiantes de primaria.</p>
                    <div class="area-tags">
                        <span class="tag">Identidad</span>
                        <span class="tag">Convivencia</span>
                        <span class="tag">Historia</span>
                        <span class="tag">Geografía</span>
                    </div>
                    <ul class="area-competencias">
                        <li>Construye su identidad</li>
                        <li>Convive y participa democráticamente</li>
                        <li>Construye interpretaciones históricas</li>
                        <li>Gestiona responsablemente el espacio y ambiente</li>
                    </ul>
                </div>
            </div>

            <!-- INGLÉS -->
            <div class="area-card" data-categoria="comunicacion">
                <div class="area-card-header">
                    <div class="area-icon color-ing"><i class="fas fa-language"></i></div>
                    <div>
                        <h3>Inglés como Lengua Extranjera</h3>
                        <span>Área obligatoria · Secundaria</span>
                    </div>
                </div>
                <div class="area-card-body">
                    <p>Desarrolla la comunicación en inglés como lengua extranjera, promoviendo la comprensión y producción oral y escrita en situaciones comunicativas reales.</p>
                    <div class="area-tags">
                        <span class="tag">Speaking</span>
                        <span class="tag">Reading</span>
                        <span class="tag">Writing</span>
                        <span class="tag">Listening</span>
                    </div>
                    <ul class="area-competencias">
                        <li>Se comunica oralmente en inglés</li>
                        <li>Lee diversos tipos de textos en inglés</li>
                        <li>Escribe diversos tipos de textos en inglés</li>
                    </ul>
                </div>
            </div>

            <!-- EDUCACIÓN FÍSICA -->
            <div class="area-card" data-categoria="complementarias">
                <div class="area-card-header">
                    <div class="area-icon color-ed"><i class="fas fa-running"></i></div>
                    <div>
                        <h3>Educación Física</h3>
                        <span>Área obligatoria · Primaria y Secundaria</span>
                    </div>
                </div>
                <div class="area-card-body">
                    <p>Promueve el desarrollo motor, la salud integral, los hábitos de vida activa y la práctica deportiva, fomentando la convivencia y el juego limpio.</p>
                    <div class="area-tags">
                        <span class="tag">Deporte</span>
                        <span class="tag">Salud</span>
                        <span class="tag">Motricidad</span>
                        <span class="tag">Recreación</span>
                    </div>
                    <ul class="area-competencias">
                        <li>Se desenvuelve de manera autónoma a través de su motricidad</li>
                        <li>Asume una vida saludable</li>
                        <li>Interactúa a través de sus habilidades sociomotrices</li>
                    </ul>
                </div>
            </div>

            <!-- ARTE Y CULTURA -->
            <div class="area-card" data-categoria="complementarias">
                <div class="area-card-header">
                    <div class="area-icon color-art"><i class="fas fa-palette"></i></div>
                    <div>
                        <h3>Arte y Cultura</h3>
                        <span>Área obligatoria · Primaria y Secundaria</span>
                    </div>
                </div>
                <div class="area-card-body">
                    <p>Desarrolla la sensibilidad estética, la creatividad y la apreciación artística a través de la música, las artes visuales, el teatro y la danza.</p>
                    <div class="area-tags">
                        <span class="tag">Música</span>
                        <span class="tag">Artes Visuales</span>
                        <span class="tag">Teatro</span>
                        <span class="tag">Danza</span>
                    </div>
                    <ul class="area-competencias">
                        <li>Aprecia de manera crítica manifestaciones artístico-culturales</li>
                        <li>Crea proyectos desde los lenguajes artísticos</li>
                    </ul>
                </div>
            </div>

            <!-- EDUCACIÓN RELIGIOSA -->
            <div class="area-card" data-categoria="complementarias">
                <div class="area-card-header">
                    <div class="area-icon color-rel"><i class="fas fa-heart"></i></div>
                    <div>
                        <h3>Educación Religiosa</h3>
                        <span>Área obligatoria · Primaria y Secundaria</span>
                    </div>
                </div>
                <div class="area-card-body">
                    <p>Promueve la formación espiritual, el desarrollo de valores trascendentes y la búsqueda del sentido de la vida, en diálogo con la fe y la cultura.</p>
                    <div class="area-tags">
                        <span class="tag">Valores</span>
                        <span class="tag">Fe</span>
                        <span class="tag">Ética</span>
                        <span class="tag">Espiritualidad</span>
                    </div>
                    <ul class="area-competencias">
                        <li>Construye su identidad como persona humana amada por Dios</li>
                        <li>Asume la experiencia del encuentro personal y comunitario con Dios</li>
                    </ul>
                </div>
            </div>

            <!-- TUTORÍA -->
            <div class="area-card" data-categoria="complementarias">
                <div class="area-card-header">
                    <div class="area-icon color-tuto"><i class="fas fa-hand-holding-heart"></i></div>
                    <div>
                        <h3>Tutoría y Orientación Educativa</h3>
                        <span>Transversal · Primaria y Secundaria</span>
                    </div>
                </div>
                <div class="area-card-body">
                    <p>Acompaña el desarrollo socioemocional del estudiante, orientando su proyecto de vida, su bienestar personal y su convivencia escolar de manera preventiva e integral.</p>
                    <div class="area-tags">
                        <span class="tag">Socioafectivo</span>
                        <span class="tag">Orientación Vocacional</span>
                        <span class="tag">Bienestar</span>
                    </div>
                    <ul class="area-competencias">
                        <li>Gestión del bienestar socioemocional</li>
                        <li>Orientación vocacional y proyecto de vida</li>
                        <li>Convivencia escolar y resolución de conflictos</li>
                    </ul>
                </div>
            </div>

            <!-- DESARROLLO PERSONAL CIUDADANÍA Y CÍVICA -->
            <div class="area-card" data-categoria="humanidades">
                <div class="area-card-header">
                    <div class="area-icon color-eps"><i class="fas fa-balance-scale"></i></div>
                    <div>
                        <h3>Desarrollo Personal, Ciudadanía y Cívica</h3>
                        <span>Área obligatoria · Secundaria</span>
                    </div>
                </div>
                <div class="area-card-body">
                    <p>Favorece el conocimiento de uno mismo, la construcción de la identidad y la formación ciudadana activa, ética y democrática en el contexto peruano y global.</p>
                    <div class="area-tags">
                        <span class="tag">Ciudadanía</span>
                        <span class="tag">Ética</span>
                        <span class="tag">Democracia</span>
                        <span class="tag">Derechos</span>
                    </div>
                    <ul class="area-competencias">
                        <li>Construye su identidad</li>
                        <li>Convive y participa democráticamente en la búsqueda del bien común</li>
                    </ul>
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

<!-- JAVASCRIPT -->
<script>
    // MENU RESPONSIVE
    const hamburger = document.getElementById('hamburger');
    const navMenu = document.getElementById('navMenu');
    hamburger.addEventListener('click', () => navMenu.classList.toggle('active'));

    // DROPDOWN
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
        if(!e.target.closest('.nav-item.dropdown')){
            document.querySelectorAll('.nav-item.dropdown').forEach(i => i.classList.remove('active'));
        }
    });

    // FILTROS
    const filtros = document.querySelectorAll('.filtro-btn');
    const cards   = document.querySelectorAll('.area-card');

    filtros.forEach(btn => {
        btn.addEventListener('click', () => {
            filtros.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            const filtro = btn.dataset.filter;

            cards.forEach(card => {
                if(filtro === 'all' || card.dataset.categoria === filtro){
                    card.classList.remove('hidden');
                } else {
                    card.classList.add('hidden');
                }
            });
        });
    });

    // EFECTO NAVBAR
    window.addEventListener('scroll', () => {
        const navbar = document.querySelector('.navbar');
        navbar.style.boxShadow = window.scrollY > 50
            ? '0 10px 30px rgba(0,0,0,0.2)'
            : '0 10px 30px rgba(0,0,0,0.1)';
    });

    // SCROLL SUAVE
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e){
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if(target) target.scrollIntoView({ behavior:'smooth', block:'start' });
        });
    });

    console.log('✓ Página Áreas cargada correctamente');
</script>
</body>
</html>