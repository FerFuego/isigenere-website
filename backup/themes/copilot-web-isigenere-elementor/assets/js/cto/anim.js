/* Contacto — ajustes de la capa común de animación (assets/js/motion.js + motion.css) para esta página.
   Corre ANTES de motion.js (inc/cto.php lo encola antes que los scripts comunes): marca las entradas por bloque y
   sus variantes; motion.js hace el resto con esas clases. Efectos propios (cambio de pestaña, mapa, hover de
   pestañas y redes): sections/cto-*.css. Campos (fs-field-fx) y botón (fs-btn-fx): render.php del bloque cto-contacto.
   Solo se marca lo que está a la vista: motion.js ignora lo oculto y un .fs-reveal sin observar quedaría invisible. */
( () => {
	if ( ! document.querySelector( 'main .fs-cto-contacto, main .fs-cto-oficinas' ) ) return;
	const root = document.documentElement;
	if ( root.classList.contains( 'fs-anim' ) ) return; // motion.js ya corrió: quedan sus valores por defecto
	const $$ = ( sel ) => [ ...document.querySelectorAll( sel ) ].filter( ( el ) => el.getClientRects().length );
	const add = ( sel, ...cls ) => $$( sel ).forEach( ( el ) => el.classList.add( ...cls ) );
	const mobile = matchMedia( '(max-width: 749px)' ).matches;

	// ---------- Formulario por perfil ----------
	// El bloque es display: contents: sus hijos (caja con borde, pestañas, formularios) son los que entran a la grilla.
	// Desktop: la caja entra con zoom y las pestañas + el formulario escalan con ella (mismo origen: el centro de la
	// caja), como un solo panel. Mobile: no hay caja; el borde es del contenedor de formularios, que entra con zoom,
	// y las pestañas (arriba de todo) suben como el resto.
	add( 'main .fs-cto-contacto__forms', 'fs-reveal', 'fs-reveal--zoom' );
	if ( mobile ) {
		add( 'main .fs-cto-contacto__tabs', 'fs-reveal' );
	} else {
		add( 'main .fs-cto-contacto__caja', 'fs-reveal', 'fs-reveal--zoom' );
		add( 'main .fs-cto-contacto__tabs', 'fs-reveal', 'fs-reveal--zoom' );
		const caja = $$( 'main .fs-cto-contacto__caja' )[ 0 ];
		if ( caja ) {
			const c = caja.getBoundingClientRect();
			$$( 'main .fs-cto-contacto__tabs, main .fs-cto-contacto__forms' ).forEach( ( el ) => {
				const r = el.getBoundingClientRect();
				el.style.transformOrigin = ( c.left + c.width / 2 - r.left ) + 'px ' + ( c.top + c.height / 2 - r.top ) + 'px';
			} );
		}
		// Columnas enfrentadas: el texto del perfil y los datos de contacto entran desde la izquierda
		add( 'main .fs-cto-contacto__perfil > *, main .fs-cto-contacto__datos > *', 'fs-reveal--izq' );
	}

	// ---------- Nuestras oficinas ----------
	// La caja con borde es un panel: entra entera con zoom (pestañas incluidas); el mapa de la oficina activa hace
	// su propio zoom un poco después (sections/cto-oficinas.css).
	add( 'main .fs-cto-oficinas__caja', 'fs-reveal', 'fs-reveal--zoom' );
} )();
