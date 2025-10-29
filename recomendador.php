<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>BarberConnect — Recomendador IA</title>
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
    .btn-gold:hover { background: #b8964d; transform: translateY(-2px); }
    .reco-container {
      max-width: 750px;
      margin: 7rem auto 4rem;
      background: #111;
      border: 1px solid rgba(198,168,103,.2);
      border-radius: 16px;
      padding: 2.5rem;
      text-align: center;
      position: relative;
    }
    video, canvas {
      width: 100%;
      border-radius: 16px;
      border: 2px solid rgba(198,168,103,.3);
      margin-top: 1rem;
    }
    canvas {
      position: absolute;
      left: 0;
      top: 110px;
      z-index: 5;
      pointer-events: none;
    }
    .scan-effect {
      position: absolute;
      top: 0;
      left: 0;
      height: 100%;
      width: 100%;
      background: linear-gradient(180deg, rgba(198,168,103,0.1) 0%, rgba(198,168,103,0.4) 50%, rgba(198,168,103,0.1) 100%);
      animation: scan 2s linear infinite;
      display: none;
      border-radius: 16px;
    }
    @keyframes scan {
      0% { transform: translateY(-100%); opacity: 0.2; }
      50% { opacity: 0.6; }
      100% { transform: translateY(100%); opacity: 0.2; }
    }
    #resultado {
      margin-top: 2rem;
      display: none;
      opacity: 0;
      transform: translateY(20px);
      transition: all .6s ease;
    }
    #resultado.visible {
      display: block;
      opacity: 1;
      transform: translateY(0);
    }
    .corte-card {
      background: #1a1a1a;
      border-radius: 12px;
      padding: 1rem;
      border: 1px solid rgba(198,168,103,.2);
      transition: 0.3s;
    }
    .corte-card:hover {
      border-color: var(--dorado);
      transform: translateY(-3px);
    }
    .corte-card img {
      width: 100%;
      border-radius: 10px;
      margin-bottom: .5rem;
    }
    #tipoRostro {
      font-weight: 600;
      font-size: 1.2rem;
      color: var(--dorado);
      margin-top: 1rem;
      display: none;
    }
    #loader {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      font-weight: 600;
      color: var(--dorado);
      margin-bottom: 1rem;
    }
    #loader span {
      width: 12px;
      height: 12px;
      border-radius: 50%;
      background: var(--dorado);
      animation: bounce 1s infinite;
    }
    #loader span:nth-child(2) { animation-delay: 0.2s; }
    #loader span:nth-child(3) { animation-delay: 0.4s; }
    @keyframes bounce {
      0%, 100% { transform: translateY(0); opacity: 0.5; }
      50% { transform: translateY(-8px); opacity: 1; }
    }
    footer {
      text-align: center;
      padding: 3rem 0;
      border-top: 1px solid rgba(198,168,103,.2);
    }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
  <div class="container">
    <a class="navbar-brand brand" href="index.php"><i class="bi bi-scissors"></i> Barber<span>Connect</span></a>
  </div>
</nav>

<div class="reco-container">
  <h2><i class="bi bi-person-bounding-box"></i> Analizador facial inteligente</h2>
  <div id="loader"><span></span><span></span><span></span> Cargando IA...</div>
  <p class="text-secondary mb-4">Permite el acceso a tu cámara y deja que la IA de BarberConnect analice tu rostro.</p>

  <div style="position:relative;">
    <video id="camara" autoplay playsinline></video>
    <canvas id="overlay"></canvas>
    <div id="scanEffect" class="scan-effect"></div>
  </div>

  <div id="tipoRostro"></div>

  <button id="analizarBtn" class="btn btn-gold mt-4" disabled><i class="bi bi-cpu"></i> Analizar mi rostro</button>

  <div id="resultado">
    <h4 class="mb-3 mt-4">Cortes recomendados para ti</h4>
    <div id="recomendaciones" class="row g-3"></div>
  </div>
</div>

