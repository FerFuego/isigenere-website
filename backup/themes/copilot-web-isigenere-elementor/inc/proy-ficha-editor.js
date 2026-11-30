// Panel "Datos del proyecto" en el editor del tipo de contenido Proyecto (ISI-017). Sin build: JS plano.
// Edita la meta registrada en inc/proy.php (show_in_rest). País y sector van en sus paneles de taxonomía; la foto, en "Imagen destacada";
// la posición en "Todos los proyectos", en "Atributos → Orden". Las opciones de Uso y Unidad se gestionan en Proyectos → Uso y Unidades.
( function ( wp ) {
	const el = wp.element.createElement;
	const { PanelRow, TextControl, SelectControl, __experimentalNumberControl: NumberControl } = wp.components;
	const Panel = ( wp.editor && wp.editor.PluginDocumentSettingPanel ) || ( wp.editPost && wp.editPost.PluginDocumentSettingPanel );
	const opt = ( list, current ) => {
		const items = Array.isArray( list ) ? [ ...list ] : [];
		if ( current && ! items.includes( current ) ) {
			items.push( current );
		}
		return items.map( ( v ) => ( { label: v || '—', value: v } ) );
	};

	const cfg = window.fsProyEditorOpts || {};
	const usosList = [ '', ...( Array.isArray( cfg.usos ) && cfg.usos.length ? cfg.usos : [ 'Autoconsumo', 'Conectada a red', 'Self-consumption', 'Grid-connected' ] ) ];
	const unidadesList = Array.isArray( cfg.unidades ) && cfg.unidades.length ? cfg.unidades : [ 'kW', 'MW', 'MWp', 'MWdc' ];

	const Datos = () => {
		const type = wp.data.useSelect( ( s ) => s( 'core/editor' ).getCurrentPostType(), [] );
		const [ meta, setMeta ] = wp.coreData.useEntityProp( 'postType', 'proyecto', 'meta' );
		if ( 'proyecto' !== type || ! meta ) return null;
		const set = ( k ) => ( v ) => setMeta( { ...meta, [ k ]: v } );
		const row = ( c ) => el( PanelRow, null, c );
		const Num = NumberControl || TextControl;
		const usoVal = meta.fs_proy_uso || '';
		const unidadVal = meta.fs_proy_unidad || 'MW';
		return el( Panel, { name: 'fs-proy-datos', title: 'Datos del proyecto', initialOpen: true },
			row( el( TextControl, { label: 'Año', value: meta.fs_proy_anio || '', onChange: set( 'fs_proy_anio' ), help: 'Ej.: 2026' } ) ),
			row( el( TextControl, { label: 'Tipo de cuerpo de agua', value: meta.fs_proy_cuerpo || '', onChange: set( 'fs_proy_cuerpo' ), help: 'Ej.: Balsa de riego / Irrigation pond, Embalse / Reservoir, Cantera / Quarry, Lago / Lake' } ) ),
			row( el( SelectControl, { label: 'Uso', value: usoVal, options: opt( usosList, usoVal ), onChange: set( 'fs_proy_uso' ), help: 'Configurable en Proyectos → Uso y Unidades' } ) ),
			row( el( TextControl, { label: 'Potencia', value: meta.fs_proy_potencia || '', onChange: set( 'fs_proy_potencia' ), help: 'Número con coma o punto decimal. Ej.: 5,0 (ES) o 5.0 (EN)' } ) ),
			row( el( SelectControl, { label: 'Unidad', value: unidadVal, options: opt( unidadesList, unidadVal ), onChange: set( 'fs_proy_unidad' ), help: 'Configurable en Proyectos → Uso y Unidades' } ) ),
			row( el( Num, {
				label: 'Posición en "Proyectos destacados"',
				help: '0 = no aparece en el carrusel. 1, 2, 3… = orden en el carrusel.',
				min: 0,
				value: String( meta.fs_proy_destacado || 0 ),
				onChange: ( v ) => setMeta( { ...meta, fs_proy_destacado: parseInt( v, 10 ) || 0 } ),
			} ) )
		);
	};

	wp.plugins.registerPlugin( 'fs-proy-datos', { render: Datos } );
} )( window.wp );
