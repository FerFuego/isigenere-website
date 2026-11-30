<?php
/**
 * Documentación técnica (ISI-023) — tipo de contenido "Documento", su taxonomía y su archivo, y el comando de carga inicial.
 *
 * Cada documento descargable es una entrada del tipo `documento` (el cliente las crea en el admin → Documentos).
 * No tiene página propia (no es público): solo aparece en el listado de /conocimiento/documentacion-tecnica/.
 * - Título             → título de la card ("Política de Calidad Isigenere").
 * - Extracto           → texto de la card.
 * - Imagen destacada   → foto de la card (sin imagen: assets/images/documentacion/documento.jpg).
 * - Tipo de documento  → taxonomía `tipo-documento` (etiqueta de la card y pestañas del listado: Tecnología, Medioambiente…).
 *                        El orden de las pestañas es el campo "Orden" de cada tipo (Documentos → Tipos de documento).
 * - Orden (Atributos)  → posición en el listado (menor primero).
 * - Archivo            → panel "Archivo del documento" (inc/doc-editor.js): un adjunto de la biblioteca de medios
 *                        (meta `fs_doc_archivo` = ID del adjunto). "Ver" lo abre en otra pestaña; "Descargar" lo baja.
 *
 * Listado: widget de Elementor `fs-doc-listado` (plugin copilot-isigenere-widgets) en la página Documentación técnica;
 * su JS (pestañas) es assets/js/doc/listado.js, encolado acá. Copiado del sitio de referencia (inc/doc.php). Carga inicial (los 4 documentos del Figma):
 *   wp fs-documentos-seed [--dir=<carpeta con <slug>.pdf>] [--actualizar]   (idempotente)
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	static function () {
		register_post_type(
			'documento',
			array(
				'labels'              => array(
					'name'               => 'Documentos',
					'singular_name'      => 'Documento',
					'add_new'            => 'Añadir documento',
					'add_new_item'       => 'Añadir documento',
					'edit_item'          => 'Editar documento',
					'new_item'           => 'Nuevo documento',
					'search_items'       => 'Buscar documentos',
					'not_found'          => 'No hay documentos',
					'not_found_in_trash' => 'No hay documentos en la papelera',
					'all_items'          => 'Todos los documentos',
					'menu_name'          => 'Documentos',
				),
				'public'              => false, // sin página individual: el archivo se abre/descarga directo
				'publicly_queryable'  => false,
				'exclude_from_search' => true,
				'show_ui'             => true,
				'show_in_menu'        => true,
				'show_in_nav_menus'   => false,
				'show_in_rest'        => true, // editor de bloques + panel del archivo
				'menu_position'       => 21,
				'menu_icon'           => 'dashicons-media-document',
				'has_archive'         => false,
				'rewrite'             => false,
				'query_var'           => false,
				// 'editor' hace falta para el editor de bloques; el contenido no se usa (sin bloques permitidos: ver abajo)
				'supports'            => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'custom-fields', 'revisions' ),
			)
		);

		register_taxonomy(
			'tipo-documento',
			'documento',
			array(
				'labels'            => array(
					'name'          => 'Tipos de documento',
					'singular_name' => 'Tipo de documento',
					'all_items'     => 'Todos los tipos',
					'add_new_item'  => 'Añadir tipo de documento',
					'edit_item'     => 'Editar tipo de documento',
					'search_items'  => 'Buscar tipos',
					'menu_name'     => 'Tipos de documento',
				),
				'hierarchical'      => true, // casillas en el editor: se elige de la lista
				'public'            => false,
				'show_ui'           => true,
				'show_in_rest'      => true,
				'show_admin_column' => true,
				'rewrite'           => false,
			)
		);

		register_post_meta(
			'documento',
			'fs_doc_archivo',
			array(
				'type'              => 'integer',
				'single'            => true,
				'default'           => 0,
				'show_in_rest'      => true,
				'sanitize_callback' => 'absint',
				'auth_callback'     => static fn() => current_user_can( 'edit_posts' ),
			)
		);

		register_term_meta(
			'tipo-documento',
			'fs_doc_orden',
			array(
				'type'              => 'integer',
				'single'            => true,
				'default'           => 0,
				'show_in_rest'      => true,
				'sanitize_callback' => static fn( $v ) => (int) $v,
			)
		);
	}
);

/** Polylang: habilitar traducción del CPT privado 'documento'. */
add_filter(
	'pll_get_post_types',
	static function ( $post_types ) {
		$post_types['documento'] = 'documento';
		return $post_types;
	},
	10,
	1
);

/** El contenido del documento no se muestra en ningún lado: el editor no ofrece bloques (solo título, extracto, imagen, tipo y archivo). */
add_filter(
	'allowed_block_types_all',
	static function ( $allowed, $context ) {
		return ( isset( $context->post ) && $context->post && 'documento' === $context->post->post_type ) ? array() : $allowed;
	},
	10,
	2
);

