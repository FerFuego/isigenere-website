// Noticia (templates/single.html): animación del <article class="fs-section fs-not-articulo"> con el lenguaje de la capa
// común (motion.css). motion.js no marca nada dentro de este article (busca candidatos que no tengan otro candidato por
// encima, y el propio <article> lo es), así que acá se marcan y se observan:
// - Cabecera (arriba de todo): hero marcado a mano (.fs-hero-like, lo anima motion.js): migas, etiqueta + fecha, título y
//   foto entran escalonados (.fs-hero-item) y la foto hace el zoom suave 1.08 → 1 (.fs-hero-bg; la recorta .fs-not-cab__marco).
// - "En este artículo": la caja sube y los ítems llegan desde la izquierda, escalonados (not-articulo.css).
// - Cuerpo (core/post-content): cada bloque hacia arriba (escalonado entre los que entran juntos); imágenes y fotos de
//   la galería con zoom; firma con la foto que aparece con rebote (not-articulo.css).
// "También te puede interesar" es una .fs-section normal: la anima motion.js (cards con zoom, clases en inc/not.php).
// Sin html.fs-anim (sin IntersectionObserver o con "reducir movimiento") no se marca nada: todo queda visible.
( () => {
	const art = document.querySelector( 'main .fs-not-articulo' );
	if ( ! art ) return;

	// ---------- Cabecera: hero marcado a mano (lo anima motion.js, que corre después de este script) ----------
	const cab = art.querySelector( '.fs-not-cab' );
	if ( cab ) {
		cab.classList.add( 'fs-hero-like' );
		cab.querySelectorAll( '.fs-not-cab__crumbs, .fs-not-cab__meta, .fs-not-cab__title, .fs-not-cab__foto' ).forEach( ( el ) => el.classList.add( 'fs-hero-item' ) );
		const foto = cab.querySelector( '.fs-not-cab__marco img' );
		if ( foto ) foto.classList.add( 'fs-hero-bg' );
	}

	const iniciar = () => {
		const html = document.documentElement;
		if ( ! html.classList.contains( 'fs-anim' ) || ! ( 'IntersectionObserver' in window ) ) return;

		// ---------- Índice y cuerpo ----------
		const items = [];
		const marcar = ( el, variante ) => {
			if ( ! el || el.closest( '.fs-no-reveal' ) || el.offsetParent === null ) return;
			el.classList.add( 'fs-reveal' );
			if ( getComputedStyle( el ).transform !== 'none' ) el.classList.add( 'fs-reveal--fade' );
			else if ( variante ) el.classList.add( 'fs-reveal--' + variante );
			items.push( el );
		};

		const indice = art.querySelector( '.fs-not-indice' );
		if ( indice ) {
			marcar( indice );
			indice.querySelectorAll( 'li' ).forEach( ( li, j ) => li.style.setProperty( '--fs-li', Math.min( j, 8 ) ) );
		}

		const cuerpo = art.querySelector( '.fs-not-cuerpo' );
		if ( cuerpo ) {
			[ ...cuerpo.children ].forEach( ( b ) => {
				if ( b.matches( '.wp-block-gallery' ) ) {
					// Galería: cada foto con zoom (en mobile la fila desliza: las que arrancan fuera entran al desplazarla)
					b.querySelectorAll( ':scope > figure' ).forEach( ( f ) => marcar( f, 'zoom' ) );
				} else {
					marcar( b, b.matches( 'figure, .wp-block-image, .wp-block-embed, .wp-block-video' ) ? 'zoom' : '' );
				}
			} );
		}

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
