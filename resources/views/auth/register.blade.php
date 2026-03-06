<x-guest-layout>

<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Pacifico&display=swap" rel="stylesheet">

<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }

:root {
  --rosa: #FF8FAB;
  --rosa-claro: #FFB3C6;
  --celeste: #90E0EF;
  --celeste-claro: #CAF0F8;
  --morado: #C77DFF;
  --morado-claro: #E0AAFF;
  --amarillo: #FFD166;
  --verde: #B5EAD7;
  --naranja: #FFCBA4;
}

body {
  font-family: 'Nunito', sans-serif;
  background: #0a0a1a;
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
  position: relative;
}

/* ===================== FONDO ===================== */
.fondo {
  position: fixed;
  inset: 0;
  background: radial-gradient(ellipse at 20% 50%, #1a0533 0%, #0a0a1a 50%, #001a2e 100%);
  z-index: 0;
}

/* Estrellas */
.estrellas {
  position: fixed;
  inset: 0;
  z-index: 1;
}
.estrella {
  position: absolute;
  background: white;
  border-radius: 50%;
  animation: parpadear ease-in-out infinite;
}
@keyframes parpadear {
  0%, 100% { opacity: 0.2; transform: scale(1); }
  50% { opacity: 1; transform: scale(1.3); }
}

/* Orbes de color flotantes */
.orbe {
  position: fixed;
  border-radius: 50%;
  filter: blur(80px);
  animation: moverOrbe ease-in-out infinite;
  z-index: 1;
}
.o1 { width: 400px; height: 400px; background: rgba(199,125,255,0.15); top: -100px; left: -100px; animation-duration: 8s; }
.o2 { width: 350px; height: 350px; background: rgba(144,224,239,0.12); bottom: -80px; right: -80px; animation-duration: 10s; animation-delay: -3s; }
.o3 { width: 300px; height: 300px; background: rgba(255,143,171,0.1); top: 50%; left: 30%; animation-duration: 12s; animation-delay: -6s; }
.o4 { width: 200px; height: 200px; background: rgba(255,209,102,0.08); bottom: 20%; left: 10%; animation-duration: 9s; animation-delay: -2s; }

@keyframes moverOrbe {
  0%, 100% { transform: translate(0, 0) scale(1); }
  33% { transform: translate(30px, -30px) scale(1.05); }
  66% { transform: translate(-20px, 20px) scale(0.95); }
}

/* Partículas flotantes */
.particula {
  position: fixed;
  border-radius: 50%;
  animation: subirParticula linear infinite;
  z-index: 2;
}
@keyframes subirParticula {
  0% { transform: translateY(100vh) rotate(0deg); opacity: 0; }
  10% { opacity: 1; }
  90% { opacity: 1; }
  100% { transform: translateY(-100px) rotate(720deg); opacity: 0; }
}

/* Nubes decorativas fondo */
.nube-bg {
  position: fixed;
  opacity: 0.06;
  z-index: 2;
  animation: flotarNube linear infinite;
}
.nube-bg svg { fill: white; }
@keyframes flotarNube {
  from { transform: translateX(-300px); }
  to { transform: translateX(110vw); }
}

/* ===================== NUBE PLAY DECORATIVA ===================== */
.nube-play-deco {
  position: fixed;
  z-index: 3;
  animation: flotarDeco ease-in-out infinite;
}
@keyframes flotarDeco {
  0%, 100% { transform: translateY(0) rotate(-3deg); }
  50% { transform: translateY(-20px) rotate(3deg); }
}
.nube-play-deco.top-left { top: 8%; left: 5%; animation-duration: 6s; }
.nube-play-deco.top-right { top: 12%; right: 8%; animation-duration: 7s; animation-delay: -2s; }
.nube-play-deco.bot-left { bottom: 10%; left: 8%; animation-duration: 8s; animation-delay: -4s; }
.nube-play-deco.bot-right { bottom: 8%; right: 5%; animation-duration: 5s; animation-delay: -1s; }
.nube-play-deco.mid-left { top: 45%; left: 2%; animation-duration: 9s; animation-delay: -3s; }
.nube-play-deco.mid-right { top: 40%; right: 3%; animation-duration: 7s; animation-delay: -5s; }

/* ===================== CONTENEDOR NUBE ===================== */
.wrapper {
  position: relative;
  z-index: 10;
  display: flex;
  align-items: center;
  justify-content: center;
  animation: entrar 1s cubic-bezier(0.34, 1.56, 0.64, 1);
}
@keyframes entrar {
  from { opacity: 0; transform: translateY(40px) scale(0.9); }
  to { opacity: 1; transform: translateY(0) scale(1); }
}

/* Forma de nube con CSS */
.nube-card {
  position: relative;
  width: 420px;
  background: rgba(255,255,255,0.05);
  backdrop-filter: blur(30px);
  border: 1px solid rgba(255,255,255,0.15);
  border-radius: 60px;
  padding: 30px 35px 35px;
  box-shadow:
    0 0 0 1px rgba(144,224,239,0.2),
    0 30px 80px rgba(0,0,0,0.5),
    0 0 100px rgba(144,224,239,0.05),
    inset 0 1px 0 rgba(255,255,255,0.1);
}

/* Protuberancias de nube */
.nube-card::before {
  content: '';
  position: absolute;
  width: 140px; height: 140px;
  background: rgba(255,255,255,0.05);
  border: 1px solid rgba(255,255,255,0.1);
  border-radius: 50%;
  top: -70px; left: 60px;
  backdrop-filter: blur(30px);
  box-shadow: inset 0 1px 0 rgba(255,255,255,0.1);
}
.nube-card::after {
  content: '';
  position: absolute;
  width: 100px; height: 100px;
  background: rgba(255,255,255,0.05);
  border: 1px solid rgba(255,255,255,0.1);
  border-radius: 50%;
  top: -50px; left: 160px;
  backdrop-filter: blur(30px);
  box-shadow: inset 0 1px 0 rgba(255,255,255,0.1);
}
.protuberancia3 {
  position: absolute;
  width: 120px; height: 120px;
  background: rgba(255,255,255,0.05);
  border: 1px solid rgba(255,255,255,0.1);
  border-radius: 50%;
  top: -60px; right: 80px;
  backdrop-filter: blur(30px);
  box-shadow: inset 0 1px 0 rgba(255,255,255,0.1);
  z-index: -1;
}

/* Brillo animado en la nube */
.nube-card .brillo {
  position: absolute;
  inset: 0;
  border-radius: 60px;
  background: linear-gradient(135deg, rgba(144,224,239,0.05) 0%, transparent 50%, rgba(199,125,255,0.05) 100%);
  animation: brillar 4s ease-in-out infinite;
  pointer-events: none;
}
@keyframes brillar {
  0%, 100% { opacity: 0.5; }
  50% { opacity: 1; }
}

/* ===================== LOGO Y PLAY ===================== */
.logo-area {
  text-align: center;
  margin-bottom: 15px;
  margin-top: 10px;
}

.nube-logo {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  position: relative;
  margin-bottom: 12px;
}

/* Nube SVG con play */
.nube-icono {
  position: relative;
  display: inline-block;
  animation: flotarLogo 3s ease-in-out infinite;
}
@keyframes flotarLogo {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-8px); }
}

