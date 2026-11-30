/* Apoyo Institucional — ajustes de la capa común de animación (assets/js/motion.js + motion.css) para esta página.
   Corre ANTES de motion.js (inc/apo.php lo encola antes que los scripts comunes): marca lo que motion.js no tiene que
   tocar y lo anima con las mismas clases de la capa común. Efectos propios (retardo del texto, filete mobile):
   sections/apo-proyectos.css.
   - Título y bajada: la página no tiene hero, pero la sección arranca debajo del header con el h1: entran como un hero
     (la sección es un hero marcado a mano, .fs-hero-like, y ellos sus .fs-hero-item: lo anima motion.js).
   - Proyectos (bloque "Proyectos financiados"): motion.js tomaría cada fila entera (__item); acá el logo y el texto
     entran por separado. Desktop: columnas enfrentadas (logo desde la izquierda, texto desde la derecha); mobile: hacia
     arriba y el filete superior aparece con su proyecto. Los proyectos que entran juntos, escalonados (110 ms); los que
     están a la vista al cargar, después del título y la bajada.
   Sin IntersectionObserver o con "reducir movimiento" no se marca nada: todo queda visible. */
( () => {
	const sec = document.querySelector( 'main .fs-apo-proyectos' );
	if ( ! sec ) return;
	const root = document.documentElement;
	if ( root.classList.contains( 'fs-anim' ) ) return; // motion.js ya corrió: quedan sus valores por defecto
	if ( ! ( 'IntersectionObserver' in window ) || matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) return;
	const mobile = matchMedia( '(max-width: 749px)' ).matches;

	// ---------- Título y bajada: como un hero ----------
	sec.classList.add( 'fs-hero-like' );
	const cab = sec.querySelectorAll( '.fs-apo-proyectos__title, .fs-apo-proyectos__text' );
	cab.forEach( ( el ) => el.classList.add( 'fs-hero-item' ) );
	const h = cab.length;

	// ---------- Proyectos: logo y texto por separado ----------
	const filas = [ ...sec.querySelectorAll( '.fs-apo-proy__item' ) ];
	filas.forEach( ( f ) => {
		f.classList.add( 'fs-no-reveal', 'fs-apo-proy__item--fx' );
		[ ...f.children ].forEach( ( c ) => {
			c.classList.add( 'fs-reveal' );
			if ( ! mobile ) c.classList.add( c.classList.contains( 'fs-apo-proy__text' ) ? 'fs-reveal--der' : 'fs-reveal--izq' );
		} );
	} );
	// Entran con window.fsReveal (motion.js): la fila es .fs-no-reveal, así que entran ella y sus hijos. --fs-i va en la
	// fila y lo heredan el logo y el texto (el texto suma uno más: apo-proyectos.css). En la primera tanda (lo que está a
	// la vista al cargar) se arranca después del título y la bajada.
	document.addEventListener( 'DOMContentLoaded', () => window.fsReveal( filas, { tanda: true, desde: h + 1, tope: 6 } ) );
} )();
