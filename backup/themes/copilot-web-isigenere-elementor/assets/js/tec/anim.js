/* Tecnología — ajustes de la capa común de animación (assets/js/motion.js + motion.css) para esta página.
   Corre ANTES de motion.js (inc/tec.php lo encola antes que los scripts comunes): marca lo que no se anima, las
   entradas por bloque y sus variantes, y prepara los contadores; motion.js hace el resto con esas clases.
   Las grillas de tarjetas cuyo contenedor se llama "__cards" (motion.js lo tomaría entero) las revela este script,
   con window.fsReveal (motion.js) y el escalonado por fila. Efectos propios: sections/tec-*.css. */
( () => {
	if ( ! document.querySelector( 'main .fs-tec-agua, main .fs-tec-hero' ) ) return;
	const root = document.documentElement;
	if ( root.classList.contains( 'fs-anim' ) ) return; // motion.js ya corrió: quedan sus valores por defecto
	const anim = 'IntersectionObserver' in window && ! matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	const $$ = ( sel, ctx = document ) => [ ...ctx.querySelectorAll( sel ) ];
	const add = ( sel, ...cls ) => $$( sel.split( ',' ).map( ( s ) => 'main ' + s.trim() ).join( ',' ) ).forEach( ( el ) => el.classList.add( ...cls ) );

	// ---------- Lo que no se anima ----------
	add( '.fs-tec-subnav', 'fs-no-reveal' ); // pestañas fijas: subnav.js

	// ---------- Bloques que entran enteros (fs-reveal: motion.js no anima lo de adentro) y variantes ----------
	// Columnas enfrentadas: lo de la izquierda entra desde la izquierda y lo de la derecha desde la derecha
	add( '.fs-tec-intro__head', 'fs-reveal', 'fs-reveal--izq' );
	add( '.fs-tec-intro__text', 'fs-reveal--der' );
	add( '.fs-tec-rendimiento__foto, .fs-tec-expertos__foto', 'fs-reveal--izq' );
	add( '.fs-tec-rendimiento__title, .fs-tec-rendimiento__text, .fs-tec-rendimiento__lead', 'fs-reveal--der' );
	add( '.fs-tec-rendimiento__stats', 'fs-reveal', 'fs-reveal--der' );
	add( '.fs-tec-anclaje__copy, .fs-tec-integrado__copy', 'fs-reveal', 'fs-reveal--izq' );
	add( '.fs-tec-anclaje__box, .fs-tec-integrado__docs', 'fs-reveal', 'fs-reveal--der' );
	// Tarjetas, paneles y fotos grandes: zoom
	add( '.fs-tec-rendimiento__chips .fs-tec-chip', 'fs-reveal--zoom' );
	add( '.fs-tec-reto, .fs-tec-romp, .fs-tec-decision, .fs-tec-kpis, .fs-tec-elem, .fs-tec-col', 'fs-reveal', 'fs-reveal--zoom' );
	add( '.fs-tec-integra__card, .fs-tec-amarre__card', 'fs-reveal--zoom' );

	// ---------- Grillas "__cards": cada tarjeta entra con zoom, escalonadas dentro de su fila ----------
	const grupos = [];
	[ [ '.fs-tec-sistemas__cards', true ], [ '.fs-tec-expertos__cards', false ], [ '.fs-tec-comp__cards', false ] ].forEach( ( [ sel, carrusel ] ) => {
		$$( 'main ' + sel ).forEach( ( box ) => {
			const cards = [ ...box.children ];
			box.classList.add( 'fs-no-reveal' );
			cards.forEach( ( c ) => c.classList.add( 'fs-reveal', 'fs-reveal--zoom' ) );
			grupos.push( { box, cards, carrusel } );
		} );
	} );
	const escalonar = () => grupos.forEach( ( { cards } ) => {
		let fila = null;
		let i = 0;
		cards.forEach( ( c ) => {
			const t = c.offsetTop;
			if ( t !== fila ) { fila = t; i = 0; }
			c.style.setProperty( '--fs-i', Math.min( i++, 5 ) );
		} );
	} );
	escalonar();

	// ---------- Contadores: la cifra va en su propio span (la unidad en <em> no se toca) ----------
	const contadores = [];
	$$( 'main .fs-tec-kpi__num, main .fs-tec-rendimiento__num' ).forEach( ( el ) => {
		// Página nativa (.fs-nat): la clase va en el widget Título y la cifra en su <p class="elementor-heading-title">
		const p = el.querySelector( ':scope > .elementor-heading-title' ) || el;
		const t = p.firstChild;
		if ( ! t || t.nodeType !== 3 ) return;
		const m = t.nodeValue.match( /^(\s*[^\d\s]*[\d.,]+)/ );
		if ( ! m || /^\s*20\d\d\s*$/.test( t.nodeValue ) ) return; // "2008" es un año: no se cuenta
		const span = document.createElement( 'span' );
		span.className = 'fs-count';
		t.splitText( m[ 1 ].length );
		p.replaceChild( span, t );
		span.appendChild( t );
		contadores.push( span );
	} );
	// Mientras cuenta, la cifra reserva su ancho final (alineada a la derecha) para que la unidad y lo centrado no bailen
	if ( anim && contadores.length ) {
		const fijar = () => contadores.forEach( ( span ) => {
			const fin = span.textContent;
			if ( span.dataset.fsContado ) return; // ya empezó a contar
			span.style.cssText = 'display:inline-block;min-width:' + span.getBoundingClientRect().width + 'px;text-align:right';
			const mo = new MutationObserver( () => {
				if ( span.textContent !== fin ) return;
				span.removeAttribute( 'style' );
				mo.disconnect();
			} );
			mo.observe( span, { childList: true, characterData: true, subtree: true } );
		} );
		( document.fonts ? document.fonts.ready : Promise.resolve() ).then( fijar );
	}

	// ---------- Revelado de las grillas "__cards": window.fsReveal (motion.js) ----------
	// Carrusel (mobile): las tarjetas fuera de la fila visible no se cruzan nunca con la pantalla; se observa el contenedor
	// (.fs-no-reveal: entra con él lo de adentro) y entran todas juntas.
	if ( ! anim ) return;
	document.addEventListener( 'DOMContentLoaded', () => window.fsReveal( grupos.flatMap( ( { box, cards, carrusel } ) =>
		( carrusel && box.scrollWidth > box.clientWidth + 1 ? [ box ] : cards ) ) ) );
	window.addEventListener( 'load', escalonar );
} )();