/** Panel "Archivo del documento" en el editor (JS sin build: inc/doc-editor.js). */
add_action(
	'enqueue_block_editor_assets',
	static function () {
		$fs_screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( ! $fs_screen || 'documento' !== $fs_screen->post_type ) {
			return;
		}
		wp_enqueue_media();
		wp_enqueue_script(
			'fs-doc-editor',
			get_theme_file_uri( 'inc/doc-editor.js' ),
			array( 'wp-plugins', 'wp-editor', 'wp-element', 'wp-components', 'wp-core-data', 'wp-data', 'wp-media-utils' ),
			(string) filemtime( get_theme_file_path( 'inc/doc-editor.js' ) ),
			true
		);
	}
);

/* Campo "Orden" de los tipos de documento (orden de las pestañas del listado). */
add_action(
	'tipo-documento_add_form_fields',
	static function () {
		?>
		<div class="form-field">
			<label for="fs_doc_orden">Orden</label>
			<input type="number" name="fs_doc_orden" id="fs_doc_orden" value="0" step="1">
			<p>Posición de la pestaña en Documentación técnica (menor primero).</p>
		</div>
		<?php
	}
);
add_action(
	'tipo-documento_edit_form_fields',
	static function ( $term ) {
		?>
		<tr class="form-field">
			<th scope="row"><label for="fs_doc_orden">Orden</label></th>
			<td>
				<input type="number" name="fs_doc_orden" id="fs_doc_orden" value="<?php echo esc_attr( (string) (int) get_term_meta( $term->term_id, 'fs_doc_orden', true ) ); ?>" step="1">
				<p class="description">Posición de la pestaña en Documentación técnica (menor primero).</p>
			</td>
		</tr>
		<?php
	}
);
$fs_doc_save_orden = static function ( $term_id ) {
	// El nonce y el permiso ya los verifica WordPress en el formulario de términos (edit-tags.php / term.php).
	if ( isset( $_POST['fs_doc_orden'] ) && current_user_can( 'manage_categories' ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		update_term_meta( $term_id, 'fs_doc_orden', (int) $_POST['fs_doc_orden'] ); // phpcs:ignore WordPress.Security.NonceVerification
	}
};
add_action( 'created_tipo-documento', $fs_doc_save_orden );
add_action( 'edited_tipo-documento', $fs_doc_save_orden );

/** Columnas útiles en el listado del admin. */
add_filter(
	'manage_documento_posts_columns',
	static function ( $cols ) {
		$cols['fs_doc_archivo'] = 'Archivo';
		$cols['menu_order']     = 'Orden';
		return $cols;
	}
);
add_action(
	'manage_documento_posts_custom_column',
	static function ( $col, $id ) {
		if ( 'fs_doc_archivo' === $col ) {
			$fs_file = (int) get_post_meta( $id, 'fs_doc_archivo', true );
			$fs_url  = $fs_file ? wp_get_attachment_url( $fs_file ) : '';
			echo $fs_url ? '<a href="' . esc_url( $fs_url ) . '" target="_blank" rel="noopener">' . esc_html( wp_basename( $fs_url ) ) . '</a>' : '<strong>Falta el archivo</strong>';
		} elseif ( 'menu_order' === $col ) {
			echo esc_html( (string) get_post_field( 'menu_order', $id ) );
		}
	},
	10,
	2
);
add_filter(
	'manage_edit-tipo-documento_columns',
	static function ( $cols ) {
		$cols['fs_doc_orden'] = 'Orden';
		return $cols;
	}
);
add_filter(
	'manage_tipo-documento_custom_column',
	static function ( $out, $col, $term_id ) {
		return 'fs_doc_orden' === $col ? esc_html( (string) (int) get_term_meta( $term_id, 'fs_doc_orden', true ) ) : $out;
	},
	10,
	3
);

/**
 * Traduce el nombre del tipo de documento cuando el idioma es inglés.
 */
function fs_doc_traducir_tipo( string $name, string $lang = '' ): string {
	if ( '' === $lang ) {
		$lang = function_exists( 'fs_idioma_actual' ) ? fs_idioma_actual() : 'es';
	}
	if ( 'en' !== $lang || '' === $name ) {
		return $name;
	}
	static $map = array(
		'Tecnología'    => 'Technology',
		'Medioambiente' => 'Environment',
		'Calidad'       => 'Quality',
		'Empresa'       => 'Company',
	);
	return $map[ $name ] ?? $name;
}

/**
 * Tipos de documento en el orden de las pestañas (campo "Orden", después nombre). Incluye los que no tienen documentos.
 *
 * @return WP_Term[]
 */
function fs_doc_tipos() {
	$lang  = function_exists( 'fs_idioma_actual' ) ? fs_idioma_actual() : 'es';
	$terms = get_terms(
		array(
			'taxonomy'   => 'tipo-documento',
			'hide_empty' => false,
		)
	);
	if ( ! is_array( $terms ) ) {
		return array();
	}
	foreach ( $terms as $t ) {
		$t->name = fs_doc_traducir_tipo( $t->name, $lang );
	}
	usort(
		$terms,
		static function ( $a, $b ) {
			$d = (int) get_term_meta( $a->term_id, 'fs_doc_orden', true ) - (int) get_term_meta( $b->term_id, 'fs_doc_orden', true );
			return $d ? $d : strcoll( $a->name, $b->name );
		}
	);
	return $terms;
}

/**
 * Documentos publicados en el orden del listado (Orden, después título).
 *
 * @return WP_Post[]
 */
function fs_doc_query() {
	$lang = function_exists( 'fs_idioma_actual' ) ? fs_idioma_actual() : 'es';
	return get_posts(
		array(
			'post_type'        => 'documento',
			'post_status'      => 'publish',
			'posts_per_page'   => -1,
			'orderby'          => array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			),
			'lang'             => $lang,
			'suppress_filters' => false,
		)
	);
}