.nube-svg {
  width: 90px;
  height: 60px;
  filter: drop-shadow(0 0 20px rgba(144,224,239,0.6)) drop-shadow(0 0 40px rgba(144,224,239,0.3));
}

.play-icon {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-40%, -50%);
  width: 0;
  height: 0;
  border-style: solid;
  border-width: 14px 0 14px 24px;
  border-color: transparent transparent transparent white;
  filter: drop-shadow(0 0 8px rgba(255,255,255,0.8));
  animation: pulsarPlay 2s ease-in-out infinite;
}
@keyframes pulsarPlay {
  0%, 100% { transform: translate(-40%, -50%) scale(1); filter: drop-shadow(0 0 8px rgba(255,255,255,0.8)); }
  50% { transform: translate(-40%, -50%) scale(1.15); filter: drop-shadow(0 0 15px rgba(255,255,255,1)); }
}

/* Ondas alrededor del play */
.onda {
  position: absolute;
  top: 50%; left: 50%;
  transform: translate(-50%, -50%);
  border-radius: 50%;
  border: 2px solid rgba(144,224,239,0.4);
  animation: expandirOnda 2.5s ease-out infinite;
}
.onda1 { width: 70px; height: 70px; animation-delay: 0s; }
.onda2 { width: 90px; height: 90px; animation-delay: 0.5s; }
.onda3 { width: 110px; height: 110px; animation-delay: 1s; }
@keyframes expandirOnda {
  0% { transform: translate(-50%, -50%) scale(0.8); opacity: 0.8; }
  100% { transform: translate(-50%, -50%) scale(1.8); opacity: 0; }
}

