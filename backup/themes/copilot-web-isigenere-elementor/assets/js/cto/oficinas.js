// Contacto · Nuestras oficinas (Figma 1131:35541 / estado Madrid 1131:35844).
// Cada oficina es un grupo del pattern; su primer párrafo (el nombre) hace de pestaña: el CSS los pone en fila
// y muestra solo el mapa y la dirección de la oficina activa (sin JS queda activa la primera).
( function () {
	document.querySelectorAll( '.fs-cto-oficinas__caja' ).forEach( ( caja ) => {
		const oficinas = Array.from( caja.querySelectorAll( ':scope > .fs-cto-oficinas__oficina' ) );
		const nombres = oficinas.map( ( o ) => o.querySelector( '.fs-cto-oficinas__nombre' ) );

		let actual = -1;
		// cambio = lo pidió el usuario: el mapa y la dirección nuevos entran con un fundido (sections/cto-oficinas.css)
		const activar = ( i, foco, cambio ) => {
			if ( i === actual ) { if ( foco && nombres[ i ] ) nombres[ i ].focus(); return; }
			actual = i;
			if ( cambio ) caja.classList.add( 'fs-cto-cambio' );
			oficinas.forEach( ( o, j ) => {
				o.classList.toggle( 'is-activa', i === j );
				if ( nombres[ j ] ) nombres[ j ].setAttribute( 'aria-pressed', i === j ? 'true' : 'false' );
			} );
			if ( foco && nombres[ i ] ) nombres[ i ].focus();
		};

		nombres.forEach( ( n, i ) => {
			if ( ! n ) return;
			n.setAttribute( 'role', 'button' );
			n.tabIndex = 0;
			n.addEventListener( 'click', () => activar( i, false, true ) );
			n.addEventListener( 'keydown', ( e ) => {
				if ( e.key === 'Enter' || e.key === ' ' ) { e.preventDefault(); activar( i, false, true ); }
				const d = { ArrowRight: 1, ArrowLeft: -1 }[ e.key ];
				if ( d ) { e.preventDefault(); activar( ( i + d + nombres.length ) % nombres.length, true, true ); }
			} );
		} );

		caja.classList.add( 'is-js' );
		activar( 0 );
	} );
} )();