/**
 * Datos de un documento listos para la card.
 *
 * @param WP_Post|int $post Documento.
 * @return array
 */
function fs_doc_card( $post ) {
	$post  = get_post( $post );
	$lang  = ( function_exists( 'pll_get_post_language' ) && $post ) ? (string) pll_get_post_language( $post->ID, 'slug' ) : '';
	if ( '' === $lang ) {
		$lang = function_exists( 'fs_idioma_actual' ) ? fs_idioma_actual() : 'es';
	}
	$tipos = get_the_terms( $post, 'tipo-documento' );
	$tipo  = is_array( $tipos ) ? $tipos[0] : null;
	$file  = (int) get_post_meta( $post->ID, 'fs_doc_archivo', true );
	$url   = $file ? wp_get_attachment_url( $file ) : '';

	return array(
		'id'        => $post->ID,
		'title'     => $post->post_title,
		'text'      => $post->post_excerpt,
		'thumb_id'  => (int) get_post_thumbnail_id( $post ),
		'tipo'      => $tipo ? fs_doc_traducir_tipo( $tipo->name, $lang ) : '',
		'tipo_slug' => $tipo ? $tipo->slug : '',
		'tipos'     => is_array( $tipos ) ? wp_list_pluck( $tipos, 'slug' ) : array(),
		'url'       => $url ? $url : '',
		'filename'  => $url ? wp_basename( $url ) : '',
	);
}

/**
 * Texto escapado para las cards: la salida pasa por wptexturize (the_content), que cambia " - " por una raya.
 * El guion como entidad no lo toca.
 */
function fs_doc_txt( $text ) {
	return str_replace( '-', '&#45;', esc_html( $text ) );
}

/** Foto de la card: la imagen destacada o, si no hay, la foto por defecto del tema (Figma 1131:30078, 400×269). */
function fs_doc_foto( array $d ) {
	if ( $d['thumb_id'] ) {
		return wp_get_attachment_image( $d['thumb_id'], 'medium_large', false, array( 'loading' => 'lazy', 'alt' => '' ) );
	}
	return '<img src="' . esc_url( get_theme_file_uri( 'assets/images/documentacion/documento.jpg' ) ) . '" width="400" height="269" alt="" loading="lazy">';
}

/*
 * Carga inicial: los 4 documentos del Figma (1131:30041 / mobile 1131:44617) y los tipos de las pestañas.
 * Uso: docker compose exec -T wordpress wp --allow-root fs-documentos-seed [--dir=/tmp/documentos-muestra] [--actualizar]
 * Idempotente: crea lo que falta (por slug). --dir: carpeta con <slug del documento>.pdf; se importa a la biblioteca de
 * medios solo si el documento todavía no tiene archivo. --actualizar vuelve a escribir título, extracto, tipo y orden.
 */
