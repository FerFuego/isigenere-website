// Selector de idioma del header (desktop y mobile).
// 1) Al elegir un idioma el desplegable desktop se cierra (lo abre el foco: :focus-within). Un idioma sin destino
//    (href="#") no salta al principio de la página. El desplegable mobile lo cierra menu-mobile.js.
// 2) Posición al cambiar de idioma: antes dependía del navegador (a veces restauraba el scroll según el historial y a
//    veces arrancaba arriba). Ahora siempre se conserva: al hacer clic se guarda en sessionStorage en qué sección de la
//    página está el borde superior de la pantalla y a qué altura dentro de ella (fracción 0-1), y la página traducida
//    vuelve a ese mismo punto. Se mide por sección (main .fs-section + .fs-footer) y no en píxeles porque los textos
//    traducidos tienen otro largo; si la página destino no tiene la misma cantidad de secciones, se usa la proporción
//    del scroll total. Solo se aplica si la URL a la que se llegó es la del link (sin traducción, Polylang manda a la
//    portada: ahí no se restaura), dentro de los 15 s y si la URL no trae #ancla.
( () => {
	const KEY = 'fs-idioma-scroll';
	const VIGENCIA = 15000;
	const LINKS = '.fs-nav__lang-sub a, .fs-mnav__lang-sub a';

	const secciones = () => Array.from( document.querySelectorAll( 'main .fs-section, .fs-footer' ) );
	const topDoc = ( el ) => el.getBoundingClientRect().top + window.scrollY;
	const scrollMax = () => Math.max( 1, document.documentElement.scrollHeight - window.innerHeight );
	const ruta = ( p ) => p.replace( /\/+$/, '' ) || '/';

	// ---------- Guardar la posición al hacer clic en un idioma ----------
	const guardar = ( a ) => {
		let destino;
		try {
			destino = new URL( a.href, location.href );
		} catch ( err ) {
			return;
		}
		const y = window.scrollY;
		const lista = secciones();
		let i = -1;
		lista.forEach( ( s, n ) => {
			if ( topDoc( s ) <= y + 1 ) i = n;
		} );
		const f = i >= 0 ? Math.min( 1, Math.max( 0, ( y - topDoc( lista[ i ] ) ) / ( lista[ i ].offsetHeight || 1 ) ) ) : 0;
		try {
			sessionStorage.setItem( KEY, JSON.stringify( { to: ruta( destino.pathname ), i, n: lista.length, f, r: y / scrollMax(), y, t: Date.now() } ) );
		} catch ( err ) {} // sessionStorage bloqueado (modo privado estricto): queda el comportamiento del navegador
	};

	document.querySelectorAll( LINKS ).forEach( ( a ) => {
		a.addEventListener( 'click', ( e ) => {
			if ( a.getAttribute( 'href' ) === '#' ) {
				e.preventDefault();
			} else if ( ! e.defaultPrevented && ! e.metaKey && ! e.ctrlKey && ! e.shiftKey ) {
				guardar( a ); // en pestaña nueva no aplica: esa pestaña no comparte sessionStorage con un clic normal
			}
			if ( a.closest( '.fs-nav__lang-sub' ) ) a.blur();
		} );
	} );

	// ---------- Restaurar la posición en la página traducida ----------
	let dato = null;
	try {
		dato = JSON.parse( sessionStorage.getItem( KEY ) || 'null' );
		sessionStorage.removeItem( KEY );
	} catch ( err ) {
		return;
	}
	if ( ! dato || Date.now() - dato.t > VIGENCIA || ruta( location.pathname ) !== dato.to || location.hash || ! dato.y ) return;

	// El navegador no debe restaurar por su cuenta en esta carga (era la fuente de la inconsistencia).
	if ( 'scrollRestoration' in history ) history.scrollRestoration = 'manual';

	const destinoY = () => {
		const lista = secciones();
		if ( dato.i >= 0 && lista.length === dato.n && lista[ dato.i ] ) {
			return topDoc( lista[ dato.i ] ) + dato.f * lista[ dato.i ].offsetHeight;
		}
		return dato.r * scrollMax();
	};

	// Se reaplica mientras la página termina de acomodarse (imágenes, fuentes, animaciones de entrada), salvo que la
	// persona ya haya empezado a scrollear por su cuenta.
	let tocado = false;
	const soltar = () => { tocado = true; };
	[ 'wheel', 'touchstart', 'keydown', 'mousedown' ].forEach( ( ev ) => window.addEventListener( ev, soltar, { once: true, passive: true } ) );
	const ir = () => {
		if ( tocado ) return;
		window.scrollTo( { top: Math.max( 0, Math.round( destinoY() ) ), behavior: 'instant' } );
	};

	ir(); // los scripts del tema van con defer: el DOM ya está completo
	document.addEventListener( 'DOMContentLoaded', ir, { once: true } );
	window.addEventListener( 'load', () => {
		ir();
		setTimeout( ir, 350 );
		setTimeout( () => { if ( 'scrollRestoration' in history ) history.scrollRestoration = 'auto'; }, 400 );
	}, { once: true } );
} )();
