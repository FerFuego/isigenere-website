// Ventanas de ayuda del formulario de estudio (.fs-ev__tip).
// - Escritorio: abren con hover/foco (CSS) y con un clic; se cierran al salir, al tocar afuera o con Escape.
// - Mobile (< 750, ISE-043, Figma mobile): panel desde abajo con barra, título, X para cerrar y el fondo oscurecido y
//   desenfocado. El panel es uno solo, en <body> (fuera de las secciones animadas, que romperían el position: fixed);
//   al abrir se copia el contenido de la ventana tocada.
( () => {
	const tips = document.querySelectorAll( '.fs-ev__tip' );
	if ( ! tips.length ) return;
	const mobile = matchMedia( '(max-width: 749px)' );
	const close = ( except ) => tips.forEach( ( t ) => t !== except && t.classList.remove( 'is-open' ) );

	// Panel mobile
	const sheet = document.createElement( 'div' );
	sheet.className = 'fs-sheet';
	sheet.hidden = true;
	sheet.innerHTML = '<div class="fs-sheet__velo" data-sheet-close></div><div class="fs-sheet__panel" role="dialog" aria-modal="true"><span class="fs-sheet__handle" aria-hidden="true"></span><button type="button" class="fs-sheet__close" aria-label="Cerrar" data-sheet-close></button><div class="fs-sheet__body"></div></div>';
	document.body.appendChild( sheet );
	const body = sheet.querySelector( '.fs-sheet__body' );
	let origen = null;
	const abrirSheet = ( tip ) => {
		origen = tip.querySelector( 'button' );
		body.innerHTML = tip.querySelector( '.fs-ev__pop' ).innerHTML;
		const t = body.querySelector( '.fs-ev__pop-title' );
		if ( t ) sheet.querySelector( '.fs-sheet__panel' ).setAttribute( 'aria-label', t.textContent );
		sheet.hidden = false;
		requestAnimationFrame( () => requestAnimationFrame( () => sheet.classList.add( 'is-open' ) ) );
		document.documentElement.classList.add( 'fs-sheet-abierto' );
		sheet.querySelector( '.fs-sheet__close' ).focus();
	};
	const cerrarSheet = () => {
		if ( sheet.hidden ) return;
		sheet.classList.remove( 'is-open' );
		document.documentElement.classList.remove( 'fs-sheet-abierto' );
		setTimeout( () => { sheet.hidden = true; }, 300 );
		if ( origen ) origen.focus( { preventScroll: true } );
	};
	sheet.querySelectorAll( '[data-sheet-close]' ).forEach( ( el ) => el.addEventListener( 'click', cerrarSheet ) );

	tips.forEach( ( tip ) => {
		tip.querySelector( 'button' ).addEventListener( 'click', () => {
			if ( mobile.matches ) {
				abrirSheet( tip );
				return;
			}
			close( tip );
			tip.classList.toggle( 'is-open' );
		} );
	} );
	document.addEventListener( 'click', ( e ) => { if ( ! e.target.closest( '.fs-ev__tip' ) ) close(); } );
	document.addEventListener( 'keydown', ( e ) => {
		if ( e.key !== 'Escape' ) return;
		close();
		cerrarSheet();
	} );
} )();
