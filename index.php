<?php
// 1. Conectamos con la base de datos (archivo conexion.php).
require_once __DIR__ . "/conexion.php";

// 2. Buscamos los productos marcados como destacados.
$sql = "SELECT p.*, c.nombre AS categoria, COALESCE((SELECT i.ruta FROM producto_imagenes i WHERE i.producto_id=p.id ORDER BY i.orden, i.id LIMIT 1), '') AS ruta FROM productos p INNER JOIN categorias c ON c.id=p.categoria_id WHERE p.es_estrella = 1 AND p.activo = 1";
$resultado = $conn->query($sql);

// 3. Guardamos los productos en una lista para mostrarlos en el carrusel.
$productos = [];

if ($resultado) {
    while ($fila = $resultado->fetch_assoc()) {
        $productos[] = $fila;
    }
}
// Mostrar un mensaje claro si el inicio de sesión no se completó.
$errorLogin = '';
if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'credenciales':
            $errorLogin = 'Usuario o contraseña incorrectos. Inténtalo nuevamente.';
            break;
        case 'sistema':
            $errorLogin = 'No se pudo iniciar sesión en este momento. Inténtalo más tarde.';
            break;
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>GeoZoo</title>
<link rel="icon" type="image/x-icon" href="icono.ico">
    <!-- Fuente de texto -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Iconos de Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Estilos principales: carpeta styles -->
    <link rel="stylesheet" href="styles/style.css">
</head>

<body>
<a class="salto-contenido" href="#contenido-principal">Saltar al contenido principal</a>
<div id="aviso-accesibilidad" class="solo-lector" role="status" aria-live="polite"></div>

<!-- HEADER -->

<header>

    <a href="#inicio" class="logo">

        <img src="resources/1.svg" alt="Logotipo de GeoZoo">

        <div>
            <span class="geo">GEO</span>
            <span class="zoo">ZOO</span>
        </div>

    </a>

    <nav aria-label="Navegación principal">
        <a href="#inicio"> <span data-i18n="inicio">Inicio</span></a>
        <a href="#destacados"><span data-i18n="destacados">Destacados</span></a>
        <a href="#catalogo"><span data-i18n="catalogo">Catálogo</span></a>
        <a href="#contacto"><span data-i18n="ubicacion">Ubicación</span></a>
    </nav>

    <div class="acciones">
        <!-- Botón visible de accesibilidad -->
        <button type="button" id="boton-accesibilidad" class="boton-accesibilidad"
                onclick="alternarPanelAccesibilidad()" aria-controls="panel-accesibilidad"
                aria-expanded="false" title="Opciones de accesibilidad">
            <i class="fas fa-universal-access" aria-hidden="true"></i>
            <span>Accesibilidad</span>
        </button>
        <button type="button" class="boton-idioma" onclick="cambiarIdioma()" aria-label="Switch to English" title="Cambiar idioma">
            <i class="fas fa-globe"></i> <span id="idiomaActual">Inglés</span>
        </button>

        <button type="button" class="boton-login" onclick="abrirLogin()" aria-label="Abrir inicio de sesión">
            <i class="fas fa-lock"></i>
        </button>

        <a
        href="https://wa.me/593981107658"
        target="_blank"
        class="boton-whatsapp">

            <i class="fab fa-whatsapp"></i>
            <span data-i18n="pedidos">Pedidos</span>

        </a>

    </div>

</header>

<!-- OPCIONES DE ACCESIBILIDAD -->
<section id="panel-accesibilidad" class="panel-accesibilidad" aria-label="Opciones de accesibilidad" hidden>
    <h2>Accesibilidad</h2>
    <p>También puedes utilizar tu lector de pantalla habitual.</p>
    <div class="controles-accesibilidad">
        <button type="button" id="boton-hover-voz" onclick="alternarLecturaMouse()" aria-pressed="false"><i class="fas fa-mouse-pointer" aria-hidden="true"></i> Activar lectura al pasar el mouse</button>
        <button type="button" onclick="leerPagina()"><i class="fas fa-volume-up" aria-hidden="true"></i> Leer página</button>
        <button type="button" onclick="pausarLectura()" id="boton-pausa">Pausar lectura</button>
        <button type="button" onclick="detenerLectura()">Detener lectura</button>
        <button type="button" onclick="cambiarMovimiento()" id="boton-movimiento" aria-pressed="false">Reducir animaciones</button>
    </div>
    <p id="estado-voz" role="status" aria-live="polite"></p>