.nombre-logo {
  font-family: 'Pacifico', cursive;
  font-size: 28px;
  background: linear-gradient(135deg, var(--celeste), var(--morado), var(--rosa));
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
  text-shadow: none;
  display: block;
  margin-bottom: 4px;
}

.slogan {
  font-size: 11px;
  color: rgba(255,255,255,0.4);
  letter-spacing: 3px;
  font-weight: 700;
  text-transform: uppercase;
}

/* ===================== TABS ===================== */
.tabs {
  display: flex;
  gap: 4px;
  background: rgba(255,255,255,0.05);
  border-radius: 15px;
  padding: 4px;
  margin-bottom: 18px;
  border: 1px solid rgba(255,255,255,0.08);
}
.tab {
  flex: 1;
  padding: 10px;
  border: none;
  background: transparent;
  border-radius: 12px;
  font-family: 'Nunito', sans-serif;
  font-size: 13px;
  font-weight: 800;
  color: rgba(255,255,255,0.4);
  cursor: pointer;
  transition: all 0.3s ease;
}
.tab.activo {
  background: linear-gradient(135deg, rgba(144,224,239,0.2), rgba(199,125,255,0.2));
  color: white;
  border: 1px solid rgba(144,224,239,0.3);
  box-shadow: 0 0 15px rgba(144,224,239,0.1);
}

/* ===================== FORMULARIO ===================== */
.titulo-form {
  font-size: 18px;
  font-weight: 900;
  color: white;
  margin-bottom: 5px;
}
.sub-form {
  font-size: 12px;
  color: rgba(255,255,255,0.4);
  margin-bottom: 22px;
}

.campo { margin-bottom: 10px; }
.campo label {
  display: block;
  font-size: 12px;
  font-weight: 700;
  color: rgba(255,255,255,0.6);
  margin-bottom: 6px;
  letter-spacing: 0.5px;
}
.campo input {
  width: 100%;
  padding: 10px 15px;
  background: rgba(255,255,255,0.06);
  border: 1px solid rgba(255,255,255,0.1);
  border-radius: 14px;
  font-family: 'Nunito', sans-serif;
  font-size: 14px;
  color: white;
  outline: none;
  transition: all 0.3s;
}
.campo input::placeholder { color: rgba(255,255,255,0.25); }
.campo input:focus {
  border-color: rgba(144,224,239,0.5);
  background: rgba(144,224,239,0.08);
  box-shadow: 0 0 0 3px rgba(144,224,239,0.1), 0 0 20px rgba(144,224,239,0.1);
}

.olvide {
  text-align: right;
  margin-top: -8px;
  margin-bottom: 18px;
}
.olvide a {
  font-size: 12px;
  color: var(--morado-claro);
  font-weight: 700;
  text-decoration: none;
}

