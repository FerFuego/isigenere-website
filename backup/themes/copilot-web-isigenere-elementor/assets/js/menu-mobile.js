// Menú mobile (Figma 1131:29959): panel a pantalla completa que replica barra + header con la X.
( () => {
	const panel = document.getElementById( 'fs-mnav' );
	const opener = document.querySelector( '[data-mnav-open]' );
	if ( ! panel || ! opener ) return;
	const set = ( open ) => {
		panel.hidden = ! open;
		opener.setAttribute( 'aria-expanded', String( open ) );
		document.documentElement.classList.toggle( 'fs-mnav-open', open );
		( open ? panel.querySelector( '[data-mnav-close]' ) : opener ).focus();
	};
	opener.addEventListener( 'click', () => set( true ) );
	panel.querySelectorAll( '[data-mnav-close]' ).forEach( ( el ) => el.addEventListener( 'click', () => set( false ) ) );
	document.addEventListener( 'keydown', ( e ) => { if ( e.key === 'Escape' && ! panel.hidden ) set( false ); } );
	matchMedia( '(min-width: 1200px)' ).addEventListener( 'change', ( m ) => { if ( m.matches && ! panel.hidden ) set( false ); } );
} )();

// Conocimiento en el menú mobile (ISE-043): la flecha abre y cierra Documentos y Noticias (el texto lleva a la página)
document.querySelectorAll( '.fs-mnav__has-sub' ).forEach( ( li ) => {
	const btn = li.querySelector( '.fs-mnav__toggle' );
	const sub = li.querySelector( '.fs-mnav__sub' );
	if ( ! btn || ! sub ) return;
	btn.addEventListener( 'click', () => {
		const open = ! li.classList.contains( 'is-open' );
		li.classList.toggle( 'is-open', open );
		btn.setAttribute( 'aria-expanded', String( open ) );
		sub.hidden = ! open;
	} );
} );

// Idioma en el menú mobile (ISE-044): ES abre y cierra el desplegable con "EN" (todavía sin destino: no salta)
document.querySelectorAll( '.fs-mnav__idioma' ).forEach( ( box ) => {
	const btn = box.querySelector( '.fs-mnav__lang' );
	const sub = box.querySelector( '.fs-mnav__lang-sub' );
	const set = ( open ) => {
		box.classList.toggle( 'is-open', open );
		btn.setAttribute( 'aria-expanded', String( open ) );
		sub.hidden = ! open;
	};
	btn.addEventListener( 'click', () => set( sub.hidden ) );
	sub.querySelectorAll( 'a' ).forEach( ( a ) => a.addEventListener( 'click', ( e ) => {
		if ( a.getAttribute( 'href' ) === '#' ) e.preventDefault();
		set( false );
	} ) );
	document.addEventListener( 'click', ( e ) => { if ( ! box.contains( e.target ) ) set( false ); } );
} );

