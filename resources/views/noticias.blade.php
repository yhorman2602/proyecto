<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Noticias - Instituto Educativo César Vallejo</title>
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

		/* HERO */
		.hero {
			background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
			min-height:360px; display:flex; align-items:center; justify-content:center; color:white; text-align:center; padding:100px 20px 80px;
		}
		.hero h1 { font-size:2.6rem; margin-bottom:15px; animation: slideInDown 0.8s ease; }
		.hero p  { font-size:1.15rem; opacity:0.95; max-width:700px; margin:0 auto; animation: slideInUp 0.8s ease; }
		@keyframes slideInDown { from{opacity:0;transform:translateY(-30px)} to{opacity:1;transform:translateY(0)} }
		@keyframes slideInUp   { from{opacity:0;transform:translateY(30px)}  to{opacity:1;transform:translateY(0)} }

		.container { max-width:1200px; margin:0 auto; padding:0 20px; }
		.section { padding:60px 0; }
		.section-header { text-align:center; margin-bottom:40px; }
		.section-header h2 { color:var(--primary-color); font-size:2rem; margin-bottom:10px; }
		.section-header p { color:#666; }

		/* FILTROS */
		.filtros { display:flex; gap:10px; justify-content:center; flex-wrap:wrap; margin-bottom:30px; }
		.filtro-btn { padding:10px 18px; border-radius:999px; border:2px solid var(--primary-color); background:white; color:var(--primary-color); cursor:pointer; font-weight:700; }
		.filtro-btn.active { background:linear-gradient(135deg,var(--primary-color),#1a2f7a); color:white; border-color:transparent; }

		/* GRID DE TARJETAS */
		.noticias-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(280px,1fr)); gap:24px; }
		.card { background:white; border-radius:12px; overflow:hidden; box-shadow:var(--shadow-sm); display:flex; flex-direction:column; transition:transform .25s, box-shadow .25s; }
		.card:hover { transform:translateY(-8px); box-shadow:var(--shadow); }
		.card-media { height:160px; background-size:cover; background-position:center; }
		.card-body { padding:18px; flex:1; display:flex; flex-direction:column; }
		.card-title { font-size:1.05rem; color:var(--primary-color); margin-bottom:8px; font-weight:800; }
		.card-excerpt { color:#666; flex:1; margin-bottom:14px; }
		.card-footer { display:flex; justify-content:space-between; align-items:center; gap:12px; }
		.btn { display:inline-flex; align-items:center; gap:8px; padding:10px 16px; border-radius:999px; text-decoration:none; font-weight:700; }
		.btn-outline { border:2px solid var(--primary-color); color:var(--primary-color); }
		.badge { font-size:0.78rem; padding:6px 10px; border-radius:999px; background:var(--light-bg); color:var(--primary-color); font-weight:700; }

		/* CATEGORÍA COLORES */
		.cat-acad { background:linear-gradient(135deg,#2980b9,#1a5276); color:white; }
		.cat-dep  { background:linear-gradient(135deg,#27ae60,#1e8449); color:white; }
		.cat-cult { background:linear-gradient(135deg,#8e44ad,#6c3483); color:white; }
		.cat-event{ background:linear-gradient(135deg,#f39c12,#d68910); color:white; }
		.cat-comu { background:linear-gradient(135deg,#e74c3c,#c0392b); color:white; }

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
			.hero { min-height:260px; }
			.hero h1 { font-size:1.8rem; }
		}
		@media(max-width:480px){
			.navbar-logo span { display:none; }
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
		<h1>Últimas Noticias</h1>
		<p>Noticias clasificadas por categorías: Académico, Deportes, Cultura, Eventos y Comunicados.</p>
	</div>
</section>

<!-- CONTENIDO -->
<section class="section">
	<div class="container">
		<div class="section-header">
			<h2>Noticias</h2>
			<p>Filtra por categoría para ver las noticias que más te interesan.</p>
		</div>

		<div class="filtros" role="toolbar" aria-label="Filtros de categorías">
			<button class="filtro-btn active" data-filter="all">Todas</button>
			<button class="filtro-btn" data-filter="cult">Cultura</button>
			<button class="filtro-btn" data-filter="event">Eventos</button>
			<button class="filtro-btn" data-filter="comu">Comunicados</button>
		</div>

		<div class="noticias-grid" id="noticiasGrid">

			<article class="card" data-cat="event">
				<div class="card-media" style="background-image:url('/images/aniversario.jpg')"></div>
				<div class="card-body">
					<div class="card-title">Aniversario del Instituto César Vallejo — 17 de septiembre</div>
					<p class="card-excerpt">Celebramos un nuevo año de trayectoria educativa el <strong>17 de septiembre</strong> con ceremonias, presentaciones artísticas y reconocimiento a docentes y estudiantes destacados.</p>
					<div class="card-footer">
						<span class="badge cat-event">Eventos</span>
					</div>
				</div>
			</article>

			<article class="card" data-cat="cult">
				<div class="card-media" style="background-image:url('/images/padre.jpg')"></div>
				<div class="card-body">
					<div class="card-title">Actividades por el Día del Padre — 21 de junio</div>
					<p class="card-excerpt">El <strong>21 de junio</strong> celebramos a nuestros padres con concursos, reconocimientos y una jornada de convivencia familiar para honrar a los padres de nuestra comunidad educativa.</p>
					<div class="card-footer">
						<span class="badge cat-cult">Cultura</span>
					</div>
				</div>
			</article>

			<article class="card" data-cat="cult">
				<div class="card-media" style="background-image:url('/images/patrias.jpg')"></div>
				<div class="card-body">
					<div class="card-title">Fiestas Patrias — 28 de julio: Desfile y actos cívicos</div>
					<p class="card-excerpt">El <strong>28 de julio</strong> nuestra comunidad educativa participa en los actos cívicos y desfile escolar para conmemorar con orgullo la independencia del Perú.</p>
					<div class="card-footer">
						<span class="badge cat-cult">Cultura</span>
					</div>
				</div>
			</article>

			<article class="card" data-cat="comu">
				<div class="card-media" style="background-image:url('/images/proximo.jpg')"></div>
				<div class="card-body">
					<div class="card-title">Próximas fechas y recordatorios</div>
					<p class="card-excerpt">Fechas importantes próximas: reuniones de apoderados, plazos de matrícula y actividades programadas para el semestre. ¡Apúntalas!</p>
					<div class="card-footer">
						<span class="badge cat-comu">Comunicado</span>
					</div>
				</div>
			</article>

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
				<h5>Contáctanos</h5>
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

	// ── FILTROS DE NOTICIAS ──────────────────────────────────────────
	const filtros  = document.querySelectorAll('.filtro-btn');
	const tarjetas = document.querySelectorAll('.noticias-grid .card');

	filtros.forEach(btn => {
		btn.addEventListener('click', () => {
			filtros.forEach(b => b.classList.remove('active'));
			btn.classList.add('active');
			const filtro = btn.dataset.filter;
			tarjetas.forEach(t => {
				if(filtro === 'all' || t.dataset.cat === filtro) t.style.display = '';
				else t.style.display = 'none';
			});
		});
	});

	console.log('✓ Página Noticias cargada');
</script>
</body>
</html>