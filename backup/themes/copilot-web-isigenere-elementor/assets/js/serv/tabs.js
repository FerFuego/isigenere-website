/* Servicios — pestañas de los 4 servicios (Figma 1131:33357 + estado "Servicios detalle" 1131:33657).
   Desktop: la banda de pestañas queda fija justo debajo del header fijo (position: sticky; top: var(--fs-header-h) en
   serv-servicios.css) mientras se recorren los servicios; este script marca la pestaña del servicio visible y lleva a cada
   servicio con scroll suave, dejándolo 9 px debajo de la banda (como en Figma).
   Mobile: la fila desliza y no es fija; se marca la activa, se la trae a la vista y el servicio queda 20 px bajo el header.
   Alto tapado arriba = window.fsHeaderOffset() (barra de admin + header fijo, de motion.js) + la banda si es sticky.
   Sin dependencias; sin pestañas en la página no hace nada. */
( function () {
	const wrap = document.querySelector( '.fs-serv-tabs' );
	if ( ! wrap ) return;
	const bar = wrap.querySelector( '.fs-serv-tabs__bar' );
	const tabs = [ ...bar.querySelectorAll( '.fs-serv-tab' ) ];
	const links = tabs.map( ( t ) => t.querySelector( 'a[href^="#"]' ) );
	const targets = links.map( ( a ) => ( a ? document.getElementById( decodeURIComponent( a.getAttribute( 'href' ).slice( 1 ) ) ) : null ) );
	bar.classList.add( 'is-ready' );

	const sticky = () => getComputedStyle( wrap ).position === 'sticky';
	const adminBar = () => {
		const el = document.getElementById( 'wpadminbar' );
		return el && getComputedStyle( el ).position === 'fixed' ? el.offsetHeight : 0;
	};
	// Header fijo (incluye la barra de admin). motion.js carga después: hasta entonces, solo la barra de admin.
	const header = () => ( typeof window.fsHeaderOffset === 'function' ? window.fsHeaderOffset() : adminBar() );
	// Banda compacta (ISE-045): arriba se ven las pestañas completas; cuando la banda queda fija (su lugar en el flujo ya
	// pasó por debajo del header) se le pone .is-compacta (una fila: número + nombre, sin bajada; serv-servicios.css) y se
	// le suma margin-bottom = lo que se achicó, para que lo de abajo no salte. Solo desktop (en mobile no es sticky).
	let compacta = false;
	const lugarNatural = () => {
		const prev = wrap.previousElementSibling;
		const cs = getComputedStyle( wrap );
		if ( prev ) return prev.getBoundingClientRect().bottom + Math.max( parseFloat( getComputedStyle( prev ).marginBottom ) || 0, parseFloat( cs.marginTop ) || 0 );
		const parent = wrap.parentElement;
		return parent.getBoundingClientRect().top + ( parseFloat( getComputedStyle( parent ).paddingTop ) || 0 ) + ( parseFloat( cs.marginTop ) || 0 );
	};
	const setCompacta = ( on ) => {
		if ( on === compacta ) return;
		compacta = on;
		if ( on ) {
			const alto = wrap.offsetHeight;
			// El margen de abajo colapsa con el de arriba del siguiente: se parte del mayor de los dos
			const sig = wrap.nextElementSibling;
			const base = Math.max( parseFloat( getComputedStyle( wrap ).marginBottom ) || 0, sig ? parseFloat( getComputedStyle( sig ).marginTop ) || 0 : 0 );
			wrap.classList.add( 'is-compacta' );
			wrap.style.marginBottom = base + alto - wrap.offsetHeight + 'px';
		} else {
			wrap.classList.remove( 'is-compacta' );
			wrap.style.marginBottom = '';
		}
	};
	const revisarCompacta = () => setCompacta( sticky() && window.matchMedia( '(min-width: 750px)' ).matches && lugarNatural() < header() - 0.5 );
	// Alto de la banda ya compacta (la que tapa al llegar a un servicio): se mide poniendo la clase un instante
	const altoCompacta = () => {
		if ( compacta ) return wrap.offsetHeight;
		wrap.classList.add( 'is-compacta' );
		const h = wrap.offsetHeight;
		wrap.classList.remove( 'is-compacta' );
		return h;
	};
	// Alto que tapa arriba: header fijo + la banda fija (solo cuando es sticky)
	const covered = () => header() + ( sticky() ? ( window.matchMedia( '(min-width: 750px)' ).matches ? altoCompacta() : wrap.offsetHeight ) : 0 );

	let current = -1;
	const setActive = ( i ) => {
		if ( i === current ) return;
		current = i;
		tabs.forEach( ( t, j ) => t.classList.toggle( 'is-active', j === i ) );
		// Fila que desliza (mobile): traer la activa a la vista sin mover la página
		if ( bar.scrollWidth > bar.clientWidth ) {
			const t = tabs[ i ];
			if ( t.offsetLeft < bar.scrollLeft || t.offsetLeft + t.offsetWidth > bar.scrollLeft + bar.clientWidth ) {
				bar.scrollTo( { left: t.offsetLeft - bar.offsetLeft, behavior: 'smooth' } );
			}
		}
	};

	let ticking = false;
	const update = () => {
		ticking = false;
		revisarCompacta();
		const line = covered() + 40;
		let active = 0;
		targets.forEach( ( el, i ) => {
			if ( el && el.getBoundingClientRect().top <= line ) active = i;
		} );
		setActive( active );
	};
	const onScroll = () => {
		if ( ! ticking ) {
			ticking = true;
			requestAnimationFrame( update );
		}
	};
	window.addEventListener( 'scroll', onScroll, { passive: true } );
	window.addEventListener( 'resize', onScroll );

	// Destino: el servicio queda 9 px debajo de la banda fija (Figma) o 20 px debajo del header en mobile
	const destino = ( el ) => Math.round( el.getBoundingClientRect().top + window.scrollY - covered() - ( sticky() ? 9 : 20 ) );
	// Fin del scroll suave (scrollend donde existe; si no, 150 ms sin eventos de scroll)
	const alTerminar = ( fn ) => {
		if ( 'onscrollend' in window ) {
			window.addEventListener( 'scrollend', fn, { once: true } );
			return;
		}
		let t = setTimeout( fin, 150 );
		function quieto() { clearTimeout( t ); t = setTimeout( fin, 150 ); }
		function fin() { window.removeEventListener( 'scroll', quieto ); fn(); }
		window.addEventListener( 'scroll', quieto, { passive: true } );
	};

	links.forEach( ( a, i ) => {
		const el = targets[ i ];
		if ( ! a || ! el ) return;
		a.addEventListener( 'click', ( e ) => {
			e.preventDefault();
			const behavior = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ? 'auto' : 'smooth';
			const y = destino( el );
			history.replaceState( null, '', a.getAttribute( 'href' ) );
			if ( Math.abs( y - window.scrollY ) < 1 ) return;
			window.scrollTo( { top: y, behavior } );
			// El header se achica al bajar (97 → 84, transición de .35 s): si cambió de alto durante el viaje, el destino
			// se corre unos px; al terminar se ajusta (solo si la diferencia es chica: no pelea con un scroll del usuario).
			alTerminar( () => setTimeout( () => {
				const y2 = destino( el );
				const d = Math.abs( y2 - window.scrollY );
				if ( d >= 1 && d <= 24 ) window.scrollTo( { top: y2, behavior } );
			}, 450 ) );
		} );
	} );

	// Llegada con ancla (/servicios/#fabricacion-y-suministro): el navegador salta con el header todavía alto (97) y después
	// se achica (84); una vez asentado se ajusta para que el servicio quede igual que al tocar la pestaña.
	const desdeAncla = targets.find( ( el ) => el && location.hash && el.id === decodeURIComponent( location.hash.slice( 1 ) ) );
	if ( desdeAncla ) {
		const ajustar = () => setTimeout( () => {
			const d = Math.abs( destino( desdeAncla ) - window.scrollY );
			if ( d >= 1 && d <= 24 ) window.scrollTo( { top: destino( desdeAncla ), behavior: 'auto' } );
		}, 500 );
		if ( document.readyState === 'complete' ) ajustar();
		else window.addEventListener( 'load', ajustar, { once: true } );
	}
	update();
} )();
