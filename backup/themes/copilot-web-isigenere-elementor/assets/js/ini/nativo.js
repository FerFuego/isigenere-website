// Inicio (Home) con widgets NATIVOS de Elementor (opción B). Solo actúa dentro de .fs-nat; la Home con widgets propios no
// cambia. inc/ini.php lo encola ANTES de carousel-arrows.js (functions.php, prioridad 20; mismo defer, en orden).
//
// Testimonios: el carrusel nativo es contenedor .fs-tcar > .fs-tcar__track > .fs-tcar__card. Esto le pone los atributos
// que busca carousel-arrows.js (data-fs-carousel, data-track) y crea las flechas anterior / siguiente con el mismo markup
// que el widget propio (no son contenido). La tira de certificaciones la duplica emp/nativo.js (.fs-emp-marquee__track).
( () => {
	const en = document.documentElement.lang.startsWith( 'en' );
	const src = document.currentScript && document.currentScript.src;
	const iconos = src ? src.replace( /assets\/js\/ini\/nativo\.js.*$/, 'assets/icons/' ) : '';
	const flecha = ( clase, dato, label, icono ) =>
		'<button type="button" class="' + clase + '" ' + dato + ' aria-label="' + label + '"><img decoding="async" src="' +
		iconos + icono + '" width="40" height="38" alt=""></button>';

	document.querySelectorAll( ':is( .fs-nat, .fs-ctl ) .fs-tcar' ).forEach( ( root ) => {
		const track = root.querySelector( ':scope > .fs-tcar__track' );
		if ( ! track || root.hasAttribute( 'data-fs-carousel' ) ) {
			return;
		}
		root.setAttribute( 'data-fs-carousel', '' );
		track.setAttribute( 'data-track', '' );
		track.insertAdjacentHTML( 'beforebegin', flecha( 'fs-tcar__prev', 'data-prev', en ? 'Previous testimonials' : 'Testimonios anteriores', 'flecha-izq.svg' ) );
		track.insertAdjacentHTML( 'afterend', flecha( 'fs-tcar__next', 'data-next', en ? 'More testimonials' : 'Más testimonios', 'flecha-der.svg' ) );
	} );
} )();
