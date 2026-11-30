// Puntos de paginación para cada .fs-carousel (RECETAS 11). Se crean justo después del track y siguen el
// scroll; solo se ven en mobile (CSS). Si se filtran ítems (pestañas), disparar 'carousel:update' en el track.
document.querySelectorAll( '.fs-carousel' ).forEach( ( track ) => {
	const visible = () => [ ...track.children ].filter( ( c ) => ! c.hidden && ! c.hasAttribute( 'data-fs-clon' ) );
	const dots = document.createElement( 'div' );
	dots.className = 'fs-carousel-dots';
	dots.setAttribute( 'aria-hidden', 'true' );
	track.after( dots );

	const build = () => {
		const n = visible().length;
		dots.innerHTML = n > 1 ? Array.from( { length: n }, ( _, i ) => `<span class="fs-carousel-dots__dot${ i ? '' : ' is-active' }"></span>` ).join( '' ) : '';
	};
	const paint = () => {
		const items = visible();
		if ( items.length < 2 ) return;
		const step = items[ 1 ].offsetLeft - items[ 0 ].offsetLeft;
		const max = track.scrollWidth - track.clientWidth;
		let i = track.scrollLeft >= max - 2 ? items.length - 1 : Math.round( track.scrollLeft / step );
		// Con las copias del bucle en mobile (carousel-arrows.js): el punto de la card más cercana, sea original o copia
		if ( track.querySelector( ':scope > [data-fs-clon]' ) ) {
			const c0 = track.children[ 0 ].offsetLeft;
			let cerca = track.children[ 0 ];
			[ ...track.children ].forEach( ( c ) => { if ( Math.abs( c.offsetLeft - c0 - track.scrollLeft ) < Math.abs( cerca.offsetLeft - c0 - track.scrollLeft ) ) cerca = c; } );
			i = +cerca.dataset.fsI || 0;
		}
		[ ...dots.children ].forEach( ( d, j ) => d.classList.toggle( 'is-active', j === i ) );
	};

	let raf;
	track.addEventListener( 'scroll', () => { cancelAnimationFrame( raf ); raf = requestAnimationFrame( paint ); }, { passive: true } );
	track.addEventListener( 'carousel:update', () => { build(); paint(); } );
	build();
} );
