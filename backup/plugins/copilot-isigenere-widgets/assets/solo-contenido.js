/**
 * Editor de Elementor recortado para el rol Editor (el cliente): solo contenido. Lo carga includes/solo-contenido.php
 * únicamente para quien no puede edit_theme_options. La garantía real es el candado del servidor (mismo archivo PHP):
 * esto es la experiencia — que no aparezca ni se pueda intentar lo que igual no se guardaría.
 *
 * - Comandos de estructura bloqueados (crear, borrar, mover, duplicar, pegar, pegar estilo, resetear, importar, vaciar),
 *   Site Settings y Navegador. Filas de repeaters: solo en los que la lista blanca marca 'libres'.
 * - Cambios de ajustes: solo claves de la lista blanca (fsSoloContenido.editable, de includes/editable.php).
 * - Panel: sin pestañas Estilo/Avanzado; en Contenido, solo los controles editables (y sus secciones).
 *
 * Modo 'listas' (administradores del cliente, no de la agencia): editor completo; solo las listas fijas de los widgets
 * propios quedan sin Añadir/Duplicar/Eliminar/Reordenar (botones ocultos y comandos bloqueados). En los dos modos cada
 * lista fija lleva un rótulo que lo explica.
 */
/* global $e, elementor, fsSoloContenido */
( () => {
	const mapa = ( window.fsSoloContenido && window.fsSoloContenido.editable ) || {};
	const modo = ( window.fsSoloContenido && window.fsSoloContenido.modo ) || 'contenido';
	const LOG = ( ...a ) => window.console && console.info( '[solo contenido]', ...a );

	// Lista blanca normalizada: tipo → { simples: Set, repeaters: { clave: { campos: Set, libres } } }
	const reglas = ( tipo ) => {
		const r = { simples: new Set(), repeaters: {} };
		// Modo 'listas': solo cuentan los widgets propios (los nativos de Elementor quedan como siempre para el admin)
		if ( modo === 'listas' && ! String( tipo ).startsWith( 'fs-' ) ) return r;
		Object.entries( mapa[ tipo ] || {} ).forEach( ( [ k, v ] ) => {
			if ( typeof v === 'string' ) r.simples.add( v );
			else r.repeaters[ k ] = { campos: new Set( v.campos || [] ), libres: v.filas === 'libres' };
		} );
		return r;
	};
	const tipoDe = ( container ) => {
		const m = container && container.model;
		return m ? m.get( 'widgetType' ) || m.get( 'elType' ) : '';
	};
	// Un ajuste es editable si es una clave simple del elemento, o un campo de una fila de un repeater del elemento padre
	const ajusteEditable = ( container, clave ) => {
		if ( container.type === 'repeater' || ( container.model && ! container.model.get( 'elType' ) ) ) {
			// fila de un repeater: el widget es el primer ancestro con elType (en el medio está la colección del repeater)
			let w = container.parent;
			while ( w && ! ( w.model && w.model.get( 'elType' ) ) ) w = w.parent;
			const rp = reglas( tipoDe( w ) ).repeaters;
			return Object.values( rp ).some( ( x ) => x.campos.has( clave ) );
		}
		const r = reglas( tipoDe( container ) );
		return r.simples.has( clave ) || clave in r.repeaters;
	};

	const BLOQUEADOS = [
		'document/elements/create', 'document/elements/delete', 'document/elements/move', 'document/elements/duplicate',
		'document/elements/paste', 'document/elements/paste-area', 'document/elements/paste-style',
		'document/elements/paste-interactions', 'document/elements/reset-style', 'document/elements/reset-settings',
		'document/elements/import', 'document/elements/empty', 'panel/global/open', 'navigator/open',
	];
	const REPEATER = [ 'document/repeater/insert', 'document/repeater/remove', 'document/repeater/move', 'document/repeater/duplicate' ];
	const AJUSTES = [ 'document/elements/settings', 'document/elements/set-settings' ];

	const registrar = () => {
		const Dep = $e.modules.hookData.Dependency;
		const hook = ( comando, id, permitir ) => {
			class FsSoloContenido extends Dep {
				getCommand() { return comando; }
				getId() { return 'fs-solo-contenido-' + id; }
				getConditions() { return true; }
				apply( args ) {
					if ( permitir( args ) ) return true;
					LOG( 'bloqueado:', comando );
					return false;
				}
			}
			$e.hooks.registerDataDependency( new FsSoloContenido() );
		};
		REPEATER.forEach( ( c, i ) => hook( c, 'r' + i, ( args ) => {
			const cs = args.containers || ( args.container ? [ args.container ] : [] );
			return cs.length > 0 && cs.every( ( c2 ) => {
				const rp = reglas( tipoDe( c2 ) ).repeaters[ args.name ];
				// Editor: solo las listas declaradas libres. Admin del cliente: todo salvo las listas fijas declaradas.
				return modo === 'listas' ? ! rp || rp.libres : !! ( rp && rp.libres );
			} );
		} ) );
		if ( modo === 'listas' ) return;
		BLOQUEADOS.forEach( ( c, i ) => hook( c, 'b' + i, () => false ) );
		AJUSTES.forEach( ( c, i ) => hook( c, 's' + i, ( args ) => {
			const cs = args.containers || ( args.container ? [ args.container ] : [] );
			const claves = Object.keys( args.settings || {} );
			return cs.every( ( c2 ) => claves.every( ( k ) => ajusteEditable( c2, k ) ) );
		} ) );
	};

	// Panel: estilo armado al abrir cada elemento (los controles se dibujan recién al abrir su sección)
	const estilo = document.createElement( 'style' );
	estilo.id = 'fs-solo-contenido-panel';
	document.head.appendChild( estilo );
	const panel = ( panelView, model ) => {
		const tipo = model.get( 'widgetType' ) || model.get( 'elType' );
		const r = reglas( tipo );
		const ajustes = model.get( 'settings' );
		const css = [];
		// Cada lista fija, por separado (un widget puede tener una libre y otra fija): sin botones de filas y con rótulo
		Object.entries( r.repeaters ).forEach( ( [ k, x ] ) => {
			if ( x.libres ) return;
			const sel = `#elementor-controls .elementor-control-${ CSS.escape( k ) }`;
			const filas = ajustes && ajustes.get( k );
			const n = filas && filas.length ? ` (${ filas.length } elementos)` : '';
			const texto = `Lista fija${ n }: se editan los textos e imágenes de cada elemento. El número y el orden los marca el diseño de la sección; para cambiarlos, contactar con la agencia.`;
			css.push(
				[ '.elementor-repeater-add', '.elementor-repeater-tool-remove', '.elementor-repeater-tool-duplicate', '.elementor-repeater-row-handle-sortable' ]
					.map( ( b ) => `${ sel } ${ b }` ).join( ', ' ) + ' { display: none !important; }',
				`${ sel } > .elementor-control-content::after { content: ${ JSON.stringify( texto ) }; display: block; margin-top: 10px; padding: 8px 10px; border: 1px solid #d5e6cb; border-radius: 4px; background: #f3f8ef; color: #3f444b; font-size: 11px; line-height: 1.5; }`
			);
		} );
		if ( modo === 'contenido' ) {
			const controles = ( elementor.getElementData( model ) || {} ).controls || {};
			const visibles = new Set( [ ...r.simples, ...Object.keys( r.repeaters ) ] );
			Object.values( r.repeaters ).forEach( ( x ) => x.campos.forEach( ( c ) => visibles.add( c ) ) );
			[ ...visibles ].forEach( ( k ) => controles[ k ] && controles[ k ].section && visibles.add( controles[ k ].section ) );
			const no = [ ...visibles ].map( ( k ) => `:not(.elementor-control-${ CSS.escape( k ) })` ).join( '' );
			css.push( `#elementor-controls .elementor-control${ no } { display: none !important; }` );
			if ( ! visibles.size ) {
				css.push( '#elementor-panel-page-editor::before { content: "Esta parte es de diseño: no tiene contenido para editar. Elige un texto, una imagen o un botón."; display: block; padding: 20px; font-size: 13px; line-height: 1.5; }' );
			}
		}
		estilo.textContent = css.join( '\n' );
	};

	// Barra superior: los botones que no van se ocultan por su etiqueta, también traducida (la barra es React, sin ids)
	const barra = () => {
		const t = ( x ) => ( window.wp && wp.i18n ? wp.i18n.__( x, 'elementor' ) : x );
		const etiquetas = [ 'Angie', 'Page Settings', 'Structure', 'Finder', "What's New" ];
		const sel = [ ...new Set( etiquetas.flatMap( ( x ) => [ x, t( x ) ] ) ) ]
			.map( ( x ) => `#elementor-editor-wrapper-v2 [aria-label="${ CSS.escape( x ) }"]` ).join( ', ' );
		const st = document.createElement( 'style' );
		st.id = 'fs-solo-contenido-barra';
		st.textContent = sel + ' { display: none !important; }';
		document.head.appendChild( st );
	};

	let iniciado = false;
	const iniciar = () => {
		if ( iniciado ) return;
		iniciado = true;
		registrar();
		if ( modo === 'contenido' ) barra();
		[ 'widget', 'container', 'section', 'column' ].forEach( ( t ) => elementor.hooks.addAction( 'panel/open_editor/' + t, panel ) );
		LOG( 'activo, modo', modo );
	};
	// El script va después de editor.js: elementor y $e ya existen (si no, se espera el evento de jQuery de Elementor)
	if ( window.elementor && window.$e && $e.hooks ) iniciar();
	else window.jQuery( window ).on( 'elementor/init', iniciar );
} )();