<footer>
  <div class="brand mb-2"><i class="bi bi-scissors"></i> Barber<span>Connect</span></div>
  <small class="text-secondary d-block mb-3">
    Conecta, agenda y mejora tu estilo — © <?php echo date('Y'); ?>
  </small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", async () => {
  const camara = document.getElementById('camara');
  const overlay = document.getElementById('overlay');
  const analizarBtn = document.getElementById('analizarBtn');
  const resultado = document.getElementById('resultado');
  const recomendacionesDiv = document.getElementById('recomendaciones');
  const scanEffect = document.getElementById('scanEffect');
  const tipoRostro = document.getElementById('tipoRostro');
  const loader = document.getElementById('loader');

  // Iniciar cámara
  try {
    const stream = await navigator.mediaDevices.getUserMedia({ video: true });
    camara.srcObject = stream;
  } catch (err) {
    alert("Debes permitir el acceso a la cámara para usar esta función.");
    return;
  }

  // 🔹 Cargar modelos IA desde jsDelivr (CORS seguro)
  try {
    await faceapi.nets.tinyFaceDetector.loadFromUri('https://cdn.jsdelivr.net/gh/justadudewhohacks/face-api.js/weights/');
    await faceapi.nets.faceLandmark68Net.loadFromUri('https://cdn.jsdelivr.net/gh/justadudewhohacks/face-api.js/weights/');
    console.log("✅ Modelos IA cargados correctamente desde CDN");
  } catch (err) {
    console.error("❌ Error cargando modelos:", err);
    alert("Error cargando los modelos IA. Verifica tu conexión a internet.");
    return;
  }

  // Ocultar loader y habilitar botón
  loader.style.display = "none";
  analizarBtn.disabled = false;

  analizarBtn.addEventListener('click', async () => {
    scanEffect.style.display = "block";
    resultado.classList.remove('visible');
    tipoRostro.style.display = "none";

    const ctx = overlay.getContext('2d');
    overlay.width = camara.videoWidth;
    overlay.height = camara.videoHeight;

    const deteccion = await faceapi
      .detectSingleFace(camara, new faceapi.TinyFaceDetectorOptions())
      .withFaceLandmarks();

    scanEffect.style.display = "none";

    if (!deteccion) {
      alert("No se detectó ningún rostro. Intenta mejorar la iluminación.");
      return;
    }

    const box = deteccion.detection.box;
    ctx.clearRect(0, 0, overlay.width, overlay.height);
    ctx.strokeStyle = "#c6a867";
    ctx.lineWidth = 3;
    ctx.strokeRect(box.x, box.y, box.width, box.height);

    // 📏 Calcular proporciones del rostro
    const landmarks = deteccion.landmarks;
    const jaw = landmarks.getJawOutline();

    const anchoCara = jaw[16].x - jaw[0].x;

    // Calculamos alto entre barbilla (punto 8) y promedio de cejas (19 y 24)
    const menton = landmarks.positions[8];
    const cejaIzq = landmarks.positions[19];
    const cejaDer = landmarks.positions[24];
    const frenteY = Math.min(cejaIzq.y, cejaDer.y);
    const altoCara = menton.y - frenteY;

    if (!anchoCara || !altoCara || altoCara <= 0) {
      alert("No se pudo medir correctamente el rostro. Intenta acercarte un poco más.");
      return;
    }

    const proporcion = anchoCara / altoCara;

    let tipo = "ovalado";
    if (proporcion > 1.4) tipo = "redondo";
    else if (proporcion < 1.1) tipo = "alargado";
    else if (proporcion >= 1.1 && proporcion <= 1.3) tipo = "cuadrado";

    tipoRostro.textContent = `Tu rostro es: ${tipo.toUpperCase()}`;
    tipoRostro.style.display = "block";

    mostrarRecomendaciones(tipo);
  });

  function mostrarRecomendaciones(tipo) {
    let cortes = [];
    let titulo = "";

    if (tipo === "redondo") {
      titulo = "Rostro redondo 😄";
      cortes = [
        { nombre: "Pompadour", img: "https://i.imgur.com/WtHURD5.jpg", desc: "Ideal para caras redondas, da altura y alarga el rostro." },
        { nombre: "Flat Top", img: "https://i.imgur.com/tR4akXv.jpg", desc: "Volumen arriba y laterales cortos." },
        { nombre: "Faux Hawk", img: "https://i.imgur.com/l2DL2ap.jpg", desc: "Equilibra y da estructura visual." }
      ];
    } else if (tipo === "cuadrado") {
      titulo = "Rostro cuadrado 💪";
      cortes = [
        { nombre: "Fade bajo", img: "https://i.imgur.com/wqvKeah.jpg", desc: "Resalta tu mandíbula fuerte." },
        { nombre: "Crew Cut", img: "https://i.imgur.com/7DGBSGL.jpg", desc: "Corte limpio y equilibrado." },
        { nombre: "Side Part", img: "https://i.imgur.com/Tz5dp7W.jpg", desc: "Clásico con elegancia natural." }
      ];
    } else if (tipo === "alargado") {
      titulo = "Rostro alargado 😎";
      cortes = [
        { nombre: "Buzz Cut", img: "https://i.imgur.com/2bZLVMP.jpg", desc: "Corte uniforme que acorta visualmente el rostro." },
        { nombre: "Corte medio con textura", img: "https://i.imgur.com/GK3VIfC.jpg", desc: "Agrega volumen a los lados." },
        { nombre: "Undercut suave", img: "https://i.imgur.com/tvPknbT.jpg", desc: "Mantiene equilibrio con altura moderada." }
      ];
    } else {
      titulo = "Rostro ovalado ✨";
      cortes = [
        { nombre: "Corte clásico", img: "https://i.imgur.com/Je1eI3J.jpg", desc: "Equilibrado y versátil, ideal para ti." },
        { nombre: "Fade moderno", img: "https://i.imgur.com/wqvKeah.jpg", desc: "Versátil y elegante." },
        { nombre: "Pompadour", img: "https://i.imgur.com/WtHURD5.jpg", desc: "Estilo con volumen y presencia." }
      ];
    }

    recomendacionesDiv.innerHTML = `
      <h5 class="mb-3">${titulo}</h5>
      ${cortes.map(c => `
        <div class="col-md-4">
          <div class="corte-card">
            <img src="${c.img}" alt="${c.nombre}">
            <h6>${c.nombre}</h6>
            <p class="text-secondary small">${c.desc}</p>
          </div>
        </div>
      `).join('')}
    `;
    resultado.classList.add('visible');
    resultado.scrollIntoView({ behavior: 'smooth' });
  }
});
</script>
</body>
</html>
