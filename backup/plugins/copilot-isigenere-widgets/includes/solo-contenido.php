<?php
/**
 * Edición "solo contenido" para quien no administra el sitio (el cliente, rol Editor) con Elementor GRATIS.
 * Elementor Pro trae "Access to edit content only" en el Role Manager; la versión gratis solo permite sacarle el editor
 * entero a un rol (core/role-manager de 4.3.5). Esto lo reemplaza en dos capas (DECISIONS: edición del cliente):
 *
 * 1. Candado en el servidor (la garantía): al guardar cualquier documento de Elementor, si el usuario no puede
 *    edit_theme_options, el árbol que se guarda es el que ya estaba (estructura, orden, tipos, diseño) y de lo nuevo solo
 *    se toman las claves de la lista blanca (includes/editable.php). Agregar, mover, duplicar o borrar elementos, pegar
 *    estilos o tocar un control de diseño no llega a la base aunque se fuerce desde la consola o por AJAX. De los ajustes
 *    del documento solo pasan título y estado. El kit (Site Settings) ya pide edit_theme_options en Elementor y los
 *    globales (colores/tipografías por REST) manage_options.
 * 2. Editor recortado (la experiencia): assets/solo-contenido.js|css, solo para ese usuario. Sin panel de widgets, sin
 *    agregar secciones, sin navegador ni Site Settings, sin pestañas Estilo/Avanzado y, en Contenido, solo los controles
 *    de la lista blanca; los comandos de estructura se bloquean (no se pueden ni intentar).
 */

defined( 'ABSPATH' ) || exit;

/** ¿Este usuario puede tocar diseño y estructura? (administrador). El resto edita solo contenido. */
function fs_puede_disenar(): bool {
	return current_user_can( 'edit_theme_options' );
}

/**
 * ¿Es un usuario de la agencia? (los que montan y diseñan páginas). Solo ellos usan Elementor sin ninguna ayuda.
 * Los administradores del cliente tienen el editor completo, pero en las listas fijas de los widgets propios no ven
 * Añadir/Duplicar/Eliminar/Reordenar y esos comandos se bloquean (el CSS de esas secciones depende de la cantidad de
 * filas). Lista ampliable con la opción o el filtro 'fs_usuarios_agencia' (user_login).
 */
function fs_es_agencia(): bool {
	$user   = wp_get_current_user();
	$logins = (array) apply_filters( 'fs_usuarios_agencia', (array) get_option( 'fs_usuarios_agencia', array( 'superadmin', 'Agency-Isigenere' ) ) );
	return $user->exists() && in_array( $user->user_login, $logins, true );
}

// ---------- 1. Candado en el servidor ----------

add_filter(
	'elementor/document/save/data',
	static function ( $data, $document ) {
		if ( fs_puede_disenar() || ! is_array( $data ) ) {
			return $data;
		}
		if ( isset( $data['settings'] ) && is_array( $data['settings'] ) ) {
			$data['settings'] = array_intersect_key( $data['settings'], array_flip( array( 'post_title', 'post_status' ) ) );
		}
		if ( isset( $data['elements'] ) && is_array( $data['elements'] ) ) {
			$fs_raw           = get_post_meta( $document->get_main_id(), '_elementor_data', true );
			$fs_old           = is_array( $fs_raw ) ? $fs_raw : ( json_decode( (string) $fs_raw, true ) ?: array() );
			$data['elements'] = fs_solo_contenido_fusionar( $fs_old, $data['elements'] );
		}
		return $data;
	},
	1000,
	2
);

/**
 * Árbol guardado + lo nuevo → árbol guardado con el contenido editable tomado de lo nuevo (por id de elemento).
 * Lo que no existe en lo guardado (elementos agregados o pegados) se descarta; lo que falta en lo nuevo (borrado) vuelve.
 */
function fs_solo_contenido_fusionar( array $old, array $new ): array {
	$by_id = array();
	$index = static function ( array $els ) use ( &$index, &$by_id ) {
		foreach ( $els as $el ) {
			if ( is_array( $el ) && isset( $el['id'] ) ) {
				$by_id[ $el['id'] ] = $el;
				$index( is_array( $el['elements'] ?? null ) ? $el['elements'] : array() );
			}
		}
	};
	$index( $new );

	$merge = static function ( array $els ) use ( &$merge, &$by_id ) {
		foreach ( $els as $i => $el ) {
			if ( ! is_array( $el ) || ! isset( $el['id'] ) ) {
				continue;
			}
			$fresh = $by_id[ $el['id'] ] ?? null;
			if ( $fresh && ( $fresh['elType'] ?? '' ) === ( $el['elType'] ?? '' ) && ( $fresh['widgetType'] ?? '' ) === ( $el['widgetType'] ?? '' ) ) {
				$el['settings'] = fs_solo_contenido_ajustes(
					is_array( $el['settings'] ?? null ) ? $el['settings'] : array(),
					is_array( $fresh['settings'] ?? null ) ? $fresh['settings'] : array(),
					fs_editable_for( $el )
				);
			}
			$el['elements'] = $merge( is_array( $el['elements'] ?? null ) ? $el['elements'] : array() );
			$els[ $i ]      = $el;
		}
		return array_values( $els );
	};
	return $merge( $old );
}

