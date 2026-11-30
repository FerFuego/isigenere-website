// Panel "Archivo del documento" en el editor del tipo de contenido Documento (ISI-023). Sin build: JS plano.
// Edita la meta `fs_doc_archivo` (ID de un adjunto de la biblioteca de medios) registrada en inc/doc.php.
// El texto de la card es el "Extracto"; la foto, la "Imagen destacada"; la etiqueta/pestaña, "Tipos de documento";
// la posición en el listado, "Atributos → Orden".
( function ( wp ) {
	const el = wp.element.createElement;
	const { Button, PanelRow, Notice } = wp.components;
	const Panel = ( wp.editor && wp.editor.PluginDocumentSettingPanel ) || ( wp.editPost && wp.editPost.PluginDocumentSettingPanel );
	const MediaUpload = wp.mediaUtils && wp.mediaUtils.MediaUpload;

	const Archivo = () => {
		const type = wp.data.useSelect( ( s ) => s( 'core/editor' ).getCurrentPostType(), [] );
		const [ meta, setMeta ] = wp.coreData.useEntityProp( 'postType', 'documento', 'meta' );
		const id = ( meta && meta.fs_doc_archivo ) || 0;
		const media = wp.data.useSelect( ( s ) => ( id ? s( 'core' ).getMedia( id, { context: 'view' } ) : null ), [ id ] );
		if ( 'documento' !== type || ! meta || ! Panel ) return null;

		const set = ( v ) => setMeta( { ...meta, fs_doc_archivo: v } );
		const name = media ? ( media.source_url || '' ).split( '/' ).pop() : '';

		return el( Panel, { name: 'fs-doc-archivo', title: 'Archivo del documento', initialOpen: true },
			el( 'p', { style: { marginTop: 0 } }, 'El PDF que abren "Ver" y "Descargar" en Documentación técnica. Se elige o se sube a la biblioteca de medios.' ),
			id && media ? el( PanelRow, null,
				el( 'a', { href: media.source_url, target: '_blank', rel: 'noopener', style: { wordBreak: 'break-all' } }, name )
			) : null,
			id && ! media ? el( PanelRow, null, el( 'span', null, 'Cargando…' ) ) : null,
			! id ? el( Notice, { status: 'warning', isDismissible: false }, 'Falta el archivo: sin él la card no muestra los botones.' ) : null,
			MediaUpload ? el( PanelRow, null,
				el( MediaUpload, {
					title: 'Archivo del documento',
					onSelect: ( m ) => set( m && m.id ? m.id : 0 ),
					value: id || undefined,
					render: ( { open } ) => el( Button, { variant: 'secondary', onClick: open }, id ? 'Cambiar archivo' : 'Elegir archivo' ),
				} ),
				id ? el( Button, { variant: 'link', isDestructive: true, onClick: () => set( 0 ) }, 'Quitar' ) : null
			) : null
		);
	};

	wp.plugins.registerPlugin( 'fs-doc-archivo', { render: Archivo } );
} )( window.wp );
