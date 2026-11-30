/* FAQs — ajustes de la capa común de animación (assets/js/motion.js + motion.css) para esta página.
   Corre ANTES de motion.js (inc/faqs.php lo encola antes que los scripts comunes) y después de faqs.js (filtros):
   marca lo que entra entero y sus variantes; motion.js hace el resto (título, bajada y buscador suben escalonados).
   La lista la revela este script con window.fsReveal (motion.js): el escalonado de motion.js es por hermanos
   (de la 6.ª pregunta en adelante, todas esperarían 550 ms) y acá va por tanda, en el orden en que aparecen en pantalla.
   Al elegir otra categoría, las preguntas que quedan vuelven a entrar; al buscar, solo las que aparecen (escribir no
   hace parpadear las que ya estaban). Efectos propios (barra del filtro, buscador, sin resultados): sections/faqs-preguntas.css. */
( () => {
	const sec = document.querySelector( 'main .fs-faqs-preguntas' );
	if ( ! sec ) return;
	const root = document.documentElement;
	if ( root.classList.contains( 'fs-anim' ) ) return; // motion.js ya corrió: quedan sus valores por defecto
	const anim = 'IntersectionObserver' in window && ! matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	const lista = sec.querySelector( '.fs-faqs-preguntas__lista' );
	const filtros = sec.querySelector( '.fs-faqs-preguntas__filtros' );
	const buscar = sec.querySelector( '.fs-faqs-preguntas__buscar' );

	// ---------- Cabecera ----------
	// Filtros: la fila entra entera (en mobile desliza en horizontal: un translate en cada filtro quedaría recortado)
	// y después la barra del activo se dibuja de izquierda a derecha.
	if ( filtros ) filtros.classList.add( 'fs-reveal' );
	// Buscador: línea verde que crece al enfocar (desktop; en mobile, la píldora se marca con un halo)
	if ( buscar ) buscar.classList.add( 'fs-field-fx' );
	// Al elegir otra categoría, la barra del nuevo activo se dibuja (la primera vez ya entra con la fila)
	sec.addEventListener( 'fs-faqs:filtrado', ( e ) => { if ( e.detail && e.detail.motivo === 'filtro' ) sec.classList.add( 'fs-faqs-cambio' ); } );

	// ---------- Lista de preguntas ----------
	if ( ! lista ) return;
	lista.classList.add( 'fs-no-reveal' );
	const items = [ ...lista.querySelectorAll( ':scope > .fs-faq__item' ) ];
	items.forEach( ( it ) => it.classList.add( 'fs-reveal' ) );
	if ( ! anim ) return;
	const visible = ( it ) => ! it.classList.contains( 'is-oculta' );

	// Entran con window.fsReveal (motion.js): escalonadas por tanda, las que entran juntas de arriba abajo, 70 ms entre
	// una y otra (tope 7). Volver a entrar es llamarla de nuevo: se reinician sin transición y entran al llegar a ellas
	// (las que ya están en pantalla, enseguida y escalonadas).
	const tanda = { tanda: true, tope: 7 };
	document.addEventListener( 'DOMContentLoaded', () => {
		window.fsReveal( items, tanda );
		let antes = new Set( items.filter( visible ) );
		sec.addEventListener( 'fs-faqs:filtrado', ( e ) => {
			const ahora = items.filter( visible );
			window.fsReveal( e.detail && e.detail.motivo === 'busqueda' ? ahora.filter( ( it ) => ! antes.has( it ) ) : ahora, tanda );
			antes = new Set( ahora );
		} );
	} );
} )();
