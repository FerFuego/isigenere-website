// Ficha de proyecto (templates/single-proyecto.html): animación del <article class="fs-section fs-pdet"> con el lenguaje
// de la capa común (motion.css). motion.js no marca nada dentro de este article (busca candidatos que no tengan otro
// candidato por encima, y el propio <article> lo es), así que acá se marcan y se observan:
// - Cabecera (arriba de todo): hero marcado a mano (.fs-hero-like, lo anima motion.js): migas, título + potencia, foto y
//   miniaturas entran escalonadas (.fs-hero-item) y la foto hace el zoom suave 1.08 → 1 (.fs-hero-bg). La potencia cuenta
//   0 → valor (.fs-count, la cuenta motion.js).
// - Ficha técnica desde la derecha (columna derecha en desktop; en mobile, hacia arriba), con las filas escalonadas.
// - Contenido (core/post-content): cada elemento de las secciones hacia arriba (escalonado entre los que entran juntos),
//   tics de la lista de beneficios con rebote, mapa con zoom.
// - Formulario "¿Quieres desarrollar un proyecto similar?" con zoom.
// "Otros proyectos" y el formulario Estudio de Viabilidad son .fs-section normales: los anima motion.js.
// Sin html.fs-anim (sin IntersectionObserver o con "reducir movimiento") no se marca nada: todo queda visible.
( () => {
	const art = document.querySelector( 'main .fs-pdet' );
	if ( ! art ) return;

	// ---------- Cabecera: hero marcado a mano (lo anima motion.js, que corre después de este script) ----------
	const cab = art.querySelector( '.fs-pdet-cab' );
	if ( cab ) {
		cab.classList.add( 'fs-hero-like' );
		cab.querySelectorAll( '.fs-pdet-cab__migas, .fs-pdet-cab__head, .fs-pdet-gal__main, .fs-pdet-gal__thumbs' ).forEach( ( el ) => el.classList.add( 'fs-hero-item' ) );
		const foto = cab.querySelector( '.fs-pdet-gal__img' );
		if ( foto ) foto.classList.add( 'fs-hero-bg' );
	}

	const iniciar = () => {
		const html = document.documentElement;
		if ( ! html.classList.contains( 'fs-anim' ) || ! ( 'IntersectionObserver' in window ) ) return;

		// ---------- Cuerpo ----------
		const items = [];
		const marcar = ( el, variante ) => {
			if ( ! el || el.closest( '.fs-no-reveal' ) ) return;
			el.classList.add( 'fs-reveal' );
			if ( getComputedStyle( el ).transform !== 'none' ) el.classList.add( 'fs-reveal--fade' );
			else if ( variante ) el.classList.add( 'fs-reveal--' + variante );
			items.push( el );
		};

		const ficha = art.querySelector( '.fs-pdet-ficha' );
		if ( ficha ) {
			marcar( ficha, 'der' );
			ficha.querySelectorAll( '.fs-pdet-ficha__row' ).forEach( ( r, j ) => r.style.setProperty( '--fs-r', Math.min( j, 9 ) ) );
		}

		const texto = art.querySelector( '.fs-pdet-texto' );
		if ( texto ) {
			[ ...texto.children ].forEach( ( b ) => {
				if ( b.classList.contains( 'fs-pdet-sec' ) ) {
					[ ...b.children ].forEach( ( c ) => {
						marcar( c );
						if ( c.matches( 'ul.fs-pdet-checks' ) ) [ ...c.children ].forEach( ( li, j ) => li.style.setProperty( '--fs-li', Math.min( j, 8 ) ) );
					} );
				} else {
					marcar( b, b.matches( '.fs-pdet-mapa, figure' ) ? 'zoom' : '' );
				}
			} );
		}

		marcar( art.querySelector( '.fs-pdet-ct' ), 'zoom' );

		// Entran al llegar a la pantalla; los que entran juntos, escalonados (110 ms, como el resto del sitio)
		window.fsReveal( items, { tanda: true } );
	};

	// motion.js (defer) pone html.fs-anim: se arranca cuando ya corrieron todos los scripts diferidos
	if ( document.readyState === 'loading' || document.readyState === 'interactive' ) {
		document.addEventListener( 'DOMContentLoaded', iniciar );
	} else {
		iniciar();
	}
} )();
