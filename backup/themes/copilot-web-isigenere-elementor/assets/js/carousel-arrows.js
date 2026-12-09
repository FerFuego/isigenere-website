// Flechas de carrusel. Avanzan/retroceden de a una card; scroll-snap hace el resto. Continuas: nunca quedan apagadas.
// 1) Bloques propios (proyectos, testimonios…): [data-fs-carousel] con [data-track], [data-prev] y [data-next].
// 2) Cards de patterns que en mobile pasan a carrusel (.fs-mcarousel): las flechas se crean acá, debajo del track,
//    y solo se ven en mobile (base.css, RECETAS 11).
const fsWireArrows = ( track, prev, next ) => {
	const reduce = matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	const beh = reduce ? 'auto' : 'smooth';
	const step = () => { const c = track.children; return c.length > 1 ? c[ 1 ].offsetLeft - c[ 0 ].offsetLeft : track.clientWidth; };
	// Carrusel continuo (ISE-043): cada clic mueve una card en la dirección de la flecha, también en los extremos (la card
	// del otro extremo pasa adelante / atrás). El destino es siempre el inicio de una card (múltiplo del paso): así no
	// queda una card cortada. Mientras se reacomoda se apaga el scroll-snap y el salto se hace sin animación; recién
	// después, en el cuadro siguiente, se anima el paso (en iOS el salto y el paso juntos dejaban la fila corrida, ISE-044).
	// Mobile (ISE-045, pedido de la clienta: como desktop, de a una card también en los extremos): en Safari de iPhone mover
	// cards dentro de la fila dejaba parte sin pintar (ISE-044), así que acá no se mueve nada durante el uso: al cargar se
	// agrega a cada lado una copia de todas las cards (aria-hidden, sin foco) y la fila arranca en las originales. Cada
	// clic se desliza a la card de al lado; cuando el desplazamiento termina sobre una copia, se salta sin animación a la
	// original equivalente (misma imagen en pantalla). Igual con el dedo. En desktop se quitan las copias.
	const movil = matchMedia( '(max-width: 749px)' );
	const originales = [ ...track.children ];
	let copias = [];
	const conCopias = () => copias.length > 0;
	const ponerCopias = () => {
		if ( conCopias() || originales.length < 2 ) return;
		const copiar = ( el, i ) => {
			const c = el.cloneNode( true );
			c.dataset.fsClon = '';
			c.dataset.fsI = i;
			c.setAttribute( 'aria-hidden', 'true' );
			c.removeAttribute( 'id' );
			c.querySelectorAll( '[id]' ).forEach( ( n ) => n.removeAttribute( 'id' ) );
			c.querySelectorAll( 'a, button, input, select, textarea, [tabindex]' ).forEach( ( n ) => n.setAttribute( 'tabindex', '-1' ) );
			// Las animaciones de entrada ya no corren sobre las copias: visibles desde el principio
			[ c, ...c.querySelectorAll( '.fs-reveal' ) ].forEach( ( n ) => n.classList.contains( 'fs-reveal' ) && n.classList.add( 'in' ) );
			return c;
		};
		originales.forEach( ( el, i ) => { el.dataset.fsI = i; } );
		const antes = originales.map( copiar );
		const despues = originales.map( copiar );
		track.prepend( ...antes );
		track.append( ...despues );
		copias = [ ...antes, ...despues ];
		track.style.paddingRight = '';
		track.style.scrollSnapType = 'none';
		track.scrollLeft = originales[ 0 ].offsetLeft - track.children[ 0 ].offsetLeft;
		requestAnimationFrame( () => { track.style.scrollSnapType = ''; } );
	};
	const quitarCopias = () => {
		if ( ! conCopias() ) return;
		copias.forEach( ( c ) => c.remove() );
		copias = [];
		track.scrollLeft = 0;
	};
	// Si quedó sobre una copia, a la original equivalente (sin animación; la diferencia es exacta: no cambia la imagen)
	const normalizar = () => {
		if ( ! conCopias() || tocando || animando ) return;
		const c0 = track.children[ 0 ].offsetLeft;
		let cerca = track.children[ 0 ];
		[ ...track.children ].forEach( ( c ) => {
			if ( Math.abs( c.offsetLeft - c0 - track.scrollLeft ) < Math.abs( cerca.offsetLeft - c0 - track.scrollLeft ) ) cerca = c;
		} );
		if ( ! cerca.hasAttribute( 'data-fs-clon' ) ) return;
		const orig = originales[ +cerca.dataset.fsI ];
		track.style.scrollSnapType = 'none';
		track.scrollLeft += orig.offsetLeft - cerca.offsetLeft;
		requestAnimationFrame( () => { if ( ! animando ) track.style.scrollSnapType = ''; } );
	};
	let tocando = false;
	let quieto = 0;
	// Paso animado propio en mobile (ISE-046). Con scrollTo({ behavior: 'smooth' }) Safari de iPhone deja la animación
	// nativa con una cola larga sin eventos de scroll: el salto de la copia a la original caía dentro de esa animación y
	// WebKit lo animaba, y se veía la fila correr hacia atrás hasta la primera card. Animando acá (rAF, snap apagado)
	// se sabe cuándo termina el paso, y el salto se hace recién entonces, sin ninguna animación nativa en curso.
	let animando = false;
	let anim = 0;
	let animDestino = 0;
	const finAnim = () => {
		cancelAnimationFrame( anim );
		animando = false;
		normalizar();
		requestAnimationFrame( () => { if ( ! animando ) track.style.scrollSnapType = ''; } );
	};
	const deslizar = ( hasta ) => {
		const desde = track.scrollLeft;
		animDestino = hasta;
		animando = true;
		track.style.scrollSnapType = 'none';
		if ( reduce || Math.abs( hasta - desde ) < 1 ) {
			track.scrollLeft = hasta;
			finAnim();
			return;
		}
		const t0 = performance.now();
		const dur = 450;
		const paso = ( t ) => {
			const p = Math.min( 1, ( t - t0 ) / dur );
			track.scrollLeft = desde + ( hasta - desde ) * ( 1 - Math.pow( 1 - p, 3 ) ); // ease-out cúbico
			if ( p < 1 ) anim = requestAnimationFrame( paso );
			else finAnim();
		};
		anim = requestAnimationFrame( paso );
	};
	track.addEventListener( 'touchstart', () => {
		tocando = true;
		if ( animando ) { cancelAnimationFrame( anim ); animando = false; track.style.scrollSnapType = ''; }
	}, { passive: true } );
	track.addEventListener( 'touchend', () => { tocando = false; clearTimeout( quieto ); quieto = setTimeout( normalizar, 200 ); }, { passive: true } );
	track.addEventListener( 'scroll', () => { clearTimeout( quieto ); quieto = setTimeout( normalizar, 200 ); }, { passive: true } );
	const segunAncho = () => {
		if ( movil.matches && track.scrollWidth - track.clientWidth > 2 ) ponerCopias();
		else if ( ! movil.matches ) quitarCopias();
	};
	let snapTimer = 0;
	const go = ( dir ) => {
		if ( conCopias() ) {
			// Clic con un paso en curso: se completa al instante y se sigue desde ahí. Antes de calcular, siempre sobre las
			// originales: así hay una card a cada lado (las copias) y nunca se llega al borde de la fila.
			if ( animando ) {
				cancelAnimationFrame( anim );
				track.scrollLeft = animDestino;
				animando = false;
			}
			track.style.scrollSnapType = 'none';
			normalizar();
		}
		const s = step();
		const max = track.scrollWidth - track.clientWidth;
		let x = track.scrollLeft;
		const enExtremo = ! conCopias() && ( ( dir < 0 && x <= 4 ) || ( dir > 0 && x >= max - 4 ) );
		if ( enExtremo && track.children.length > 1 ) {
			track.style.scrollSnapType = 'none';
			if ( dir < 0 ) {
				track.prepend( track.lastElementChild );
				x += step();
			} else {
				x -= s;
				track.append( track.firstElementChild );
			}
			track.scrollLeft = x;
		}
		// Destino: la posición real de la card siguiente / anterior (las cards pueden medir fracciones de px)
		const c0 = track.children[ 0 ].offsetLeft;
		const offs = [ ...track.children ].map( ( c ) => c.offsetLeft - c0 );
		let i = 0;
		offs.forEach( ( o, j ) => { if ( Math.abs( o - x ) < Math.abs( offs[ i ] - x ) ) i = j; } );
		const k = Math.max( 0, Math.min( offs.length - 1, i + dir ) );
		let destino = Math.max( 0, Math.min( track.scrollWidth - track.clientWidth, offs[ k ] ) );
		if ( conCopias() ) {
			deslizar( destino ); // siempre hay card al lado (copias); sin tocar el DOM
			return;
		}
		requestAnimationFrame( () => {
			track.style.scrollSnapType = 'none';
			track.scrollTo( { left: destino, behavior: beh } );
			clearTimeout( snapTimer );
			snapTimer = setTimeout( () => { track.style.scrollSnapType = ''; }, beh === 'smooth' ? 700 : 50 );
		} );
	};
	// Espacio al final de la fila para que el último tope del scroll caiga en el inicio de una card (si no, al llegar al
	// final la card de la izquierda quedaba cortada, ISE-044). Se recalcula al cambiar el tamaño.
	const fin = () => {
		track.style.paddingRight = '';
		if ( conCopias() ) return;
		const s = step();
		const libre = track.scrollWidth - track.clientWidth;
		if ( libre <= 0 || ! s ) return;
		const extra = Math.ceil( libre / s - 0.01 ) * s - libre;
		if ( extra > 1 ) track.style.paddingRight = ( parseFloat( getComputedStyle( track ).paddingRight ) || 0 ) + extra + 'px';
	};
	const paint = () => {
		const max = track.scrollWidth - track.clientWidth;
		const sin = max <= 2;
		// Solo apagadas si no hay nada para desplazar (en desktop gira en bucle; en mobile da la vuelta)
		prev.toggleAttribute( 'disabled', sin );
		next.toggleAttribute( 'disabled', sin );
	};
	track.addEventListener( 'scroll', paint, { passive: true } );
	prev.addEventListener( 'click', () => go( -1 ) );
	next.addEventListener( 'click', () => go( 1 ) );
	// Teclado: con el foco en el track, flechas izquierda/derecha
	if ( ! track.hasAttribute( 'tabindex' ) ) track.tabIndex = 0;
	track.addEventListener( 'keydown', ( e ) => {
		if ( e.key === 'ArrowRight' ) { go( 1 ); e.preventDefault(); }
		if ( e.key === 'ArrowLeft' ) { go( -1 ); e.preventDefault(); }
	} );
	window.addEventListener( 'resize', () => { segunAncho(); fin(); paint(); } );
	// También cuando la fila aparece (carrusel dentro de una pestaña oculta al cargar, Compañía)
	if ( window.ResizeObserver ) {
		let ancho = track.clientWidth;
		new ResizeObserver( () => {
			if ( track.clientWidth === ancho ) return;
			ancho = track.clientWidth;
			segunAncho();
			fin();
			paint();
		} ).observe( track );
	}
	segunAncho();
	fin();
	paint();
};

document.querySelectorAll( '[data-fs-carousel]' ).forEach( ( root ) => {
	const track = root.querySelector( '[data-track]' );
	const prev = root.querySelector( '[data-prev]' ), next = root.querySelector( '[data-next]' );
	if ( track && prev && next ) fsWireArrows( track, prev, next );
} );

// También la galería de fotos de las noticias (ISE-044, Figma mobile: flechas debajo)
document.querySelectorAll( '.fs-mcarousel, .fs-not-cuerpo .wp-block-gallery' ).forEach( ( track ) => {
	const nav = document.createElement( 'div' );
	nav.className = 'fs-arrows';
	nav.innerHTML = '<button type="button" class="fs-arrow fs-arrow--prev" aria-label="Anterior"></button><button type="button" class="fs-arrow fs-arrow--next" aria-label="Siguiente"></button>';
	track.after( nav );
	fsWireArrows( track, nav.children[ 0 ], nav.children[ 1 ] );
} );
