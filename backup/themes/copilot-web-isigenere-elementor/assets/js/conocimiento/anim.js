/* Conocimiento (accesos) — ajustes de la capa común de animación (assets/js/motion.js + motion.css) para esta página.
   Corre ANTES de motion.js (functions.php lo encola con prioridad 9, antes que los scripts comunes; los dos son defer y se
   ejecutan en orden). Migas, título y bajada entran con la capa común (suben escalonados 110 ms). El contenedor de las
   tarjetas se llama "__cards" (motion.js lo tomaría entero): queda quieto (.fs-no-reveal) y cada tarjeta entra sola con
   zoom (.94 → 1), con las mismas clases (.fs-reveal / .in). Las que asoman al cargar entran enseguida, después de la
   bajada (--fs-i desde 3); las de más abajo, al llegar a ellas. El ícono con rebote: sections/con-hub.css. */
( () => {
	const box = document.querySelector( 'main .fs-con-hub__cards' );
	if ( ! box ) return;
	const root = document.documentElement;
	if ( root.classList.contains( 'fs-anim' ) ) return; // motion.js ya corrió: quedan sus valores por defecto
	if ( ! ( 'IntersectionObserver' in window ) || matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) return;

	// Acá solo clases: leer medidas antes de motion.js calcularía los estilos sin html.fs-anim y lo que se ve al cargar
	// (migas, título, bajada y estas tarjetas) arrancaría visible, sin animar.
	box.classList.add( 'fs-no-reveal' );
	const cards = [ ...box.children ];
	cards.forEach( ( c ) => c.classList.add( 'fs-reveal', 'fs-reveal--zoom' ) );

	// Después de motion.js (html.fs-anim puesto: las tarjetas ya se calculan ocultas)
	document.addEventListener( 'DOMContentLoaded', () => {
		// Escalonado por fila (desktop: las dos juntas, 110 ms entre una y otra; mobile: una por fila). Las que asoman al
		// cargar siguen a migas · título · bajada (0 · 110 · 220 ms de motion.js) y entran aunque se vea solo el borde de
		// arriba (en mobile, la 2.ª; fsReveal con "ahora"): si esperaran al observer, ese borde desaparecería hasta bajar.
		let fila = null;
		let i = 0;
		cards.forEach( ( c ) => {
			const t = c.offsetTop; // sin los translate/scale de la entrada
			if ( t !== fila ) { fila = t; i = 0; }
			const arriba = c.getBoundingClientRect().top < innerHeight;
			c.style.setProperty( '--fs-i', Math.min( ( arriba ? 3 : 0 ) + i++, 5 ) );
		} );
		window.fsReveal( cards, { ahora: true } );
	} );
} )();
