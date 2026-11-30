// Filtros de "Todos los proyectos" (Figma 1131:33852 / mobile 1131:46332). Del lado del cliente. Varias opciones por
// filtro (ISE-045, pedido de la clienta): dentro de un filtro se suman (O: 2024 o 2025) y los filtros se combinan entre sí
// (Y: año y país). Tocar una opción elegida la quita; el desplegable queda abierto para elegir varias. Un chip con × por
// opción (en el orden en que se eligieron) y "Limpiar filtros".
document.querySelectorAll( '[data-fs-proy-lis]' ).forEach( ( root ) => {
	const dds = [ ...root.querySelectorAll( '.fs-proy-lis__dd' ) ];
	const cards = [ ...root.querySelectorAll( '.fs-proy-lis__card' ) ];
	const applied = root.querySelector( '.fs-proy-lis__applied' );
	const chips = root.querySelector( '[data-chips]' );
	const clearBar = root.querySelector( '.fs-proy-lis__clear--bar' );
	const empty = root.querySelector( '.fs-proy-lis__empty' );
	const state = {}; // clave del filtro → Set de valores elegidos
	const order = []; // [clave, valor]: los chips van en el orden en que se eligieron (Figma 1131:33939)
	const sel = ( k ) => state[ k ] || ( state[ k ] = new Set() );
	const grid = root.querySelector( '.fs-proy-lis__grid' );
	const html = document.documentElement;

	// ---------- Animación (motion.css / motion.js; CSS en sections/proy-listado.css) ----------
	// Zoom escalonado por fila: el retardo de cada card es su columna entre las cards visibles (--fs-col).
	const escalonar = () => {
		const cols = getComputedStyle( grid ).gridTemplateColumns.split( ' ' ).filter( Boolean ).length || 1;
		let i = 0;
		cards.forEach( ( c ) => { if ( ! c.hidden ) c.style.setProperty( '--fs-col', i++ % cols ); } );
	};
	escalonar();
	window.addEventListener( 'resize', escalonar );
	// Al filtrar: las cards que quedan visibles vuelven a entrar con zoom (window.fsReveal de motion.js: se reinician sin
	// transición; las que están en pantalla entran ya y el resto, al llegar a ellas).
	const reanimar = () => {
		escalonar();
		if ( html.classList.contains( 'fs-anim' ) ) window.fsReveal( cards.filter( ( c ) => ! c.hidden ), { ahora: true } );
	};

	const close = ( dd ) => {
		dd.classList.remove( 'is-open' );
		dd.querySelector( '.fs-proy-lis__pill' ).setAttribute( 'aria-expanded', 'false' );
		dd.querySelector( '.fs-proy-lis__panel' ).hidden = true;
	};
	const open = ( dd ) => {
		dds.forEach( ( o ) => o !== dd && close( o ) );
		dd.classList.add( 'is-open' );
		dd.querySelector( '.fs-proy-lis__pill' ).setAttribute( 'aria-expanded', 'true' );
		dd.querySelector( '.fs-proy-lis__panel' ).hidden = false;
	};

	const update = () => {
		const keys = Object.keys( state ).filter( ( k ) => state[ k ].size );
		let visible = 0;
		cards.forEach( ( c ) => {
			const ok = keys.every( ( k ) => state[ k ].has( c.dataset[ k ] ) );
			c.hidden = ! ok;
			if ( ok ) visible++;
		} );
		dds.forEach( ( dd ) => {
			dd.querySelectorAll( '.fs-proy-lis__opt' ).forEach( ( o ) => o.setAttribute( 'aria-pressed', String( sel( dd.dataset.key ).has( o.dataset.value ) ) ) );
			dd.classList.toggle( 'is-active', sel( dd.dataset.key ).size > 0 );
		} );
		chips.innerHTML = '';
		order.splice( 0, order.length, ...order.filter( ( [ k, v ] ) => sel( k ).has( v ) ) );
		order.forEach( ( [ key, v ] ) => {
			const dd = dds.find( ( d ) => d.dataset.key === key );
			const opt = dd.querySelector( `.fs-proy-lis__opt[data-value="${ CSS.escape( v ) }"]` );
			const b = document.createElement( 'button' );
			b.type = 'button';
			b.className = 'fs-proy-lis__chip';
			b.innerHTML = '<span></span> <span aria-hidden="true">×</span>';
			b.firstChild.textContent = opt ? opt.textContent : v;
			b.setAttribute( 'aria-label', `Quitar filtro: ${ b.firstChild.textContent }` );
			b.addEventListener( 'click', () => { sel( key ).delete( v ); update(); } );
			chips.append( b );
		} );
		applied.hidden = ! keys.length;
		clearBar.hidden = ! keys.length;
		empty.hidden = visible > 0;
		reanimar();
	};

	dds.forEach( ( dd ) => {
		dd.querySelector( '.fs-proy-lis__pill' ).addEventListener( 'click', () => ( dd.classList.contains( 'is-open' ) ? close( dd ) : open( dd ) ) );
		dd.querySelector( '[data-close]' ).addEventListener( 'click', () => { close( dd ); dd.querySelector( '.fs-proy-lis__pill' ).focus(); } );
		dd.querySelectorAll( '.fs-proy-lis__opt' ).forEach( ( o ) => o.addEventListener( 'click', () => {
			const k = dd.dataset.key;
			const v = o.dataset.value;
			if ( sel( k ).has( v ) ) {
				sel( k ).delete( v );
			} else {
				sel( k ).add( v );
				order.push( [ k, v ] );
			}
			update(); // el desplegable queda abierto: se pueden elegir varias opciones seguidas
		} ) );
	} );
	root.querySelectorAll( '[data-clear]' ).forEach( ( b ) => b.addEventListener( 'click', () => {
		Object.keys( state ).forEach( ( k ) => delete state[ k ] );
		update();
	} ) );
	document.addEventListener( 'click', ( e ) => dds.forEach( ( dd ) => ! dd.contains( e.target ) && close( dd ) ) );
	document.addEventListener( 'keydown', ( e ) => {
		if ( 'Escape' !== e.key ) return;
		dds.filter( ( dd ) => dd.classList.contains( 'is-open' ) ).forEach( ( dd ) => { close( dd ); dd.querySelector( '.fs-proy-lis__pill' ).focus(); } );
	} );
} );
