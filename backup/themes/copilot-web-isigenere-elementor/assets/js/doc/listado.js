// Pestañas de "Documentación técnica" (Figma 1131:30155 / mobile 1131:44621): filtran las cards por tipo de documento
// del lado del cliente. "Todas" muestra todo. La pestaña activa va en verde y negrita con la línea de 3 debajo.
document.querySelectorAll( '[data-fs-doc-lis]' ).forEach( ( root ) => {
	const tabs = [ ...root.querySelectorAll( '.fs-doc-lis__tab' ) ];
	const cards = [ ...root.querySelectorAll( '.fs-doc-lis__card' ) ];
	const empty = root.querySelector( '.fs-doc-lis__empty' );
	const grid = root.querySelector( '.fs-doc-lis__grid' );
	const html = document.documentElement;

	// ---------- Animación (motion.css / motion.js; CSS en sections/doc-listado.css) ----------
	// Zoom escalonado por fila: el retardo de cada card es su columna entre las cards visibles (--fs-col).
	const escalonar = () => {
		const cols = getComputedStyle( grid ).gridTemplateColumns.split( ' ' ).filter( Boolean ).length || 1;
		let i = 0;
		cards.forEach( ( c ) => { if ( ! c.hidden ) c.style.setProperty( '--fs-col', i++ % cols ); } );
	};
	escalonar();
	window.addEventListener( 'resize', escalonar );
	// Primera carga: las cards que ya se ven esperan a que entren las migas, el título, la bajada y las pestañas (--fs-d0)
	cards.forEach( ( c ) => { if ( c.getBoundingClientRect().top < window.innerHeight ) c.style.setProperty( '--fs-d0', '400ms' ); } );
	// Al cambiar de pestaña: las cards que quedan vuelven a entrar con zoom, escalonadas desde la primera (sin el retardo
	// de la primera carga; window.fsReveal de motion.js: se reinician sin transición, las que están en pantalla entran ya
	// y el resto, al llegar a ellas). El aviso "No hay documentos…" aparece con un fundido.
	const reanimar = () => {
		escalonar();
		cards.forEach( ( c ) => c.style.removeProperty( '--fs-d0' ) );
		if ( ! html.classList.contains( 'fs-anim' ) ) return;
		window.fsReveal( cards.filter( ( c ) => ! c.hidden ), { ahora: true } );
		if ( ! empty.hidden && empty.animate ) {
			empty.animate( [ { opacity: 0, translate: '0 12px' }, { opacity: 1, translate: '0 0' } ], { duration: 550, easing: 'cubic-bezier(.22,.8,.24,1)' } );
		}
	};

	const select = ( tab ) => {
		const v = tab.dataset.tipo;
		const antes = tabs.find( ( t ) => t.getAttribute( 'aria-pressed' ) === 'true' );
		tabs.forEach( ( t ) => t.setAttribute( 'aria-pressed', String( t === tab ) ) );
		let visible = 0;
		cards.forEach( ( c ) => {
			const ok = ! v || ( c.dataset.tipos || '' ).split( ' ' ).includes( v );
			c.hidden = ! ok;
			if ( ok ) visible++;
		} );
		empty.hidden = visible > 0;
		if ( tab !== antes ) reanimar();
		// Mobile: la fila de pestañas desliza; la elegida queda a la vista
		const bar = tab.parentElement;
		if ( bar.scrollWidth > bar.clientWidth ) {
			bar.scrollTo( { left: Math.max( 0, tab.offsetLeft - bar.offsetLeft - 20 ), behavior: 'smooth' } );
		}
	};

	tabs.forEach( ( t ) => t.addEventListener( 'click', () => select( t ) ) );
} );
