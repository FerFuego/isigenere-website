// Panel "Ficha técnica y galería" en el editor del Proyecto (ISI-028). Sin build: JS plano.
// Edita la meta registrada en inc/pdet.php (show_in_rest): cliente, ubicación, tecnología flotante y galería (IDs de la biblioteca).
// Los demás datos de la ficha (potencia, cuerpo de agua, uso, año) están en el panel "Datos del proyecto" (inc/proy-ficha-editor.js).
( function ( wp ) {
	const el = wp.element.createElement;
	const { PanelRow, TextControl, Button } = wp.components;
	const Panel = ( wp.editor && wp.editor.PluginDocumentSettingPanel ) || ( wp.editPost && wp.editPost.PluginDocumentSettingPanel );
	const MediaUpload = ( wp.blockEditor && wp.blockEditor.MediaUpload ) || ( wp.editor && wp.editor.MediaUpload );

	const Miniatura = ( { id } ) => {
		const media = wp.data.useSelect( ( s ) => s( 'core' ).getMedia( id ), [ id ] );
		const src = media && ( ( media.media_details && media.media_details.sizes && media.media_details.sizes.thumbnail && media.media_details.sizes.thumbnail.source_url ) || media.source_url );
		return el( 'span', { style: { display: 'inline-block', width: 56, height: 40, borderRadius: 4, overflow: 'hidden', background: '#eee' } },
			src ? el( 'img', { src, alt: '', style: { width: '100%', height: '100%', objectFit: 'cover', display: 'block' } } ) : null
		);
	};

	const Ficha = () => {
		const type = wp.data.useSelect( ( s ) => s( 'core/editor' ).getCurrentPostType(), [] );
		const [ meta, setMeta ] = wp.coreData.useEntityProp( 'postType', 'proyecto', 'meta' );
		if ( 'proyecto' !== type || ! meta ) return null;
		const set = ( k ) => ( v ) => setMeta( { ...meta, [ k ]: v } );
		const row = ( c ) => el( PanelRow, null, c );
		const galeria = Array.isArray( meta.fs_pdet_galeria ) ? meta.fs_pdet_galeria : [];

		return el( Panel, { name: 'fs-pdet-ficha', title: 'Ficha técnica y galería', initialOpen: true },
			row( el( TextControl, { label: 'Cliente', value: meta.fs_pdet_cliente || '', onChange: set( 'fs_pdet_cliente' ), help: 'Ej.: Canal de Isabel II' } ) ),
			row( el( TextControl, { label: 'Ubicación', value: meta.fs_pdet_ubicacion || '', onChange: set( 'fs_pdet_ubicacion' ), help: 'Ej.: Torrelaguna' } ) ),
			row( el( TextControl, { label: 'Tecnología flotante', value: meta.fs_pdet_tecnologia || '', onChange: set( 'fs_pdet_tecnologia' ), help: 'Ej.: Isifloating. Vacío = la fila no aparece.' } ) ),
			row( el( TextControl, { label: 'Coordenadas del mapa', value: meta.fs_pdet_coordenadas || '', onChange: set( 'fs_pdet_coordenadas' ), help: 'Latitud, longitud con punto decimal (en Google Maps: clic derecho sobre el lugar → copiar las coordenadas). Ej.: 40.821211, -3.565169. Vacío = se muestra la imagen del bloque Ubicación.' } ) ),
			el( 'div', { style: { width: '100%', marginTop: 8 } },
				el( 'p', { style: { margin: '0 0 6px', fontWeight: 500 } }, 'Galería (' + galeria.length + ' fotos)' ),
				el( 'p', { style: { margin: '0 0 8px', color: '#757575', fontSize: 12 } }, 'La primera es la foto grande al entrar; el orden se elige en la ventana de la galería. Si está vacía se usa la imagen destacada.' ),
				el( 'div', { style: { display: 'flex', flexWrap: 'wrap', gap: 6, marginBottom: 8 } }, galeria.map( ( id, i ) => el( Miniatura, { key: i + '-' + id, id } ) ) ),
				MediaUpload ? el( MediaUpload, {
					allowedTypes: [ 'image' ],
					multiple: true,
					gallery: true,
					value: galeria,
					onSelect: ( items ) => set( 'fs_pdet_galeria' )( ( items || [] ).map( ( m ) => m.id ) ),
					render: ( { open } ) => el( 'div', { style: { display: 'flex', gap: 8 } },
						el( Button, { variant: 'secondary', onClick: open }, galeria.length ? 'Editar galería' : 'Elegir fotos' ),
						galeria.length ? el( Button, { variant: 'tertiary', isDestructive: true, onClick: () => set( 'fs_pdet_galeria' )( [] ) }, 'Vaciar' ) : null
					),
				} ) : null
			)
		);
	};

	wp.plugins.registerPlugin( 'fs-pdet-ficha', { render: Ficha } );
} )( window.wp );
