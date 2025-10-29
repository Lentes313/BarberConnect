<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BarberConnect — Explorar barberos</title>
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
            background: rgba(0,0,0,0.8);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid rgba(198,168,103,.3);
        }
        .brand { font-family: 'Playfair Display', serif; color: var(--marfil); font-weight: 700; }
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
        .search-section {
            padding: 6rem 0 3rem;
            text-align: center;
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.8)), url('assets/hero-barber.jpg') center/cover no-repeat;
        }
        .search-section h1 {
            font-family: 'Playfair Display', serif;
            margin-bottom: 1rem;
            font-size: clamp(2rem, 4vw, 3rem);
        }
        .search-bar {
            max-width: 700px;
            margin: 0 auto;
            background: rgba(255,255,255,0.1);
            border-radius: 999px;
            padding: .5rem 1rem;
            display: flex;
            align-items: center;
            gap: .5rem;
            border: 1px solid rgba(198,168,103,.3);
        }
        .search-bar input {
            flex: 1;
            border: none;
            background: transparent;
            color: var(--marfil);
            outline: none;
        }
        .filters {
            margin-top: 2rem;
        }
        .card-dark {
            background: #111;
            border: 1px solid rgba(198,168,103,.2);
            border-radius: 16px;
            padding: 2rem;
            transition: 0.3s;
        }
        .card-dark:hover { border-color: var(--dorado); transform: translateY(-5px); }
        .rating { color: var(--dorado); }
        footer {
            text-align: center;
            padding: 3rem 0;
            border-top: 1px solid rgba(198,168,103,.2);
        }
        .footer-link { color: #bfb8a9; text-decoration: none; }
        .footer-link:hover { color: var(--marfil); }
        .fade-in { opacity: 0; transform: translateY(30px); transition: all .8s ease-out; }
        .fade-in.visible { opacity: 1; transform: translateY(0); }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
        <a class="navbar-brand brand" href="index.php"><i class="bi bi-scissors"></i> Barber<span>Connect</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto gap-3">
                <li class="nav-item"><a href="index.php" class="nav-link">Inicio</a></li>
                <li class="nav-item"><a href="chatbot.php" class="nav-link">Chatbot</a></li>
                <li class="nav-item"><a href="cita.php" class="nav-link">Citas</a></li>
                <?php if (!empty($_SESSION['usuario'])): ?>
                    <li class="nav-item"><span class="text-light">Hola, <?php echo htmlspecialchars($_SESSION['usuario']); ?></span></li>
                    <li class="nav-item"><a href="logout.php" class="btn btn-sm btn-outline-light">Salir</a></li>
                <?php else: ?>
                    <li class="nav-item"><a href="login.php" class="btn btn-gold btn-sm">Iniciar Sesión</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Buscador -->
<section class="search-section">
    <div class="container">
        <h1>Explora barberos cerca de ti</h1>
        <form class="search-bar mt-3">
            <i class="bi bi-search"></i>
            <input type="text" placeholder="Busca por nombre, zona o tipo de corte...">
            <button type="submit" class="btn btn-gold btn-sm">Buscar</button>
        </form>
        <div class="filters d-flex flex-wrap justify-content-center gap-2 mt-3">
            <button class="btn btn-outline-light btn-sm">Todos</button>
            <button class="btn btn-outline-light btn-sm">A domicilio</button>
            <button class="btn btn-outline-light btn-sm">Fades</button>
            <button class="btn btn-outline-light btn-sm">Afeitado clásico</button>
            <button class="btn btn-outline-light btn-sm">Barbas</button>
        </div>
    </div>
</section>

<!-- Lista de barberos -->
<section class="py-5 fade-in">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card-dark h-100 text-center">
                    <img src="assets/barbero1.jpg" alt="Barbero 1" class="rounded-circle mb-3" width="100" height="100">
                    <h5>Óscar Molina</h5>
                    <p class="text-secondary mb-1">Zona Centro | A domicilio</p>
                    <div class="rating mb-2"><i class="bi bi-star-fill"></i> <i class="bi bi-star-fill"></i> <i class="bi bi-star-fill"></i> <i class="bi bi-star"></i></div>
                    <p class="text-warning fw-bold mb-3">Desde $350 MXN</p>
                    <a href="cita.php" class="btn btn-gold w-100">Reservar</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-dark h-100 text-center">
                    <img src="assets/barbero2.jpg" alt="Barbero 2" class="rounded-circle mb-3" width="100" height="100">
                    <h5>Diego Herrera</h5>
                    <p class="text-secondary mb-1">Zona Norte | Solo local</p>
                    <div class="rating mb-2"><i class="bi bi-star-fill"></i> <i class="bi bi-star-fill"></i> <i class="bi bi-star-fill"></i> <i class="bi bi-star-fill"></i></div>
                    <p class="text-warning fw-bold mb-3">Desde $280 MXN</p>
                    <a href="cita.php" class="btn btn-gold w-100">Reservar</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-dark h-100 text-center">
                    <img src="assets/barbero3.jpg" alt="Barbero 3" class="rounded-circle mb-3" width="100" height="100">
                    <h5>Rafa Álvarez</h5>
                    <p class="text-secondary mb-1">Zona Sur | A domicilio</p>
                    <div class="rating mb-2"><i class="bi bi-star-fill"></i> <i class="bi bi-star-fill"></i> <i class="bi bi-star"></i></div>
                    <p class="text-warning fw-bold mb-3">Desde $300 MXN</p>
                    <a href="cita.php" class="btn btn-gold w-100">Reservar</a>
                </div>
            </div>
        </div>
    </div>
</section>

<footer>
    <div class="brand mb-2"><i class="bi bi-scissors"></i> Barber<span>Connect</span></div>
    <small class="text-secondary d-block mb-3">Conecta, agenda y mejora tu estilo — © <?php echo date('Y'); ?></small>
    <a href="terminos.php" class="footer-link me-3">Términos</a>
    <a href="privacidad.php" class="footer-link">Privacidad</a>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
const elements = document.querySelectorAll('.fade-in');
const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
        if (entry.isIntersecting) entry.target.classList.add('visible');
    });
});
elements.forEach(el => observer.observe(el));
</script>
</body>
</html>
