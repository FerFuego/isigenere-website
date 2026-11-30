// Noticias (Figma 1131:30764 / mobile 1131:44761): abre y cierra los desplegables de los filtros y "Cargar más" trae la
// siguiente tanda sin recargar la página. Los filtros se aplican en el servidor (las opciones son links); desde ISE-047
// (pedido de la clienta) admiten varias opciones como en Proyectos: al tocar una opción o un chip se trae el listado
// nuevo sin recargar y el desplegable queda abierto para elegir otra. Sin JS, los links funcionan igual (recargando).
( () => {
	const ROOT = '[data-fs-not-lis]';
	let busqueda = window.location.search; // la de la página que se ve (al filtrar cambia sin recargar)
	const dds = ( root ) => [ ...root.querySelectorAll( '.fs-not-lis__dd' ) ];

	// ---------- Animación (motion.css / motion.js; CSS en sections/not-listado.css y not-card.css) ----------
	// Zoom escalonado por fila: el retardo de cada card es su columna (--fs-col).
	const escalonar = ( root ) => {
		const grid = root.querySelector( '.fs-not-lis__grid' );
		if ( ! grid ) return;
		const cols = getComputedStyle( grid ).gridTemplateColumns.split( ' ' ).filter( Boolean ).length || 1;
		[ ...grid.children ].forEach( ( c, i ) => c.style.setProperty( '--fs-col', i % cols ) );
	};
	// Las cards que trae "Cargar más" (o un filtro) llegan con .fs-reveal (fs_not_card_html) pero motion.js ya no las mira:
	// entran con zoom con window.fsReveal (motion.js), que también le da a su "Leer artículo →" la flecha animada.
	const revelar = ( nodos, ahora ) => {
		if ( ! window.fsReveal ) return;
		window.fsReveal( nodos, ahora ? { ahora: true } : undefined );
	};

	const close = ( dd ) => {
		dd.classList.remove( 'is-open' );
		dd.querySelector( '.fs-not-lis__pill' ).setAttribute( 'aria-expanded', 'false' );
		dd.querySelector( '.fs-not-lis__panel' ).hidden = true;
	};
	const open = ( dd ) => {
		dds( dd.closest( ROOT ) ).forEach( ( o ) => o !== dd && close( o ) );
		dd.classList.add( 'is-open' );
		dd.querySelector( '.fs-not-lis__pill' ).setAttribute( 'aria-expanded', 'true' );
		dd.querySelector( '.fs-not-lis__panel' ).hidden = false;
	};

	const traer = async ( url ) => {
		const html = await ( await fetch( url, { credentials: 'same-origin' } ) ).text();
		return new DOMParser().parseFromString( html, 'text/html' ).querySelector( ROOT );
	};

	// Filtro u opción quitada: reemplaza el listado entero por el de la URL nueva (mismo markup del servidor)
	const filtrar = async ( root, link ) => {
		const opt = link.classList.contains( 'fs-not-lis__opt' ) ? link : null;
		const dd = opt && opt.closest( '.fs-not-lis__dd' );
		const key = dd && [ ...dd.classList ].find( ( c ) => c.startsWith( 'fs-not-lis__dd--' ) );
		root.setAttribute( 'aria-busy', 'true' );
		try {
			const next = await traer( link.href );
			if ( ! next ) throw new Error( 'sin listado' );
			const nuevo = document.importNode( next, true );
			root.replaceWith( nuevo );
			history.pushState( null, '', link.href );
			busqueda = window.location.search;
			escalonar( nuevo );
			// Lo de arriba (filtros) visible ya; las cards entran con zoom
			nuevo.querySelectorAll( '.fs-not-lis__tools.fs-reveal' ).forEach( ( t ) => t.classList.add( 'in' ) );
			revelar( [ ...nuevo.querySelectorAll( '.fs-not-lis__destacada .fs-reveal, .fs-not-lis__grid > .fs-reveal' ) ], true );
			if ( key ) {
				const ddNuevo = nuevo.querySelector( '.' + key );
				open( ddNuevo );
				const mismo = ddNuevo.querySelector( `.fs-not-lis__opt[data-value="${ CSS.escape( opt.dataset.value ) }"]` );
				if ( mismo ) mismo.focus( { preventScroll: true } );
			}
		} catch ( err ) {
			window.location.href = link.href;
		}
	};

	// Cargar más: la URL de la siguiente tanda trae todas las cards hasta ahí; se agregan las que faltan.
	const cargarMas = async ( root, link ) => {
		link.setAttribute( 'aria-busy', 'true' );
		try {
			const next = await traer( link.href );
			const grid = root.querySelector( '.fs-not-lis__grid' );
			const cards = next ? [ ...next.querySelectorAll( '.fs-not-lis__grid > .fs-not-card' ) ] : [];
			const first = cards[ grid.children.length ];
			const nuevas = cards.slice( grid.children.length ).map( ( c ) => grid.appendChild( document.importNode( c, true ) ) );
			escalonar( root );
			revelar( nuevas );
			const more = next && next.querySelector( '.fs-not-lis__more' );
			const mine = root.querySelector( '.fs-not-lis__more' );
			if ( more ) mine.replaceWith( document.importNode( more, true ) );
			else mine.remove();
			history.replaceState( null, '', link.href );
			busqueda = window.location.search;
			if ( first ) {
				const added = grid.querySelectorAll( '.fs-not-card' )[ cards.indexOf( first ) ];
				const a = added && added.querySelector( '.fs-not-card__title a' );
				if ( a ) a.focus( { preventScroll: true } );
			}
		} catch ( err ) {
			window.location.href = link.href;
		}
	};

	document.querySelectorAll( ROOT ).forEach( escalonar );
	window.addEventListener( 'resize', () => document.querySelectorAll( ROOT ).forEach( escalonar ) );

	// Todo por delegación: el listado se reemplaza entero al filtrar
	document.addEventListener( 'click', ( e ) => {
		const root = e.target.closest( ROOT );
		document.querySelectorAll( ROOT + ' .fs-not-lis__dd.is-open' ).forEach( ( dd ) => ! dd.contains( e.target ) && close( dd ) );
		if ( ! root ) return;
		const pill = e.target.closest( '.fs-not-lis__pill' );
		if ( pill ) {
			const dd = pill.closest( '.fs-not-lis__dd' );
			dd.classList.contains( 'is-open' ) ? close( dd ) : open( dd );
			return;
		}
		const cerrar = e.target.closest( '[data-close]' );
		if ( cerrar ) {
			const dd = cerrar.closest( '.fs-not-lis__dd' );
			close( dd );
			dd.querySelector( '.fs-not-lis__pill' ).focus();
			return;
		}
		const more = e.target.closest( '[data-more]' );
		if ( more ) {
			e.preventDefault();
			cargarMas( root, more );
			return;
		}
		const link = e.target.closest( '.fs-not-lis__opt, .fs-not-lis__chip, .fs-not-lis__clear' );
		if ( link && ! e.metaKey && ! e.ctrlKey && ! e.shiftKey ) {
			e.preventDefault();
			filtrar( root, link );
		}
	} );
	document.addEventListener( 'keydown', ( e ) => {
		if ( 'Escape' !== e.key ) return;
		document.querySelectorAll( ROOT + ' .fs-not-lis__dd.is-open' ).forEach( ( dd ) => { close( dd ); dd.querySelector( '.fs-not-lis__pill' ).focus(); } );
	} );
	// Atrás / adelante después de filtrar: la URL cambió sin recargar
	window.addEventListener( 'popstate', () => {
		if ( window.location.search !== busqueda ) window.location.reload();
	} );
} )();