.btn-entrar {
  width: 100%;
  padding: 12px;
  background: linear-gradient(135deg, var(--celeste) 0%, var(--morado) 50%, var(--rosa) 100%);
  background-size: 200% 200%;
  border: none;
  border-radius: 14px;
  color: white;
  font-family: 'Nunito', sans-serif;
  font-size: 15px;
  font-weight: 900;
  cursor: pointer;
  transition: all 0.3s;
  box-shadow: 0 5px 25px rgba(144,224,239,0.3);
  animation: gradienteBtn 4s ease infinite;
  letter-spacing: 0.5px;
}
@keyframes gradienteBtn {
  0% { background-position: 0% 50%; }
  50% { background-position: 100% 50%; }
  100% { background-position: 0% 50%; }
}
.btn-entrar:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 30px rgba(199,125,255,0.4);
}

.form-login { display: none; }
</style>

<div class="fondo"></div>
<div class="orbe o1"></div>
<div class="orbe o2"></div>
<div class="orbe o3"></div>
<div class="orbe o4"></div>

<!-- Estrellas generadas con JS -->
<div class="estrellas" id="estrellas"></div>

<!-- Partículas -->
<div id="particulas"></div>

<!-- Nubes decorativas con play en el fondo -->
<div class="nube-play-deco top-left">
  <svg width="90" height="60" viewBox="0 0 90 60">
    <ellipse cx="45" cy="40" rx="40" ry="20" fill="rgba(144,224,239,0.15)" stroke="rgba(144,224,239,0.3)" stroke-width="1"/>
    <circle cx="28" cy="30" r="18" fill="rgba(144,224,239,0.15)" stroke="rgba(144,224,239,0.3)" stroke-width="1"/>
    <circle cx="50" cy="25" r="22" fill="rgba(144,224,239,0.15)" stroke="rgba(144,224,239,0.3)" stroke-width="1"/>
    <circle cx="68" cy="32" r="16" fill="rgba(144,224,239,0.15)" stroke="rgba(144,224,239,0.3)" stroke-width="1"/>
    <polygon points="40,20 40,35 53,27.5" fill="rgba(255,255,255,0.5)"/>
  </svg>
</div>
<div class="nube-play-deco top-right">
  <svg width="110" height="70" viewBox="0 0 110 70">
    <ellipse cx="55" cy="50" rx="50" ry="22" fill="rgba(199,125,255,0.12)" stroke="rgba(199,125,255,0.3)" stroke-width="1"/>
    <circle cx="30" cy="38" r="22" fill="rgba(199,125,255,0.12)" stroke="rgba(199,125,255,0.3)" stroke-width="1"/>
    <circle cx="58" cy="30" r="28" fill="rgba(199,125,255,0.12)" stroke="rgba(199,125,255,0.3)" stroke-width="1"/>
    <circle cx="82" cy="38" r="20" fill="rgba(199,125,255,0.12)" stroke="rgba(199,125,255,0.3)" stroke-width="1"/>
    <polygon points="48,23 48,40 63,31.5" fill="rgba(255,255,255,0.5)"/>
  </svg>
</div>
<div class="nube-play-deco bot-left">
  <svg width="100" height="65" viewBox="0 0 100 65">
    <ellipse cx="50" cy="45" rx="45" ry="21" fill="rgba(255,143,171,0.12)" stroke="rgba(255,143,171,0.3)" stroke-width="1"/>
    <circle cx="28" cy="33" r="20" fill="rgba(255,143,171,0.12)" stroke="rgba(255,143,171,0.3)" stroke-width="1"/>
    <circle cx="55" cy="27" r="25" fill="rgba(255,143,171,0.12)" stroke="rgba(255,143,171,0.3)" stroke-width="1"/>
    <circle cx="76" cy="35" r="18" fill="rgba(255,143,171,0.12)" stroke="rgba(255,143,171,0.3)" stroke-width="1"/>
    <polygon points="44,21 44,37 57,29" fill="rgba(255,255,255,0.5)"/>
  </svg>