if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command(
		'fs-documentos-seed',
		static function ( $args, $assoc ) {
			$actualizar = ! empty( $assoc['actualizar'] );
			$dir        = isset( $assoc['dir'] ) ? rtrim( (string) $assoc['dir'], '/\\' ) : '';

			// Pestañas de Figma 1131:30155: Tecnología, Medioambiente, Calidad, Empresa (en ese orden)
			$tipos = array( 'Tecnología', 'Medioambiente', 'Calidad', 'Empresa' );
			foreach ( $tipos as $i => $name ) {
				$slug = sanitize_title( $name );
				$term = term_exists( $slug, 'tipo-documento' );
				if ( ! $term ) {
					$term = wp_insert_term( $name, 'tipo-documento', array( 'slug' => $slug ) );
				}
				if ( ! is_wp_error( $term ) && ( $actualizar || ! metadata_exists( 'term', (int) $term['term_id'], 'fs_doc_orden' ) ) ) {
					update_term_meta( (int) $term['term_id'], 'fs_doc_orden', $i + 1 );
				}
			}

			// título | tipo | texto (cards de Figma, en su orden)
			$filas = array(
				array( 'Isifloating 5.0 — Brochure y ficha técnica completa', 'Tecnología', 'Especificaciones técnicas, materiales, componentes y datos de rendimiento del sistema Isifloating en su versión más actual.' ),
				array( 'Principales retos de un sistema solar flotante', 'Tecnología', 'Cómo Isifloating resuelve los retos clave: anclajes, variación de nivel, durabilidad y mantenimiento.' ),
				array( 'Beneficios medioambientales de una instalación solar flotante', 'Medioambiente', 'Impacto positivo sobre la reducción de evaporación, aprovechamiento del suelo y generación de energía renovable.' ),
				array( 'Política de Calidad Isigenere', 'Calidad', 'Documento oficial de política de calidad de Isigenere SL. Actualizado en 2026.' ),
			);

			if ( $dir ) {
				require_once ABSPATH . 'wp-admin/includes/file.php';
				require_once ABSPATH . 'wp-admin/includes/media.php';
				require_once ABSPATH . 'wp-admin/includes/image.php';
			}

			$creados      = 0;
			$actualizados = 0;
			$archivos     = 0;
			foreach ( $filas as $i => $f ) {
				list( $titulo, $tipo, $texto ) = $f;
				$slug     = sanitize_title( $titulo );
				$existing = get_page_by_path( $slug, OBJECT, 'documento' );
				$id       = $existing ? $existing->ID : 0;

				if ( ! $existing || $actualizar ) {
					$data = array(
						'post_type'    => 'documento',
						'post_status'  => 'publish',
						'post_title'   => $titulo,
						'post_name'    => $slug,
						'post_excerpt' => $texto,
						'menu_order'   => $i + 1,
					);
					if ( $existing ) {
						$data['ID'] = $existing->ID;
					}
					$id = wp_insert_post( wp_slash( $data ), true );
					if ( is_wp_error( $id ) ) {
						WP_CLI::warning( "$titulo: " . $id->get_error_message() );
						continue;
					}
					wp_set_object_terms( $id, sanitize_title( $tipo ), 'tipo-documento' );
					$existing ? $actualizados++ : $creados++;
				}

				// Archivo: solo si no tiene uno válido
				$file = (int) get_post_meta( $id, 'fs_doc_archivo', true );
				if ( $file && get_post( $file ) ) {
					continue;
				}
				$src = $dir ? $dir . '/' . $slug . '.pdf' : '';
				if ( ! $src || ! is_readable( $src ) ) {
					WP_CLI::warning( "$titulo: sin archivo (" . ( $src ? $src : 'usar --dir' ) . ').' );
					continue;
				}
				$tmp = wp_tempnam( $slug . '.pdf' );
				copy( $src, $tmp );
				$att = media_handle_sideload(
					array(
						'name'     => $slug . '.pdf',
						'tmp_name' => $tmp,
					),
					$id,
					$titulo
				);
				if ( is_wp_error( $att ) ) {
					wp_delete_file( $tmp );
					WP_CLI::warning( "$titulo: " . $att->get_error_message() );
					continue;
				}
				update_post_meta( $id, 'fs_doc_archivo', (int) $att );
				$archivos++;
			}
			WP_CLI::success( "Documentos: $creados creados, $actualizados actualizados, $archivos archivos importados." );
		},
		array(
			'shortdesc' => 'Carga los documentos del Figma (tipo de contenido Documento). Idempotente.',
			'synopsis'  => array(
				array(
					'type'        => 'assoc',
					'name'        => 'dir',
					'optional'    => true,
					'description' => 'Carpeta con los PDF (<slug>.pdf) a importar a la biblioteca de medios.',
				),
				array(
					'type'     => 'flag',
					'name'     => 'actualizar',
					'optional' => true,
				),
			),
		)
	);
}

/** Pestañas del listado (assets/js/doc/listado.js = blocks/doc-listado/view.js de la referencia): sin [data-fs-doc-lis] no hace nada. */
add_action(
	'wp_enqueue_scripts',
	static function () {
		$rel = 'assets/js/doc/listado.js';
		if ( file_exists( get_theme_file_path( $rel ) ) ) {
			wp_enqueue_script( 'fs-doc-listado', get_theme_file_uri( $rel ), array(), (string) filemtime( get_theme_file_path( $rel ) ), array( 'strategy' => 'defer', 'in_footer' => true ) );
		}
	}
);
