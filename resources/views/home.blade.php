@extends('layouts.app')

@section('styles')
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
:root {
  --rosa: #FF8FAB; --celeste: #90E0EF; --morado: #C77DFF;
  --amarillo: #FFD166; --fondo: #0a0a1a;
  --card: rgba(255,255,255,0.04); --borde: rgba(255,255,255,0.08);
}
body { font-family: 'Nunito', sans-serif; background: var(--fondo); color: white; min-height: 100vh; overflow-x: hidden; }
.orbe { position: fixed; border-radius: 50%; filter: blur(100px); pointer-events: none; z-index: 0; }
.o1 { width: 500px; height: 500px; background: rgba(199,125,255,0.08); top: -150px; left: -150px; }
.o2 { width: 400px; height: 400px; background: rgba(144,224,239,0.06); bottom: -100px; right: -100px; }
.o3 { width: 300px; height: 300px; background: rgba(255,143,171,0.05); top: 40%; left: 40%; }

/* NAVBAR */
.navbar {
  position: fixed; 
  top: 0; left: 0; right: 0; z-index: 100;
  display: flex; align-items: center; justify-content: space-between;
  padding: 0 30px; height: 70px;
  background: rgba(10,10,26,0.9); backdrop-filter: blur(20px);
  border-bottom: 1px solid var(--borde);
}
.nav-logo { display: flex; align-items: center; gap: 12px; text-decoration: none; flex-shrink: 0; }
.logo-nube { position: relative; width: 52px; height: 38px; flex-shrink: 0; }
.logo-nube svg { width: 52px; height: 38px; filter: drop-shadow(0 0 10px rgba(144,224,239,0.5)) drop-shadow(0 0 20px rgba(199,125,255,0.3)); animation: flotarNav 3s ease-in-out infinite; }
@keyframes flotarNav { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-4px); } }
.logo-play {
  position: absolute; top: 50%; left: 52%; transform: translate(-50%,-50%);
  width: 0; height: 0; border-style: solid; border-width: 7px 0 7px 12px;
  border-color: transparent transparent transparent white;
  filter: drop-shadow(0 0 4px rgba(255,255,255,0.9));
  animation: pulsarNav 2s ease-in-out infinite;
}
@keyframes pulsarNav { 0%,100% { transform: translate(-50%,-50%) scale(1); } 50% { transform: translate(-50%,-50%) scale(1.2); } }
.logo-onda { position: absolute; top: 50%; left: 50%; transform: translate(-50%,-50%); border-radius: 50%; border: 1px solid rgba(144,224,239,0.3); animation: ondaNav 2.5s ease-out infinite; }
.lo1 { width: 40px; height: 40px; animation-delay: 0s; }
.lo2 { width: 55px; height: 55px; animation-delay: 0.8s; }
@keyframes ondaNav { 0% { transform: translate(-50%,-50%) scale(0.8); opacity: 0.6; } 100% { transform: translate(-50%,-50%) scale(1.6); opacity: 0; } }
.nav-logo-nombre { font-family: 'Pacifico', cursive; font-size: 24px; background: linear-gradient(135deg, var(--celeste), var(--morado), var(--rosa)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }

/* Derecha navbar: notif + subir + avatar */
.nav-right { display: flex; align-items: center; gap: 12px; flex-shrink: 0; }
.btn-notif {
  position: relative; width: 42px; height: 42px;
  background: rgba(255,255,255,0.06); border: 1px solid var(--borde);
  border-radius: 50%; display: flex; align-items: center; justify-content: center;
  font-size: 18px; cursor: pointer; transition: all 0.3s;
}
.btn-notif:hover { background: rgba(144,224,239,0.1); border-color: rgba(144,224,239,0.3); }
.notif-badge {
  position: absolute; top: 6px; right: 6px; width: 9px; height: 9px;
  background: var(--rosa); border-radius: 50%; border: 2px solid var(--fondo);
  animation: pulsarBadge 2s ease-in-out infinite;
}
@keyframes pulsarBadge { 0%,100% { transform: scale(1); } 50% { transform: scale(1.3); } }
.btn-subir {
  display: flex; align-items: center; gap: 8px; padding: 10px 22px;
  background: linear-gradient(135deg, var(--celeste), var(--morado));
  border: none; border-radius: 20px; color: white;
  font-family: 'Nunito', sans-serif; font-size: 13px; font-weight: 800;
  cursor: pointer; transition: all 0.3s; box-shadow: 0 4px 15px rgba(144,224,239,0.2);
}
.btn-subir:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(199,125,255,0.3); }
.avatar { position: relative; cursor: pointer; }
.avatar-img {
  width: 40px; height: 40px; border-radius: 50%;
  background: linear-gradient(135deg, var(--rosa), var(--morado));
  display: flex; align-items: center; justify-content: center;
  font-weight: 900; font-size: 16px; border: 2px solid rgba(144,224,239,0.3); transition: all 0.3s;
}
.avatar:hover .avatar-img { border-color: rgba(144,224,239,0.6); }
.dropdown {
  position: absolute; top: 52px; right: 0;
  background: #12122a; border: 1px solid var(--borde);
  border-radius: 16px; padding: 8px; min-width: 190px;
  display: none; box-shadow: 0 10px 40px rgba(0,0,0,0.5);
}
.dropdown-user { padding: 10px 14px 4px; font-size: 11px; color: rgba(255,255,255,0.3); font-weight: 800; letter-spacing: 1px; text-transform: uppercase; }
.dropdown-name { padding: 0 14px 10px; font-size: 14px; font-weight: 800; color: white; }
.dropdown-item { display: flex; align-items: center; gap: 10px; padding: 10px 14px; border-radius: 10px; font-size: 13px; font-weight: 700; color: rgba(255,255,255,0.7); cursor: pointer; transition: all 0.2s; text-decoration: none; }
.dropdown-item:hover { background: rgba(255,255,255,0.06); color: white; }
.dropdown-item.logout { color: var(--rosa); }
.dropdown-item.logout:hover { background: rgba(255,143,171,0.1); }
.dropdown-divider { height: 1px; background: var(--borde); margin: 6px 0; }

