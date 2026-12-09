<?php
/**
 * Proyecto (ficha de detalle) — ISI-028. Figma 1131:38907 (desktop) / 1131:43121 (mobile); contenido de cada ficha en la
 * página "FICHAS" (779:934, un frame por proyecto).
 *
 * Copiado de inc/pdet.php de la referencia. Plantilla: single-proyecto.php del tema hijo (en la referencia,
 * templates/single-proyecto.html; los bloques pdet-* son acá template-parts/pdet-*.php):
 * - pdet-cabecera  → migas, título, potencia, galería (fotos del campo "Galería") con bandera + sector.
 * - pdet-ficha     → "Ficha técnica": cliente, potencia, cuerpo de agua, uso, tecnología, ubicación, país, año.
 * - post-content   → el texto propio de cada proyecto (secciones "Sobre el proyecto", "Ingeniería del sistema", "Resultados",
 *                    mapa "Ubicación"), con bloques nativos que el cliente edita. Patterns de ayuda: pdet-seccion, pdet-resultados,
 *                    pdet-ubicacion (Insertar → Patrones → Isigenere).
 * - pdet-contacto  → formulario "¿Quieres desarrollar un proyecto similar?".
 * - pdet-otros     → "Otros proyectos" (los destacados, sin el actual) + "Ver todos".
 * - form-estudio   → el formulario Estudio de Viabilidad de la Home (pattern).
 *
 * Campos nuevos del proyecto (panel "Ficha técnica y galería": inc/pdet-editor.js): cliente, ubicación, tecnología flotante y galería.
 * Carga del contenido de las fichas: wp fs-fichas-seed [--actualizar]  (idempotente).
 */

defined( 'ABSPATH' ) || exit;

/** Campos nuevos (meta con show_in_rest). Los de inc/proy.php (año, cuerpo, uso, potencia, unidad) no se tocan. */
function fs_pdet_meta_fields() {
	return array(
		'fs_pdet_cliente'    => array( 'type' => 'string', 'default' => '' ),
		'fs_pdet_ubicacion'  => array( 'type' => 'string', 'default' => '' ),
		'fs_pdet_tecnologia' => array( 'type' => 'string', 'default' => 'Isifloating' ),
		// ISE-045: "latitud, longitud" del cuerpo de agua (Excel de la clienta) → el bloque Ubicación muestra el mapa de Google
		'fs_pdet_coordenadas' => array( 'type' => 'string', 'default' => '' ),
	);
}

/** Coordenadas del proyecto como [lat, lng] (null si el campo está vacío o mal escrito). Formato "38.42, -0.64" (punto decimal). */
function fs_pdet_coordenadas( $post_id ) {
	$v = trim( (string) get_post_meta( $post_id, 'fs_pdet_coordenadas', true ) );
	if ( ! preg_match( '/^(-?\d{1,2}(?:\.\d+)?)\s*[,;]\s*(-?\d{1,3}(?:\.\d+)?)$/', $v, $m ) ) {
		return null;
	}
	$lat = (float) $m[1];
	$lng = (float) $m[2];
	return ( abs( $lat ) <= 90 && abs( $lng ) <= 180 ) ? array( $lat, $lng ) : null;
}

/*
 * Mapa de ubicación (ISE-045, pedido de la clienta): la imagen fija del bloque "Ubicación" (grupo .fs-pdet-mapa del
 * contenido) se reemplaza al mostrar la ficha por un mapa de Google en vista satélite con la ubicación marcada, si el
 * proyecto tiene coordenadas (panel "Ficha técnica y galería"). Sin coordenadas (o mal escritas) el bloque entero no se
 * muestra: la imagen del bloque es solo una reserva para el editor (assets/images/proyectos/fichas/mapa-sin-coordenadas.svg).
 */
