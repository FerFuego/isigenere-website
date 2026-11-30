// Línea de tiempo (Compañía): el botón "siguiente" avanza de a un hito (ancho + gap) y desaparece al llegar al final
// (ISE-042: antes volvía al principio); el "anterior" aparece cuando ya se avanzó (Figma solo dibuja el siguiente).
// Con el foco en la fila, las flechas izquierda/derecha del teclado hacen lo mismo. En mobile se desliza con el dedo
// (los botones no se ven). Con "reducir movimiento" el desplazamiento es instantáneo.
document.querySelectorAll( '[data-fs-emp-hcar]' ).forEach( ( root ) => {
	const track = root.querySelector( '[data-track]' );
	const prev = root.querySelector( '[data-prev]' );
	const next = root.querySelector( '[data-next]' );
	if ( ! track || ! prev || ! next ) {
		return;
	}
	const behavior = matchMedia( '(prefers-reduced-motion: reduce)' ).matches ? 'auto' : 'smooth';
	const step = () => {
		const items = track.children;
		return items.length > 1 ? items[ 1 ].offsetLeft - items[ 0 ].offsetLeft : track.clientWidth;
	};
	const max = () => track.scrollWidth - track.clientWidth - 1;
	const go = ( dir ) => {
		if ( ( dir > 0 && track.scrollLeft < max() ) || ( dir < 0 && track.scrollLeft > 1 ) ) {
			track.scrollBy( { left: dir * step(), behavior } );
		}
	};
	// Al final no queda un hito cortado a la izquierda (ISE-042): espacio al final del track para que el último tope del
	// scroll caiga en un hito (alineado a la derecha del botón "anterior", scroll-padding-left del CSS). Solo con botones
	// (desktop y, desde ISE-044, también mobile).
	const fin = () => {
		track.style.paddingRight = '';
		const pad = parseFloat( getComputedStyle( track ).scrollPaddingLeft ) || 0;
		const s = step();
		const libre = track.scrollWidth - track.clientWidth;
		if ( libre <= 0 || ! s ) return;
		const tope = Math.ceil( ( libre + pad ) / s ) * s - pad; // primer tope alineado a un hito, sin pasarse para atrás
		track.style.paddingRight = ( parseFloat( getComputedStyle( track ).paddingRight ) || 0 ) + ( tope - libre ) + 'px';
	};
	// Mobile (ISE-044, Figma mobile): la fila mide lo que el hito más alto de los que están a la vista (no el más alto de
	// todos): las flechas quedan justo debajo, sin hueco. Cambia con transición al deslizar.
	const mobile = matchMedia( '(max-width: 749px)' );
	let pendiente = false;
	const altura = () => {
		pendiente = false;
		if ( ! mobile.matches ) {
			track.style.height = '';
			return;
		}
		const r = track.getBoundingClientRect();
		const alto = Math.max( 0, ...[ ...track.children ].filter( ( c ) => {
			const cr = c.getBoundingClientRect();
			return cr.right > r.left + 1 && cr.left < r.right - 1;
		} ).map( ( c ) => c.offsetHeight ) );
		if ( alto ) track.style.height = alto + 'px';
	};
	const pedirAltura = () => {
		if ( ! pendiente ) {
			pendiente = true;
			requestAnimationFrame( altura );
		}
	};
	track.addEventListener( 'scroll', pedirAltura, { passive: true } );
	window.addEventListener( 'resize', pedirAltura );
	altura();
	const update = () => {
		prev.hidden = track.scrollLeft <= 1;
		root.classList.toggle( 'is-movido', ! prev.hidden ); // CSS: oculta la punta del hito anterior bajo el botón
		next.hidden = track.scrollLeft >= max(); // al final (o si no hay nada para desplazar)
	};
	prev.addEventListener( 'click', () => go( -1 ) );
	next.addEventListener( 'click', () => go( 1 ) );
	if ( ! track.hasAttribute( 'tabindex' ) ) {
		track.tabIndex = 0;
	}
	track.addEventListener( 'keydown', ( e ) => {
		const d = { ArrowRight: 1, ArrowLeft: -1 }[ e.key ];
		if ( d ) {
			e.preventDefault();
			go( d );
		}
	} );
	track.addEventListener( 'scroll', update, { passive: true } );
	window.addEventListener( 'resize', () => { fin(); update(); } );
	fin();
	update();
} );
