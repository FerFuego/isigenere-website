// Enlaces a los textos legales y a Apoyo Institucional: se abren en otra pestaña, como "Ver" de un documento (ISE-045,
// pedido de la clienta). Así no se pierde la página en la que se estaba (por ejemplo, un formulario a medio completar).
// Vale para todo el sitio, también para los enlaces que el cliente agregue en los textos desde Elementor.
// No aplica dentro del propio menú del header ni a los enlaces a la página en la que ya se está.
( () => {
	const PAGINAS = [
		'politica-de-privacidad',
		'politica-de-cookies',
		'condiciones-de-uso',
		'condiciones-de-descarga',
		'condiciones-de-descarga-de-documentos', // slug real de la página (ID 194)
		'aviso-legal',
		'apoyo-institucional',
		'privacy-policy',
		'cookie-policy',
		'terms-of-use',
		'download-terms',
		'document-download-terms-and-conditions', // slug real de la página EN (ID 2607)
		'legal-notice',
		'institutional-support',
	];
	const actual = location.pathname.replace( /\/+$/, '' );
	document.querySelectorAll( 'a[href]' ).forEach( ( a ) => {
		let url;
		try {
			url = new URL( a.getAttribute( 'href' ), location.href );
		} catch {
			return;
		}
		if ( url.origin !== location.origin || a.closest( '.fs-nav, .fs-mnav' ) ) return;
		const ruta = url.pathname.replace( /\/+$/, '' );
		if ( ruta === actual || ! PAGINAS.includes( ruta.split( '/' ).pop() ) ) return;
		a.target = '_blank';
		a.rel = ( ( a.rel || '' ) + ' noopener' ).trim();
	} );
} )();