</div>
<div class="nube-play-deco bot-right">
  <svg width="80" height="55" viewBox="0 0 80 55">
    <ellipse cx="40" cy="38" rx="36" ry="18" fill="rgba(255,209,102,0.12)" stroke="rgba(255,209,102,0.3)" stroke-width="1"/>
    <circle cx="22" cy="28" r="16" fill="rgba(255,209,102,0.12)" stroke="rgba(255,209,102,0.3)" stroke-width="1"/>
    <circle cx="44" cy="22" r="20" fill="rgba(255,209,102,0.12)" stroke="rgba(255,209,102,0.3)" stroke-width="1"/>
    <circle cx="62" cy="28" r="14" fill="rgba(255,209,102,0.12)" stroke="rgba(255,209,102,0.3)" stroke-width="1"/>
    <polygon points="36,17 36,30 47,23.5" fill="rgba(255,255,255,0.5)"/>
  </svg>
</div>
<div class="nube-play-deco mid-left">
  <svg width="70" height="48" viewBox="0 0 70 48">
    <ellipse cx="35" cy="33" rx="32" ry="16" fill="rgba(181,234,215,0.12)" stroke="rgba(181,234,215,0.3)" stroke-width="1"/>
    <circle cx="20" cy="25" r="14" fill="rgba(181,234,215,0.12)" stroke="rgba(181,234,215,0.3)" stroke-width="1"/>
    <circle cx="38" cy="20" r="18" fill="rgba(181,234,215,0.12)" stroke="rgba(181,234,215,0.3)" stroke-width="1"/>
    <circle cx="55" cy="26" r="13" fill="rgba(181,234,215,0.12)" stroke="rgba(181,234,215,0.3)" stroke-width="1"/>
    <polygon points="31,15 31,27 42,21" fill="rgba(255,255,255,0.5)"/>
  </svg>
</div>
<div class="nube-play-deco mid-right">
  <svg width="95" height="62" viewBox="0 0 95 62">
    <ellipse cx="47" cy="43" rx="43" ry="20" fill="rgba(255,203,164,0.12)" stroke="rgba(255,203,164,0.3)" stroke-width="1"/>
    <circle cx="26" cy="31" r="20" fill="rgba(255,203,164,0.12)" stroke="rgba(255,203,164,0.3)" stroke-width="1"/>
    <circle cx="52" cy="25" r="26" fill="rgba(255,203,164,0.12)" stroke="rgba(255,203,164,0.3)" stroke-width="1"/>
    <circle cx="74" cy="33" r="18" fill="rgba(255,203,164,0.12)" stroke="rgba(255,203,164,0.3)" stroke-width="1"/>
    <polygon points="44,19 44,35 57,27" fill="rgba(255,255,255,0.5)"/>
  </svg>
</div>

