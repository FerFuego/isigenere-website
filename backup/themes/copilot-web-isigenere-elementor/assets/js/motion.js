// Animación e interacción del sitio (ver assets/css/motion.css). Capa común para todas las páginas:
// header fijo que se achica, botones y links con flecha, aparición al hacer scroll, hero, contadores, FAQ animada.
// Copiado del sitio de referencia (block theme) con los selectores adaptados a Elementor: el header fijo es
// header.fs-site-header (header.php del tema hijo), los botones .elementor-button y los widgets de botón/imagen
// (.elementor-widget-button / -image) cuentan como los .wp-block-buttons / figure de la referencia. Las animaciones de
// entrada de Elementor no se usan (ninguna página las configura): toda la animación es esta capa.
// Lo propio de cada página se resuelve con clases en su markup/CSS: .fs-no-reveal (no animar ese elemento ni lo de
// adentro), .fs-reveal--zoom / --izq / --der / --fade (otra entrada), .fs-count (contador), .fs-btn-fx (botón),
// .fs-field-fx (campo), .fs-hero-like (hero marcado a mano, ver abajo). API para scripts de página:
// window.fsHeaderOffset() = alto tapado por el header fijo.
// window.fsReveal( els, opciones ) = entrada al hacer scroll para lo que una página revela por su cuenta (grillas
// "__cards", bloques escalonados por tanda) y lo que se agrega o se vuelve a mostrar después de cargar ("Cargar más", lo
// que queda al filtrar). els: un elemento o una lista. Marca .fs-reveal (con la variante opciones.variante, o --fade si
// el elemento tiene transform propio; no se toca si ya trae una), envuelve la "→" de sus links y lo observa: entra (.in)
// al llegar a él, al llegar al fondo o a los 9 s (red de seguridad). Lo que ya había entrado se reinicia sin transición
// (.fs-reveal-reinicio) y vuelve a entrar. Un .fs-no-reveal no se marca: entra él (.in) y con él sus .fs-reveal.
// Opciones: tanda (--fs-i = orden dentro de lo que entra junto; tope: por defecto 5; desde: el --fs-i del primero de la
// primera tanda, para seguir al hero), ahora (lo que ya se ve entra enseguida aunque asome apenas). Cada llamada es un
// grupo propio. Lo registrado antes de que arranque la página (ver Estado inicial) arranca junto con el hero. Los scripts
// encolados antes que motion.js la llaman en el DOMContentLoaded de document (motion.js, defer, ya corrió). Sin animación
// solo envuelve las flechas.
// Hero: la primera .fs-section de main con "hero" en la clase, más los contenedores marcados a mano con .fs-hero-like
// (páginas que arrancan con un h1 sin sección hero, cabeceras de fichas). Al cargar, todos entran igual: el contenido
// escalonado (.fs-hero-in, --fs-i) y la foto de fondo con zoom (.fs-hero-bg); .fs-cargado en el contenedor lo dispara.
// En un .fs-hero-like, lo que entra son sus .fs-hero-item (en el orden del documento) o, si no hay, lo mismo que en el
// hero (h1, h2, p, botones, figuras, nav); la foto es su .fs-hero-bg o, si no hay, la que ocupa ≥ 60 % del ancho. Esas
// piezas no entran con el scroll; el resto del contenedor, sí. Las clases se ponen antes de que corra motion.js
// (markup o script de página encolado antes); sin html.fs-anim no hacen nada.
// Estado inicial: html.fs-anim (lo animable) y html.fs-anim-ini (todas las transiciones anuladas) se ponen antes de leer
// cualquier estilo; fs-anim-ini se saca en el DOMContentLoaded de window, después de que los scripts de página marcaron
// lo suyo (en el de document): lo que arranca oculto se oculta de golpe, sin pasar de 1 a 0, y las entradas parten de 0.
( () => {
	const root = document.documentElement;
	const reduce = matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	const anim = 'IntersectionObserver' in window && ! reduce;
	const header = document.querySelector( 'header.fs-site-header' );
	const topbar = header && header.querySelector( '.fs-topbar' );
	const nav = header && header.querySelector( '.fs-nav' );
	if ( anim ) root.classList.add( 'fs-anim', 'fs-anim-ini' );

	// ---------- Header fijo ----------
	const adminBar = () => { const b = document.getElementById( 'wpadminbar' ); return b && getComputedStyle( b ).position === 'fixed' ? b.offsetHeight : 0; };
	window.fsHeaderOffset = () => adminBar() + ( nav ? nav.offsetHeight : 0 );
	const medir = () => {
		if ( topbar ) root.style.setProperty( '--fs-topbar-h', topbar.offsetHeight + 'px' );
		root.style.setProperty( '--fs-header-h', window.fsHeaderOffset() + 'px' );
	};
	let scrolled = null;
	const onScroll = () => {
		const s = window.scrollY > 40;
		if ( s !== scrolled ) { scrolled = s; root.classList.toggle( 'fs-scrolled', s ); setTimeout( medir, 400 ); }
	};
	medir(); onScroll();
	window.addEventListener( 'scroll', onScroll, { passive: true } );
	window.addEventListener( 'resize', medir );

	// ---------- Botones ----------
	const esBlanco = ( c ) => /^rgba?\(\s*255,\s*255,\s*255(,\s*1)?\s*\)$/.test( c );
	document.querySelectorAll( '.wp-block-button__link, .elementor-button, .fs-ev__submit, .fs-footer__submit, .fs-nav__cta, .fs-mnav__cta, .fs-btn-fx' ).forEach( ( b ) => {
		if ( b.closest( '.fs-no-fx' ) || b.classList.contains( 'is-inactivo' ) ) return; // inactivo: sin efecto (base.css, punto 22)
		b.classList.add( 'fs-btn-fx' );
		if ( esBlanco( getComputedStyle( b ).backgroundColor ) ) b.classList.add( 'fs-btn-fx--claro' );
	} );

	// Después de un clic con mouse o un toque, el botón / link con flecha suelta el foco: si el link es a la misma página
	// (#ancla) el navegador lo deja enfocado y el efecto de hover (:focus-visible) quedaba activo (ISE-043). Con teclado
	// (e.detail === 0) el foco se queda: es la señal de dónde está.
	document.addEventListener( 'click', ( e ) => {
		const el = e.detail ? e.target.closest( '.fs-btn-fx, .fs-link-fx' ) : null;
		if ( el ) requestAnimationFrame( () => el.blur() );
	} );

	// ---------- Links con flecha: se envuelve la "→" final ----------
	const flecha = ( a ) => {
		if ( a.classList.contains( 'fs-btn-fx' ) || a.classList.contains( 'fs-link-fx' ) || a.closest( '.fs-no-fx' ) ) return;
		const w = document.createTreeWalker( a, NodeFilter.SHOW_TEXT );
		let last = null;
		while ( w.nextNode() ) if ( w.currentNode.nodeValue.trim() ) last = w.currentNode;
		if ( ! last || ! /→\s*$/.test( last.nodeValue ) ) return;
		const i = last.nodeValue.lastIndexOf( '→' );
		const span = document.createElement( 'span' );
		span.className = 'fs-flecha';
		span.textContent = '→';
		const resto = last.splitText( i );
		resto.nodeValue = resto.nodeValue.slice( 1 );
		resto.parentNode.insertBefore( span, resto );
		a.classList.add( 'fs-link-fx' );
		if ( getComputedStyle( a ).textDecorationLine === 'none' && ! a.querySelector( 'u, [class*="__link-txt"]' ) && ! a.matches( '.fs-proy-dcar__link, .fs-pcar__link, .fs-pdet-card__link' ) ) a.classList.add( 'fs-link-fx--sub' );
	};
	document.querySelectorAll( 'main a, .fs-footer a' ).forEach( flecha );

	// ---------- FAQ: altura animada, una abierta por lista ----------
	document.querySelectorAll( 'details.wp-block-details' ).forEach( ( d ) => {
		const s = d.querySelector( 'summary' );
		if ( ! s ) return;
		s.addEventListener( 'click', ( e ) => {
			e.preventDefault();
			const abrir = ! d.open;
			if ( abrir && d.parentElement ) {
				d.parentElement.querySelectorAll( ':scope > details[open]' ).forEach( ( o ) => { if ( o !== d ) toggle( o, false ); } );
			}
			toggle( d, abrir );
		} );
	} );
	function toggle( d, abrir ) {
		if ( reduce || ! d.animate ) { d.open = abrir; return; }
		if ( d._anim ) d._anim.cancel();
		const cs = getComputedStyle( d );
		const px = ( v ) => parseFloat( cs[ v ] ) || 0;
		const cerrado = d.querySelector( 'summary' ).offsetHeight + px( 'paddingTop' ) + px( 'paddingBottom' ) + px( 'borderTopWidth' ) + px( 'borderBottomWidth' );
		d.open = true;
		const abierto = d.offsetHeight;
		d.style.overflow = 'hidden';
		d._anim = d.animate( abrir ? [ { height: cerrado + 'px' }, { height: abierto + 'px' } ] : [ { height: abierto + 'px' }, { height: cerrado + 'px' } ], { duration: 450, easing: 'cubic-bezier(.22,.8,.24,1)' } );
		d._anim.onfinish = () => { d.open = abrir; d.style.overflow = ''; d._anim = null; };
	}

	// ---------- window.fsReveal (ver arriba): lo común; con animación se completa más abajo ----------
	const lista = ( x ) => ( x instanceof Element ? [ x ] : [ ...( x || [] ) ] );
	const flechas = ( el ) => ( el.matches( 'a' ) ? [ el ] : el.querySelectorAll( 'a' ) ).forEach( flecha );
	const mostrar = ( el ) => {
		el.classList.add( 'in' );
		if ( el.classList.contains( 'fs-no-reveal' ) ) el.querySelectorAll( '.fs-reveal' ).forEach( ( c ) => c.classList.add( 'in' ) );
	};
	window.fsReveal = ( els ) => lista( els ).forEach( ( el ) => { flechas( el ); mostrar( el ); } );

	if ( ! anim ) return;

	// ---------- Hero: primera sección de main con "hero" en la clase, y los marcados a mano (.fs-hero-like) ----------
	const hero = document.querySelector( 'main .fs-section[class*="hero"]:not(.fs-hero-like)' );
	const heroes = [ ...( hero ? [ hero ] : [] ), ...document.querySelectorAll( 'main .fs-hero-like' ) ];
	heroes.forEach( ( h ) => {
		if ( ! h.querySelector( '.fs-hero-bg' ) ) {
			const bg = h.querySelector( 'figure img, .elementor-widget-image img' );
			if ( bg && bg.getBoundingClientRect().width >= h.getBoundingClientRect().width * 0.6 ) bg.classList.add( 'fs-hero-bg' );
		}
		const propios = h.querySelectorAll( '.fs-hero-item' );
		let i = 0;
		( propios.length ? propios : h.querySelectorAll( 'h1, h2, p, .wp-block-buttons, .elementor-widget-button, figure:not(:has(.fs-hero-bg)), .elementor-widget-image:not(:has(.fs-hero-bg)), nav' ) ).forEach( ( el ) => {
			if ( el.closest( '.fs-no-reveal' ) || el.parentElement.closest( '.fs-hero-in' ) ) return;
			el.classList.add( 'fs-hero-in' );
			el.style.setProperty( '--fs-i', Math.min( i++, 8 ) );
		} );
	} );

	// ---------- Aparición al hacer scroll ----------
	const CAND = 'form, h1, h2, h3, h4, p, ul, ol, hr, figure, details, .wp-block-buttons, .elementor-widget-button, .elementor-widget-image, article, [class*="__card"], [class*="__item"], .fs-reveal';
	const items = [];
	document.querySelectorAll( 'main .fs-section, .fs-footer' ).forEach( ( sec ) => {
		if ( sec === hero || sec.classList.contains( 'fs-no-reveal' ) ) return;
		const fade = sec.classList.contains( 'fs-footer' );
		const cands = [ ...sec.querySelectorAll( CAND ) ].filter( ( el ) =>
			! el.closest( '.fs-no-reveal, .fs-hero-in' ) && ! el.querySelector( '.fs-hero-in' ) && ! el.parentElement.closest( CAND ) && el.offsetParent !== null );
		const porPadre = new Map();
		cands.forEach( ( el ) => {
			const n = porPadre.get( el.parentElement ) || 0;
			porPadre.set( el.parentElement, n + 1 );
			el.classList.add( 'fs-reveal' );
			el.style.setProperty( '--fs-i', Math.min( n, 5 ) );
			if ( fade || getComputedStyle( el ).transform !== 'none' ) el.classList.add( 'fs-reveal--fade' );
			else if ( el.tagName === 'FORM' && ! /fs-reveal--/.test( el.className ) ) el.classList.add( 'fs-reveal--zoom' );
			items.push( el );
		} );
	} );

	// ---------- Contadores 0 → valor ----------
	const fmt = ( v, dec, sep ) => {
		const s = v.toFixed( dec );
		return ',' === sep ? s.replace( '.', ',' ) : s;
	};
	const parseNum = ( raw, el ) => {
		const iComma = raw.lastIndexOf( ',' );
		const iDot = raw.lastIndexOf( '.' );
		if ( iComma > -1 && iDot > -1 ) {
			const sep = iComma > iDot ? ',' : '.';
			const dec = raw.length - ( iComma > iDot ? iComma : iDot ) - 1;
			const fin = parseFloat( ',' === sep ? raw.replace( /\./g, '' ).replace( ',', '.' ) : raw.replace( /,/g, '' ) );
			return { dec, fin, sep };
		}
		if ( iComma > -1 ) {
			const parts = raw.split( ',' );
			return parts.length === 2
				? { dec: parts[ 1 ].length, fin: parseFloat( raw.replace( ',', '.' ) ), sep: ',' }
				: { dec: 0, fin: parseFloat( raw.replace( /,/g, '' ) ), sep: ',' };
		}
		if ( iDot > -1 ) {
			const parts = raw.split( '.' );
			const isPower = !! el.closest( '.fs-pdet-cab__power, .fs-pdet-card__power, .fs-proy-lis__power, .fs-proy-dcar__power, .fs-pcar__power' );
			if ( parts.length === 2 && ( parts[ 1 ].length !== 3 || isPower ) ) {
				return { dec: parts[ 1 ].length, fin: parseFloat( raw ), sep: '.' };
			}
			return { dec: 0, fin: parseFloat( raw.replace( /\./g, '' ) ), sep: ',' };
		}
		return { dec: 0, fin: parseFloat( raw ), sep: ',' };
	};
	const contar = ( el ) => {
		// Widget Título nativo (.fs-nat): la clase va en el widget y la cifra en su <p class="elementor-heading-title">; se
		// cuenta sobre ese <p> para no borrarlo al reescribir el texto
		el = el.querySelector( ':scope > .elementor-heading-title' ) || el;
		if ( el.dataset.fsContado ) return;
		el.dataset.fsContado = 1;
		const m = el.textContent.trim().match( /^([^\d]*)([\d.,]+)(.*)$/ );
		if ( ! m ) return;
		const { dec, fin, sep } = parseNum( m[ 2 ], el );
		if ( Number.isNaN( fin ) ) return;
		const t0 = performance.now();
		const tick = ( t ) => {
			const p = Math.min( 1, ( t - t0 ) / 1800 );
			el.textContent = m[ 1 ] + fmt( fin * ( 1 - Math.pow( 1 - p, 3 ) ), dec, sep ) + m[ 3 ];
			if ( p < 1 ) requestAnimationFrame( tick );
		};
		requestAnimationFrame( tick );
	};
	const CONT = '.fs-cifras__num, .fs-pcar__power > span, .fs-count';
	const contadores = document.querySelectorAll( CONT );

	const OBS = { threshold: 0.18, rootMargin: '0px 0px -6% 0px' };
	const io = new IntersectionObserver( ( entries ) => entries.forEach( ( en ) => {
		if ( ! en.isIntersecting ) return;
		en.target.classList.add( 'in' );
		if ( en.target.matches( CONT ) ) contar( en.target );
		en.target.querySelectorAll && en.target.querySelectorAll( CONT ).forEach( contar );
		io.unobserve( en.target );
	} ), OBS );

	// ---------- window.fsReveal con animación (ver arriba) ----------
	// Cada llamada es un grupo (elementos, opciones y su observador); cada elemento queda en el último que lo registró.
	let iniciado = false;
	const pendientes = new Set(); // registrados que todavía no entraron (los toman el fondo y la red de seguridad)
	const enEspera = []; // grupos registrados antes de iniciar(): arrancan con el hero
	const entra = ( el ) => {
		el._fsReveal.io.unobserve( el );
		pendientes.delete( el );
		mostrar( el );
		el.querySelectorAll( CONT ).forEach( contar );
	};
	const entrar = ( g, els ) => {
		let n = g.primera ? g.desde : 0;
		g.primera = false;
		els.forEach( ( el ) => {
			if ( g.tanda ) el.style.setProperty( '--fs-i', Math.min( n++, g.tope ) );
			entra( el );
		} );
	};
	const arrancar = ( g ) => {
		const els = g.els.filter( ( el ) => el._fsReveal === g && pendientes.has( el ) );
		const ya = g.ahora ? els.filter( ( el ) => { const r = el.getBoundingClientRect(); return r.top < innerHeight && r.bottom > 0; } ) : [];
		if ( ya.length ) entrar( g, ya );
		els.forEach( ( el ) => { if ( ! ya.includes( el ) ) g.io.observe( el ); } );
	};
	window.fsReveal = ( els, op = {} ) => {
		const g = { els: lista( els ), tanda: !! op.tanda, tope: op.tope || 5, desde: op.desde || 0, ahora: !! op.ahora, primera: true };
		g.io = new IntersectionObserver( ( entries ) => entrar( g, entries.filter( ( en ) => en.isIntersecting ).map( ( en ) => en.target ) ), OBS );
		const reiniciar = [];
		g.els.forEach( ( el ) => {
			flechas( el );
			if ( el._fsReveal ) el._fsReveal.io.unobserve( el );
			el._fsReveal = g;
			pendientes.add( el );
			if ( ! el.classList.contains( 'fs-no-reveal' ) ) {
				el.classList.add( 'fs-reveal' );
				if ( ! /\bfs-reveal--/.test( el.className ) ) {
					if ( getComputedStyle( el ).transform !== 'none' ) el.classList.add( 'fs-reveal--fade' );
					else if ( op.variante ) el.classList.add( 'fs-reveal--' + op.variante );
				}
			}
			if ( el.classList.contains( 'in' ) ) reiniciar.push( el );
		} );
		// Lo que ya había entrado vuelve al estado inicial sin transición (.fs-reveal-reinicio en motion.css)
		if ( reiniciar.length ) {
			reiniciar.forEach( ( el ) => {
				el.classList.add( 'fs-reveal-reinicio' );
				el.classList.remove( 'in' );
				if ( el.classList.contains( 'fs-no-reveal' ) ) el.querySelectorAll( '.fs-reveal' ).forEach( ( c ) => c.classList.remove( 'in' ) );
			} );
			void document.body.offsetHeight;
			reiniciar.forEach( ( el ) => el.classList.remove( 'fs-reveal-reinicio' ) );
		}
		if ( iniciado ) requestAnimationFrame( () => requestAnimationFrame( () => arrancar( g ) ) );
		else enEspera.push( g );
	};

	// ---------- Fin del estado inicial: recién ahí arrancan el hero y las entradas ----------
	// En window corre después de todos los DOMContentLoaded de document (ahí marcan los scripts de página). Se fija el
	// estado oculto todavía sin transiciones y se devuelven: el cambio ya no transiciona (los valores no cambian).
	const iniciar = () => {
		if ( iniciado ) return;
		iniciado = true;
		void document.body.offsetHeight;
		root.classList.remove( 'fs-anim-ini' );
		requestAnimationFrame( () => requestAnimationFrame( () => {
			heroes.forEach( ( h ) => h.classList.add( 'fs-cargado' ) );
			enEspera.splice( 0 ).forEach( arrancar );
		} ) );
		items.forEach( ( el ) => io.observe( el ) );
		contadores.forEach( ( el ) => { if ( ! el.closest( '.fs-reveal' ) ) io.observe( el ); } );
	};
	// Si este script corriera fuera de orden (inyectado tarde): con la página ya cargada arranca solo; si se perdió el
	// DOMContentLoaded, el load. Mientras se ejecutan los defer readyState ya es "interactive": no sirve para decidir antes.
	if ( document.readyState === 'complete' ) setTimeout( iniciar );
	else {
		window.addEventListener( 'DOMContentLoaded', iniciar );
		window.addEventListener( 'load', iniciar );
	}
	// Al llegar al fondo, lo que quede (ej. el copyright en mobile, debajo del margen del observer) entra igual
	window.addEventListener( 'scroll', () => {
		if ( innerHeight + scrollY < document.documentElement.scrollHeight - 2 ) return;
		items.forEach( ( el ) => el.classList.add( 'in' ) );
		pendientes.forEach( entra );
	}, { passive: true } );
	// Red de seguridad: nada queda oculto
	setTimeout( () => { items.forEach( ( el ) => el.classList.add( 'in' ) ); pendientes.forEach( entra ); contadores.forEach( contar ); }, 9000 );
} )();
