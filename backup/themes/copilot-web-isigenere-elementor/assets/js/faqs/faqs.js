// FAQs · Preguntas frecuentes (Figma 1131:30881 / mobile 1131:45033).
// Filtros por categoría + buscador sobre la lista de bloques details del pattern faqs-preguntas.
// - Cada pregunta trae un párrafo .fs-faqs-preguntas__cats con sus categorías separadas por coma (no se ve en el sitio).
// - Cada filtro es un párrafo "Nombre (n)": el primero muestra todas; los demás, las preguntas con esa categoría.
//   El número se recalcula con el contenido real (si el cliente cambia categorías, los conteos siguen bien).
// - El buscador (bloque de búsqueda nativo) filtra en vivo por pregunta + respuesta, sin acentos ni mayúsculas;
//   sin JS, el formulario busca en el sitio.
// - Cada vez que se filtra avisa con el evento "fs-faqs:filtrado" en la sección (detail.motivo: 'filtro' o 'busqueda'):
//   lo escucha la animación (assets/js/faqs/anim.js) para que las preguntas que quedan vuelvan a entrar.
( function () {
	const norm = ( s ) => ( s || '' ).normalize( 'NFD' ).replace( /[̀-ͯ]/g, '' ).toLowerCase().replace( /\s+/g, ' ' ).trim();
	const NUM = /\s*\(\s*\d+\s*\)\s*$/;

	document.querySelectorAll( '.fs-faqs-preguntas' ).forEach( ( sec ) => {
		const items = Array.from( sec.querySelectorAll( '.fs-faq__item' ) ).map( ( el ) => {
			const cats = el.querySelector( '.fs-faqs-preguntas__cats' );
			return {
				el,
				cats: cats ? cats.textContent.split( ',' ).map( norm ).filter( Boolean ) : [],
				text: norm( Array.from( el.querySelectorAll( 'summary, .fs-faq__answer' ) ).map( ( n ) => n.textContent ).join( ' ' ) ),
			};
		} );

		const filtros = Array.from( sec.querySelectorAll( '.fs-faqs-preguntas__filtro' ) ).map( ( el, i ) => {
			const nombre = el.textContent.replace( NUM, '' ).trim();
			const cat = i === 0 ? null : norm( nombre );
			const n = cat === null ? items.length : items.filter( ( it ) => it.cats.includes( cat ) ).length;
			if ( NUM.test( el.textContent ) ) el.textContent = `${ nombre } (${ n })`;
			return { el, cat };
		} );

		const input = sec.querySelector( '.fs-faqs-preguntas__buscar input[type="search"]' );
		const form = sec.querySelector( 'form.fs-faqs-preguntas__buscar' );
		let activo = 0;

		const aplicar = ( motivo ) => {
			const cat = filtros[ activo ] ? filtros[ activo ].cat : null;
			const terminos = norm( input ? input.value : '' ).split( ' ' ).filter( Boolean );
			let visibles = 0;
			items.forEach( ( it ) => {
				const ok = ( cat === null || it.cats.includes( cat ) ) && terminos.every( ( t ) => it.text.includes( t ) );
				it.el.classList.toggle( 'is-oculta', ! ok );
				if ( ok ) visibles++;
			} );
			sec.classList.toggle( 'is-vacia', visibles === 0 );
			sec.dispatchEvent( new CustomEvent( 'fs-faqs:filtrado', { detail: { motivo } } ) );
		};

		const activar = ( i, foco ) => {
			activo = i;
			filtros.forEach( ( f, j ) => {
				f.el.classList.toggle( 'is-activo', i === j );
				f.el.setAttribute( 'aria-pressed', i === j ? 'true' : 'false' );
			} );
			if ( foco ) filtros[ i ].el.focus();
			aplicar( 'filtro' );
		};

		filtros.forEach( ( f, i ) => {
			f.el.setAttribute( 'role', 'button' );
			f.el.tabIndex = 0;
			f.el.addEventListener( 'click', () => activar( i ) );
			f.el.addEventListener( 'keydown', ( e ) => {
				if ( e.key === 'Enter' || e.key === ' ' ) { e.preventDefault(); activar( i ); }
				const d = { ArrowRight: 1, ArrowLeft: -1 }[ e.key ];
				if ( d ) { e.preventDefault(); activar( ( i + d + filtros.length ) % filtros.length, true ); }
			} );
		} );

		if ( input ) {
			input.required = false;
			input.addEventListener( 'input', () => aplicar( 'busqueda' ) );
		}
		if ( form ) form.addEventListener( 'submit', ( e ) => { e.preventDefault(); aplicar( 'busqueda' ); } );

		sec.classList.add( 'is-js' );
		if ( filtros.length ) activar( 0 ); else aplicar( 'filtro' );
	} );
} )();