</section>

<!-- LOGIN -->

<div class="fondo-login" id="login" role="dialog" aria-modal="true" aria-labelledby="titulo-login" aria-hidden="true">

    <div class="caja-login">

        <button type="button" class="cerrar" onclick="cerrarLogin()" aria-label="Cerrar inicio de sesión">
            X
        </button>

        <h2 id="titulo-login" data-i18n="acceso">Acceso al Sistema</h2>

        <p data-i18n="ingresaDatos">Ingresa tus datos para continuar.</p>

        <?php if ($errorLogin !== ''): ?>
            <!-- Mensaje de error mostrado después de la redirección desde valida.php. -->
            <p role="alert" class="mensaje-login-error" style="margin-top: 12px; padding: 12px; border-radius: 10px; background: #fff0e9; color: #a83200;">
                <?= htmlspecialchars($errorLogin, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <form action="valida.php" method="POST">

            <div class="grupo">

                <label for="usuario-login" data-i18n="usuario">Usuario</label>

                <input
                type="text"
                name="usuario"
                id="usuario-login"
                placeholder="Nombre de usuario"
                required>

            </div>

            <div class="grupo">

                <label for="password-login" data-i18n="contrasena">Contraseña</label>

                <input
                type="password"
                name="password"
                id="password-login"
                placeholder="Contraseña"
                required>

            </div>

            <button
            type="submit"
            class="boton-ingresar">

                <span data-i18n="ingresar">Ingresar</span>

            </button>

        </form>

    </div>

</div>

<!-- PORTADA -->

<main id="contenido-principal">
<section class="portada" id="inicio">

    <div class="texto-portada">

        <h1>
            <span data-i18n="titulo1">Viaja tranquilo, tu mascota</span>
            <span data-i18n="titulo2">viaja segura</span>
        </h1>

        <p>
            <span data-i18n="subtitulo">Encuentra todo lo necesario para el bienestar, cuidado y felicidad de tus fieles compañeros.</span>
        </p>

        <a
        href="https://wa.me/593981107658?text=Hola,%20estoy%20interesado%20en%20sus%20productos"
        target="_blank"
        class="boton-principal">

            <i class="fab fa-whatsapp"></i>
            <span data-i18n="escribenos">Escríbenos</span>

        </a>

        <a href="#catalogo" class="boton-secundario">
            <span data-i18n="verCatalogo">Ver Catálogo</span>
        </a>

    </div>

</section>

<!-- PRODUCTOS DESTACADOS: los datos vienen de MySQL -->

<?php if (count($productos) > 0) { ?>

<section class="destacados" id="destacados">

    <div class="titulo">

        <h2>
            <span data-i18n="productos">Productos</span> <span data-i18n="destacados">Destacados</span>
        </h2>

        <p>
            <span data-i18n="favoritos">Los favoritos de nuestros clientes</span>
        </p>

    </div>

    <div class="carrusel">

        <!-- FLECHA IZQUIERDA -->

        <button type="button" class="flecha anterior" onclick="anterior()" aria-label="Producto anterior">

            <i class="fas fa-chevron-left"></i>

        </button>

        <!-- FLECHA DERECHA -->

        <button type="button" class="flecha siguiente" onclick="siguiente()" aria-label="Producto siguiente">

            <i class="fas fa-chevron-right"></i>

        </button>

        <?php

        for ($i = 0; $i < count($productos); $i++) {

            $producto = $productos[$i];

            if ($i == 0) {
                $clase = "producto-slide activo";
            } else {
                $clase = "producto-slide";
            }

        ?>

        <div class="<?php echo $clase; ?>" <?php echo $i === 0 ? '' : 'aria-hidden="true"'; ?>>

            <div class="informacion-producto">

                <div class="categoria-producto">

                    <span data-i18n="estrella">Producto Estrella</span> -
                    <span class="producto-traducible"><?php echo htmlspecialchars($producto["categoria"]); ?></span>

                </div>

                <h3 class="producto-traducible">

                    <?php
                    echo htmlspecialchars($producto["nombre"]);
                    ?>

                </h3>

                <p class="producto-traducible">

                    <?php
                    echo htmlspecialchars($producto["descripcion"]);
                    ?>

                </p>

                <div class="precio">

                    $
                    <?php
                    echo number_format($producto["precio"], 2);
                    ?>

                </div>

                <a
                href="https://wa.me/593981107658?text=Hola,%20quiero%20comprar:%20<?php echo urlencode($producto["nombre"]); ?>"
                target="_blank"
                class="boton-principal">

                    <i class="fab fa-whatsapp"></i>

                    <span data-i18n="comprar">Comprar</span>

                </a>

            </div>

            <div class="imagen-producto">

                <img
                src="products/<?php echo htmlspecialchars($producto["ruta"]); ?>"
                alt="<?php echo htmlspecialchars($producto["nombre"]); ?>">

            </div>

        </div>

        <?php } ?>

    </div>

    <!-- PUNTOS -->

    <div class="puntos">

        <?php

        for ($i = 0; $i < count($productos); $i++) {

            if ($i == 0) {
                $clasePunto = "punto activo";
            } else {
                $clasePunto = "punto";
            }

        ?>

        <div
        class="<?php echo $clasePunto; ?>"
        role="button" tabindex="0" aria-label="Mostrar producto <?php echo $i + 1; ?>" aria-pressed="<?php echo $i === 0 ? 'true' : 'false'; ?>" onclick="mostrarProducto(<?php echo $i; ?>)" onkeydown="if(event.key === 'Enter' || event.key === ' '){event.preventDefault();mostrarProducto(<?php echo $i; ?>);}">
        </div>

        <?php } ?>

    </div>

</section>

<?php } ?>

<!-- CATALOGO -->

<section class="catalogo" id="catalogo">

    <div class="titulo">

        <h2>
            <span data-i18n="nuestro">Nuestro</span> <span data-i18n="catalogo">Catálogo</span>
        </h2>

        <p>
            <span data-i18n="selecciona">Selecciona una categoría para ver los productos</span>
        </p>

    </div>

    <div class="lista-categorias">

        <!-- ALIMENTOS -->

        <a
        href="catalogo.php?categoria=Alimentos"
        class="enlace-categoria">

            <div class="categoria">

                <div class="icono">

                    <i class="fas fa-bone"></i>

                </div>

                <h3 data-i18n="alimentos">Alimentos y Snacks</h3>

                <p>
                    <span data-i18n="alimentosDesc">Concentrados, comida húmeda y premios.</span>
                </p>

            </div>

        </a>

        <!-- ACCESORIOS -->

        <a
        href="catalogo.php?categoria=Accesorios"
        class="enlace-categoria">

            <div class="categoria">

                <div class="icono">

                    <i class="fas fa-house-chimney"></i>

                </div>

                <h3 data-i18n="accesorios">Accesorios</h3>

                <p>
                    <span data-i18n="accesoriosDesc">Camas, collares, correas y juguetes.</span>
                </p>

            </div>

        </a>

        <!-- HIGIENE -->

        <a
        href="catalogo.php?categoria=Higiene"
        class="enlace-categoria">

            <div class="categoria">

                <div class="icono">

                    <i class="fas fa-pump-soap"></i>

                </div>

                <h3 data-i18n="higiene">Higiene y Cuidado</h3>

                <p>
                    <span data-i18n="higieneDesc">Shampoo, cepillos y productos de aseo.</span>
                </p>

            </div>

        </a>

        <!-- EXÓTICOS -->

        <a
        href="catalogo.php?categoria=Exoticos"
        class="enlace-categoria">

            <div class="categoria">

                <div class="icono">

                    <i class="fas fa-dove"></i>

                </div>

                <h3 data-i18n="exoticos">Mascotas Exóticas</h3>

                <p>
                    <span data-i18n="exoticosDesc">Productos para aves y otras mascotas.</span>
                </p>

            </div>

        </a>

    </div>

</section>

</main>

<!-- FOOTER -->

<footer id="contacto">

    <div class="contenido-footer">

        <div class="columna-footer">

            <h3>GeoZoo Pet Shop</h3>

            <p>
                <span data-i18n="footerDesc">Todo para el cuidado y felicidad de tus mascotas.</span>
            </p>

            <p>
                <i class="fas fa-map-marker-alt"></i>

                24 de Mayo entre Cuenca y 5 de Agosto
            </p>

            <p>
                <i class="fas fa-phone"></i>

                0981107658
            </p>

            <p>
                <i class="fab fa-instagram"></i>

                Instagram: Geo zoo
            </p>

            <p>
                <i class="fab fa-tiktok"></i>

                TikTok: Geo zoo
            </p>

        </div>

        <div class="columna-footer">

            <h3 data-i18n="encuentranos">Encuéntranos</h3>

            <p>
                <span data-i18n="visitanos">Visítanos en nuestra tienda física.</span>
            </p>

            <div class="mapa">

                <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d17942.486246914796!2d-78.1201199491053!3d-2.291439429877906!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x91d20f0706a09799%3A0xd50a21f2c68f816b!2sGeo%20Zoo!5e0!3m2!1ses-419!2sec!4v1789681503939!5m2!1ses-419!2sec"
                loading="lazy" title="Mapa de ubicación de GeoZoo">

                </iframe>

            </div>

        </div>

    </div>

    <div class="pie-final">

        <p>
            © 2026 GeoZoo Pet Shop.
            <span data-i18n="derechos">Todos los derechos reservados.</span>
        </p>

        <p>

            <span data-i18n="desarrollado">Desarrollado por</span>

            <a
            href="https://veltrix.com.co"
            target="_blank">

                Veltrix

            </a>

        </p>

    </div>

</footer>

<!-- JAVASCRIPT: comportamiento del sitio web -->

<script>

    /*
    ==========================
    LOGIN
    ==========================
    */

    let botonQueAbreLogin = null;
    function abrirLogin() {
        botonQueAbreLogin = document.activeElement;
        document.getElementById("login").setAttribute('aria-hidden','false');
        document.getElementById("login").style.display = "flex";
        document.getElementById('usuario-login').focus();

    }

    function cerrarLogin() {
        document.getElementById("login").style.display = "none";
        document.getElementById("login").setAttribute('aria-hidden','true');
        botonQueAbreLogin?.focus();

    }

    /*
    Cerrar login si se hace clic
    fuera de la caja
    */

    document.getElementById('login').addEventListener('keydown', function(e) {
        if (e.key === 'Escape') cerrarLogin();
        if (e.key !== 'Tab') return;
        const controles = Array.from(this.querySelectorAll('button, input, a[href]'));
        const primero = controles[0], ultimo = controles[controles.length - 1];
        if (e.shiftKey && document.activeElement === primero) { e.preventDefault(); ultimo.focus(); }
        else if (!e.shiftKey && document.activeElement === ultimo) { e.preventDefault(); primero.focus(); }
    });
    document.getElementById("login").onclick = function(evento) {

        if (evento.target == this) {

            cerrarLogin();

        }

    };

    // 2. CARRUSEL: enseñar los productos destacados uno por uno.

    var posicion = 0;

    var productos =
    document.getElementsByClassName("producto-slide");

    var puntos =
    document.getElementsByClassName("punto");

    /*
    Mostrar un producto
    */

    function mostrarProducto(numero) {

        // Ocultamos todos

        for (var i = 0; i < productos.length; i++) {

            productos[i].classList.remove("activo");
            productos[i].setAttribute('aria-hidden', 'true');

            puntos[i].classList.remove("activo");
            puntos[i].setAttribute('aria-pressed', 'false');

        }

        // Mostramos el seleccionado

        posicion = numero;

        productos[posicion].classList.add("activo");
        productos[posicion].removeAttribute('aria-hidden');

        puntos[posicion].classList.add("activo");
        puntos[posicion].setAttribute('aria-pressed', 'true');

    }

    /*
    Siguiente producto
    */

    function siguiente() {

        posicion++;

        if (posicion >= productos.length) {

            posicion = 0;

        }

        mostrarProducto(posicion);

    }

    /*
    Producto anterior
    */

    function anterior() {

        posicion--;

        if (posicion < 0) {

            posicion = productos.length - 1;

        }

        mostrarProducto(posicion);

    }

    // El carrusel avanza únicamente al pulsar las flechas o los puntos.

// Mostrar secciones cuando entran en pantalla.
if ('IntersectionObserver' in window) {
    const observadorGeo = new IntersectionObserver((entradas, observador) => {
        entradas.forEach(entrada => {
            if (entrada.isIntersecting) {
                entrada.target.classList.add('geo-visible');
                observador.unobserve(entrada.target);
            }
        });
    }, { threshold: 0.08 });
    document.querySelectorAll('.destacados .titulo, .catalogo .titulo, .lista-categorias, .contenido-footer').forEach(elemento => {
        elemento.classList.add('geo-revelar');
        observadorGeo.observe(elemento);
    });
}

// TRADUCCIÓN ESPAÑOL / INGLÉS
const traducciones = {
 inicio:'Home', destacados:'Featured', catalogo:'Catalog', ubicacion:'Location', pedidos:'Orders',
 titulo1:'Travel with peace of mind, your pet', titulo2:'travels safely',
 subtitulo:'Find everything you need for the well-being, care and happiness of your loyal companions.',
 escribenos:'Contact us', verCatalogo:'View Catalog', productos:'Products', favoritos:'Our customers’ favorites',
 estrella:'Featured Product', comprar:'Buy', nuestro:'Our', selecciona:'Select a category to view products',
 alimentos:'Food and Treats', alimentosDesc:'Dry food, wet food and treats.',
 accesorios:'Accessories', accesoriosDesc:'Beds, collars, leashes and toys.',
 higiene:'Hygiene and Care', higieneDesc:'Shampoo, brushes and grooming products.',
 exoticos:'Exotic Pets', exoticosDesc:'Products for birds and other pets.',
 footerDesc:'Everything for the care and happiness of your pets.', encuentranos:'Find us',
 visitanos:'Visit us at our physical store.', derechos:'All rights reserved.', desarrollado:'Developed by',
 acceso:'System Login', ingresaDatos:'Enter your details to continue.', usuario:'Username',
 contrasena:'Password', ingresar:'Log in'
};
const originales = {};
document.querySelectorAll('[data-i18n]').forEach(el => originales[el.dataset.i18n] = el.textContent.trim());
const nodosProductos = Array.from(document.querySelectorAll('.producto-traducible'));
nodosProductos.forEach(el => { el.dataset.original = el.textContent.trim(); });
let idiomaActual = 'es';
let solicitudTraduccion = 0;
const cacheTraduccion = new Map();
async function traducirProducto(texto) {
    if (!texto.trim()) return texto;
    if (cacheTraduccion.has(texto)) return cacheTraduccion.get(texto);
    // Servicio público externo: puede tener límites o estar temporalmente no disponible.
    const url = 'https://api.mymemory.translated.net/get?q=' + encodeURIComponent(texto.slice(0, 450)) + '&langpair=es%7Cen';
    const respuesta = await fetch(url);
    if (!respuesta.ok) throw new Error('Traducción no disponible');
    const datos = await respuesta.json();
    if (datos.responseStatus !== 200 || !datos.responseData?.translatedText) throw new Error('Sin traducción');
    const resultado = datos.responseData.translatedText;
    cacheTraduccion.set(texto, resultado);
    return resultado;
}
async function cambiarIdioma() {
    idiomaActual = idiomaActual === 'es' ? 'en' : 'es';
    try { localStorage.setItem('geozoo_idioma', idiomaActual); } catch (e) {}
    const turno = ++solicitudTraduccion;
    document.documentElement.lang = idiomaActual;
    document.getElementById('aviso-accesibilidad').textContent = idiomaActual === 'es' ? 'Idioma cambiado a español' : 'Language changed to English';
    if (window.speechSynthesis) speechSynthesis.cancel();
document.getElementById('idiomaActual').textContent = idiomaActual === 'es' ? 'Inglés' : 'Español';
    document.querySelector('.boton-idioma').setAttribute('aria-label', idiomaActual === 'es' ? 'Switch to English' : 'Cambiar a español');
    document.querySelectorAll('[data-i18n]').forEach(el => {
        const clave = el.dataset.i18n;
        el.textContent = idiomaActual === 'en' ? (traducciones[clave] || originales[clave]) : originales[clave];
    });
    document.querySelector('input[name="usuario"]')?.setAttribute('placeholder', idiomaActual === 'en' ? 'Username' : 'Nombre de usuario');
    document.querySelector('input[name="password"]')?.setAttribute('placeholder', idiomaActual === 'en' ? 'Password' : 'Contraseña');
    if (idiomaActual === 'es') {
        nodosProductos.forEach(el => { el.textContent = el.dataset.original; });
        return;
    }
    // Traduce los datos de MySQL sin cambiar sus valores originales.
    await Promise.all(nodosProductos.map(async el => {
        try {
            const traduccion = await traducirProducto(el.dataset.original);
            if (turno === solicitudTraduccion && idiomaActual === 'en') el.textContent = traduccion;
        } catch (error) { /* Si falla el servicio, conserva el texto original. */ }
    }));
}

// Recuperar el idioma elegido en cualquier página de GEOZOO.
try {
    if (localStorage.getItem('geozoo_idioma') === 'en') cambiarIdioma();
} catch (e) {}

// Controles de accesibilidad: voz del navegador (sin servicios externos).
function alternarPanelAccesibilidad() {
    const panel = document.getElementById('panel-accesibilidad');
    const boton = document.getElementById('boton-accesibilidad');
    panel.hidden = !panel.hidden;
    boton.setAttribute('aria-expanded', String(!panel.hidden));
    if (!panel.hidden) panel.querySelector('h2').setAttribute('tabindex','-1');
    if (!panel.hidden) panel.querySelector('h2').focus();
    else boton.focus();
}
let mensajeVoz = null;
function leerPagina() {
    const estado = document.getElementById('estado-voz');
    if (!('speechSynthesis' in window)) {
        estado.textContent = 'Tu navegador no admite lectura por voz. Puedes utilizar NVDA, VoiceOver o TalkBack.';
        return;
    }
    speechSynthesis.cancel();
    const contenido = document.getElementById('contenido-principal');
    // Solo se leen elementos visibles, sin botones ocultos ni contenido decorativo.
    const textos = Array.from(contenido.querySelectorAll('h1,h2,h3,p,.precio'))
        .filter(el => el.getClientRects().length && !el.closest('[aria-hidden="true"]'))
        .map(el => el.innerText.trim()).filter(Boolean);
    mensajeVoz = new SpeechSynthesisUtterance(textos.join('. '));
    mensajeVoz.lang = document.documentElement.lang === 'en' ? 'en-US' : 'es-ES';
    mensajeVoz.rate = 0.95;
    mensajeVoz.onend = () => { estado.textContent = 'Lectura finalizada.'; document.getElementById('boton-pausa').textContent='Pausar lectura'; };
    mensajeVoz.onerror = () => { estado.textContent = 'No se pudo completar la lectura.'; };
    estado.textContent = 'Leyendo el contenido de la página.';
    speechSynthesis.speak(mensajeVoz);
}
function pausarLectura() {
    if (!('speechSynthesis' in window)) return;
    const boton = document.getElementById('boton-pausa');
    if (speechSynthesis.paused) { speechSynthesis.resume(); boton.textContent = 'Pausar lectura'; }
    else if (speechSynthesis.speaking) { speechSynthesis.pause(); boton.textContent = 'Continuar lectura'; }
}
function detenerLectura() {
    if ('speechSynthesis' in window) speechSynthesis.cancel();
    document.getElementById('estado-voz').textContent='Lectura detenida.';
    document.getElementById('boton-pausa').textContent='Pausar lectura';
}
function cambiarMovimiento() {
    const reducido = document.body.classList.toggle('movimiento-reducido');
    const boton = document.getElementById('boton-movimiento');
    boton.setAttribute('aria-pressed', String(reducido));
    boton.textContent = reducido ? 'Activar animaciones' : 'Reducir animaciones';
    document.getElementById('aviso-accesibilidad').textContent = reducido ? 'Animaciones reducidas' : 'Animaciones activadas';
}

// Lectura por mouse o foco del teclado, solo cuando el usuario la activa.
let lecturaMouseActiva = false;
let temporizadorMouse = null;
let ultimoElementoLeido = null;
function alternarLecturaMouse() {
    lecturaMouseActiva = !lecturaMouseActiva;
    const boton = document.getElementById('boton-hover-voz');
    boton.setAttribute('aria-pressed', String(lecturaMouseActiva));
    boton.innerHTML = lecturaMouseActiva
        ? '<i class="fas fa-volume-up" aria-hidden="true"></i> Desactivar lectura al pasar el mouse'
        : '<i class="fas fa-mouse-pointer" aria-hidden="true"></i> Activar lectura al pasar el mouse';
    document.getElementById('estado-voz').textContent = lecturaMouseActiva
        ? 'Lectura por mouse activada. Pasa el cursor sobre un texto o botón.'
        : 'Lectura por mouse desactivada.';
    clearTimeout(temporizadorMouse);
    ultimoElementoLeido = null;
    if ('speechSynthesis' in window) speechSynthesis.cancel();
}
function elementoParaLeer(origen) {
    if (!(origen instanceof Element)) return null;
    if (origen.closest('#panel-accesibilidad, #aviso-accesibilidad, script, style, [aria-hidden="true"]')) return null;
    const selector = 'button, a, input, textarea, select, h1, h2, h3, h4, p, .precio, .categoria-producto, label, li';
    const el = origen.closest(selector);
    if (!el || !el.getClientRects().length) return null;
    return el;
}
function textoParaLeer(el) {
    if (el.matches('input,textarea,select')) {
        return el.labels?.[0]?.innerText?.trim() || el.getAttribute('aria-label') || el.placeholder || '';
    }
    return (el.getAttribute('aria-label') || el.innerText || el.textContent || '').trim().replace(/\s+/g, ' ').slice(0, 450);
}
function programarLecturaMouse(origen) {
    if (!lecturaMouseActiva || !('speechSynthesis' in window)) return;
    const el = elementoParaLeer(origen);
    if (!el || el === ultimoElementoLeido) return;
    clearTimeout(temporizadorMouse);
    temporizadorMouse = setTimeout(() => {
        if (!lecturaMouseActiva || !el.isConnected) return;
        const texto = textoParaLeer(el);
        if (!texto) return;
        ultimoElementoLeido = el;
        speechSynthesis.cancel();
        const voz = new SpeechSynthesisUtterance(texto);
        voz.lang = document.documentElement.lang === 'en' ? 'en-US' : 'es-ES';
        voz.rate = 0.9;
        speechSynthesis.speak(voz);
    }, 350);
}
document.addEventListener('pointerover', evento => {
    if (evento.pointerType === 'mouse' || evento.pointerType === 'pen') programarLecturaMouse(evento.target);
});
document.addEventListener('focusin', evento => programarLecturaMouse(evento.target));
document.addEventListener('pointerout', evento => {
    if (evento.target === ultimoElementoLeido) ultimoElementoLeido = null;
    clearTimeout(temporizadorMouse);
});

</script>

<?php if ($errorLogin !== ''): ?>
<script>
    // Si la autenticación falla, mostrar el cuadro para reintentar.
    abrirLogin();
</script>
<?php endif; ?>

<!-- MASCOTA 3D: al hacer clic abre la URL amigable /game -->
<div id="geozoo-mascota">
  <a href="game.php" class="mascota-pulsar" id="mascota-pulsar" aria-label="Abrir el mundo de juegos de GEOZOO">
    <span class="mascota-alternativa" aria-hidden="true">🐶</span>
    <span class="mascota-etiqueta">¡Vamos a jugar!</span>
  </a>
</div>
<!-- Este script usa Three.js para dibujar y animar el perrito. -->
<script type="module">
// 7. MASCOTA 3D: se dibuja con figuras simples usando Three.js.
const mascota = document.getElementById('geozoo-mascota');
const botonMascota = document.getElementById('mascota-pulsar');
const reducirMovimiento = matchMedia('(prefers-reduced-motion: reduce)');

try {
    // Cargamos la biblioteca 3D.
    const THREE = await import('https://cdn.jsdelivr.net/npm/three@0.160.1/build/three.module.js');
    const escena = new THREE.Scene();
    const camara = new THREE.PerspectiveCamera(32, 1, 0.1, 100);
    camara.position.set(0, 1.35, 7.7);
    camara.lookAt(0, 0.28, 0);

    const render = new THREE.WebGLRenderer({ alpha: true, antialias: true });
    render.setPixelRatio(Math.min(devicePixelRatio, 2));
    render.setSize(145, 165, false);
    render.outputColorSpace = THREE.SRGBColorSpace;
    botonMascota.insertBefore(render.domElement, botonMascota.firstChild);

    // Iluminación.
    const luz = new THREE.HemisphereLight(0xffffff, 0xa16c3f, 2.8);
    escena.add(luz);
    const direccional = new THREE.DirectionalLight(0xffffff, 2.5);
    direccional.position.set(-3, 6, 6);
    escena.add(direccional);

    // Colores y materiales del perrito.
    const material = color => new THREE.MeshStandardMaterial({ color, roughness: 0.7 });
    const pelaje = material(0xd9944a);
    const claro = material(0xffd6a0);
    const oscuro = material(0x56321d);
    const negro = material(0x151515);
    const blanco = material(0xffffff);
    const rosa = material(0xf49b98);

    const perro = new THREE.Group();
    escena.add(perro);

    // Función que añade una esfera al perrito.
    function esfera(padre, color, x, y, z, ancho, alto, profundidad) {
        const figura = new THREE.Mesh(new THREE.SphereGeometry(1, 24, 16), color);
        figura.position.set(x, y, z);
        figura.scale.set(ancho, alto, profundidad);
        padre.add(figura);
        return figura;
    }

    // Cuerpo, pecho y cabeza.
    esfera(perro, pelaje, 0, -0.38, -0.12, 0.65, 0.7, 0.53);
    esfera(perro, claro, 0, -0.38, 0.33, 0.4, 0.51, 0.22);
    esfera(perro, pelaje, 0, 0.46, 0.17, 0.75, 0.7, 0.65);

    // Hocico, nariz y ojos.
    esfera(perro, claro, 0, 0.18, 0.71, 0.39, 0.29, 0.28);
    esfera(perro, negro, 0, 0.32, 0.97, 0.16, 0.12, 0.12);
    esfera(perro, oscuro, -0.37, 0.6, 0.67, 0.115, 0.14, 0.06);
    esfera(perro, oscuro, 0.37, 0.6, 0.67, 0.115, 0.14, 0.06);
    esfera(perro, blanco, -0.40, 0.64, 0.72, 0.035, 0.043, 0.024);
    esfera(perro, blanco, 0.34, 0.64, 0.72, 0.035, 0.043, 0.024);

    // Orejas.
    const oreja1 = esfera(perro, oscuro, -0.65, 0.87, 0.04, 0.24, 0.48, 0.24);
    oreja1.rotation.z = 0.42;
    const oreja2 = esfera(perro, oscuro, 0.65, 0.87, 0.04, 0.24, 0.48, 0.24);
    oreja2.rotation.z = -0.42;

    // Patas.
    for (const x of [-0.4, 0.4]) {
        esfera(perro, pelaje, x, -0.96, 0.32, 0.24, 0.37, 0.28);
        esfera(perro, claro, x, -1.17, 0.46, 0.24, 0.16, 0.29);
    }

    // Cola y lengua.
    const cola = esfera(perro, pelaje, 0.6, -0.52, -0.48, 0.18, 0.37, 0.19);
    cola.rotation.z = -0.85;
    esfera(perro, rosa, 0, 0.01, 0.89, 0.13, 0.09, 0.035);

    // Ajustar el dibujo cuando cambia el tamaño de pantalla.
    function actualizarTamano() {
        const ancho = botonMascota.clientWidth;
        const alto = botonMascota.clientHeight;
        render.setSize(ancho, alto, false);
        camara.aspect = ancho / alto;
        camara.updateProjectionMatrix();
    }
    actualizarTamano();
    addEventListener('resize', actualizarTamano);

    // Animación del cuerpo y de la cola.
    const tiempo = new THREE.Clock();
    function animar() {
        requestAnimationFrame(animar);
        const t = tiempo.getElapsedTime();
        const animacion = !reducirMovimiento.matches &&
            !document.body.classList.contains('movimiento-reducido');

        perro.rotation.y = animacion ? Math.sin(t * 0.85) * 0.23 : 0;
        perro.position.y = animacion ? Math.sin(t * 2.8) * 0.09 : 0;
        cola.rotation.z = animacion ? -0.85 + Math.sin(t * 9) * 0.33 : -0.85;
        mascota.style.transform = animacion ? `translateY(${Math.sin(t * 2) * 5}px)` : 'none';
        render.render(escena, camara);
    }
    animar();
} catch (error) {
    // Si no se puede mostrar 3D, enseñamos un emoji como alternativa.
    console.warn('Vista 3D no disponible; mascota en modo alternativo.', error);
    botonMascota.querySelector('.mascota-alternativa').style.display = 'block';
}
</script>

</body>

</html>

<?php

// Cerrar conexión

if ($conn) {

    $conn->close();

}

?>
