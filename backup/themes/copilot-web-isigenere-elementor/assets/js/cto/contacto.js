// Contacto: pestañas de perfil (Clientes / Proveedores / Candidatos), CV adjunto y envío.
// La pestaña activa se refleja en la sección (data-perfil) para mostrar los textos de ese perfil (CSS).
// Se puede abrir una pestaña desde un link: /contacto/#proveedores, /contacto/#candidatos.
// GAP: el destino de los datos no está definido → se valida con la validación nativa y NO se envía.
( function () {
	const isEn = /^en\b/i.test( document.documentElement.lang || '' ) || /^\/en(\/|$)/i.test( window.location.pathname );
	const ALIAS = {
		clients: 'clientes',
		suppliers: 'proveedores',
		candidates: 'candidatos',
	};

	document.querySelectorAll( '.fs-cto-contacto__bloque' ).forEach( ( root ) => {
		const section = root.closest( '.fs-cto-contacto' ) || root;
		const tabs = Array.from( root.querySelectorAll( '[role="tab"]' ) );
		const forms = Array.from( root.querySelectorAll( '.fs-cto-contacto__form' ) );

		let actual = ( tabs.find( ( t ) => t.classList.contains( 'is-active' ) ) || tabs[ 0 ] || { dataset: {} } ).dataset.perfil;
		// cambio = lo pidió el usuario: el texto y el formulario nuevos entran con un fundido (sections/cto-contacto.css)
		const activar = ( perfil, foco, cambio ) => {
			const tab = tabs.find( ( t ) => t.dataset.perfil === perfil );
			if ( ! tab ) return;
			if ( perfil === actual ) { if ( foco ) tab.focus(); return; }
			actual = perfil;
			if ( cambio ) section.classList.add( 'fs-cto-cambio' );
			tabs.forEach( ( t ) => {
				const on = t === tab;
				t.classList.toggle( 'is-active', on );
				t.setAttribute( 'aria-selected', on ? 'true' : 'false' );
				t.tabIndex = on ? 0 : -1;
			} );
			forms.forEach( ( f ) => { f.hidden = f.dataset.perfil !== perfil; } );
			section.dataset.perfil = perfil;
			if ( foco ) tab.focus();
		};

		tabs.forEach( ( tab, i ) => {
			tab.addEventListener( 'click', () => activar( tab.dataset.perfil, false, true ) );
			tab.addEventListener( 'keydown', ( e ) => {
				const d = { ArrowRight: 1, ArrowLeft: -1 }[ e.key ];
				if ( ! d ) return;
				e.preventDefault();
				activar( tabs[ ( i + d + tabs.length ) % tabs.length ].dataset.perfil, true, true );
			} );
		} );

		const desdeHash = ( cambio ) => {
			const raw = decodeURIComponent( location.hash.slice( 1 ) ).toLowerCase();
			const h = ALIAS[ raw ] || raw;
			if ( tabs.some( ( t ) => t.dataset.perfil === h ) ) activar( h, false, cambio );
		};
		desdeHash( false );
		window.addEventListener( 'hashchange', () => desdeHash( true ) );

		// CV: muestra el nombre del archivo y valida tipo (PDF) y tamaño (data-max-mb).
		root.querySelectorAll( '.fs-cto-contacto__campo--archivo input[type="file"]' ).forEach( ( input ) => {
			const texto = input.closest( 'label' ).querySelector( '.fs-cto-contacto__archivo-texto' );
			input.addEventListener( 'change', () => {
				const f = input.files && input.files[ 0 ];
				const max = parseFloat( input.dataset.maxMb || '5' ) * 1024 * 1024;
				let error = '';
				if ( f && ! /\.pdf$/i.test( f.name ) && f.type !== 'application/pdf' ) {
					error = isEn ? 'The CV must be a PDF file.' : 'El CV tiene que ser un PDF.';
				} else if ( f && f.size > max ) {
					error = isEn ? 'The CV cannot exceed ' + input.dataset.maxMb + ' MB.' : 'El CV no puede pesar más de ' + input.dataset.maxMb + ' MB.';
				}
				input.setCustomValidity( error );
				texto.textContent = f ? f.name : texto.dataset.vacio;
				input.closest( 'label' ).classList.toggle( 'has-file', !! f );
				if ( error ) input.reportValidity();
			} );
		} );

		// Envío: gestionado de forma centralizada por assets/js/formularios.js (REST API /wp-json/isigenere/v1/submit).
	} );
} )();
