<?php
/**
 * Importador de los 11 proyectos faltantes (dev -> produccion).
 *
 * Uso (en el servidor de produccion, raiz de WordPress):
 *   wp eval-file importar-proyectos.php                 # dry-run (no escribe)
 *   wp eval-file importar-proyectos.php -- --run        # ejecuta
 *
 * Requiere proyectos-faltantes.json en el mismo directorio.
 * Idempotente: si ya existe un 'proyecto' con el mismo slug, lo omite.
 * Las imagenes se descargan desde el entorno de desarrollo (media_sideload_image)
 * y se reutilizan si ya existe un adjunto con el mismo nombre de archivo.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit( "Ejecutar via WP-CLI: wp eval-file importar-proyectos.php\n" );
}

require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

$run      = in_array( '--run', (array) ( $args ?? array() ), true );
$sync_en  = in_array( '--sync-en', (array) ( $args ?? array() ), true );
$file     = __DIR__ . '/proyectos-faltantes.json';
$data     = json_decode( file_get_contents( $file ), true );

if ( ! is_array( $data ) ) {
	WP_CLI::error( 'JSON invalido: ' . $file );
}

if ( $sync_en ) {
	$cuerpo_map = array(
		'Balsa de riego' => 'Irrigation pond',
		'Embalse'        => 'Reservoir',
		'Cantera'        => 'Quarry',
		'Lago'           => 'Lake',
		'NearShore'      => 'NearShore',
		'Acuicultura'    => 'Aquaculture',
	);
	$uso_map = array(
		'Autoconsumo'     => 'Self-consumption',
		'Conectada a red' => 'Grid-connected',
	);

	foreach ( $data as $p ) {
		$es_post = get_page_by_path( $p['slug'], OBJECT, 'proyecto' );
		if ( ! $es_post ) {
			WP_CLI::warning( "No existe el proyecto ES con slug: {$p['slug']}" );
			continue;
		}
		$es_id   = (int) $es_post->ID;
		$en_slug = $p['slug'] . '-en';
		$en_id   = function_exists( 'pll_get_post' ) ? (int) pll_get_post( $es_id, 'en' ) : 0;
		if ( ! $en_id ) {
			$existing_en = get_page_by_path( $en_slug, OBJECT, 'proyecto' );
			if ( $existing_en ) {
				$en_id = (int) $existing_en->ID;
			}
		}

		if ( ! $run ) {
			WP_CLI::log( sprintf( '[DRY-RUN EN] ES ID %d (%s) -> EN slug %s (existente: %d)', $es_id, $es_post->post_title, $en_slug, $en_id ) );
			continue;
		}

		$post_arr = array(
			'post_type'    => 'proyecto',
			'post_status'  => 'publish',
			'post_title'   => $es_post->post_title,
			'post_name'    => $en_slug,
			'post_content' => $es_post->post_content,
			'menu_order'   => (int) $es_post->menu_order,
		);
		if ( $en_id ) {
			$post_arr['ID'] = $en_id;
		}

		$new_en_id = wp_insert_post( wp_slash( $post_arr ), true );
		if ( is_wp_error( $new_en_id ) ) {
			WP_CLI::warning( "Error creando EN para {$es_post->post_title}: " . $new_en_id->get_error_message() );
			continue;
		}
		$en_id = (int) $new_en_id;

		// Copiar metadatos desde ES (con cuerpo y uso traducidos al ingles como los primeros 20 proyectos EN)
		$meta_keys = array(
			'fs_proy_anio',
			'fs_proy_cuerpo',
			'fs_proy_uso',
			'fs_proy_potencia',
			'fs_proy_unidad',
			'fs_proy_destacado',
			'fs_pdet_cliente',
			'fs_pdet_ubicacion',
			'fs_pdet_tecnologia',
			'fs_pdet_coordenadas',
			'fs_pdet_galeria',
			'_thumbnail_id',
		);
		foreach ( $meta_keys as $mk ) {
			$val = get_post_meta( $es_id, $mk, true );
			if ( 'fs_proy_cuerpo' === $mk && is_string( $val ) && isset( $cuerpo_map[ $val ] ) ) {
				$val = $cuerpo_map[ $val ];
			} elseif ( 'fs_proy_uso' === $mk && is_string( $val ) && isset( $uso_map[ $val ] ) ) {
				$val = $uso_map[ $val ];
			}
			update_post_meta( $en_id, $mk, $val );
		}

		// Copiar terminos de proyecto_pais y proyecto_sector
		foreach ( array( 'proyecto_pais', 'proyecto_sector' ) as $tax ) {
			$tids = wp_get_object_terms( $es_id, $tax, array( 'fields' => 'ids' ) );
			if ( ! is_wp_error( $tids ) && ! empty( $tids ) ) {
				wp_set_object_terms( $en_id, array_map( 'intval', $tids ), $tax );
			}
		}

		// Asignar idiomas y vincular traduccion 1:1 en Polylang
		if ( function_exists( 'pll_set_post_language' ) && function_exists( 'pll_save_post_translations' ) ) {
			pll_set_post_language( $es_id, 'es' );
			pll_set_post_language( $en_id, 'en' );
			pll_save_post_translations( array(
				'es' => $es_id,
				'en' => $en_id,
			) );
		}

		WP_CLI::success( "Vinculado ES ID {$es_id} <-> EN ID {$en_id} ({$en_slug}) | {$es_post->post_title}" );
	}

	if ( $run && function_exists( 'wp_cache_flush' ) ) {
		wp_cache_flush();
	}
	return;
}

WP_CLI::log( ( $run ? '[RUN]' : '[DRY-RUN]' ) . ' Proyectos a procesar: ' . count( $data ) );

/** Busca un adjunto existente por nombre de archivo para no duplicar medios. */
function viki_find_attachment_by_filename( $url ) {
	global $wpdb;
	$basename = wp_basename( wp_parse_url( $url, PHP_URL_PATH ) );
	$id = $wpdb->get_var( $wpdb->prepare(
		"SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_wp_attached_file' AND meta_value LIKE %s LIMIT 1",
		'%' . $wpdb->esc_like( $basename )
	) );
	return $id ? (int) $id : 0;
}

