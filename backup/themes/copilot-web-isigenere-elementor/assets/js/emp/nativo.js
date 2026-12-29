// Compañía con widgets NATIVOS de Elementor (piloto opción B). Solo actúa dentro de .fs-nat; la página con widgets
// propios sigue con historia.js / mvv.js tal cual. inc/emp.php lo encola ANTES de historia.js (mismo defer, en orden).
//
// 1. Historia: el carrusel nativo es contenedor .fs-emp-hcar > .fs-emp-hcar__track > hitos. Esto le pone los atributos que
//    busca historia.js (data-fs-emp-hcar, data-track) y crea los botones anterior / siguiente (no son contenido).
// 2. Logos: la clienta carga cada logo una vez (widgets Imagen en .fs-emp-marquee__half); acá se duplica la tira para el
//    bucle infinito (copia con aria-hidden, sin alt).
// 3. Misión / Visión / Valores (Pestañas anidadas): el cambio de panel, el teclado y el aria los hace Elementor; esto suma
//    lo de mvv.js: entrada escalonada del panel nuevo y, en mobile, flechas .fs-arrows que pasan de pestaña (en bucle).
( () => {
	const flecha = '<svg aria-hidden="true" focusable="false" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.5 5L12.5 10L7.5 15" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>';

	// ---------- 1. Historia ----------
	document.querySelectorAll( ':is( .fs-nat, .fs-ctl ) .fs-emp-hcar' ).forEach( ( root ) => {
		const track = root.querySelector( ':scope > .fs-emp-hcar__track' );
		if ( ! track || root.hasAttribute( 'data-fs-emp-hcar' ) ) {
			return;
		}
		root.setAttribute( 'data-fs-emp-hcar', '' );
		track.setAttribute( 'data-track', '' );
		track.tabIndex = 0;
		root.insertAdjacentHTML(
			'beforeend',
			'<button type="button" class="fs-emp-hcar__btn fs-emp-hcar__btn--prev" data-prev aria-label="' + ( document.documentElement.lang.startsWith( 'en' ) ? 'Previous milestones' : 'Hitos anteriores' ) + '" hidden>' + flecha + '</button>' +
			'<button type="button" class="fs-emp-hcar__btn fs-emp-hcar__btn--next" data-next aria-label="' + ( document.documentElement.lang.startsWith( 'en' ) ? 'Next milestones' : 'Hitos siguientes' ) + '">' + flecha + '</button>'
		);
	} );

	// ---------- 2. Logos ----------
	document.querySelectorAll( ':is( .fs-nat, .fs-ctl ) .fs-emp-marquee__track' ).forEach( ( track ) => {
		const half = track.querySelector( ':scope > .fs-emp-marquee__half' );
		if ( ! half || track.children.length > 1 ) {
			return;
		}
		const copia = half.cloneNode( true );
		copia.setAttribute( 'aria-hidden', 'true' );
		copia.removeAttribute( 'data-id' );
		copia.querySelectorAll( 'img' ).forEach( ( img ) => {
			img.dataset.alt = img.alt;
			img.alt = '';
		} );
		copia.querySelectorAll( 'a' ).forEach( ( a ) => a.setAttribute( 'tabindex', '-1' ) );
		track.appendChild( copia );
	} );

	// ---------- 3. Misión / Visión / Valores ----------
	document.querySelectorAll( ':is( .fs-nat, .fs-ctl ) .fs-emp-tabs.elementor-widget-n-tabs' ).forEach( ( root ) => {
		const tabs = Array.from( root.querySelectorAll( '.e-n-tabs-heading > .e-n-tab-title' ) );
		if ( ! tabs.length ) {
			return;
		}
		const reduce = matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
		const panelDe = ( tab ) => document.getElementById( tab.getAttribute( 'aria-controls' ) );
		const actual = () => Math.max( 0, tabs.findIndex( ( t ) => 'true' === t.getAttribute( 'aria-selected' ) ) );

		const entrar = ( panel ) => {
			if ( ! panel ) {
				return;
			}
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

		// Elementor cambia aria-selected al activar: se anima el panel que pasa a estar activo
		const obs = new MutationObserver( ( muts ) => {
			muts.forEach( ( m ) => {
				if ( 'true' === m.target.getAttribute( 'aria-selected' ) && 'true' !== m.oldValue ) {
					entrar( panelDe( m.target ) );
				}
			} );
		} );
		tabs.forEach( ( t ) => obs.observe( t, { attributes: true, attributeFilter: [ 'aria-selected' ], attributeOldValue: true } ) );

		// Flechas (mismo componente que los carruseles mobile: .fs-arrows de base.css, solo visibles en mobile)
		const nav = document.createElement( 'div' );
		nav.className = 'fs-arrows';
		const en = document.documentElement.lang.startsWith( 'en' );
		nav.innerHTML = '<button type="button" class="fs-arrow fs-arrow--prev" aria-label="' + ( en ? 'Previous tab' : 'Pestaña anterior' ) + '"></button><button type="button" class="fs-arrow fs-arrow--next" aria-label="' + ( en ? 'Next tab' : 'Pestaña siguiente' ) + '"></button>';
		root.appendChild( nav );
		nav.children[ 0 ].addEventListener( 'click', () => tabs[ ( actual() - 1 + tabs.length ) % tabs.length ].click() );
		nav.children[ 1 ].addEventListener( 'click', () => tabs[ ( actual() + 1 ) % tabs.length ].click() );
	} );
} )();
