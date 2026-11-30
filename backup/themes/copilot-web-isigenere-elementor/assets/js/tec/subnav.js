/* Tecnología — subnav de sistemas (Figma 1131:36108 "Subnav sistemas (sticky al hacer scroll)").
   Las pestañas quedan fijas justo debajo del header fijo (window.fsHeaderOffset() de motion.js; --fs-header-h en el CSS)
   mientras se recorren los sistemas 01–03 y se marca la del sistema visible. Al terminar el sistema 03 la banda sube
   empujada por el final de la sección y se esconde detrás del header (no desaparece de golpe).
   Sin dependencias; si no hay subnav en la página no hace nada. */
( function () {
	const wrap = document.querySelector( '.fs-tec-subnav' );
	if ( ! wrap ) return;
	const bar = wrap.querySelector( '.fs-tec-subnav__tabs' );
	const tabs = [ ...bar.querySelectorAll( '.fs-tec-tab' ) ];
	const targets = tabs.map( ( t ) => {
		const a = t.querySelector( 'a[href^="#"]' );
		return a ? document.getElementById( a.getAttribute( 'href' ).slice( 1 ) ) : null;
	} );
	const last = targets.filter( Boolean ).pop();
	bar.classList.add( 'is-ready' );

	// Alto que tapa el header fijo (incluye la barra de admin si está fija)
	const offset = () => {
		if ( window.fsHeaderOffset ) return window.fsHeaderOffset();
		const admin = document.getElementById( 'wpadminbar' );
		return admin && getComputedStyle( admin ).position === 'fixed' ? admin.offsetHeight : 0;
	};
	// Banda fija = pestañas (alto del contenedor) + 12 arriba y 12 abajo (padding de .is-stuck en tec-agua.css)
	const PAD = 12;
	const stuckH = () => wrap.offsetHeight + 2 * PAD;
	const setActive = ( i ) => tabs.forEach( ( t, j ) => t.classList.toggle( 'is-active', j === i ) );

	let ticking = false;
	let prevKey = '0';
	const update = () => {
		ticking = false;
		const top = offset();
		const h = stuckH();
		// Se fija cuando las pestañas llegan a 12px del header: quedan exactamente donde estaban (sin salto)
		const start = wrap.getBoundingClientRect().top - PAD - top;
		const endBottom = last ? last.getBoundingClientRect().bottom - top : Infinity;
		const stuck = start < 0 && endBottom > 0;
		bar.classList.toggle( 'is-stuck', stuck );
		if ( stuck ) {
			bar.style.top = top + 'px';
			// Al final del sistema 03 la banda sube con la sección y queda detrás del header
			const push = Math.min( 0, Math.round( endBottom - h ) );
			bar.style.translate = push ? '0 ' + push + 'px' : '';
		} else {
			bar.style.top = '';
			bar.style.translate = '';
		}
		// Sistema activo: el último cuyo inicio ya pasó por debajo de la banda
		let active = 0;
		targets.forEach( ( el, i ) => {
			if ( el && el.getBoundingClientRect().top - top - h - 40 <= 0 ) active = i;
		} );
		setActive( active );
		// En mobile la fila desliza: llevar la pestaña activa a la vista (también al volver a su lugar arriba)
		const key = active + ( stuck ? 's' : '' );
		if ( key !== prevKey && bar.scrollWidth > bar.clientWidth ) {
			const t = tabs[ active ];
			if ( t.offsetLeft < bar.scrollLeft || t.offsetLeft + t.offsetWidth > bar.scrollLeft + bar.clientWidth ) {
				bar.scrollTo( { left: t.offsetLeft - 20, behavior: 'smooth' } );
			}
		}
		prevKey = key;
	};
	const onScroll = () => {
		if ( ! ticking ) {
			ticking = true;
			requestAnimationFrame( update );
		}
	};
	window.addEventListener( 'scroll', onScroll, { passive: true } );
	window.addEventListener( 'resize', onScroll );
	window.addEventListener( 'load', onScroll );
	// El header se achica al bajar (97 → 84 en desktop): seguirlo mientras cambia de alto
	const nav = document.querySelector( 'header.wp-block-template-part .fs-nav' );
	if ( nav && 'ResizeObserver' in window ) new ResizeObserver( onScroll ).observe( nav );

	// Al saltar a un sistema: dejarlo 24px debajo de la banda fija (que a su vez queda debajo del header)
	tabs.forEach( ( t, i ) => {
		const a = t.querySelector( 'a' );
		if ( ! a || ! targets[ i ] ) return;
		a.addEventListener( 'click', ( e ) => {
			e.preventDefault();
			const y = targets[ i ].getBoundingClientRect().top + window.scrollY - offset() - stuckH() - 24;
			const reduce = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
			window.scrollTo( { top: y, behavior: reduce ? 'auto' : 'smooth' } );
			history.replaceState( null, '', a.getAttribute( 'href' ) );
		} );
	} );
	// motion.js (que define fsHeaderOffset) corre después de este script: primera medición en el próximo cuadro
	requestAnimationFrame( update );
} )();
