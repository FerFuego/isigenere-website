// Filas que se deslizan de costado en mobile (filtros de Proyectos y Noticias, pestañas de Documentación, filtros de
// FAQs…): si hay más contenido a un lado, ese borde se difumina (.fs-mas-der / .fs-mas-izq, base.css), para que se
// entienda que se puede deslizar aunque el último elemento termine justo en el borde (ISE-044). Los carruseles de cards
// no lo necesitan: la card siguiente ya asoma.
( () => {
	const filas = document.querySelectorAll( '.fs-proy-lis__bar, .fs-not-lis__bar, .fs-doc-lis__tabs, .fs-faqs-preguntas__filtros' );
	filas.forEach( ( fila ) => {
		let pendiente = false;
		const marcar = () => {
			pendiente = false;
			const max = fila.scrollWidth - fila.clientWidth;
			fila.classList.toggle( 'fs-mas-der', max > 2 && fila.scrollLeft < max - 2 );
			fila.classList.toggle( 'fs-mas-izq', max > 2 && fila.scrollLeft > 2 );
		};
		const pedir = () => {
			if ( ! pendiente ) {
				pendiente = true;
				requestAnimationFrame( marcar );
			}
		};
		fila.addEventListener( 'scroll', pedir, { passive: true } );
		window.addEventListener( 'resize', pedir );
		marcar();
	} );
} )();