add_filter(
	'render_block_core/group',
	static function ( $html, $block ) {
		if ( false === strpos( (string) ( $block['attrs']['className'] ?? '' ), 'fs-pdet-mapa' ) || ! is_singular( 'proyecto' ) ) {
			return $html;
		}
		$c = fs_pdet_coordenadas( get_queried_object_id() );
		if ( ! $c ) {
			return ''; // Sin coordenadas válidas no hay mapa: se oculta el bloque UBICACIÓN en vez de mostrar la reserva
		}
		$src    = 'https://maps.google.com/maps?q=' . rawurlencode( $c[0] . ',' . $c[1] ) . '&t=k&z=16&hl=es&output=embed';
		$iframe = '<div class="fs-pdet-mapa__map"><iframe src="' . esc_url( $src ) . '" title="' . esc_attr( 'Ubicación de ' . get_the_title( get_queried_object_id() ) ) . '" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe></div>';
		$out = preg_replace( '#<figure class="wp-block-image[^"]*">.*?</figure>#s', $iframe, $html, 1, $n );
		if ( ! $n ) {
			// Bloque sin imagen (p. ej. proyecto nuevo con la imagen vacía): el mapa va al principio del grupo
			$out = preg_replace( '#^(\s*<div[^>]*>)#', '$1' . $iframe, $html, 1 );
		}
		return $out;
	},
	10,
	2
);

add_action(
	'init',
	static function () {
		foreach ( fs_pdet_meta_fields() as $fs_key => $fs_f ) {
			register_post_meta(
				'proyecto',
				$fs_key,
				array(
					'type'              => $fs_f['type'],
					'single'            => true,
					'default'           => $fs_f['default'],
					'show_in_rest'      => true,
					'sanitize_callback' => 'sanitize_text_field',
					'auth_callback'     => static fn() => current_user_can( 'edit_posts' ),
				)
			);
		}
		// Galería: IDs de la biblioteca de medios, en orden (la primera es la foto grande al entrar).
		register_post_meta(
			'proyecto',
			'fs_pdet_galeria',
			array(
				'type'              => 'array',
				'single'            => true,
				'default'           => array(),
				'show_in_rest'      => array(
					'schema' => array(
						'type'  => 'array',
						'items' => array( 'type' => 'integer' ),
					),
				),
				'sanitize_callback' => static fn( $v ) => array_values( array_filter( array_map( 'absint', (array) $v ) ) ),
				'auth_callback'     => static fn() => current_user_can( 'edit_posts' ),
			)
		);
	}
);

/**
 * Estructura inicial de un proyecto nuevo (Proyectos → Añadir proyecto): sección "Sobre el proyecto" + mapa "Ubicación".
 * Sin bloqueo: el cliente agrega o borra secciones (patterns pdet-*).
 */
add_filter(
	'register_post_type_args',
	static function ( $args, $type ) {
		if ( 'proyecto' !== $type ) {
			return $args;
		}
		$args['template'] = array(
			array(
				'core/group',
				array(
					'className' => 'fs-pdet-sec',
					'layout'    => array( 'type' => 'default' ),
				),
				array(
					array( 'core/paragraph', array( 'className' => 'fs-pdet-etiqueta', 'content' => 'Sobre el proyecto' ) ),
					array( 'core/heading', array( 'className' => 'fs-pdet-titulo', 'placeholder' => 'Título de la sección' ) ),
					array( 'core/paragraph', array( 'placeholder' => 'Texto del proyecto…' ) ),
				),
			),
			array(
				'core/group',
				array(
					'className' => 'fs-pdet-mapa',
					'layout'    => array( 'type' => 'default' ),
				),
				array(
					array(
						'core/image',
						array(
							'sizeSlug' => 'large',
							'url'      => get_theme_file_uri( 'assets/images/proyectos/fichas/mapa-sin-coordenadas.svg' ),
							'alt'      => 'Mapa pendiente: añade las coordenadas del proyecto',
						)
					),
					array( 'core/paragraph', array( 'className' => 'fs-pdet-etiqueta', 'content' => 'UBICACIÓN' ) ),
				),
			),
		);
		return $args;
	},
	10,
	2
);

/** Panel "Ficha técnica y galería" en el editor del proyecto (JS sin build: inc/pdet-editor.js). */
add_action(
	'enqueue_block_editor_assets',
	static function () {
		$fs_screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( ! $fs_screen || 'proyecto' !== $fs_screen->post_type ) {
			return;
		}
		wp_enqueue_media();
		wp_enqueue_script(
			'fs-pdet-editor',
			get_theme_file_uri( 'inc/pdet-editor.js' ),
			array( 'wp-plugins', 'wp-editor', 'wp-element', 'wp-components', 'wp-core-data', 'wp-data', 'wp-block-editor' ),
			(string) filemtime( get_theme_file_path( 'inc/pdet-editor.js' ) ),
			true
		);
	}
);

/**
 * Scripts de la ficha (solo en las fichas de proyecto): galería (view.js del bloque pdet-cabecera de la referencia) y
 * anim.js (ajustes de la capa común de animación; ANTES de motion.js: el tema encola los comunes con prioridad 20).
 */