<!-- Card principal forma de nube -->
<div class="wrapper">
  <div class="nube-card">
    <div class="protuberancia3"></div>
    <div class="brillo"></div>

    <!-- Logo con nube y play -->
    <div class="logo-area">
      <div class="nube-logo">
        <div class="nube-icono">
          <!-- Ondas -->
          <div class="onda onda1"></div>
          <div class="onda onda2"></div>
          <div class="onda onda3"></div>
          <!-- Nube SVG -->
          <svg class="nube-svg" viewBox="0 0 120 80" xmlns="http://www.w3.org/2000/svg">
            <defs>
              <linearGradient id="gradNube" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" style="stop-color:#90E0EF"/>
                <stop offset="50%" style="stop-color:#C77DFF"/>
                <stop offset="100%" style="stop-color:#FF8FAB"/>
              </linearGradient>
            </defs>
            <ellipse cx="60" cy="60" rx="50" ry="22" fill="url(#gradNube)"/>
            <circle cx="35" cy="45" r="22" fill="url(#gradNube)"/>
            <circle cx="62" cy="35" r="28" fill="url(#gradNube)"/>
            <circle cx="85" cy="44" r="20" fill="url(#gradNube)"/>
          </svg>
          <!-- Play button -->
          <div class="play-icon"></div>
        </div>
      </div>
      <span class="nombre-logo">Azube</span>
      <div class="slogan">☁️ Azúcar en la Nube ☁️</div>
    </div>

    <!-- Tabs -->
    <div class="tabs">
      <button class="tab" onclick="mostrarLogin(this)">Iniciar Sesión</button>
      <button class="tab activo" onclick="mostrarRegistro(this)">Crear Cuenta</button>
    </div>

    <!-- Login eliminado - redirige a /login -->

    <!-- Registro -->
    <div id="formRegistro">
      <div class="titulo-form">Únete a Azube 🍬</div>
      <div class="sub-form">Crea tu cuenta y sube tus videos</div>
      <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="campo">
          <label>NOMBRE DE USUARIO</label>
          <input type="text" name="NombreUsuario" placeholder="@tunombre" value="{{ old('NombreUsuario') }}">
          @error('NombreUsuario') <span style="color:#FF8FAB;font-size:12px;display:block;margin-top:5px">{{ $message }}</span> @enderror
        </div>
        <div class="campo">
          <label>CORREO ELECTRÓNICO</label>
          <input type="email" name="Email" placeholder="tu@correo.com" value="{{ old('Email') }}">
          @error('Email') <span style="color:#FF8FAB;font-size:12px;display:block;margin-top:5px">{{ $message }}</span> @enderror
        </div>
        <div class="campo">
          <label>CONTRASEÑA</label>
          <input type="password" name="password" placeholder="••••••">
          @error('password') <span style="color:#FF8FAB;font-size:12px;display:block;margin-top:5px">{{ $message }}</span> @enderror
        </div>
        <div class="campo">
          <label>CONFIRMAR CONTRASEÑA</label>
          <input type="password" name="password_confirmation" placeholder="••••••">
          @error('password_confirmation') <span style="color:#FF8FAB;font-size:12px;display:block;margin-top:5px">{{ $message }}</span> @enderror
        </div>
        <button type="submit" class="btn-entrar">✨ Crear mi cuenta</button>
      </form>
    </div>

  </div>
</div>

<script>
    // Generar estrellas
const cont = document.getElementById('estrellas');
for(let i = 0; i < 120; i++) {
  const s = document.createElement('div');
  s.classList.add('estrella');
  const size = Math.random() * 3 + 1;
  s.style.cssText = `
    width: ${size}px; height: ${size}px;
    top: ${Math.random() * 100}%;
    left: ${Math.random() * 100}%;
    animation-duration: ${Math.random() * 3 + 2}s;
    animation-delay: ${Math.random() * 4}s;
  `;
  cont.appendChild(s);
}

const pCont = document.getElementById('particulas');
const colores = ['#90E0EF','#C77DFF','#FF8FAB','#FFD166','#B5EAD7','#FFCBA4'];
for(let i = 0; i < 20; i++) {
  const p = document.createElement('div');
  p.classList.add('particula');
  const size = Math.random() * 8 + 3;
  const color = colores[Math.floor(Math.random() * colores.length)];
  p.style.cssText = `
    width: ${size}px; height: ${size}px;
    background: ${color};
    left: ${Math.random() * 100}%;
    animation-duration: ${Math.random() * 10 + 8}s;
    animation-delay: ${Math.random() * 10}s;
    opacity: 0.4;
  `;
  pCont.appendChild(p);
}

// Tabs
function mostrarLogin() {
    window.location.href = "{{ route('login') }}";
}

function mostrarRegistro(btn) {
  // Tab Registro siempre activo en esta vista
}
</script>

</x-guest-layout>