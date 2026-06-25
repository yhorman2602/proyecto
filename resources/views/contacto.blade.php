<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto - Instituto Educativo César Vallejo</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #0e1a55;
            --secondary-color: #0e1a55;
            --accent-color: #f5576c;
            --whatsapp: #25d366;
            --whatsapp-dark: #128c7e;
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
                linear-gradient(rgba(14,26,85,0.80),rgba(14,26,85,0.80)),
                url('https://images.unsplash.com/photo-1577563908411-5077b6dc7624?q=80&w=1600&auto=format&fit=crop');
            background-size:cover; background-position:center;
            min-height:380px; display:flex; align-items:center;
            justify-content:center; text-align:center; color:white; padding:40px 20px;
        }
        .hero-content { max-width:800px; }
        .hero-content h1 { font-size:3rem; margin-bottom:15px; animation:slideDown .8s ease; }
        .hero-content p { font-size:1.15rem; opacity:0.93; animation:slideUp .8s ease; }

        /* ===== GENERAL ===== */
        .container { max-width:1100px; margin:auto; padding:0 20px; }
        .section { padding:80px 0; }
        .section-header { text-align:center; margin-bottom:55px; }
        .section-header h2 { color:var(--primary-color); font-size:2.3rem; margin-bottom:12px; }
        .section-header p { color:#666; font-size:1.05rem; }

        /* ===== LAYOUT CONTACTO ===== */
        .contacto-layout {
            display:grid;
            grid-template-columns: 1fr 1.6fr;
            gap:40px;
            align-items:start;
        }

        /* ===== INFO LATERAL ===== */
        .info-lateral { display:flex; flex-direction:column; gap:24px; }

        .info-card {
            background:white; border-radius:16px;
            padding:28px; box-shadow:var(--shadow-sm);
            border-left:4px solid var(--primary-color);
            transition:transform 0.3s;
        }
        .info-card:hover { transform:translateX(5px); }

        .info-card .ic-icon {
            width:50px; height:50px; border-radius:12px;
            background:linear-gradient(135deg,var(--primary-color),#1a2f7a);
            color:white; display:flex; align-items:center; justify-content:center;
            font-size:1.3rem; margin-bottom:14px;
        }
        .info-card h4 { color:var(--primary-color); margin-bottom:6px; font-size:1rem; }
        .info-card p { color:#666; font-size:0.9rem; }

        /* Tarjeta WhatsApp destacada */
        .info-card.wsp {
            background:linear-gradient(135deg,var(--whatsapp),var(--whatsapp-dark));
            border-left:none; color:white;
        }
        .info-card.wsp .ic-icon { background:rgba(255,255,255,0.25); }
        .info-card.wsp h4 { color:white; font-size:1.1rem; }
        .info-card.wsp p { color:rgba(255,255,255,0.9); }
        .info-card.wsp .wsp-num {
            font-size:1.4rem; font-weight:800; letter-spacing:1px;
            margin:10px 0; color:white;
        }

        .btn-wsp-directo {
            display:inline-flex; align-items:center; gap:10px;
            background:rgba(255,255,255,0.2);
            color:white; text-decoration:none;
            padding:10px 20px; border-radius:50px;
            font-weight:600; font-size:0.95rem;
            transition:0.3s; margin-top:10px;
            border:2px solid rgba(255,255,255,0.5);
        }
        .btn-wsp-directo:hover { background:rgba(255,255,255,0.35); }

        /* ===== FORMULARIO ===== */
        .form-card {
            background:white; border-radius:20px;
            padding:40px; box-shadow:var(--shadow);
        }

        .form-card h3 {
            color:var(--primary-color); font-size:1.5rem;
            margin-bottom:8px;
        }
        .form-card .form-subtitle {
            color:#888; font-size:0.95rem; margin-bottom:30px;
            padding-bottom:20px; border-bottom:1px solid #eee;
            display:flex; align-items:center; gap:8px;
        }
        .form-card .form-subtitle i { color:var(--whatsapp); font-size:1.1rem; }

        .form-group { margin-bottom:20px; }

        .form-group label {
            display:block; font-weight:600; color:var(--primary-color);
            margin-bottom:7px; font-size:0.9rem;
        }
        .form-group label span { color:var(--accent-color); }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width:100%; padding:13px 16px;
            border:2px solid #e8e8e8; border-radius:10px;
            font-family:inherit; font-size:0.95rem; color:var(--text-color);
            transition:border-color 0.3s, box-shadow 0.3s;
            background:var(--light-bg);
            outline:none;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color:var(--primary-color);
            box-shadow:0 0 0 3px rgba(14,26,85,0.08);
            background:white;
        }

        .form-group textarea { resize:vertical; min-height:120px; }

        .form-row { display:grid; grid-template-columns:1fr 1fr; gap:16px; }

        .char-count {
            text-align:right; font-size:0.8rem;
            color:#aaa; margin-top:5px;
        }

        /* Botón enviar */
        .btn-enviar {
            width:100%; padding:16px;
            background:linear-gradient(135deg,var(--whatsapp),var(--whatsapp-dark));
            color:white; border:none; border-radius:12px;
            font-size:1.1rem; font-weight:700;
            cursor:pointer; transition:0.3s;
            display:flex; align-items:center; justify-content:center; gap:12px;
            margin-top:10px;
        }
        .btn-enviar:hover { transform:translateY(-3px); box-shadow:0 8px 25px rgba(37,211,102,0.4); }
        .btn-enviar:active { transform:translateY(0); }
        .btn-enviar i { font-size:1.3rem; }

        .form-aviso {
            text-align:center; font-size:0.82rem; color:#aaa;
            margin-top:14px; display:flex; align-items:center;
            justify-content:center; gap:6px;
        }
        .form-aviso i { color:var(--whatsapp); }

        /* ===== VALIDACIÓN ===== */
        .form-group input.error,
        .form-group select.error,
        .form-group textarea.error {
            border-color:var(--accent-color);
        }
        .error-msg {
            color:var(--accent-color); font-size:0.8rem;
            margin-top:5px; display:none;
        }
        .error-msg.show { display:block; }

        /* ===== FOOTER ===== */
        .footer { background:#222; color:white; padding:50px 0 20px; margin-top:60px; }
        .footer-content {
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
            gap:40px;
            margin-bottom:40px;
            align-items: start;
        }
        .footer-section h5 {
            margin-bottom:20px;
            margin-top: 0;
            font-size: 1rem;
            color: white;
        }
        .footer-section p, .footer-section a { color:#ccc; text-decoration:none; font-size: 0.92rem; }
        .footer-section ul { list-style:none; }
        .footer-section ul li { margin-bottom:10px; }
        .footer-section a:hover { color:var(--accent-color); }
        .social-links { display:flex; gap:15px; margin-top:20px; }
        .social-links a {
            width:40px; height:40px; display:flex; align-items:center;
            justify-content:center; border-radius:50%;
            background:rgba(255,255,255,0.1); color:white; transition:0.3s;
        }
        .social-links a:hover { background:var(--whatsapp); transform:translateY(-5px); }
        .footer-bottom {
            border-top:1px solid #444; padding-top:20px;
            text-align:center; color:#999; font-size: 0.9rem;
        }

        /* ===== MAPA ===== */
        .mapa-section { padding:70px 0; background:var(--light-bg); }

        .mapa-wrapper {
            display:grid;
            grid-template-columns:1fr 2fr;
            gap:30px;
            align-items:stretch;
        }

        .mapa-info {
            background:white; border-radius:16px;
            padding:32px; box-shadow:var(--shadow-sm);
            display:flex; flex-direction:column; gap:22px;
        }

        .mapa-info h3 {
            color:var(--primary-color); font-size:1.3rem;
            padding-bottom:16px; border-bottom:2px solid var(--light-bg);
        }

        .mapa-dato {
            display:flex; align-items:flex-start; gap:14px;
        }
        .mapa-dato .md-icon {
            width:42px; height:42px; flex-shrink:0;
            border-radius:10px;
            background:linear-gradient(135deg,var(--primary-color),#1a2f7a);
            color:white; display:flex; align-items:center;
            justify-content:center; font-size:1rem;
        }
        .mapa-dato h5 { color:var(--primary-color); font-size:0.88rem; margin-bottom:3px; }
        .mapa-dato p  { color:#666; font-size:0.9rem; line-height:1.4; }

        .btn-como-llegar {
            display:flex; align-items:center; justify-content:center; gap:10px;
            background:linear-gradient(135deg,var(--primary-color),#1a2f7a);
            color:white; text-decoration:none; padding:13px 20px;
            border-radius:10px; font-weight:600; font-size:0.95rem;
            transition:0.3s; margin-top:auto;
        }
        .btn-como-llegar:hover { transform:translateY(-3px); box-shadow:var(--shadow); }

        .mapa-embed {
            border-radius:16px; overflow:hidden;
            box-shadow:var(--shadow-sm); min-height:420px;
            position:relative;
        }
        .mapa-embed iframe {
            width:100% !important;
            height:100% !important;
            min-height:420px !important;
            border:none !important;
            display:block !important;
        }
        .mapa-overlay-label {
            position:absolute; top:16px; left:16px;
            background:var(--primary-color); color:white;
            padding:8px 16px; border-radius:50px;
            font-size:0.85rem; font-weight:600;
            display:flex; align-items:center; gap:7px;
            box-shadow:0 4px 12px rgba(0,0,0,0.2);
            pointer-events:none;
        }
        .mapa-overlay-label i { color:#f5c842; }

        /* ===== ANIMACIONES ===== */
        @keyframes slideDown { from{opacity:0;transform:translateY(-30px)} to{opacity:1;transform:translateY(0)} }
        @keyframes slideUp   { from{opacity:0;transform:translateY(30px)}  to{opacity:1;transform:translateY(0)} }

        /* ===== RESPONSIVE ===== */
        @media(max-width:900px){
            .contacto-layout { grid-template-columns:1fr; }
            .info-lateral { flex-direction:column; }
            .info-card { flex:1; min-width:220px; }
            .mapa-wrapper { grid-template-columns:1fr; }
            .mapa-embed { min-height:320px; }
            .mapa-embed iframe { min-height:320px; }
        }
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
            .hero { min-height:340px; padding:30px 16px; }
            .hero-content h1 { font-size:2.4rem; }
            .hero-content p { font-size:1rem; }
            .section { padding:60px 0; }
            .section-header { margin-bottom:40px; }
            .section-header h2 { font-size:2rem; }
            .section-header p { max-width:700px; margin:0 auto; }
            .contacto-layout { gap:30px; }
            .info-card { padding:22px; }
            .form-card { padding:30px; }
            .form-row { grid-template-columns:1fr; }
            .form-group input,
            .form-group select,
            .form-group textarea { font-size:.95rem; }
            .mapa-section { padding:50px 0; }
            .mapa-wrapper { gap:20px; }
            .mapa-info { padding:24px; }
            .mapa-embed { min-height:320px; }
            .footer { padding:40px 0 20px; }
            .footer-content { grid-template-columns: 1fr 1fr; gap:30px; }
        }
        @media(max-width:480px){
            .navbar-logo span { display:none; }
            .hero { min-height:300px; }
            .hero-content h1 { font-size:1.8rem; }
            .hero-content p { font-size:.95rem; }
            .section { padding:50px 0; }
            .section-header h2 { font-size:1.6rem; }
            .section-header p { font-size:.95rem; }
            .btn-wsp-directo { width:100%; justify-content:center; padding:12px 18px; }
            .info-card { padding:20px; }
            .form-card { padding:22px; }
            .form-group label { font-size:.9rem; }
            .form-group input,
            .form-group select,
            .form-group textarea { padding:12px 14px; }
            .mapa-info { padding:20px; }
            .mapa-embed { min-height:260px; }
            .mapa-embed iframe { min-height:260px; }
            .footer-content { grid-template-columns: 1fr; gap:24px; }
            .footer-section ul li { margin-bottom:8px; }
            .footer-bottom { font-size:.9rem; }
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
                <a class="nav-link dropdown-toggle">Nosotros <i class="fas fa-chevron-down"></i></a>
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
        <h1>Contáctanos</h1>
        <p>
            Estamos aquí para atender tus consultas. Completa el formulario
            y te responderemos por WhatsApp a la brevedad posible.
        </p>
    </div>
</section>

<!-- SECCIÓN CONTACTO -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2>¿En qué podemos ayudarte?</h2>
            <p>Escríbenos y un representante del colegio se pondrá en contacto contigo</p>
        </div>

        <div class="contacto-layout">

            <!-- INFO LATERAL -->
            <div class="info-lateral">

                <!-- WhatsApp destacado -->
                <div class="info-card wsp">
                    <div class="ic-icon"><i class="fab fa-whatsapp"></i></div>
                    <h4>Nuestro WhatsApp oficial</h4>
                    <div class="wsp-num">+51 943 605 435</div>
                    <p>Atención de lunes a viernes de 8:00 am a 5:00 pm y sábados de 8:00 am a 1:00 pm.</p>
                    <a href="https://wa.me/51943605435" target="_blank" class="btn-wsp-directo">
                        <i class="fab fa-whatsapp"></i> Escribir directamente
                    </a>
                </div>

                <div class="info-card">
                    <div class="ic-icon"><i class="fas fa-clock"></i></div>
                    <h4>Horario de atención</h4>
                    <p>Lunes a viernes: 8:00 am – 5:00 pm<br>Sábados: 8:00 am – 1:00 pm<br>Domingos y feriados: cerrado</p>
                </div>

                <div class="info-card">
                    <div class="ic-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <h4>Dirección</h4>
                    <p>Av. César Vallejo 123, Trujillo, La Libertad, Perú</p>
                </div>

                <div class="info-card">
                    <div class="ic-icon"><i class="fas fa-reply"></i></div>
                    <h4>Tiempo de respuesta</h4>
                    <p>Respondemos tu consulta en un plazo máximo de 24 horas hábiles vía WhatsApp.</p>
                </div>

            </div>

            <!-- FORMULARIO -->
            <div class="form-card">
                <h3>Envíanos tu consulta</h3>
                <p class="form-subtitle">
                    <i class="fab fa-whatsapp"></i>
                    Tu mensaje se enviará directamente a nuestro WhatsApp institucional
                </p>

                <!-- TIPO DE CONSULTA -->
                <div class="form-group">
                    <label>Tipo de consulta <span>*</span></label>
                    <select id="tipoConsulta">
                        <option value="">— Selecciona una opción —</option>
                        <option value="Admisión e inscripciones">Admisión e inscripciones</option>
                        <option value="Pensiones y pagos">Pensiones y pagos</option>
                        <option value="Información académica">Información académica</option>
                        <option value="Actividades y eventos">Actividades y eventos</option>
                        <option value="Tutoría y bienestar del estudiante">Tutoría y bienestar del estudiante</option>
                        <option value="Documentos y certificados">Documentos y certificados</option>
                        <option value="Otro">Otro</option>
                    </select>
                    <span class="error-msg" id="err-tipo">Por favor selecciona un tipo de consulta.</span>
                </div>

                <!-- NOMBRE Y APELLIDO -->
                <div class="form-row">
                    <div class="form-group">
                        <label>Nombre <span>*</span></label>
                        <input type="text" id="nombre" placeholder="Tu nombre">
                        <span class="error-msg" id="err-nombre">Ingresa tu nombre.</span>
                    </div>
                    <div class="form-group">
                        <label>Apellido <span>*</span></label>
                        <input type="text" id="apellido" placeholder="Tu apellido">
                        <span class="error-msg" id="err-apellido">Ingresa tu apellido.</span>
                    </div>
                </div>

                <!-- RELACIÓN CON EL COLEGIO -->
                <div class="form-group">
                    <label>¿Quién realiza la consulta? <span>*</span></label>
                    <select id="relacion">
                        <option value="">— Selecciona —</option>
                        <option value="Padre / Madre de familia">Padre / Madre de familia</option>
                        <option value="Apoderado">Apoderado</option>
                        <option value="Estudiante">Estudiante</option>
                        <option value="Persona interesada en matricular">Persona interesada en matricular</option>
                        <option value="Otro">Otro</option>
                    </select>
                    <span class="error-msg" id="err-relacion">Selecciona tu relación con el colegio.</span>
                </div>

                <!-- GRADO DEL ESTUDIANTE (opcional) -->
                <div class="form-group">
                    <label>Grado del estudiante <small style="color:#aaa;font-weight:400">(opcional)</small></label>
                    <select id="grado">
                        <option value="">— No aplica / Prefiero no indicar —</option>
                        <optgroup label="Primaria">
                            <option value="1° Primaria">1° Primaria</option>
                            <option value="2° Primaria">2° Primaria</option>
                            <option value="3° Primaria">3° Primaria</option>
                            <option value="4° Primaria">4° Primaria</option>
                            <option value="5° Primaria">5° Primaria</option>
                            <option value="6° Primaria">6° Primaria</option>
                        </optgroup>
                        <optgroup label="Secundaria">
                            <option value="1° Secundaria">1° Secundaria</option>
                            <option value="2° Secundaria">2° Secundaria</option>
                            <option value="3° Secundaria">3° Secundaria</option>
                            <option value="4° Secundaria">4° Secundaria</option>
                            <option value="5° Secundaria">5° Secundaria</option>
                        </optgroup>
                    </select>
                </div>

                <!-- MENSAJE -->
                <div class="form-group">
                    <label>Mensaje <span>*</span></label>
                    <textarea id="mensaje" placeholder="Escribe aquí tu consulta o pregunta con el mayor detalle posible..." maxlength="500"></textarea>
                    <div class="char-count"><span id="charCount">0</span> / 500</div>
                    <span class="error-msg" id="err-mensaje">Por favor escribe tu consulta (mínimo 10 caracteres).</span>
                </div>

                <!-- BOTÓN -->
                <button class="btn-enviar" onclick="enviarWhatsApp()">
                    <i class="fab fa-whatsapp"></i>
                    Enviar por WhatsApp
                </button>

                <p class="form-aviso">
                    <i class="fas fa-lock"></i>
                    Tu información solo se usará para responder tu consulta
                </p>
            </div>

        </div>
    </div>
</section>

<!-- MAPA -->
<section class="mapa-section" id="ubicacion">
    <div class="container">
        <div class="section-header">
            <h2>¿Cómo llegar?</h2>
            <p>Encuéntranos fácilmente con Google Maps</p>
        </div>

        <div class="mapa-wrapper">

            <!-- INFO DE UBICACIÓN -->
            <div class="mapa-info">
                <h3><i class="fas fa-map-marked-alt" style="color:var(--accent-color);margin-right:8px"></i>Nuestra ubicación</h3>

                <div class="mapa-dato">
                    <div class="md-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div>
                        <h5>Dirección</h5>
                        <p>Av. César Vallejo 123<br>Trujillo, La Libertad, Perú</p>
                    </div>
                </div>

                <div class="mapa-dato">
                    <div class="md-icon"><i class="fas fa-bus"></i></div>
                    <div>
                        <h5>Cómo llegar en transporte</h5>
                        <p>Combis y buses de la Ruta Trujillo–El Porvenir paran a media cuadra de la institución.</p>
                    </div>
                </div>

                <div class="mapa-dato">
                    <div class="md-icon"><i class="fas fa-car"></i></div>
                    <div>
                        <h5>En vehículo propio</h5>
                        <p>Zona de estacionamiento disponible en la calle lateral. Acceso por Jr. Los Laureles.</p>
                    </div>
                </div>

                <div class="mapa-dato">
                    <div class="md-icon"><i class="fas fa-clock"></i></div>
                    <div>
                        <h5>Horario de atención presencial</h5>
                        <p>Lunes a viernes: 8:00 am – 5:00 pm<br>Sábados: 8:00 am – 1:00 pm</p>
                    </div>
                </div>

                <a href="https://www.google.com/maps/place/Colegio+C%C3%A9sar+Vallejo+Mendoza/@-9.1153594,-78.5468324,17z/data=!3m1!4b1!4m6!3m5!1s0x91ab84159bf86909:0xe479d1756c9d956d!8m2!3d-9.1153647!4d-78.5442575!16s%2Fg%2F11bbwpm7ym?entry=ttu&g_ep=EgoyMDI2MDUyMC4wIKXMDSoASAFQAw%3D%3D" target="_blank" class="btn-como-llegar">
                    <i class="fas fa-directions"></i> Abrir en Google Maps
                </a>
            </div>

            <!-- MAPA EMBED -->
            <div class="mapa-embed">
                <div class="mapa-overlay-label">
                    <i class="fas fa-graduation-cap"></i> Instituto César Vallejo
                </div>
                <iframe
                    width="100%"
                    height="100%"
                    style="border:0; min-height:420px;"
                    loading="lazy"
                    allowfullscreen=""
                    referrerpolicy="no-referrer-when-downgrade"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3755.229755516896!2d-78.54425892346047!3d-9.115364700000001!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x91ab84159bf86909%3A0xe479d1756c9d956d!2sColegio%20C%C3%A9sar%20Vallejo%20Mendoza!5e0!3m2!1ses!2spe!4v1716700800000!5m2!1ses!2spe">
                </iframe>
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
                <h5>Contáctanos</h5>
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
    // ── NÚMERO DE WHATSAPP DEL COLEGIO ──────────────────────────────
    const NUMERO_WSP = '51943605435';
    // ────────────────────────────────────────────────────────────────

    // NAVBAR
    const hamburger = document.getElementById('hamburger');
    const navMenu   = document.getElementById('navMenu');
    hamburger.addEventListener('click', () => navMenu.classList.toggle('active'));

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

    // NAVBAR SCROLL
    window.addEventListener('scroll', () => {
        document.querySelector('.navbar').style.boxShadow =
            window.scrollY > 50 ? '0 10px 30px rgba(0,0,0,0.2)' : '0 10px 30px rgba(0,0,0,0.1)';
    });

    // CONTADOR DE CARACTERES
    const msgArea   = document.getElementById('mensaje');
    const charCount = document.getElementById('charCount');
    msgArea.addEventListener('input', () => {
        charCount.textContent = msgArea.value.length;
    });

    // VALIDACIÓN
    function validar() {
        let ok = true;

        const campos = [
            { id:'tipoConsulta', err:'err-tipo',      check: v => v !== '' },
            { id:'nombre',       err:'err-nombre',    check: v => v.trim().length >= 2 },
            { id:'apellido',     err:'err-apellido',  check: v => v.trim().length >= 2 },
            { id:'relacion',     err:'err-relacion',  check: v => v !== '' },
            { id:'mensaje',      err:'err-mensaje',   check: v => v.trim().length >= 10 },
        ];

        campos.forEach(({ id, err, check }) => {
            const el    = document.getElementById(id);
            const errEl = document.getElementById(err);
            if(!check(el.value)){
                el.classList.add('error');
                errEl.classList.add('show');
                ok = false;
            } else {
                el.classList.remove('error');
                errEl.classList.remove('show');
            }
        });

        return ok;
    }

    // Limpiar error al escribir
    ['tipoConsulta','nombre','apellido','relacion','mensaje'].forEach(id => {
        document.getElementById(id).addEventListener('input', () => {
            document.getElementById(id).classList.remove('error');
        });
    });

    // ENVIAR POR WHATSAPP
    function enviarWhatsApp() {
        if(!validar()) return;

        const tipo     = document.getElementById('tipoConsulta').value;
        const nombre   = document.getElementById('nombre').value.trim();
        const apellido = document.getElementById('apellido').value.trim();
        const relacion = document.getElementById('relacion').value;
        const grado    = document.getElementById('grado').value;
        const mensaje  = document.getElementById('mensaje').value.trim();

        let texto = `*📋 Consulta - Instituto César Vallejo*\n`;
        texto += `━━━━━━━━━━━━━━━━━━━━\n`;
        texto += `*Tipo de consulta:* ${tipo}\n`;
        texto += `*Nombre:* ${nombre} ${apellido}\n`;
        texto += `*Relación:* ${relacion}\n`;
        if(grado) texto += `*Grado:* ${grado}\n`;
        texto += `━━━━━━━━━━━━━━━━━━━━\n`;
        texto += `*Mensaje:*\n${mensaje}`;

        const url = `https://wa.me/${NUMERO_WSP}?text=${encodeURIComponent(texto)}`;
        window.open(url, '_blank');
    }

    console.log('✓ Página Contacto cargada correctamente');
</script>
</body>
</html>