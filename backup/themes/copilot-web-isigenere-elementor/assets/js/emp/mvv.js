// Pestañas Misión / Visión / Valores (RECETAS 13): clic o flechas del teclado cambian el panel visible.
// Al cambiar, la bajada y las tarjetas del panel nuevo aparecen escalonadas (opacidad + 16 px hacia arriba, sin tocar
// alturas: cada panel mide lo suyo desde el primer cuadro). Con "reducir movimiento", el cambio es inmediato.
document.querySelectorAll( '[data-fs-emp-tabs]' ).forEach( ( root ) => {
	const tabs = Array.from( root.querySelectorAll( '[role="tab"]' ) );
	const panels = Array.from( root.querySelectorAll( '[role="tabpanel"]' ) );
	const reduce = matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	const entrar = ( panel ) => {
		// Lo que la capa de animación todavía no mostró (entrada al hacer scroll) queda visible ya
		panel.querySelectorAll( '.fs-reveal' ).forEach( ( el ) => el.classList.add( 'in' ) );
		if ( reduce || ! panel.animate ) {
			return;
		}
		const els = [ panel.querySelector( '.fs-emp-tabs__lead' ), ...panel.querySelectorAll( '.fs-emp-tabs__card' ) ].filter( Boolean );
		els.forEach( ( el, i ) => {
			if ( el._fsAnim ) {
				el._fsAnim.cancel();
			}
			el._fsAnim = el.animate(
				[ { opacity: 0, translate: '0 16px' }, { opacity: 1, translate: '0 0' } ],
				{ duration: 550, delay: Math.min( i, 6 ) * 70, easing: 'cubic-bezier(.22,.8,.24,1)', fill: 'backwards' }
			);
		} );
	};
	const select = ( i, focus ) => {
		const antes = tabs.findIndex( ( t ) => t.classList.contains( 'is-active' ) );
		tabs.forEach( ( t, j ) => {
			const on = i === j;
			t.classList.toggle( 'is-active', on );
			t.setAttribute( 'aria-selected', on ? 'true' : 'false' );
			t.tabIndex = on ? 0 : -1;
			if ( panels[ j ] ) {
				panels[ j ].hidden = ! on;
			}
		} );
		if ( i !== antes && panels[ i ] ) {
			entrar( panels[ i ] );
		}
		if ( focus ) {
			tabs[ i ].focus();
		}
	};
	// Mobile (ISE-044, Figma mobile): flechas debajo de la lista que pasan a la pestaña anterior / siguiente (en bucle).
	// Mismo componente que las flechas de los carruseles mobile (.fs-arrows, base.css: solo se ven en mobile).
	const nav = document.createElement( 'div' );
	nav.className = 'fs-arrows';
	nav.innerHTML = '<button type="button" class="fs-arrow fs-arrow--prev" aria-label="Pestaña anterior"></button><button type="button" class="fs-arrow fs-arrow--next" aria-label="Pestaña siguiente"></button>';
	root.appendChild( nav );
	const actual = () => tabs.findIndex( ( t ) => t.classList.contains( 'is-active' ) );
	nav.children[ 0 ].addEventListener( 'click', () => select( ( actual() - 1 + tabs.length ) % tabs.length, false ) );
	nav.children[ 1 ].addEventListener( 'click', () => select( ( actual() + 1 ) % tabs.length, false ) );
	tabs.forEach( ( tab, i ) => {
		tab.addEventListener( 'click', () => select( i, false ) );
		tab.addEventListener( 'keydown', ( e ) => {
			const d = { ArrowRight: 1, ArrowLeft: -1 }[ e.key ];
			if ( d ) {
				e.preventDefault();
				select( ( i + d + tabs.length ) % tabs.length, true );
			}
		} );
	} );
} );
