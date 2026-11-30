// Video de fondo del hero (ISE-044): se carga solo en escritorio (≥ 750), sin "reducir movimiento" y sin ahorro de datos;
// en los demás casos queda la foto (su portada). Aparece con un fundido cuando ya se está reproduciendo.
( () => {
	const videos = document.querySelectorAll( 'video.fs-hero__video[data-src]' );
	if ( ! videos.length ) return;
	const ok = matchMedia( '(min-width: 750px)' ).matches
		&& ! matchMedia( '(prefers-reduced-motion: reduce)' ).matches
		&& ! ( navigator.connection && navigator.connection.saveData );
	if ( ! ok ) return;
	videos.forEach( ( v ) => {
		v.addEventListener( 'playing', () => v.classList.add( 'is-playing' ), { once: true } );
		v.src = v.dataset.src;
		v.preload = 'auto';
		const p = v.play();
		if ( p && p.catch ) p.catch( () => {} );
	} );
} )();