add_action(
	'wp_enqueue_scripts',
	static function () {
		if ( ! is_singular( 'proyecto' ) ) {
			return;
		}
		foreach ( array( 'galeria', 'lado', 'anim' ) as $fs_name ) {
			$rel = 'assets/js/pdet/' . $fs_name . '.js';
			if ( file_exists( get_theme_file_path( $rel ) ) ) {
				wp_enqueue_script( 'fs-pdet-' . $fs_name, get_theme_file_uri( $rel ), array(), (string) filemtime( get_theme_file_path( $rel ) ), array( 'strategy' => 'defer', 'in_footer' => true ) );
			}
		}
	},
	10
);

/**
 * Texto escapado de la ficha. La salida de los bloques pasa por wptexturize: " - " se volvería raya (Figma usa guion).
 */
function fs_pdet_txt( $text ) {
	return str_replace( '-', '&#45;', esc_html( $text ) );
}

/** ID del proyecto del bloque (contexto de la plantilla) o el actual. */
function fs_pdet_post_id( $block = null ) {
	if ( $block && isset( $block->context['postId'] ) ) {
		return (int) $block->context['postId'];
	}
	return (int) get_the_ID();
}

/**
 * Fotos de la galería: el campo "Galería"; si está vacío, la imagen destacada; si tampoco hay, la foto de ejemplo del tema.
 *
 * @return array Lista de [ 'id' => int, 'src' => url grande, 'thumb' => url miniatura, 'alt' => texto ].
 */
function fs_pdet_galeria( $post_id ) {
	$fs_title    = get_the_title( $post_id );
	$fs_thumb_id = has_post_thumbnail( $post_id ) ? (int) get_post_thumbnail_id( $post_id ) : 0;
	$fs_ids      = array_filter( array_map( 'absint', (array) get_post_meta( $post_id, 'fs_pdet_galeria', true ) ) );
	if ( ! $fs_ids && $fs_thumb_id ) {
		$fs_ids = array( $fs_thumb_id );
	}
	$fs_out = array();
	foreach ( $fs_ids as $fs_id ) {
		$fs_src = wp_get_attachment_image_url( $fs_id, '2048x2048' );
		if ( ! $fs_src ) {
			continue;
		}
		$fs_alt   = (string) get_post_meta( $fs_id, '_wp_attachment_image_alt', true );
		$fs_out[] = array(
			'id'    => $fs_id,
			'src'   => $fs_src,
			'thumb' => (string) wp_get_attachment_image_url( $fs_id, 'medium_large' ),
			'alt'   => '' !== $fs_alt ? $fs_alt : $fs_title,
		);
	}
	if ( ! $fs_out && $fs_thumb_id ) {
		$fs_src = wp_get_attachment_image_url( $fs_thumb_id, '2048x2048' );
		if ( $fs_src ) {
			$fs_alt   = (string) get_post_meta( $fs_thumb_id, '_wp_attachment_image_alt', true );
			$fs_out[] = array(
				'id'    => $fs_thumb_id,
				'src'   => $fs_src,
				'thumb' => (string) wp_get_attachment_image_url( $fs_thumb_id, 'medium_large' ),
				'alt'   => '' !== $fs_alt ? $fs_alt : $fs_title,
			);
		}
	}
	if ( ! $fs_out ) {
		$fs_src   = get_theme_file_uri( 'assets/images/proyectos/proyecto.jpg' );
		$fs_out[] = array(
			'id'    => 0,
			'src'   => $fs_src,
			'thumb' => $fs_src,
			'alt'   => $fs_title,
		);
	}
	return $fs_out;
}

/**
 * Filas de la "Ficha técnica" (Figma 1131:39044): las que no tienen valor no se muestran.
 *
 * @return array Lista de [ etiqueta, valor ].
 */