/** Ajustes guardados + nuevos → guardados con las claves editables tomadas de los nuevos. */
function fs_solo_contenido_ajustes( array $old, array $new, array $editable ): array {
	foreach ( $editable as $key => $spec ) {
		if ( is_int( $key ) ) { // clave simple
			$key = $spec;
			if ( array_key_exists( $key, $new ) ) {
				$old[ $key ] = $new[ $key ];
			} else {
				unset( $old[ $key ] ); // volvió al valor por defecto
			}
			continue;
		}
		// Repeater: filas por _id; campos editables de las nuevas; 'fijas' = mismas filas en el mismo orden que lo guardado
		$old_rows = is_array( $old[ $key ] ?? null ) ? $old[ $key ] : array();
		$new_rows = is_array( $new[ $key ] ?? null ) ? $new[ $key ] : array();
		$campos   = $spec['campos'] ?? array();
		$libres   = 'libres' === ( $spec['filas'] ?? 'fijas' );
		$old_by   = array();
		foreach ( $old_rows as $row ) {
			if ( is_array( $row ) && isset( $row['_id'] ) ) {
				$old_by[ $row['_id'] ] = $row;
			}
		}
		$new_by = array();
		foreach ( $new_rows as $row ) {
			if ( is_array( $row ) && isset( $row['_id'] ) ) {
				$new_by[ $row['_id'] ] = $row;
			}
		}
		$rows = array();
		foreach ( ( $libres ? array_keys( $new_by ) : array_keys( $old_by ) ) as $id ) {
			$base  = $old_by[ $id ] ?? array( '_id' => $id ); // fila nueva (solo 'libres'): nada más que sus campos editables
			$fresh = $new_by[ $id ] ?? null;
			if ( $fresh ) {
				foreach ( $campos as $campo ) {
					if ( array_key_exists( $campo, $fresh ) ) {
						$base[ $campo ] = $fresh[ $campo ];
					} else {
						unset( $base[ $campo ] );
					}
				}
			}
			$rows[] = $base;
		}
		$old[ $key ] = $rows;
	}
	return $old;
}

// El Editor no puede pasar una página de Elementor al editor de bloques ni al revés (cambia toda la estructura)
add_filter(
	'update_post_metadata',
	static function ( $check, $object_id, $meta_key, $meta_value ) {
		if ( '_elementor_edit_mode' === $meta_key && is_user_logged_in() && ! fs_puede_disenar() && get_post_meta( $object_id, '_elementor_edit_mode', true ) !== $meta_value ) {
			return false;
		}
		return $check;
	},
	10,
	4
);
add_filter(
	'delete_post_metadata',
	static function ( $check, $object_id, $meta_key ) {
		if ( '_elementor_edit_mode' === $meta_key && is_user_logged_in() && ! fs_puede_disenar() ) {
			return false;
		}
		return $check;
	},
	10,
	3
);

// ---------- 2. Editor recortado ----------

add_action(
	'elementor/editor/after_enqueue_scripts',
	static function () {
		if ( fs_puede_disenar() && fs_es_agencia() ) {
			return;
		}
		// 'contenido' = rol Editor (editor recortado); 'listas' = administrador del cliente (solo listas fijas protegidas)
		$ver = FS_WIDGETS_VERSION . '-' . filemtime( FS_WIDGETS_DIR . '/assets/solo-contenido.js' );
		wp_enqueue_script( 'fs-solo-contenido', FS_WIDGETS_URL . 'assets/solo-contenido.js', array( 'elementor-editor' ), $ver, true );
		wp_localize_script(
			'fs-solo-contenido',
			'fsSoloContenido',
			array(
				'editable' => fs_editable_map(),
				'modo'     => fs_puede_disenar() ? 'listas' : 'contenido',
			)
		);
	}
);
add_action(
	'elementor/editor/after_enqueue_styles',
	static function () {
		if ( fs_puede_disenar() ) {
			return;
		}
		$ver = FS_WIDGETS_VERSION . '-' . filemtime( FS_WIDGETS_DIR . '/assets/solo-contenido.css' );
		wp_enqueue_style( 'fs-solo-contenido', FS_WIDGETS_URL . 'assets/solo-contenido.css', array(), $ver );
	}
);
// En la vista previa (iframe): sin los botones de agregar sección ni las manijas de mover/duplicar/borrar
add_action(
	'elementor/preview/enqueue_styles',
	static function () {
		if ( fs_puede_disenar() ) {
			return;
		}
		$ver = FS_WIDGETS_VERSION . '-' . filemtime( FS_WIDGETS_DIR . '/assets/solo-contenido-preview.css' );
		wp_enqueue_style( 'fs-solo-contenido-preview', FS_WIDGETS_URL . 'assets/solo-contenido-preview.css', array(), $ver );
	}
);

// Sin Elementor AI para el rol Editor: genera diseño (layouts, estilos, imágenes) y pide conectar una cuenta externa
add_filter(
	'get_user_option_elementor_enable_ai',
	static function ( $value, $option, $user ) {
		return ( $user && ! user_can( $user, 'edit_theme_options' ) ) ? '0' : $value;
	},
	10,
	3
);
