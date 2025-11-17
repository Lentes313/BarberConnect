<?php
session_start();
include(__DIR__ . "/config/conexion.php");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>BarberConnect — Encuentra tu barbero ideal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --negro: #0c0c0c;
            --carbon: #151515;
            --marfil: #f8f5ef;
            --dorado: #c6a867;
            --gris: #9a9a9a;
        }
        body {
            background: var(--negro);
            color: var(--marfil);
            font-family: 'Montserrat', sans-serif;
            overflow-x: hidden;
        }
        .navbar {
            background: rgba(0, 0, 0, 0.75);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid rgba(198,168,103,.3);
        }
        .brand {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            color: var(--marfil);
        }
        .brand span { color: var(--dorado); }
        .btn-gold {
            background: var(--dorado);
            color: #000;
            border-radius: 999px;
            padding: .6rem 1.2rem;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-gold:hover { background: #b8964d; color: #000; transform: translateY(-2px); }
        .hero {
            position: relative;
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.85)), url('assets/hero-barber.jpg') center/cover no-repeat;
            min-height: 80vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: var(--marfil);
            overflow: hidden;
        }
        /* 🔒 Botón responsivo de Cerrar Sesión */
        .cerrar-sesion-btn i {
        font-size: 1rem;
        }

        @media (max-width: 768px) {
        .cerrar-sesion-btn span {
            display: none; /* Oculta el texto en móviles */
        }
        .cerrar-sesion-btn {
            padding: 0.5rem 0.7rem; /* más compacto */
            border-radius: 50%; /* circular */
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .cerrar-sesion-btn i {
            font-size: 1.2rem;
            margin: 0;
        }
        }

        .btn-gold {
            background: var(--dorado);
            color: #000;
            border-radius: 999px;
            padding: .6rem 1.2rem;
            font-weight: 600;
            transition: 0.3s;
            }
            .btn-gold:hover {
            background: #b8964d;
            transform: translateY(-2px);
            }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2.5rem, 5vw, 4rem);
            margin-bottom: 1rem;
            animation: fadeSlide 2s ease-in-out;
        }
        .hero p {
            color: #e7e3d8;
            max-width: 650px;
            margin: 0 auto 2rem;
            animation: fadeIn 2.5s ease-in-out;
        }
        @keyframes fadeSlide {
            0% { opacity: 0; transform: translateY(40px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeIn {
            0% { opacity: 0; }
            100% { opacity: 1; }
        }
        section { padding: 5rem 0; border-bottom: 1px solid rgba(198,168,103,.15); }
        .section-title { font-family: 'Playfair Display', serif; font-weight: 700; }
        .card-dark {
            background: #111;
            border: 1px solid rgba(198,168,103,.2);
            border-radius: 16px;
            padding: 2rem;
            transition: 0.3s;
        }
        .card-dark:hover { border-color: var(--dorado); transform: translateY(-5px); }
        .footer-link { color: #bfb8a9; text-decoration: none; }
        .footer-link:hover { color: var(--marfil); }
        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease-out;
        }
        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>
<body>
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand brand" href="index.php"><i class="bi bi-scissors"></i> Barber<span>Connect</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="nav">
                <ul class="navbar-nav ms-auto gap-3">
                    <li class="nav-item"><a href="#barberos" class="nav-link">Barberos</a></li>
                    <li class="nav-item"><a href="#citas" class="nav-link">Citas</a></li>
                    <li class="nav-item"><a href="#chatbot" class="nav-link">Chatbot</a></li>
                    <li class="nav-item"><a href="#ia-cortes" class="nav-link">IA cortes</a></li>
                    <?php if (!empty($_SESSION['usuario'])): ?>
                        <li class="nav-item"><span class="text-light">Hola, <?php echo htmlspecialchars($_SESSION['usuario']); ?></span></li>
                        <li class="nav-item"><a href="logout.php" class="btn btn-sm btn-outline-light">Salir</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a href="login.php" class="btn btn-gold btn-sm">Iniciar Sesión</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
        <div class="ms-3">
            <a href="logout.php" class="btn btn-gold btn-sm">
                <i class="bi bi-box-arrow-right"></i> Cerrar sesión
            </a>
        </div>
    </nav>
    <!-- HERO -->
    <header class="hero">
        <div class="container">
            <h1>Encuentra al barbero perfecto cerca de ti</h1>
            <p>Conecta con profesionales del grooming en tu zona, compara servicios, precios y agenda tu cita con un código QR.</p>
            <a href="register.php" class="btn btn-gold">Explorar barberos</a>
        </div>
    </header>

    <!-- BARBEROS -->
    <section id="barberos" class="fade-in">
        <div class="container">
            <h2 class="section-title mb-4">Barberos cerca de ti</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card-dark h-100">
                        <img src="assets/barbero1.jpg" alt="Barbero 1" class="rounded-circle mb-3" width="80" height="80">
                        <h5>Óscar Molina</h5>
                        <p class="text-secondary">Especialista en fades | A domicilio disponible</p>
                        <p class="text-warning fw-bold">Desde $350 MXN</p>
                        <a href="login.php" class="btn btn-gold w-100">Contactar</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card-dark h-100">
                        <img src="assets/barbero2.jpg" alt="Barbero 2" class="rounded-circle mb-3" width="80" height="80">
                        <h5>Diego Herrera</h5>
                        <p class="text-secondary">Cortes clásicos y afeitado con navaja</p>
                        <p class="text-warning fw-bold">Desde $280 MXN</p>
                        <a href="login.php" class="btn btn-gold w-100">Contactar</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card-dark h-100">
                        <img src="assets/barbero3.jpg" alt="Barbero 3" class="rounded-circle mb-3" width="80" height="80">
                        <h5>Rafa Álvarez</h5>
                        <p class="text-secondary">Perfilado de barba y estilo moderno</p>
                        <p class="text-warning fw-bold">Desde $300 MXN</p>
                        <a href="login.php" class="btn btn-gold w-100">Contactar</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CHATBOT -->
    <section id="chatbot" style="background:#101010;" class="fade-in">
        <div class="container text-center">
            <h2 class="section-title mb-4">Chatbot inteligente</h2>
            <p class="text-secondary mb-4">¿Tienes dudas sobre precios, servicios o disponibilidad? Habla con nuestro asistente con IA que responde tus preguntas al instante.</p>
            <a href="chatbot.php" class="btn btn-gold"><i class="bi bi-chat-dots"></i> Hablar con el bot</a>
        </div>
    </section>

    <!-- CITAS -->
    <section id="citas" class="fade-in">
        <div class="container text-center">
            <h2 class="section-title mb-4">Genera tu cita</h2>
            <p class="text-secondary mb-4">Selecciona tu barbero y genera un código QR único para confirmar tu cita al instante.</p>
            <a href="citas/cita.php" class="btn btn-gold"><i class="bi bi-qr-code"></i> Generar cita</a>
        </div>
    </section>

    <!-- IA CORTES -->
    <section id="ia-cortes" style="background:#101010;" class="fade-in">
        <div class="container text-center">
            <h2 class="section-title mb-4">IA recomendador de cortes</h2>
            <p class="text-secondary mb-4">Sube una foto y deja que nuestra inteligencia artificial analice la forma de tu rostro para recomendarte el corte ideal.</p>
            <a href="recomendador.php" class="btn btn-gold"><i class="bi bi-camera"></i> Probar ahora</a>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="py-5 text-center">
        <div class="container">
            <div class="brand mb-2"><i class="bi bi-scissors"></i> Barber<span>Connect</span></div>
            <small class="text-secondary d-block mb-3">Conecta, agenda y mejora tu estilo — Todos los derechos reservados © <?php echo date('Y'); ?></small>
            <a href="terminos.php" class="footer-link me-3">Términos</a>
            <a href="privacidad.php" class="footer-link">Privacidad</a>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // animaciones al hacer scroll
        const elements = document.querySelectorAll('.fade-in');
        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        });
        elements.forEach(el => observer.observe(el));
    </script>
</body>
</html>
