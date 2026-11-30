/* Compañía — ajustes de la capa común de animación (assets/js/motion.js + motion.css) para esta página.
   Corre ANTES de motion.js (inc/emp.php lo encola antes que los scripts comunes): marca lo que no se anima, los bloques
   que entran enteros y sus variantes, y las cifras que cuentan; motion.js hace el resto con esas clases.
   Las grillas cuyo contenedor se llama "__cards" (motion.js lo tomaría entero) las revela este script con
   window.fsReveal (motion.js). Al terminar motion.js (DOMContentLoaded) se rehace el escalonado por fila en las grillas que
   en mobile pasan a 2 columnas o a una. Efectos propios (líneas, íconos con rebote, fotos con zoom): sections/emp-*.css. */
( () => {
	if ( ! document.querySelector( 'main .fs-emp-hero, main .fs-emp-decisiones' ) ) return;
	const root = document.documentElement;
	if ( root.classList.contains( 'fs-anim' ) ) return; // motion.js ya corrió: quedan sus valores por defecto
	const anim = 'IntersectionObserver' in window && ! matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	const $$ = ( sel, ctx = document ) => [ ...ctx.querySelectorAll( sel ) ];
	const add = ( sel, ...cls ) => $$( sel.split( ',' ).map( ( s ) => 'main ' + s.trim() ).join( ',' ) ).forEach( ( el ) => el.classList.add( ...cls ) );

	// ---------- Lo que no se anima ----------
	add( '.fs-emp-marquee', 'fs-no-reveal' ); // los logos ya se mueven solos
	add( '.fs-emp-tabs__list', 'fs-no-reveal' ); // pestañas

	// ---------- Bloques que entran enteros (fs-reveal: motion.js no anima lo de adentro) y variantes ----------
	// Columnas enfrentadas: texto desde la izquierda, cifras / cita desde la derecha
	add( '.fs-emp-decisiones__title, .fs-emp-decisiones__list', 'fs-reveal--izq' );
	add( '.fs-emp-modelo__col', 'fs-reveal', 'fs-reveal--izq' );
	add( '.fs-emp-modelo__cita', 'fs-reveal', 'fs-reveal--der' );
	// Tarjetas, paneles y diagramas: zoom (el triángulo entra entero y sus etiquetas rebotan: emp-ecosistema.css)
	add( '.fs-emp-decisiones__kpi', 'fs-reveal', 'fs-reveal--zoom' );
	add( '.fs-emp-ecosistema__tri', 'fs-reveal', 'fs-reveal--zoom' );
	add( '.fs-emp-ecosistema__rol', 'fs-reveal', 'fs-reveal--zoom' );
	// Línea de tiempo: el carrusel aparece con un fundido y los hitos se encadenan (círculo con rebote + línea que se
	// dibuja: emp-historia.css). Sin desplazamientos: el track desliza y un translate le agrandaría el scroll.
	add( '.fs-emp-hcar', 'fs-reveal', 'fs-reveal--fade' );
	// Equipo: la tarjeta aparece y la foto hace zoom (emp-equipo.css)
	add( '.fs-emp-personas__card', 'fs-reveal--fade' );

	// ---------- Cifras que cuentan (+100, +18, 5, 16) ----------
	add( '.fs-emp-decisiones__num', 'fs-count' );

	// ---------- Grillas "__cards": cada tarjeta entra con zoom, escalonadas dentro de su fila ----------
	// Misión / Visión / Valores: solo el panel visible; al cambiar de pestaña anima blocks/emp-mvv/view.js.
	const grupos = [];
	$$( 'main .fs-emp-socio__cards, main .fs-emp-tabs__cards' ).forEach( ( box ) => {
		box.classList.add( 'fs-no-reveal' );
		if ( box.closest( '[hidden]' ) ) return;
		const cards = [ ...box.children ];
		cards.forEach( ( c ) => c.classList.add( 'fs-reveal', 'fs-reveal--zoom' ) );
		grupos.push( cards );
	} );

	// Escalonado por fila (el de motion.js es por hermanos: en mobile la 3.ª tarjeta, sola en su fila, esperaría 220 ms)
	const porFila = ( cards ) => {
		let fila = null;
		let i = 0;
		cards.forEach( ( c ) => {
			const t = c.offsetTop; // sin los translate/scale de la entrada
			if ( t !== fila ) { fila = t; i = 0; }
			c.style.setProperty( '--fs-i', Math.min( i++, 5 ) );
		} );
	};
	const filas = () => {
		grupos.forEach( porFila );
		$$( 'main .fs-emp-personas' ).forEach( ( p ) => porFila( [ ...p.children ] ) );
		$$( 'main .fs-emp-decisiones__kpis, main .fs-emp-ecosistema__roles' ).forEach( ( p ) => porFila( [ ...p.children ] ) );
	};
	grupos.forEach( porFila );
	document.addEventListener( 'DOMContentLoaded', filas ); // después de motion.js (pone --fs-i por hermanos)

	// ---------- Revelado de las grillas "__cards": window.fsReveal (motion.js) ----------
	if ( anim ) document.addEventListener( 'DOMContentLoaded', () => window.fsReveal( grupos.flat() ) );
} )();
