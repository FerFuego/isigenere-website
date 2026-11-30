// Desplegable de Conocimiento (header): la flecha es un botón aparte del link. Tocarla abre o cierra las opciones sin ir
// a la página de Conocimiento (el link sigue llevando ahí). Con el mouse también abre al pasar por encima (CSS :hover).
// Se cierra al tocar afuera o con Escape.
( () => {
	document.querySelectorAll( '.fs-nav__has-sub' ).forEach( ( li ) => {
		const btn = li.querySelector( '.fs-nav__sub-toggle' );
		if ( ! btn ) return;
		const set = ( open ) => {
			li.classList.toggle( 'is-open', open );
			btn.setAttribute( 'aria-expanded', String( open ) );
			if ( ! open ) btn.blur();
		};
		btn.addEventListener( 'click', () => set( ! li.classList.contains( 'is-open' ) ) );
		document.addEventListener( 'click', ( e ) => { if ( ! li.contains( e.target ) ) set( false ); } );
		document.addEventListener( 'keydown', ( e ) => { if ( e.key === 'Escape' && li.classList.contains( 'is-open' ) ) set( false ); } );
	} );
} )();
