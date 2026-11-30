// Selector de idioma del header: al elegir un idioma el desplegable se cierra (lo abre el foco: :focus-within).
// "EN" todavía no tiene destino (href="#"): no salta al principio de la página.
( () => {
	document.querySelectorAll( '.fs-nav__lang-sub a' ).forEach( ( a ) => {
		a.addEventListener( 'click', ( e ) => {
			if ( a.getAttribute( 'href' ) === '#' ) e.preventDefault();
			a.blur();
		} );
	} );
} )();
