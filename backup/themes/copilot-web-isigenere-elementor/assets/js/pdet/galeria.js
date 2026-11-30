// Galería del proyecto (bloque pdet-cabecera): las flechas y las miniaturas cambian la foto grande (con fundido).
// Continua como los carruseles (ISE-045, pedido de la clienta): en la última foto "siguiente" vuelve a la primera y en la
// primera "anterior" va a la última; las flechas nunca quedan apagadas (antes: Figma 1131:38988, inactiva en el extremo).
( function () {
	document.querySelectorAll( '[data-fs-pdet-gal]' ).forEach( function ( gal ) {
		var img = gal.querySelector( '[data-fs-pdet-img]' );
		var prev = gal.querySelector( '[data-fs-pdet-prev]' );
		var next = gal.querySelector( '[data-fs-pdet-next]' );
		var thumbs = Array.prototype.slice.call( gal.querySelectorAll( '[data-fs-pdet-thumb]' ) );
		if ( ! img || thumbs.length < 2 ) {
			return;
		}
		var actual = 0;
		var reduce = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
		// Cambio de foto suave: una copia de la foto anterior queda encima (.fs-pdet-gal__capa, absoluta: no cambia medidas)
		// y se desvanece cuando la nueva ya está decodificada. Las etiquetas y flechas van después en el DOM: quedan encima.
		function cambiar( src, alt ) {
			if ( reduce || img.getAttribute( 'src' ) === src ) {
				img.src = src;
				img.alt = alt;
				return;
			}
			var capa = img.cloneNode( false );
			capa.removeAttribute( 'data-fs-pdet-img' );
			capa.className = 'fs-pdet-gal__img fs-pdet-gal__capa';
			capa.alt = '';
			capa.setAttribute( 'aria-hidden', 'true' );
			img.parentNode.insertBefore( capa, img.nextSibling );
			img.src = src;
			img.alt = alt;
			var listo = function () {
				requestAnimationFrame( function () {
					capa.classList.add( 'is-saliendo' );
				} );
				setTimeout( function () {
					capa.remove();
				}, 700 );
			};
			if ( img.decode ) {
				img.decode().then( listo, listo );
			} else {
				listo();
			}
		}
		function ir( i ) {
			actual = ( i + thumbs.length ) % thumbs.length;
			var t = thumbs[ actual ];
			cambiar( t.getAttribute( 'data-src' ), t.getAttribute( 'data-alt' ) || '' );
			thumbs.forEach( function ( b, j ) {
				if ( j === actual ) {
					b.setAttribute( 'aria-current', 'true' );
				} else {
					b.removeAttribute( 'aria-current' );
				}
			} );

			// La miniatura activa centrada en la fila deslizable (desktop con >6 fotos y mobile)
			var fila = t.parentNode;
			if ( fila && fila.scrollWidth > fila.clientWidth ) {
				var tLeft = t.offsetLeft - fila.offsetLeft;
				var target = tLeft - ( fila.clientWidth - t.offsetWidth ) / 2;
				fila.scrollTo( { left: Math.max( 0, target ), behavior: 'smooth' } );
			}
		}
		thumbs.forEach( function ( b, j ) {
			b.addEventListener( 'click', function () {
				ir( j );
			} );
		} );
		if ( prev ) {
			prev.addEventListener( 'click', function () {
				ir( actual - 1 );
			} );
		}
		if ( next ) {
			next.addEventListener( 'click', function () {
				ir( actual + 1 );
			} );
		}
	} );
} )();