function fs_pdet_ficha( $post_id ) {
	$p     = fs_proy_card( $post_id );
	$lang  = ( function_exists( 'pll_get_post_language' ) && $post_id ) ? (string) pll_get_post_language( $post_id, 'slug' ) : '';
	if ( '' === $lang ) {
		$lang = function_exists( 'fs_idioma_actual' ) ? fs_idioma_actual() : 'es';
	}
	$is_en = ( 'en' === $lang );
	$m     = static fn( $k ) => trim( (string) get_post_meta( $post_id, $k, true ) );
	$rows  = array(
		array( $is_en ? 'Client' : 'Cliente', $m( 'fs_pdet_cliente' ) ),
		array( $is_en ? 'Power' : 'Potencia', trim( $p['potencia'] . ' ' . $p['unidad'] ) ),
		array( $is_en ? 'Water body' : 'Cuerpo de agua', $p['cuerpo'] ),
		array( $is_en ? 'Energy use' : 'Uso de energía', $p['uso'] ),
		array( $is_en ? 'Floating technology' : 'Tecnología flotante', $m( 'fs_pdet_tecnologia' ) ),
		array( $is_en ? 'Location' : 'Ubicación', $m( 'fs_pdet_ubicacion' ) ),
		array( $is_en ? 'Country' : 'País', $p['pais'] ),
		array( $is_en ? 'Year' : 'Año', $p['anio'] ),
	);
	return array_values( array_filter( $rows, static fn( $r ) => '' !== $r[1] ) );
}

/**
 * "Otros proyectos" (Figma 1131:39093): los destacados (Posición en Proyectos destacados) sin el actual; si faltan, los primeros
 * del listado. En Figma son White Pine, Campo de Cartagena y Canal de Isabel II (los destacados 1–3) en todas las fichas.
 *
 * @return WP_Post[]
 */
function fs_pdet_otros( $post_id, $cantidad = 3 ) {
	$fs_dest = fs_proy_query(
		array(
			'post__not_in' => array( $post_id ),
			'meta_key'     => 'fs_proy_destacado', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'   => 0, // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_compare' => '>',
			'meta_type'    => 'NUMERIC',
			'orderby'      => array( 'meta_value_num' => 'ASC', 'menu_order' => 'ASC' ),
		)
	);
	$fs_out = array_slice( $fs_dest, 0, $cantidad );
	if ( count( $fs_out ) < $cantidad ) {
		$fs_ids  = array_merge( array( $post_id ), wp_list_pluck( $fs_out, 'ID' ) );
		$fs_more = fs_proy_query(
			array(
				'post__not_in'   => $fs_ids,
				'posts_per_page' => $cantidad - count( $fs_out ),
			)
		);
		$fs_out  = array_merge( $fs_out, $fs_more );
	}
	return $fs_out;
}

/* ---------- Contenido de las fichas (bloques nativos) ---------- */

