/* Legales (aviso legal, condiciones de descarga y de uso, cookies, privacidad) — ajustes de la capa común de animación
   (assets/js/motion.js + motion.css) para estas páginas. Son texto largo: animación sobria.
   Corre ANTES de motion.js (inc/leg.php lo encola antes que los scripts comunes): marca lo que motion.js no tiene que
   tocar y lo anima con las mismas clases de la capa común. Efectos propios (viñetas): sections/leg-documento.css.
   - Título y fecha: la página no tiene hero, pero la sección arranca debajo del header con el h1: entran como un hero
     (la cabecera es un hero marcado a mano, .fs-hero-like: lo anima motion.js).
   - Cuerpo (títulos, párrafos y listas; lo que agregue el cliente también): motion.js escalona por posición entre
     hermanos con tope 5, así que acá, donde son todos hermanos, cada bloque desde el sexto esperaría 550 ms al entrar.
     Se escalona por tanda: los bloques que entran juntos, 110 ms uno detrás de otro (tope 6); los que están a la vista
     al cargar, después del título y la fecha. En las listas, las viñetas aparecen una detrás de otra con rebote.
   Sin IntersectionObserver o con "reducir movimiento" no se marca nada: todo queda visible. */
( () => {
	const sec = document.querySelector( 'main .fs-leg' );
	const cuerpo = sec && sec.querySelector( '.fs-leg__cuerpo' );
	if ( ! cuerpo ) return;
	const root = document.documentElement;
	if ( root.classList.contains( 'fs-anim' ) ) return; // motion.js ya corrió: quedan sus valores por defecto
	if ( ! ( 'IntersectionObserver' in window ) || matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) return;

	// ---------- Título y fecha: como un hero ----------
	const cab = sec.querySelector( '.fs-leg__cabecera' );
	if ( cab ) cab.classList.add( 'fs-hero-like' );
	const h = cab ? cab.querySelectorAll( 'h1, h2, p' ).length : 0;

	// ---------- Cuerpo: cada bloque entra solo; las viñetas, en orden (--fs-li, tope 8) ----------
	cuerpo.classList.add( 'fs-no-reveal' );
	const bloques = [ ...cuerpo.children ];
	bloques.forEach( ( b ) => {
		b.classList.add( 'fs-reveal' );
		if ( /^(UL|OL)$/.test( b.tagName ) ) [ ...b.children ].forEach( ( li, i ) => li.style.setProperty( '--fs-li', Math.min( i, 8 ) ) );
	} );
	// Entran con window.fsReveal (motion.js; arranca en el mismo cuadro que la entrada del título y la fecha)
	document.addEventListener( 'DOMContentLoaded', () => window.fsReveal( bloques, { tanda: true, desde: h + 1, tope: 6 } ) );
} )();
