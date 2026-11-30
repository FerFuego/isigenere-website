<?php
/**
 * Noticias (ISI-024) — entradas nativas de WordPress (`post`) para "Blog, prensa y sector".
 *
 * Cómo publica el cliente una noticia (admin → Noticias → Añadir noticia):
 * - Título                → título de la card y del artículo.
 * - Contenido             → cuerpo del artículo (títulos H2 = "En este artículo", H3, párrafos, listas, imágenes, galería).
 *                           Firma del autor: insertar el pattern "Noticia — Firma del autor" (Insertar → Patrones → Isigenere).
 * - Extracto              → bajada de la card (si queda vacío se usan las primeras ~25 palabras del contenido).
 * - Imagen destacada      → foto de la card y del artículo; su "Leyenda" (biblioteca de medios) es el pie de foto.
 * - Categoría             → "Tipo de contenido" (Blog, En medios, Nota de prensa): etiqueta de la card y filtro.
 * - Etiquetas             → "Temas" (filtro "Temas").
 * - Fecha de publicación  → "Enero 2025" (mes y año) y filtro "Año".
 * - "Fijar en la parte superior del blog" → noticia destacada del listado (si no hay ninguna fijada: la más reciente).
 *
 * Copiado del sitio de referencia (inc/not.php). Listado: widget de Elementor `fs-not-listado` (plugin) en la página
 * Conocimiento → Noticias (/conocimiento/noticias/); su JS es assets/js/not/listado.js (encolado acá).
 * Artículo: single.php del tema (cabecera, índice, cuerpo y relacionadas en template-parts/not-*.php): el cuerpo se
 * escribe con el editor de bloques de WordPress (las noticias son contenido; Elementor solo edita páginas).
 * En una noticia el menú marca "Conocimiento": inc/nav.php (fs_nav_actual).
 * Contenido de ejemplo (el del Figma): wp fs-noticias-seed  (idempotente; --actualizar reescribe las existentes).
 */

defined( 'ABSPATH' ) || exit;

/** "Entradas" se llama "Noticias" en el admin (el cliente no ve la palabra "entrada"). */
add_filter(
	'post_type_labels_post',
	static function ( $labels ) {
		$fs_map = array(
			'name'                  => 'Noticias',
			'singular_name'         => 'Noticia',
			'add_new'               => 'Añadir noticia',
			'add_new_item'          => 'Añadir noticia',
			'edit_item'             => 'Editar noticia',
			'new_item'              => 'Nueva noticia',
			'view_item'             => 'Ver noticia',
			'view_items'            => 'Ver noticias',
			'search_items'          => 'Buscar noticias',
			'not_found'             => 'No hay noticias',
			'not_found_in_trash'    => 'No hay noticias en la papelera',
			'all_items'             => 'Todas las noticias',
			'menu_name'             => 'Noticias',
			'name_admin_bar'        => 'Noticia',
			'item_published'        => 'Noticia publicada.',
			'item_updated'          => 'Noticia actualizada.',
		);
		foreach ( $fs_map as $fs_k => $fs_v ) {
			$labels->$fs_k = $fs_v;
		}
		return $labels;
	}
);

