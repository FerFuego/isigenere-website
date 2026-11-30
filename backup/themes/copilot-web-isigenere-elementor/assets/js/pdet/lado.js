// Ficha de proyecto: la columna derecha (ficha técnica + "¿Quieres desarrollar un proyecto similar?") acompaña al bajar
// (position: sticky en pdet-cuerpo.css). Si entra en la pantalla queda 20 debajo del header; si es más alta, se pega con
// su borde inferior a 20 del borde de la ventana (top negativo), para que el botón del formulario siempre se alcance.
( () => {
	const lado = document.querySelector( '.fs-pdet-lado' );
	if ( ! lado ) return;
	const root = document.documentElement;
	let pendiente = false;
	const ajustar = () => {
		pendiente = false;
		const header = parseFloat( getComputedStyle( root ).getPropertyValue( '--fs-header-h' ) ) || 0;
		const top = Math.min( header + 20, window.innerHeight - lado.offsetHeight - 20 );
		lado.style.setProperty( '--fs-pdet-lado-top', Math.round( top ) + 'px' );
	};
	const pedir = () => {
		if ( ! pendiente ) {
			pendiente = true;
			requestAnimationFrame( ajustar );
		}
	};
	ajustar();
	window.addEventListener( 'resize', pedir );
	window.addEventListener( 'scroll', pedir, { passive: true } ); // el header se achica al bajar
	if ( 'ResizeObserver' in window ) new ResizeObserver( pedir ).observe( lado );
} )();