/** Asegura el termino en la taxonomia y devuelve su term_id. */
function viki_ensure_term( $taxonomy, $name, $slug ) {
	$term = get_term_by( 'slug', $slug, $taxonomy );
	if ( $term ) {
		return (int) $term->term_id;
	}
	$res = wp_insert_term( $name, $taxonomy, array( 'slug' => $slug ) );
	return is_wp_error( $res ) ? 0 : (int) $res['term_id'];
}

foreach ( $data as $p ) {
	$existing = get_page_by_path( $p['slug'], OBJECT, 'proyecto' );
	if ( $existing ) {
		WP_CLI::warning( "Omitido (ya existe ID {$existing->ID}): {$p['title']}" );
		continue;
	}

	if ( ! $run ) {
		WP_CLI::log( sprintf( '  + %s | %d imagenes | %s / %s',
			$p['title'], count( $p['gallery'] ),
			$p['terms']['proyecto_pais']['name'], $p['terms']['proyecto_sector']['name'] ) );
		continue;
	}

	$content_clean = str_replace(
		'https://copilot-web-isigenere-elementor-develop-384702750757.europe-west1.run.app',
		'https://www.isigenere.com',
		$p['content']
	);

	$post_id = wp_insert_post( wp_slash( array(
		'post_type'    => 'proyecto',
		'post_status'  => 'publish',
		'post_title'   => $p['title'],
		'post_name'    => $p['slug'],
		'post_content' => $content_clean,
		'menu_order'   => (int) $p['menu_order'],
	) ), true );

	if ( is_wp_error( $post_id ) ) {
		WP_CLI::warning( "Error creando {$p['title']}: " . $post_id->get_error_message() );
		continue;
	}

	// Metadatos planos (fs_proy_*, fs_pdet_* excepto galeria).
	foreach ( $p['meta'] as $key => $value ) {
		update_post_meta( $post_id, $key, $value );
	}

	// Taxonomias.
	foreach ( $p['terms'] as $tax => $t ) {
		if ( taxonomy_exists( $tax ) ) {
			$tid = viki_ensure_term( $tax, $t['name'], $t['slug'] );
			if ( $tid ) {
				wp_set_object_terms( $post_id, array( $tid ), $tax );
			}
		} else {
			WP_CLI::warning( "Taxonomia inexistente en produccion: {$tax}" );
		}
	}

	// Galeria + imagen destacada (primera imagen).
	$gallery = array();
	foreach ( $p['gallery'] as $img ) {
		$att_id = viki_find_attachment_by_filename( $img['url'] );
		if ( ! $att_id ) {
			$att_id = media_sideload_image( $img['url'], $post_id, $img['title'], 'id' );
		}
		if ( is_wp_error( $att_id ) ) {
			WP_CLI::warning( "  Imagen fallida {$img['url']}: " . $att_id->get_error_message() );
			continue;
		}
		$gallery[] = (int) $att_id;
	}

	if ( $gallery ) {
		update_post_meta( $post_id, 'fs_pdet_galeria', $gallery ); // se serializa igual que en dev (a:N:{i:0;i:ID;...}).
		set_post_thumbnail( $post_id, $gallery[0] );
	}

	// Polylang: asignar idioma por defecto si esta activo.
	if ( function_exists( 'pll_set_post_language' ) && function_exists( 'pll_default_language' ) ) {
		pll_set_post_language( $post_id, pll_default_language() );
	}

	WP_CLI::success( "Creado ID {$post_id}: {$p['title']} (" . count( $gallery ) . ' imagenes)' );
}

if ( $run && function_exists( 'wp_cache_flush' ) ) {
	wp_cache_flush();
}