/** Meses en castellano o inglés con mayúscula inicial ("Enero 2025" / "January 2025") según el idioma de la noticia. */
function fs_not_fecha( $post ) {
	$post  = get_post( $post );
	$lang  = ( function_exists( 'pll_get_post_language' ) && $post ) ? (string) pll_get_post_language( $post->ID, 'slug' ) : '';
	if ( '' === $lang ) {
		$lang = function_exists( 'fs_idioma_actual' ) ? fs_idioma_actual() : 'es';
	}
	$fs_meses = 'en' === $lang
		? array( 1 => 'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December' )
		: array( 1 => 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre' );
	return $fs_meses[ (int) get_post_time( 'n', false, $post ) ] . ' ' . get_post_time( 'Y', false, $post );
}

/** Texto escapado. La salida de los bloques pasa por wptexturize: el guion como entidad no se convierte en raya. */
function fs_not_txt( $text ) {
	return str_replace( '-', '&#45;', esc_html( $text ) );
}

/** Tipo de contenido = primera categoría del idioma de la noticia que no sea la de por defecto ("Uncategorized"/"Sin categoría"). */
function fs_not_tipo( $post ) {
	$post_id = is_object( $post ) ? $post->ID : (int) $post;
	$lang    = ( function_exists( 'pll_get_post_language' ) && $post_id ) ? (string) pll_get_post_language( $post_id, 'slug' ) : '';
	if ( '' === $lang ) {
		$lang = function_exists( 'fs_idioma_actual' ) ? fs_idioma_actual() : 'es';
	}
	$def_cat = (int) get_option( 'default_category' );
	$def_tr  = ( function_exists( 'pll_get_term' ) && $def_cat ) ? (int) pll_get_term( $def_cat, $lang ) : 0;
	$fs_cats = get_the_category( $post_id );
	$fallback = null;
	foreach ( $fs_cats as $fs_c ) {
		$cid = (int) $fs_c->term_id;
		if ( $cid === $def_cat || ( $def_tr && $cid === $def_tr ) || 0 === strpos( $fs_c->slug, 'uncategorized' ) || 0 === strpos( $fs_c->slug, 'sin-categoria' ) ) {
			continue;
		}
		if ( function_exists( 'pll_get_term_language' ) ) {
			$t_lang = (string) pll_get_term_language( $cid, 'slug' );
			if ( $t_lang === $lang ) {
				return $fs_c;
			}
		}
		if ( null === $fallback ) {
			$fallback = $fs_c;
		}
	}
	return $fallback;
}

/** Bajada de la card: el extracto o, si no hay, las primeras 20 palabras de los párrafos del cuerpo (Figma: ~20 palabras). */
function fs_not_bajada( $post ) {
	$post = get_post( $post );
	if ( has_excerpt( $post ) ) {
		return $post->post_excerpt;
	}
	$fs_txt  = array();
	$fs_walk = static function ( $blocks ) use ( &$fs_walk, &$fs_txt ) {
		foreach ( $blocks as $fs_b ) {
			if ( 'core/paragraph' === $fs_b['blockName'] ) {
				$fs_txt[] = wp_strip_all_tags( str_replace( '<br>', ' ', $fs_b['innerHTML'] ) );
			} elseif ( ! empty( $fs_b['innerBlocks'] ) ) {
				$fs_walk( $fs_b['innerBlocks'] );
			}
		}
	};
	$fs_walk( parse_blocks( $post->post_content ) );
	$fs_txt = $fs_txt ? implode( ' ', $fs_txt ) : wp_strip_all_tags( strip_shortcodes( $post->post_content ) );
	return wp_trim_words( html_entity_decode( $fs_txt, ENT_QUOTES, 'UTF-8' ), 20, '…' );
}

/** URL de la página del listado (Conocimiento → Noticias) en el idioma actual. */
function fs_not_listado_url() {
	if ( function_exists( 'fs_pagina_url' ) ) {
		return fs_pagina_url( 'conocimiento/noticias', '/conocimiento/noticias/' );
	}
	$fs_page = get_page_by_path( 'conocimiento/noticias' );
	return $fs_page ? get_permalink( $fs_page ) : home_url( '/conocimiento/noticias/' );
}

/** Foto de la card: la imagen destacada o, si no hay, la foto por defecto del tema. */
function fs_not_foto( $post, $size = 'medium_large', $lazy = true ) {
	$fs_attr = array( 'alt' => get_the_title( $post ) );
	if ( $lazy ) {
		$fs_attr['loading'] = 'lazy';
	}
	$fs_id = (int) get_post_thumbnail_id( $post );
	if ( $fs_id ) {
		return wp_get_attachment_image( $fs_id, $size, false, $fs_attr );
	}
	return '<img src="' . esc_url( get_theme_file_uri( 'assets/images/noticias/noticia.jpg' ) ) . '" alt="' . esc_attr( $fs_attr['alt'] ) . '"' . ( $lazy ? ' loading="lazy"' : '' ) . '>';
}

/**
 * Card de noticia (listado y "También te puede interesar"). Figma: card 1131:30642 / destacada 1131:30561;
 * mobile 1131:44781 / destacada 1131:44772. El diseño está en assets/css/sections/not-card.css.
 * Animación (motion.css): las cards entran con zoom (.fs-reveal--zoom); la destacada, con fundido y sus partes desde los
 * lados (.fs-reveal--fade + not-card.css). Las clases van en el markup para que también las traiga "Cargar más".
 *
 * @param WP_Post $post     Noticia.
 * @param string  $variante 'card' o 'destacada'.
 * @param string  $h        Etiqueta del título (h2/h3).
 */
function fs_not_card_html( $post, $variante = 'card', $h = 'h3' ) {
	$post  = get_post( $post );
	$lang  = ( function_exists( 'pll_get_post_language' ) && $post ) ? (string) pll_get_post_language( $post->ID, 'slug' ) : '';
	if ( '' === $lang ) {
		$lang = function_exists( 'fs_idioma_actual' ) ? fs_idioma_actual() : 'es';
	}
	$is_en = ( 'en' === $lang );
	$url   = get_permalink( $post );
	$title = get_the_title( $post );
	$tipo  = fs_not_tipo( $post );
	$leer  = $is_en ? 'Read article →' : 'Leer artículo →';
	$aria  = ( $is_en ? 'Read article: ' : 'Leer artículo: ' ) . wp_strip_all_tags( $title );
	ob_start();
	?>
	<article class="fs-not-card fs-not-card--<?php echo esc_attr( $variante ); ?> fs-reveal <?php echo 'destacada' === $variante ? 'fs-reveal--fade' : 'fs-reveal--zoom'; ?>">
		<a class="fs-not-card__foto" href="<?php echo esc_url( $url ); ?>" tabindex="-1" aria-hidden="true"><?php echo fs_not_foto( $post, 'destacada' === $variante ? 'large' : 'medium_large', 'destacada' !== $variante ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
		<?php if ( $tipo ) : ?>
			<span class="fs-not-tag fs-not-card__tag"><?php echo fs_not_txt( $tipo->name ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
		<?php endif; ?>
		<div class="fs-not-card__body">
			<p class="fs-not-card__fecha"><time datetime="<?php echo esc_attr( get_post_time( 'Y-m-d', false, $post ) ); ?>"><?php echo esc_html( fs_not_fecha( $post ) ); ?></time></p>
			<<?php echo tag_escape( $h ); ?> class="fs-not-card__title"><a href="<?php echo esc_url( $url ); ?>"><?php echo fs_not_txt( $title ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a></<?php echo tag_escape( $h ); ?>>
			<p class="fs-not-card__bajada"><?php echo fs_not_txt( fs_not_bajada( $post ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
			<a class="fs-not-card__link" href="<?php echo esc_url( $url ); ?>" aria-label="<?php echo esc_attr( $aria ); ?>"><?php echo esc_html( $leer ); ?></a>
		</div>
	</article>
	<?php
	return ob_get_clean();
}

/** Animación del artículo (assets/js/not/anim.js; capa común en motion.css/motion.js): solo en las noticias. */
add_action(
	'wp_enqueue_scripts',
	static function () {
		$rel = 'assets/js/not/anim.js';
		if ( ! is_singular( 'post' ) || ! file_exists( get_theme_file_path( $rel ) ) ) {
			return;
		}
		wp_enqueue_script( 'fs-not-anim', get_theme_file_uri( $rel ), array(), (string) filemtime( get_theme_file_path( $rel ) ), array( 'strategy' => 'defer', 'in_footer' => true ) );
	}
);

/* ---------- Artículo: "En este artículo" ---------- */

/** id de un título H2 del cuerpo (el ancla del índice). */
function fs_not_ancla( $text ) {
	$fs_slug = sanitize_title( wp_strip_all_tags( $text ) );
	return '' !== $fs_slug ? $fs_slug : 'seccion';
}

/**
 * Títulos H2 del contenido de una noticia (bloques core/heading de nivel 2, también dentro de grupos).
 *
 * @return array[] [ [ 'id' => ..., 'text' => ... ], ... ]
 */
function fs_not_titulos( $post ) {
	$fs_out  = array();
	$fs_walk = static function ( $blocks ) use ( &$fs_walk, &$fs_out ) {
		foreach ( $blocks as $fs_b ) {
			if ( 'core/heading' === $fs_b['blockName'] && 2 === (int) ( $fs_b['attrs']['level'] ?? 2 ) ) {
				$fs_text = trim( wp_strip_all_tags( $fs_b['innerHTML'] ) );
				if ( '' !== $fs_text ) {
					$fs_id = '';
					if ( preg_match( '/\sid="([^"]+)"/', $fs_b['innerHTML'], $fs_m ) ) {
						$fs_id = $fs_m[1];
					}
					$fs_out[] = array(
						'id'   => $fs_id ? $fs_id : fs_not_ancla( $fs_text ),
						'text' => html_entity_decode( $fs_text, ENT_QUOTES, 'UTF-8' ),
					);
				}
			}
			if ( ! empty( $fs_b['innerBlocks'] ) ) {
				$fs_walk( $fs_b['innerBlocks'] );
			}
		}
	};
	$fs_walk( parse_blocks( get_post( $post )->post_content ) );
	return $fs_out;
}

/** Los H2 del cuerpo de una noticia reciben su id (ancla del índice) si el cliente no le puso uno. */
add_filter(
	'render_block_core/heading',
	static function ( $html, $block ) {
		if ( ! is_singular( 'post' ) || 2 !== (int) ( $block['attrs']['level'] ?? 2 ) ) {
			return $html;
		}
		$fs_p = new WP_HTML_Tag_Processor( $html );
		if ( $fs_p->next_tag( 'h2' ) && null === $fs_p->get_attribute( 'id' ) ) {
			$fs_p->set_attribute( 'id', fs_not_ancla( $block['innerHTML'] ) );
			return $fs_p->get_updated_html();
		}
		return $html;
	},
	10,
	2
);

/* ---------- Contenido de ejemplo ---------- */

/**
 * Sube un archivo del tema a la biblioteca de medios una sola vez (meta _fs_not_seed = ruta en el tema).
 *
 * @return int ID del adjunto (0 si falló).
 */
function fs_not_seed_media( $rel, $title, $caption = '' ) {
	$fs_found = get_posts(
		array(
			'post_type'   => 'attachment',
			'post_status' => 'inherit',
			'meta_key'    => '_fs_not_seed', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'  => $rel, // phpcs:ignore WordPress.DB.SlowDBQuery
			'fields'      => 'ids',
			'numberposts' => 1,
		)
	);
	if ( $fs_found ) {
		return (int) $fs_found[0];
	}
	$fs_src = get_theme_file_path( $rel );
	$fs_up  = wp_upload_bits( basename( $rel ), null, (string) file_get_contents( $fs_src ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	if ( ! empty( $fs_up['error'] ) ) {
		WP_CLI::warning( "$rel: {$fs_up['error']}" );
		return 0;
	}
	$fs_type = wp_check_filetype( $fs_up['file'] );
	$fs_id   = wp_insert_attachment(
		array(
			'post_title'     => $title,
			'post_excerpt'   => $caption,
			'post_mime_type' => $fs_type['type'],
			'post_status'    => 'inherit',
		),
		$fs_up['file']
	);
	require_once ABSPATH . 'wp-admin/includes/image.php';
	wp_update_attachment_metadata( $fs_id, wp_generate_attachment_metadata( $fs_id, $fs_up['file'] ) );
	update_post_meta( $fs_id, '_wp_attachment_image_alt', $title );
	update_post_meta( $fs_id, '_fs_not_seed', $rel );
	return (int) $fs_id;
}

/** Cuerpo del artículo del Figma (1131:31532 / mobile 1131:44905) en bloques nativos. */
function fs_not_seed_cuerpo( $galeria_id, $autor_id ) {
	$p   = static fn( $t ) => "<!-- wp:paragraph -->\n<p>$t</p>\n<!-- /wp:paragraph -->\n\n";
	$h2  = static fn( $t ) => "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">$t</h2>\n<!-- /wp:heading -->\n\n";
	$h3  = static fn( $t ) => "<!-- wp:heading {\"level\":3} -->\n<h3 class=\"wp-block-heading\">$t</h3>\n<!-- /wp:heading -->\n\n";
	$img = static function ( $id, $cap ) {
		$src = esc_url( wp_get_attachment_image_url( $id, 'large' ) );
		return "<!-- wp:image {\"id\":$id,\"sizeSlug\":\"large\",\"linkDestination\":\"none\"} -->\n<figure class=\"wp-block-image size-large\"><img src=\"$src\" alt=\"\" class=\"wp-image-$id\"/><figcaption class=\"wp-element-caption\">$cap</figcaption></figure>\n<!-- /wp:image -->\n\n";
	};
	$cap = 'Panel en instalación flotante — baja acumulación de polvo';
	$out = $h2( 'El problema de la temperatura en los paneles solares' )
		. $p( 'Los paneles fotovoltaicos son máquinas diseñadas para captar luz, pero tienen un enemigo silencioso: el calor. La eficiencia de un panel estándar de silicio cristalino cae aproximadamente un 0,4% por cada grado Celsius que supera los 25°C de temperatura de célula. En pleno verano, un panel en tierra puede alcanzar fácilmente los 60–70°C en su cara trasera, lo que supone una pérdida de rendimiento de entre el 14% y el 18% respecto a sus condiciones nominales.' )
		. $p( 'Esta degradación por temperatura es uno de los factores que más afectan a la producción real de una instalación fotovoltaica, y suele estar subestimado en los estudios de viabilidad que toman como referencia las condiciones STC (Standard Test Conditions, que se miden a 25°C).' )
		. $h3( 'El factor que a menudo se olvida: la suciedad' )
		. $p( 'La humedad relativa más alta sobre las superficies de agua reduce la acumulación de polvo y partículas sobre los módulos. En instalaciones terrestres en zonas áridas, las pérdidas por suciedad pueden suponer entre un 2% y un 5% de la producción anual. En instalaciones flotantes, este factor se reduce de forma significativa.' )
		. "<!-- wp:gallery {\"linkTo\":\"none\"} -->\n<figure class=\"wp-block-gallery has-nested-images columns-default is-cropped\">"
		. rtrim( $img( $galeria_id, $cap ) . $img( $galeria_id, $cap ) . $img( $galeria_id, $cap ) )
		. "</figure>\n<!-- /wp:gallery -->\n\n"
		. $h2( 'Por qué el agua cambia la ecuación' )
		. $p( 'Las instalaciones flotantes se benefician de un mecanismo físico que las terrestres no pueden aprovechar: la evaporación y la conducción de calor del agua. La lámina de agua sobre la que descansa la instalación actúa como un disipador térmico pasivo, manteniendo la temperatura ambiente del entorno inmediato de los paneles entre 5°C y 10°C por debajo de la que registraría una instalación equivalente en tierra.<br>A esto se suma el efecto de la brisa generada sobre superficies de agua, que favorece la convección y acelera la disipación del calor acumulado en los módulos. El resultado neto es que la temperatura de célula en una instalación flotante es sistemáticamente inferior a la de una instalación en tierra bajo las mismas condiciones de irradiación.' );

	// Firma: el mismo markup que el pattern not-firma, con la foto de la biblioteca
	$src  = esc_url( wp_get_attachment_image_url( $autor_id, 'thumbnail' ) );
	$out .= "<!-- wp:group {\"className\":\"fs-not-firma\",\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group fs-not-firma\"><!-- wp:image {\"id\":$autor_id,\"sizeSlug\":\"thumbnail\",\"linkDestination\":\"none\",\"className\":\"fs-not-firma__foto\"} -->\n<figure class=\"wp-block-image size-thumbnail fs-not-firma__foto\"><img src=\"$src\" alt=\"Emilio Pons\" class=\"wp-image-$autor_id\"/></figure>\n<!-- /wp:image -->\n\n<!-- wp:paragraph {\"className\":\"fs-not-firma__texto\"} -->\n<p class=\"fs-not-firma__texto\"><strong>Emilio Pons</strong><br>Director de Ingeniería y Desarrollo · Isigenere</p>\n<!-- /wp:paragraph --></div>\n<!-- /wp:group -->";
	return $out;
}

/*
 * Carga inicial: las noticias del Figma. Listado 1131:30511 (destacada + 3 filas de 3 cards con 3 noticias que se repiten;
 * en la fila 3, columna 1 va el artículo) y el artículo 1131:31532 ("¿Por qué la solar flotante es más eficiente que en tierra?", con el cuerpo del Figma).
 * Uso: docker compose exec -T wordpress wp --allow-root fs-noticias-seed [--actualizar]
 * Idempotente: crea lo que falta (por slug); con --actualizar vuelve a escribir título, fecha, extracto, contenido, términos e imagen.
 */
if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command(
		'fs-noticias-seed',
		static function ( $args, $assoc ) {
			kses_remove_filters(); // WP-CLI corre sin usuario: sin esto se filtrarían los bloques del cuerpo
			$actualizar = ! empty( $assoc['actualizar'] );

			// Tipos de contenido (categorías) — Figma: etiquetas de las cards
			$tipos = array(
				'blog'           => 'Blog',
				'en-medios'      => 'En medios',
				'nota-de-prensa' => 'Nota de prensa',
			);
			foreach ( $tipos as $slug => $name ) {
				if ( ! term_exists( $slug, 'category' ) ) {
					wp_insert_term( $name, 'category', array( 'slug' => $slug ) );
				}
			}

			$foto    = fs_not_seed_media( 'assets/images/noticias/noticia.jpg', 'Instalación Isifloating en balsa de riego', 'Vista aérea de una instalación Isifloating en balsa de riego · Comunidad Valenciana.' );
			$galeria = fs_not_seed_media( 'assets/images/noticias/galeria-placeholder.png', 'Imagen pendiente (placeholder del Figma)', '' );
			$autor   = fs_not_seed_media( 'assets/images/noticias/autor.jpg', 'Emilio Pons', '' );

			$placeholder = "<!-- wp:paragraph -->\n<p>[Contenido pendiente: el Figma solo diseña el cuerpo de «¿Por qué la solar flotante es más eficiente que en tierra?». Reemplazar este párrafo por el texto de la noticia.]</p>\n<!-- /wp:paragraph -->";

			// Las 3 noticias que se repiten en el listado + el artículo. Temas (etiquetas): de ejemplo, a confirmar.
			$base = array(
				'anclaje'   => array( 'Cómo elegir el sistema de anclaje adecuado para tu embalse', 'blog', 'Guía técnica para entender las diferencias entre anclajes rígidos, semielásticos y elásticos según el tipo de cuerpo de agua.', 'Tecnología' ),
				'medios'    => array( 'Energías Renovables, «La solar flotante en España tiene potencial para 7,5 GW»', 'en-medios', 'Entrevista con el equipo de Isigenere sobre el mercado español, los principales obstáculos regulatorios y las oportunidades en embalses de la CHE.', 'Mercado' ),
				'version'   => array( 'Isigenere lanza la versión 5.0 de Isifloating.', 'nota-de-prensa', 'La nueva versión del sistema flotante está optimizada para los módulos fotovoltaicos de alta potencia que dominan el mercado actual.', 'Producto' ),
				'eficiente' => array( '¿Por qué la solar flotante es más eficiente que en tierra?', 'blog', '', 'Tecnología' ),
			);

			// slug => [ noticia, fecha, fijada ]. Orden del listado de Figma: destacada (fijada) y la grilla por fecha descendente.
			// El artículo ocupa el lugar de la 3.ª repetición de "Cómo elegir…" (fila 3, columna 1): 10 noticias, sin "Cargar más".
			$filas = array(
				'como-elegir-el-sistema-de-anclaje-adecuado-para-tu-embalse' => array( 'anclaje', '2025-01-30 10:00:00', true ),
				'como-elegir-el-sistema-de-anclaje-2'                        => array( 'anclaje', '2025-01-28 10:00:00', false ),
				'energias-renovables-solar-flotante-espana-7-5-gw'           => array( 'medios', '2025-01-27 10:00:00', false ),
				'isigenere-lanza-la-version-5-0-de-isifloating'              => array( 'version', '2025-01-26 10:00:00', false ),
				'como-elegir-el-sistema-de-anclaje-3'                        => array( 'anclaje', '2025-01-25 10:00:00', false ),
				'energias-renovables-solar-flotante-espana-2'                => array( 'medios', '2025-01-24 10:00:00', false ),
				'isigenere-lanza-la-version-5-0-2'                           => array( 'version', '2025-01-23 10:00:00', false ),
				'por-que-la-solar-flotante-es-mas-eficiente-que-en-tierra'   => array( 'eficiente', '2025-01-22 10:00:00', false ),
				'energias-renovables-solar-flotante-espana-3'                => array( 'medios', '2025-01-21 10:00:00', false ),
				'isigenere-lanza-la-version-5-0-3'                           => array( 'version', '2025-01-20 10:00:00', false ),
			);

			$creadas      = 0;
			$actualizadas = 0;
			$fijadas      = array();
			foreach ( $filas as $slug => $f ) {
				list( $key, $fecha, $fijada ) = $f;
				list( $titulo, $tipo, $bajada, $tema ) = $base[ $key ];
				$existing = get_page_by_path( $slug, OBJECT, 'post' );
				if ( $fijada ) {
					$fijadas[] = $existing ? $existing->ID : 0;
				}
				if ( $existing && ! $actualizar ) {
					continue;
				}
				$data = array(
					'post_type'     => 'post',
					'post_status'   => 'publish',
					'post_title'    => $titulo,
					'post_name'     => $slug,
					'post_excerpt'  => $bajada,
					'post_date'     => $fecha,
					'post_date_gmt' => get_gmt_from_date( $fecha ),
					'post_content'  => 'eficiente' === $key ? fs_not_seed_cuerpo( $galeria, $autor ) : $placeholder,
					'post_author'   => 1,
				);
				if ( $existing ) {
					$data['ID'] = $existing->ID;
				}
				$id = wp_insert_post( wp_slash( $data ), true );
				if ( is_wp_error( $id ) ) {
					WP_CLI::warning( "$slug: " . $id->get_error_message() );
					continue;
				}
				wp_set_object_terms( $id, $tipo, 'category' );
				wp_set_object_terms( $id, $tema, 'post_tag' );
				if ( $foto ) {
					set_post_thumbnail( $id, $foto );
				}
				if ( $fijada ) {
					$fijadas[ count( $fijadas ) - 1 ] = $id;
				}
				$existing ? $actualizadas++ : $creadas++;
			}
			foreach ( array_filter( $fijadas ) as $id ) {
				stick_post( $id );
			}

			// La entrada de ejemplo de WordPress ("Hello world!") no es una noticia: a la papelera si nadie la tocó.
			$hello = get_page_by_path( 'hello-world', OBJECT, 'post' );
			if ( $hello && 'publish' === $hello->post_status && false !== strpos( $hello->post_content, 'Welcome to WordPress' ) ) {
				wp_trash_post( $hello->ID );
				WP_CLI::log( 'Entrada "Hello world!" a la papelera.' );
			}

			WP_CLI::success( "Noticias: $creadas creadas, $actualizadas actualizadas, " . ( count( $filas ) - $creadas - $actualizadas ) . ' sin cambios.' );
		},
		array(
			'shortdesc' => 'Carga las noticias del Figma (entradas nativas). Idempotente.',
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

/** Filtros y "Cargar más" del listado (assets/js/not/listado.js = blocks/not-listado/view.js de la referencia): sin [data-fs-not-lis] no hace nada. */
add_action(
	'wp_enqueue_scripts',
	static function () {
		$rel = 'assets/js/not/listado.js';
		if ( file_exists( get_theme_file_path( $rel ) ) ) {
			wp_enqueue_script( 'fs-not-listado', get_theme_file_uri( $rel ), array(), (string) filemtime( get_theme_file_path( $rel ) ), array( 'strategy' => 'defer', 'in_footer' => true ) );
		}
	}
);