/** Atributos de un comentario de bloque (JSON legible). */
function fs_pdet_json( array $attrs ) {
	return wp_json_encode( $attrs, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
}

/** Párrafo (con clase opcional). */
function fs_pdet_b_p( $html, $class = '' ) {
	if ( $class ) {
		return '<!-- wp:paragraph ' . fs_pdet_json( array( 'className' => $class ) ) . " -->\n<p class=\"" . esc_attr( $class ) . '">' . $html . "</p>\n<!-- /wp:paragraph -->";
	}
	return "<!-- wp:paragraph -->\n<p>" . $html . "</p>\n<!-- /wp:paragraph -->";
}

/** Título de sección (h2 verde). */
function fs_pdet_b_h( $html ) {
	return '<!-- wp:heading ' . fs_pdet_json( array( 'className' => 'fs-pdet-titulo' ) ) . " -->\n<h2 class=\"wp-block-heading fs-pdet-titulo\">" . $html . "</h2>\n<!-- /wp:heading -->";
}

/** Lista (con viñetas, o de checks con la clase fs-pdet-checks). */
function fs_pdet_b_ul( array $items, $class = '' ) {
	$li = array_map( static fn( $t ) => "<!-- wp:list-item -->\n<li>" . $t . "</li>\n<!-- /wp:list-item -->", $items );
	$attrs = $class ? ' ' . fs_pdet_json( array( 'className' => $class ) ) : '';
	$cls   = 'wp-block-list' . ( $class ? ' ' . $class : '' );
	return '<!-- wp:list' . $attrs . " -->\n<ul class=\"" . esc_attr( $cls ) . '">' . implode( "\n\n", $li ) . "</ul>\n<!-- /wp:list -->";
}

/** Grupo con clase. */
function fs_pdet_b_g( $class, array $inner ) {
	return '<!-- wp:group ' . fs_pdet_json( array( 'className' => $class, 'layout' => array( 'type' => 'default' ) ) ) . " -->\n<div class=\"wp-block-group " . esc_attr( $class ) . '">' . implode( "\n\n", $inner ) . "</div>\n<!-- /wp:group -->";
}

/** Imagen de la biblioteca (bloque nativo). */
function fs_pdet_b_img( $id, $alt ) {
	$src = esc_url( (string) wp_get_attachment_image_url( $id, 'large' ) );
	return '<!-- wp:image ' . fs_pdet_json( array( 'id' => $id, 'sizeSlug' => 'large', 'linkDestination' => 'none' ) ) . " -->\n<figure class=\"wp-block-image size-large\"><img src=\"$src\" alt=\"" . esc_attr( $alt ) . "\" class=\"wp-image-$id\"/></figure>\n<!-- /wp:image -->";
}

/**
 * Cuerpo de un proyecto a partir de una ficha extraída de Figma (inc/pdet-fichas.json).
 *
 * @param array $ficha  Secciones: [ etiqueta, titulo, bloques: [ {p} | {ul} | {checks} ] ].
 * @param int   $mapa_id Adjunto del mapa (0 = sin mapa).
 */
function fs_pdet_cuerpo( array $ficha, $mapa_id ) {
	// wptexturize cambia " - " por una raya (–): Figma usa guion → entidad (no la toca)
	$g   = static fn( $html ) => str_replace( ' - ', ' &#45; ', $html );
	$ficha['secciones'] = json_decode( $g( wp_json_encode( $ficha['secciones'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) ), true );
	$out = array();
	foreach ( $ficha['secciones'] as $sec ) {
		$inner = array( fs_pdet_b_p( esc_html( $sec['etiqueta'] ), 'fs-pdet-etiqueta' ) );
		if ( '' !== $sec['titulo'] ) {
			$inner[] = fs_pdet_b_h( $sec['titulo'] );
		}
		foreach ( $sec['bloques'] as $b ) {
			if ( isset( $b['p'] ) ) {
				$inner[] = fs_pdet_b_p( $b['p'] );
			} elseif ( isset( $b['ul'] ) ) {
				$inner[] = fs_pdet_b_ul( $b['ul'] );
			} elseif ( isset( $b['checks'] ) ) {
				$inner[] = fs_pdet_b_ul( $b['checks'], 'fs-pdet-checks' );
			}
		}
		$out[] = fs_pdet_b_g( 'fs-pdet-sec', $inner );
	}
	if ( ! empty( $ficha['mapa'] ) && $mapa_id ) {
		$out[] = fs_pdet_b_g(
			'fs-pdet-mapa',
			array(
				fs_pdet_b_img( $mapa_id, 'Mapa de ubicación (pendiente)' ),
				fs_pdet_b_p( 'UBICACIÓN', 'fs-pdet-etiqueta' ),
			)
		);
	}
	return implode( "\n\n", $out );
}

/**
 * Sube un archivo del tema a la biblioteca una sola vez (meta _fs_pdet_seed = ruta en el tema).
 *
 * @return int ID del adjunto (0 si falló).
 */
function fs_pdet_seed_media( $rel, $title ) {
	$fs_found = get_posts(
		array(
			'post_type'   => 'attachment',
			'post_status' => 'inherit',
			'meta_key'    => '_fs_pdet_seed', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'  => $rel, // phpcs:ignore WordPress.DB.SlowDBQuery
			'fields'      => 'ids',
			'numberposts' => 1,
		)
	);
	if ( $fs_found ) {
		return (int) $fs_found[0];
	}
	$fs_up = wp_upload_bits( basename( $rel ), null, (string) file_get_contents( get_theme_file_path( $rel ) ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	if ( ! empty( $fs_up['error'] ) ) {
		WP_CLI::warning( "$rel: {$fs_up['error']}" );
		return 0;
	}
	$fs_type = wp_check_filetype( $fs_up['file'] );
	$fs_id   = wp_insert_attachment(
		array(
			'post_title'     => $title,
			'post_mime_type' => $fs_type['type'],
			'post_status'    => 'inherit',
		),
		$fs_up['file']
	);
	require_once ABSPATH . 'wp-admin/includes/image.php';
	wp_update_attachment_metadata( $fs_id, wp_generate_attachment_metadata( $fs_id, $fs_up['file'] ) );
	update_post_meta( $fs_id, '_wp_attachment_image_alt', $title );
	update_post_meta( $fs_id, '_fs_pdet_seed', $rel );
	return (int) $fs_id;
}

/*
 * Carga del contenido de las fichas (Figma FICHAS 779:934): cuerpo, cliente, ubicación, tecnología y galería de los 31 proyectos.
 * Los datos salen de inc/pdet-fichas.json (generado con desarrollo/Proyecto/_scripts/fichas-extract.mjs desde el caché de Figma).
 * Uso: docker compose exec -T wordpress wp --allow-root fs-fichas-seed [--actualizar]
 * Idempotente: sin --actualizar solo completa lo vacío (cuerpo, campos, galería); con --actualizar reescribe todo.
 * Requiere los proyectos (wp fs-proyectos-seed). Match por título exacto.
 */
if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command(
		'fs-fichas-seed',
		static function ( $args, $assoc ) {
			kses_remove_filters(); // WP-CLI corre sin usuario: sin esto se filtrarían los bloques del cuerpo
			$actualizar = ! empty( $assoc['actualizar'] );
			$fichas     = json_decode( (string) file_get_contents( get_theme_file_path( 'inc/pdet-fichas.json' ) ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions
			if ( ! is_array( $fichas ) ) {
				WP_CLI::error( 'No se pudo leer inc/pdet-fichas.json' );
			}

			// Fotos de ejemplo (en Figma todas las fichas usan la misma foto y el mismo mapa "pendiente")
			$foto = fs_pdet_seed_media( 'assets/images/proyectos/proyecto.jpg', 'Foto de ejemplo (proyecto)' );
			$mapa = fs_pdet_seed_media( 'assets/images/proyectos/fichas/mapa-pendiente.jpg', 'Mapa de ubicación (pendiente)' );

			$hechos     = 0;
			$sin_cambio = 0;
			$no_match   = array();
			foreach ( $fichas as $f ) {
				$post = get_posts(
					array(
						'post_type'   => 'proyecto',
						'post_status' => 'any',
						'title'       => $f['titulo'],
						'numberposts' => 1,
					)
				);
				if ( ! $post ) {
					$no_match[] = $f['titulo'];
					continue;
				}
				$post    = $post[0];
				$cambios = false;

				if ( $actualizar || '' === trim( $post->post_content ) ) {
					wp_update_post(
						wp_slash(
							array(
								'ID'           => $post->ID,
								'post_content' => fs_pdet_cuerpo( $f, $mapa ),
							)
						)
					);
					$cambios = true;
				}
				$campos = array(
					'fs_pdet_cliente'    => $f['cliente'],
					'fs_pdet_ubicacion'  => $f['ubicacion'],
					'fs_pdet_tecnologia' => $f['tecnologia'],
					'fs_pdet_coordenadas' => $f['coordenadas'] ?? '',
				);
				foreach ( $campos as $k => $v ) {
					if ( $actualizar || ! metadata_exists( 'post', $post->ID, $k ) ) {
						update_post_meta( $post->ID, $k, $v );
						$cambios = true;
					}
				}
				$gal = (array) get_post_meta( $post->ID, 'fs_pdet_galeria', true );
				if ( $foto && ( $actualizar || ! array_filter( $gal ) ) ) {
					update_post_meta( $post->ID, 'fs_pdet_galeria', array_fill( 0, (int) $f['fotos'], $foto ) );
					$cambios = true;
				}

				// Avisos: datos de la ficha de Figma que no coinciden con los del proyecto (no se cambian: son de inc/proy.php)
				$p = fs_proy_card( $post );
				foreach ( array( 'Potencia' => trim( $p['potencia'] . ' ' . $p['unidad'] ), 'Cuerpo de agua' => $p['cuerpo'], 'Uso de energía' => $p['uso'], 'País' => $p['pais'], 'Año' => $p['anio'] ) as $k => $v ) {
					if ( isset( $f['ficha'][ $k ] ) && $f['ficha'][ $k ] !== $v ) {
						WP_CLI::log( "  {$f['titulo']}: $k en Figma \"{$f['ficha'][ $k ]}\", en el proyecto \"$v\"" );
					}
				}
				$cambios ? $hechos++ : $sin_cambio++;
			}
			foreach ( $no_match as $t ) {
				WP_CLI::warning( "Sin proyecto con el título \"$t\" (correr antes wp fs-proyectos-seed)" );
			}
			WP_CLI::success( "Fichas: $hechos actualizadas, $sin_cambio sin cambios, " . count( $no_match ) . ' sin proyecto.' );
		},
		array(
			'shortdesc' => 'Carga el contenido de las fichas de proyecto del Figma (FICHAS). Idempotente.',
			'synopsis'  => array(
				array(
					'type'     => 'flag',
					'name'     => 'actualizar',
					'optional' => true,
				),
			),
		)
	);
}