.nav-usuario { 
    position: relative; display: flex; align-items: center;
    gap: 6px; flex: 0 0 auto;
    cursor: pointer; padding: 8px 16px; border-radius: 20px;
    transition: all 0.3s;
}
.nav-usuario:hover { background: rgba(255,255,255,0.05); }
.nav-saludo { font-size: 14px; font-weight: 600; color: rgba(255,255,255,0.4); }
.nav-nombre {
    font-size: 18px; font-weight: 900;
    background: linear-gradient(135deg, #90E0EF, #C77DFF, #FF8FAB);
    -webkit-background-clip: text; -webkit-text-fill-color: transparent;
}
.nav-flecha { font-size: 10px; color: rgba(255,255,255,0.3); transition: transform 0.3s; }
.nav-usuario.abierto .nav-flecha { transform: rotate(180deg); }
.cuentas-dropdown {
    display: none; position: absolute; top: 52px; left: 50%;
    transform: translateX(-50%); background: #12122a;
    border: 1px solid rgba(255,255,255,0.08); border-radius: 16px;
    padding: 8px; min-width: 220px; z-index: 999;
    box-shadow: 0 10px 40px rgba(0,0,0,0.5);
}
.cuentas-dropdown.visible { display: block; }
.cuentas-titulo {
    font-size: 10px; font-weight: 800; color: rgba(255,255,255,0.25);
    letter-spacing: 2px; padding: 8px 14px; text-transform: uppercase;
}
.cuenta-item {
    display: flex; align-items: center; gap: 10px;
    padding: 10px 14px; border-radius: 10px; font-size: 13px;
    font-weight: 700; color: rgba(255,255,255,0.7);
    cursor: pointer; transition: all 0.2s;
}
.cuenta-item:hover { background: rgba(255,255,255,0.06); color: white; }
.cuenta-avatar {
    width: 32px; height: 32px; border-radius: 50%;
    background: linear-gradient(135deg, #FF8FAB, #C77DFF);
    display: flex; align-items: center; justify-content: center;
    font-weight: 900; font-size: 13px; flex-shrink: 0;
}
.cuenta-activa { background: rgba(144,224,239,0.08); color: white; }
.cuenta-activa .cuenta-avatar { background: linear-gradient(135deg, #90E0EF, #C77DFF); }
.cuentas-divider { height: 1px; background: rgba(255,255,255,0.08); margin: 6px 0; }
.cuenta-agregar { color: rgba(144,224,239,0.7); }
.cuenta-agregar:hover { color: #90E0EF; background: rgba(144,224,239,0.08); }

.nav-center {
    position: absolute;
    left: 50%;
    transform: translateX(-50%);
}

/* LAYOUT */
.layout { display: flex; padding-top: 70px; }

/* SIDEBAR */
.sidebar {
  position: fixed; left: 0; top: 70px; bottom: 0; width: 230px;
  background: rgba(10,10,26,0.6); border-right: 1px solid var(--borde);
  padding: 20px 12px; overflow-y: auto; z-index: 50;
}
.sidebar-item { display: flex; align-items: center; gap: 12px; padding: 11px 14px; border-radius: 12px; font-size: 14px; font-weight: 700; color: rgba(255,255,255,0.5); cursor: pointer; transition: all 0.2s; margin-bottom: 4px; text-decoration: none; }
.sidebar-item:hover { background: rgba(255,255,255,0.05); color: white; }
.sidebar-item.activo { background: linear-gradient(135deg, rgba(144,224,239,0.15), rgba(199,125,255,0.15)); color: white; border: 1px solid rgba(144,224,239,0.2); }
.sidebar-item .icono { font-size: 18px; }
.sidebar-titulo { font-size: 11px; font-weight: 800; color: rgba(255,255,255,0.25); letter-spacing: 2px; padding: 16px 14px 8px; text-transform: uppercase; }

/* Categorías desplegable */
.cat-btn { display: flex; align-items: center; justify-content: space-between; width: 100%; padding: 11px 14px; border-radius: 12px; font-size: 14px; font-weight: 700; color: rgba(255,255,255,0.5); cursor: pointer; transition: all 0.2s; background: none; border: none; font-family: 'Nunito', sans-serif; margin-bottom: 4px; }
.cat-btn:hover { background: rgba(255,255,255,0.05); color: white; }
.cat-btn.abierto { background: rgba(144,224,239,0.08); color: var(--celeste); border: 1px solid rgba(144,224,239,0.15); }
.cat-flecha { transition: transform 0.3s; font-size: 12px; }
.cat-btn.abierto .cat-flecha { transform: rotate(180deg); }
.cat-menu { display: none; padding: 6px 0 6px 10px; border-left: 2px solid rgba(144,224,239,0.2); margin: 0 14px 8px; }
.cat-menu.visible { display: block; }
.cat-opcion { display: flex; align-items: center; gap: 10px; padding: 8px 10px; border-radius: 10px; font-size: 13px; font-weight: 700; color: rgba(255,255,255,0.45); cursor: pointer; transition: all 0.2s; user-select: none; }
.cat-opcion:hover { background: rgba(255,255,255,0.04); color: white; }
.cat-opcion.seleccionada { color: white; }
.cat-opcion.seleccionada .cat-check { background: linear-gradient(135deg, var(--celeste), var(--morado)); border-color: transparent; }
.cat-check { width: 16px; height: 16px; border-radius: 5px; border: 2px solid rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; font-size: 10px; flex-shrink: 0; transition: all 0.2s; }
.cat-aplicar { width: 100%; margin-top: 10px; padding: 8px; background: linear-gradient(135deg, rgba(144,224,239,0.2), rgba(199,125,255,0.2)); border: 1px solid rgba(144,224,239,0.3); border-radius: 10px; color: white; font-family: 'Nunito', sans-serif; font-size: 12px; font-weight: 800; cursor: pointer; transition: all 0.2s; }
.cat-aplicar:hover { background: linear-gradient(135deg, rgba(144,224,239,0.3), rgba(199,125,255,0.3)); }

/* MAIN */
.main { margin-left: 230px; flex: 1; padding: 30px; position: relative; z-index: 1; }

/* Banner con buscador */
.banner {
  background: linear-gradient(135deg, rgba(144,224,239,0.08), rgba(199,125,255,0.08), rgba(255,143,171,0.08));
  border: 1px solid rgba(144,224,239,0.15);
  border-radius: 24px; padding: 30px 35px; margin-bottom: 30px;
  position: relative; overflow: hidden;
}
.banner::before { content: '☁️'; position: absolute; font-size: 100px; right: 25px; top: 50%; transform: translateY(-50%); opacity: 0.1; animation: flotarBanner 4s ease-in-out infinite; }
@keyframes flotarBanner { 0%,100% { transform: translateY(-50%); } 50% { transform: translateY(calc(-50% - 8px)); } }
.banner h2 { font-size: 24px; font-weight: 900; margin-bottom: 6px; background: linear-gradient(135deg, var(--celeste), var(--morado)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
.banner p { color: rgba(255,255,255,0.4); font-size: 13px; margin-bottom: 18px; }

/* Buscador en banner */
.banner-search {
  position: relative; max-width: 550px;
}
.banner-search input {
  width: 100%; padding: 13px 20px 13px 48px;
  background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.12);
  border-radius: 20px; color: white; font-family: 'Nunito', sans-serif;
  font-size: 14px; outline: none; transition: all 0.3s;
}
.banner-search input::placeholder { color: rgba(255,255,255,0.3); }
.banner-search input:focus { border-color: rgba(144,224,239,0.5); background: rgba(144,224,239,0.08); box-shadow: 0 0 0 3px rgba(144,224,239,0.1); }
.banner-search .ico { position: absolute; left: 16px; top: 50%; transform: translateY(-50%); font-size: 18px; }
.banner-search .btn-buscar {
  position: absolute; right: 8px; top: 50%; transform: translateY(-50%);
  padding: 7px 18px; background: linear-gradient(135deg, var(--celeste), var(--morado));
  border: none; border-radius: 14px; color: white; font-family: 'Nunito', sans-serif;
  font-size: 12px; font-weight: 800; cursor: pointer; transition: all 0.2s;
}
.banner-search .btn-buscar:hover { transform: translateY(-50%) scale(1.05); }

/* Videos */
.seccion-titulo { font-size: 17px; font-weight: 900; margin-bottom: 18px; display: flex; align-items: center; gap: 8px; }
.videos-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 18px; margin-bottom: 35px; }
.video-card { background: var(--card); border: 1px solid var(--borde); border-radius: 18px; overflow: hidden; cursor: pointer; transition: all 0.3s; position: relative; }
.video-card:hover { transform: translateY(-5px); border-color: rgba(144,224,239,0.2); box-shadow: 0 15px 40px rgba(0,0,0,0.3); }
.video-thumb { width: 100%; aspect-ratio: 16/9; position: relative; overflow: hidden; }
.thumb-bg { width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; font-size: 38px; }
.thumb-overlay { position: absolute; inset: 0; background: rgba(0,0,0,0.3); display: flex; align-items: center; justify-content: center; opacity: 0; transition: all 0.3s; }
.video-card:hover .thumb-overlay { opacity: 1; }
.play-btn { width: 46px; height: 46px; background: rgba(255,255,255,0.9); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 16px; transform: scale(0.8); transition: transform 0.3s; }
.video-card:hover .play-btn { transform: scale(1); }
.duracion { position: absolute; bottom: 8px; right: 8px; background: rgba(0,0,0,0.8); padding: 3px 7px; border-radius: 6px; font-size: 11px; font-weight: 700; }
.video-info { padding: 13px; }
.video-titulo { font-size: 13px; font-weight: 800; margin-bottom: 8px; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
.video-meta { display: flex; align-items: center; justify-content: space-between; }
.video-canal { font-size: 12px; color: rgba(255,255,255,0.4); font-weight: 700; }
.video-stats { display: flex; gap: 8px; font-size: 11px; color: rgba(255,255,255,0.3); font-weight: 700; }
.badge { position: absolute; top: 8px; left: 8px; padding: 3px 8px; border-radius: 6px; font-size: 10px; font-weight: 800; }
.badge-nuevo { background: var(--rosa); color: white; }
.badge-popular { background: var(--amarillo); color: #333; }
</style>
    @endsection

@section('content')
<div class="orbe o1"></div>
<div class="orbe o2"></div>
<div class="orbe o3"></div>

<nav class="navbar">
  <a class="nav-logo" href="{{ route('home') }}">
    <div class="logo-nube">
      <div class="logo-onda lo1"></div>
      <div class="logo-onda lo2"></div>
      <svg viewBox="0 0 120 80" xmlns="http://www.w3.org/2000/svg">
        <defs>
          <linearGradient id="gNav" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" style="stop-color:#90E0EF"/>
            <stop offset="50%" style="stop-color:#C77DFF"/>
            <stop offset="100%" style="stop-color:#FF8FAB"/>
          </linearGradient>
        </defs>
        <ellipse cx="60" cy="60" rx="50" ry="22" fill="url(#gNav)"/>
        <circle cx="35" cy="45" r="22" fill="url(#gNav)"/>
        <circle cx="62" cy="35" r="28" fill="url(#gNav)"/>
        <circle cx="85" cy="44" r="20" fill="url(#gNav)"/>
      </svg>
      <div class="logo-play"></div>
    </div>
    <span class="nav-logo-nombre">Azube</span>
  </a>

  <div class="nav-center">
    <div class="nav-usuario" onclick="toggleCuentas(event)">
        <span class="nav-saludo">Hola,</span>
        <span class="nav-nombre">{{ auth()->user()->NombreUsuario ?? 'Usuario' }}</span>
        ☁️ <span class="nav-flecha">▼</span>
        
        <div class="cuentas-dropdown" id="cuentasDropdown">
            <div class="cuentas-titulo">CAMBIAR CUENTA</div>
            <div id="listaCuentas"></div>
            <div class="cuentas-divider"></div>
            <div class="cuenta-item cuenta-agregar" onclick="agregarCuenta(event)">
                ➕ Agregar otra cuenta
            </div>
        </div>
    </div>
  </div>

  <div class="nav-right">
    <div class="btn-notif">🔔<div class="notif-badge"></div></div>
    <button class="btn-subir">▶ Subir Video</button>
    <div class="avatar" onclick="toggleDropdown(event)">
      <div class="avatar-img">U</div>
      <div class="dropdown">
        <div class="dropdown-user">Conectado como</div>
        <div class="dropdown-name">@usuario</div>
        <a href="#" class="dropdown-item">👤 Mi perfil</a>
        <a href="#" class="dropdown-item">🎬 Mis videos</a>
        <a href="#" class="dropdown-item">⚙️ Configuración</a>
        <div class="dropdown-divider"></div>
        <a href="#" class="dropdown-item logout" onclick="cerrarSesion(event)">🚪 Cerrar sesión</a>
      </div>
    </div>
  </div>
</nav>

<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
    @csrf
</form>

<div class="layout">
  <aside class="sidebar">
    <a href="#" class="sidebar-item activo"><span class="icono">🏠</span> Inicio</a>
    <a href="#" class="sidebar-item"><span class="icono">🔥</span> Tendencias</a>
    <a href="#" class="sidebar-item"><span class="icono">☁️</span> Mi Nube</a>
    <a href="#" class="sidebar-item"><span class="icono">🕐</span> Historial</a>
    <a href="#" class="sidebar-item"><span class="icono">📡</span> Suscripciones</a>
    <div class="sidebar-titulo">Explorar</div>
    <button class="cat-btn" onclick="toggleCat(this)">
      <span><span class="icono">🏷️</span> Categorías</span>
      <span class="cat-flecha">▼</span>
    </button>
    <div class="cat-menu" id="catMenu">
      <div class="cat-opcion" onclick="toggleOpcion(this)"><div class="cat-check">✓</div><span>💻 Tecnología</span></div>
      <div class="cat-opcion" onclick="toggleOpcion(this)"><div class="cat-check">✓</div><span>🎵 Música</span></div>
      <div class="cat-opcion" onclick="toggleOpcion(this)"><div class="cat-check">✓</div><span>📚 Educación</span></div>
      <div class="cat-opcion" onclick="toggleOpcion(this)"><div class="cat-check">✓</div><span>🎮 Videojuegos</span></div>
      <div class="cat-opcion" onclick="toggleOpcion(this)"><div class="cat-check">✓</div><span>🎨 Arte</span></div>
      <div class="cat-opcion" onclick="toggleOpcion(this)"><div class="cat-check">✓</div><span>🌿 Estilo de vida</span></div>
      <div class="cat-opcion" onclick="toggleOpcion(this)"><div class="cat-check">✓</div><span>🤖 Ciencia</span></div>
      <button class="cat-aplicar">✓ Aplicar filtros</button>
    </div>
    <a href="#" class="sidebar-item"><span class="icono">⭐</span> Favoritos</a>
    <a href="#" class="sidebar-item"><span class="icono">🎬</span> Mis Videos</a>
  </aside>

  <main class="main">

    <div class="banner">
      <h2>Bienvenido a Azube ☁️</h2>
      <p>Descubre videos increíbles subidos por la comunidad</p>
      <div class="banner-search">
        <span class="ico">🔍</span>
        <input type="text" placeholder="Buscar videos, canales, categorías...">
        <button class="btn-buscar">Buscar</button>
      </div>
    </div>

    <div class="seccion-titulo">🔥 Tendencias</div>
    <div class="videos-grid">
      <div class="video-card">
        <div class="video-thumb"><div class="thumb-bg" style="background:linear-gradient(135deg,#1a0533,#0d1b2a)">🚀</div><div class="thumb-overlay"><div class="play-btn">▶</div></div><span class="duracion">12:34</span><span class="badge badge-popular">🔥 Popular</span></div>
        <div class="video-info"><div class="video-titulo">Introducción a Laravel desde cero</div><div class="video-meta"><span class="video-canal">@juandev</span><div class="video-stats"><span>👁 10M</span><span>❤️ 50K</span></div></div></div>
      </div>
      <div class="video-card">
        <div class="video-thumb"><div class="thumb-bg" style="background:linear-gradient(135deg,#0d2137,#1a0a2e)">🎵</div><div class="thumb-overlay"><div class="play-btn">▶</div></div><span class="duracion">3:45</span><span class="badge badge-nuevo">✨ Nuevo</span></div>
        <div class="video-info"><div class="video-titulo">Lo mejor de la música latina 2026</div><div class="video-meta"><span class="video-canal">@musicacl</span><div class="video-stats"><span>👁 2M</span><span>❤️ 30K</span></div></div></div>
      </div>
      <div class="video-card">
        <div class="video-thumb"><div class="thumb-bg" style="background:linear-gradient(135deg,#0a1a0d,#1a0d2e)">📚</div><div class="thumb-overlay"><div class="play-btn">▶</div></div><span class="duracion">45:00</span></div>
        <div class="video-info"><div class="video-titulo">Matemáticas avanzadas para ingeniería</div><div class="video-meta"><span class="video-canal">@profmat</span><div class="video-stats"><span>👁 500K</span><span>❤️ 12K</span></div></div></div>
      </div>
      <div class="video-card">
        <div class="video-thumb"><div class="thumb-bg" style="background:linear-gradient(135deg,#1a0a0a,#0a0a1a)">🎮</div><div class="thumb-overlay"><div class="play-btn">▶</div></div><span class="duracion">1:20:00</span><span class="badge badge-popular">🔥 Popular</span></div>
        <div class="video-info"><div class="video-titulo">Gameplay completo del nuevo RPG 2026</div><div class="video-meta"><span class="video-canal">@gamer_pro</span><div class="video-stats"><span>👁 8M</span><span>❤️ 200K</span></div></div></div>
      </div>
    </div>

    <div class="seccion-titulo">✨ Recomendados para ti</div>
    <div class="videos-grid">
      <div class="video-card">
        <div class="video-thumb"><div class="thumb-bg" style="background:linear-gradient(135deg,#0d1a1a,#1a0d1a)">🎨</div><div class="thumb-overlay"><div class="play-btn">▶</div></div><span class="duracion">22:15</span><span class="badge badge-nuevo">✨ Nuevo</span></div>
        <div class="video-info"><div class="video-titulo">Diseño UI/UX con Figma paso a paso</div><div class="video-meta"><span class="video-canal">@designpro</span><div class="video-stats"><span>👁 300K</span><span>❤️ 8K</span></div></div></div>
      </div>
      <div class="video-card">
        <div class="video-thumb"><div class="thumb-bg" style="background:linear-gradient(135deg,#1a1a0a,#0a1a0a)">🌿</div><div class="thumb-overlay"><div class="play-btn">▶</div></div><span class="duracion">8:30</span></div>
        <div class="video-info"><div class="video-titulo">Recetas saludables para el día a día</div><div class="video-meta"><span class="video-canal">@saludable</span><div class="video-stats"><span>👁 1M</span><span>❤️ 45K</span></div></div></div>
      </div>
      <div class="video-card">
        <div class="video-thumb"><div class="thumb-bg" style="background:linear-gradient(135deg,#0a0d1a,#1a0a0d)">🤖</div><div class="thumb-overlay"><div class="play-btn">▶</div></div><span class="duracion">35:00</span><span class="badge badge-popular">🔥 Popular</span></div>
        <div class="video-info"><div class="video-titulo">Inteligencia Artificial para principiantes</div><div class="video-meta"><span class="video-canal">@aimaster</span><div class="video-stats"><span>👁 5M</span><span>❤️ 150K</span></div></div></div>
      </div>
      <div class="video-card">
        <div class="video-thumb"><div class="thumb-bg" style="background:linear-gradient(135deg,#1a0a1a,#0a1a1a)">🎸</div><div class="thumb-overlay"><div class="play-btn">▶</div></div><span class="duracion">15:20</span><span class="badge badge-nuevo">✨ Nuevo</span></div>
        <div class="video-info"><div class="video-titulo">Aprende guitarra en 30 días</div><div class="video-meta"><span class="video-canal">@guitarrista</span><div class="video-stats"><span>👁 750K</span><span>❤️ 25K</span></div></div></div>
      </div>
    </div>

  </main>
</div>


    @section('scripts')
    
<script>

const cuentaActual = {
    nombre: '{{ auth()->user()->NombreUsuario ?? "Usuario" }}',
    email: '{{ auth()->user()->Email ?? "" }}',
    id: '{{ auth()->user()->UsuarioID ?? "" }}'
};

function getCuentasGuardadas() {
    return JSON.parse(localStorage.getItem('azube_cuentas') || '[]');
}

function guardarCuentaActual() {
    let cuentas = getCuentasGuardadas();
    const existe = cuentas.find(c => c.email === cuentaActual.email);
    if (!existe) {
        cuentas.push(cuentaActual);
        localStorage.setItem('azube_cuentas', JSON.stringify(cuentas));
    }
}

function renderCuentas() {
    const lista = document.getElementById('listaCuentas');
    const cuentas = getCuentasGuardadas();
    lista.innerHTML = '';
    cuentas.forEach(cuenta => {
        const activa = cuenta.email === cuentaActual.email;
        lista.innerHTML += `
            <div class="cuenta-item ${activa ? 'cuenta-activa' : ''}" 
                 onclick="seleccionarCuenta(event, '${cuenta.email}')">
                <div class="cuenta-avatar">${cuenta.nombre.charAt(0).toUpperCase()}</div>
                <div>
                    <div style="font-size:13px">${cuenta.nombre}</div>
                    <div style="font-size:11px;opacity:0.4">${cuenta.email}</div>
                </div>
                ${activa ? '<span style="margin-left:auto;color:#90E0EF">✓</span>' : ''}
            </div>`;
    });
}

function toggleCuentas(e) {
    e.stopPropagation();
    const nav = document.querySelector('.nav-usuario');
    const dropdown = document.getElementById('cuentasDropdown');
    nav.classList.toggle('abierto');
    dropdown.classList.toggle('visible');
}

function seleccionarCuenta(e, email) {
    e.stopPropagation();
    if (email === cuentaActual.email) return;
    localStorage.setItem('azube_login_email', email);
    document.getElementById('logout-form').submit();
}

function agregarCuenta(e) {
    e.stopPropagation();
    e.preventDefault();
    window.open('{{ route("login") }}', '_blank');
}

function cerrarSesion(e) {
    e.preventDefault();
    const cuentas = getCuentasGuardadas();
    const nuevasCuentas = cuentas.filter(c => c.nombre !== cuentaActual.nombre);
    localStorage.setItem('azube_cuentas', JSON.stringify(nuevasCuentas));
    document.getElementById('logout-form').submit();
}

document.addEventListener('click', function() {
    document.querySelector('.nav-usuario').classList.remove('abierto');
    document.getElementById('cuentasDropdown').classList.remove('visible');
});

guardarCuentaActual();
renderCuentas();

function toggleDropdown(e) {
    e.stopPropagation();
    const dropdown = document.querySelector('.dropdown');
    dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
}

document.addEventListener('click', function() {
    document.querySelector('.dropdown').style.display = 'none';
});

function toggleCat(btn) {
  btn.classList.toggle('abierto');
  document.getElementById('catMenu').classList.toggle('visible');
}
function toggleOpcion(el) {
  el.classList.toggle('seleccionada');
}
</script>
    @endsection

@endsection