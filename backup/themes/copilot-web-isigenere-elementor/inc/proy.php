<?php
/**
 * Proyectos (ISI-017) — tipo de contenido "Proyecto", sus taxonomías y campos, y el comando de carga inicial.
 *
 * Cada proyecto es una entrada del tipo `proyecto` (el cliente las crea en el admin → Proyectos):
 * - Título            → nombre del proyecto ("Canal de Isabel II - Torrelaguna").
 * - Imagen destacada  → foto de la card (sin imagen: assets/images/proyectos/proyecto.jpg).
 * - Orden (Atributos) → posición en "Todos los proyectos" (menor primero).
 * - País              → taxonomía `proyecto_pais` (bandera = assets/icons/banderas/<slug del país>.svg). Filtro "País".
 * - Sector            → taxonomía `proyecto_sector` (etiqueta verde de la card: Riego, Hidroeléctrica…). Filtro "Tipo".
 * - Campos (panel "Datos del proyecto"): año, tipo de cuerpo de agua, uso, potencia + unidad, posición en destacados.
 * La página de detalle (single) la resuelve otro ticket: el contenido del editor queda libre para eso.
 *
 * Listado: widget `fs-proy-listado`; carrusel: widget `fs-proy-destacados` (plugin; los dos consultan este tipo de contenido).
 * Copiado de inc/proy.php de la referencia (ISE: Páginas B). El cuerpo y los campos de cada proyecto se editan en el editor
 * de bloques de WordPress (Elementor gratis no tiene plantillas de entrada: la ficha es single-proyecto.php del tema hijo;
 * ver DECISIONS "Proyectos: tipo de contenido con editor de bloques y ficha en PHP").
 * Carga inicial (los 31 proyectos del Figma): wp fs-proyectos-seed  (idempotente; --actualizar reescribe los campos).
 */

defined( 'ABSPATH' ) || exit;

const FS_PROY_VERSION = '1'; // subir si cambian las reglas de URL (fuerza un flush una vez)

/** Campos del proyecto: meta registrada con show_in_rest (editable en el panel del editor). */
function fs_proy_meta_fields() {
	return array(
		'fs_proy_anio'      => array( 'type' => 'string', 'label' => 'Año' ),
		'fs_proy_cuerpo'    => array( 'type' => 'string', 'label' => 'Tipo de cuerpo de agua' ),
		'fs_proy_uso'       => array( 'type' => 'string', 'label' => 'Uso' ),
		'fs_proy_potencia'  => array( 'type' => 'string', 'label' => 'Potencia' ),
		'fs_proy_unidad'    => array( 'type' => 'string', 'label' => 'Unidad' ),
		'fs_proy_destacado' => array( 'type' => 'integer', 'label' => 'Posición en Proyectos destacados (0 = no)' ),
	);
}

add_action(
	'init',
	static function () {
		register_post_type(
			'proyecto',
			array(
				'labels'        => array(
					'name'               => 'Proyectos',
					'singular_name'      => 'Proyecto',
					'add_new'            => 'Añadir proyecto',
					'add_new_item'       => 'Añadir proyecto',
					'edit_item'          => 'Editar proyecto',
					'new_item'           => 'Nuevo proyecto',
					'view_item'          => 'Ver proyecto',
					'search_items'       => 'Buscar proyectos',
					'not_found'          => 'No hay proyectos',
					'not_found_in_trash' => 'No hay proyectos en la papelera',
					'all_items'          => 'Todos los proyectos',
					'menu_name'          => 'Proyectos',
				),
				'public'        => true,
				'show_in_rest'  => true,
				'menu_position' => 20,
				'menu_icon'     => 'dashicons-location-alt',
				'has_archive'   => false, // el listado es la página /proyectos/ (widget fs-proy-listado)
				'rewrite'       => array( 'slug' => 'proyectos', 'with_front' => false ),
				'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields', 'page-attributes', 'revisions' ),
			)
		);

		$fs_tax = array(
			'proyecto_pais'   => array( 'País', 'Países', 'pais' ),
			'proyecto_sector' => array( 'Sector', 'Sectores', 'sector' ),
		);
		foreach ( $fs_tax as $fs_slug => $fs_t ) {
			register_taxonomy(
				$fs_slug,
				'proyecto',
				array(
					'labels'            => array(
						'name'          => $fs_t[1],
						'singular_name' => $fs_t[0],
						'all_items'     => 'Todos',
						'add_new_item'  => 'Añadir ' . strtolower( $fs_t[0] ),
						'edit_item'     => 'Editar ' . strtolower( $fs_t[0] ),
						'search_items'  => 'Buscar',
						'menu_name'     => $fs_t[1],
					),
					'hierarchical'      => true, // casillas en el editor: se elige de la lista, no se escribe a mano
					'public'            => false,
					'show_ui'           => true,
					'show_in_rest'      => true,
					'show_admin_column' => true,
					'rewrite'           => false,
				)
			);
		}

		foreach ( fs_proy_meta_fields() as $fs_key => $fs_f ) {
			register_post_meta(
				'proyecto',
				$fs_key,
				array(
					'type'          => $fs_f['type'],
					'single'        => true,
					'default'       => 'integer' === $fs_f['type'] ? 0 : '',
					'show_in_rest'  => true,
					'auth_callback' => static fn() => current_user_can( 'edit_posts' ),
				)
			);
		}

		// Reglas de URL del tipo de contenido: un flush por versión (local, develop y main), no en cada carga.
		if ( get_option( 'fs_proy_rewrite' ) !== FS_PROY_VERSION ) {
			flush_rewrite_rules( false );
			update_option( 'fs_proy_rewrite', FS_PROY_VERSION );
		}
	}
);

/** Polylang: habilitar traducción del CPT 'proyecto'. */
add_filter(
	'pll_get_post_types',
	static function ( $post_types ) {
		$post_types['proyecto'] = 'proyecto';
		return $post_types;
	},
	10,
	1
);

/** Opciones configurables de los desplegables "Uso" y "Unidad" (Proyectos → Uso y Unidades). */
function fs_proy_usos_opciones(): array {
	$default = array( 'Autoconsumo', 'Conectada a red', 'Self-consumption', 'Grid-connected' );
	$saved   = get_option( 'fs_proy_usos_opciones', null );
	if ( ! is_array( $saved ) || empty( $saved ) ) {
		return $default;
	}
	return array_values( array_unique( array_filter( array_map( 'trim', $saved ) ) ) );
}

function fs_proy_unidades_opciones(): array {
	$default = array( 'kW', 'MW', 'MWp', 'MWdc' );
	$saved   = get_option( 'fs_proy_unidades_opciones', null );
	if ( ! is_array( $saved ) || empty( $saved ) ) {
		return $default;
	}
	return array_values( array_unique( array_filter( array_map( 'trim', $saved ) ) ) );
}

/** Submenú "Proyectos → Uso y Unidades" para añadir o editar opciones de los desplegables sin tocar código. */
add_action(
	'admin_menu',
	static function () {
		add_submenu_page(
			'edit.php?post_type=proyecto',
			'Uso y Unidades',
			'Uso y Unidades',
			'edit_posts',
			'fs-proy-opciones',
			static function () {
				if ( ! current_user_can( 'edit_posts' ) ) {
					return;
				}
				$guardado = false;
				if ( isset( $_POST['fs_proy_opciones_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fs_proy_opciones_nonce'] ) ), 'fs_proy_guardar_opciones' ) ) {
					$usos_raw     = isset( $_POST['fs_proy_usos'] ) ? sanitize_textarea_field( wp_unslash( $_POST['fs_proy_usos'] ) ) : '';
					$unidades_raw = isset( $_POST['fs_proy_unidades'] ) ? sanitize_textarea_field( wp_unslash( $_POST['fs_proy_unidades'] ) ) : '';
					$usos         = array_values( array_unique( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', $usos_raw ) ) ) ) );
					$unidades     = array_values( array_unique( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', $unidades_raw ) ) ) ) );
					if ( $usos ) {
						update_option( 'fs_proy_usos_opciones', $usos );
					}
					if ( $unidades ) {
						update_option( 'fs_proy_unidades_opciones', $unidades );
					}
					$guardado = true;
				}
				$usos     = fs_proy_usos_opciones();
				$unidades = fs_proy_unidades_opciones();
				?>
				<div class="wrap">
					<h1>Opciones de Uso y Unidades (Proyectos)</h1>
					<?php if ( $guardado ) : ?>
						<div class="notice notice-success is-dismissible"><p>Opciones actualizadas correctamente.</p></div>
					<?php endif; ?>
					<p>Estas opciones alimentan los desplegables <strong>Uso</strong> y <strong>Unidad</strong> dentro del panel <em>Datos del proyecto</em> al editar cualquier proyecto. Escribe una opción por línea (en español e inglés).</p>
					<form method="post">
						<?php wp_nonce_field( 'fs_proy_guardar_opciones', 'fs_proy_opciones_nonce' ); ?>
						<table class="form-table" role="presentation">
							<tr>
								<th scope="row"><label for="fs_proy_usos">Opciones de «Uso»</label></th>
								<td>
									<textarea name="fs_proy_usos" id="fs_proy_usos" rows="6" cols="40" class="regular-text"><?php echo esc_textarea( implode( "\n", $usos ) ); ?></textarea>
									<p class="description">Una opción por línea (ej.: <code>Autoconsumo</code>, <code>Conectada a red</code>, <code>Self-consumption</code>, <code>Grid-connected</code>).</p>
								</td>
							</tr>
							<tr>
								<th scope="row"><label for="fs_proy_unidades">Opciones de «Unidad»</label></th>
								<td>
									<textarea name="fs_proy_unidades" id="fs_proy_unidades" rows="5" cols="40" class="regular-text"><?php echo esc_textarea( implode( "\n", $unidades ) ); ?></textarea>
									<p class="description">Una unidad por línea (ej.: <code>kW</code>, <code>MW</code>, <code>MWp</code>, <code>MWdc</code>).</p>
								</td>
							</tr>
						</table>
						<?php submit_button( 'Guardar opciones' ); ?>
					</form>
				</div>
				<?php
			}
		);
	}
);

/** Panel "Datos del proyecto" en el editor (JS sin build: inc/proy-ficha-editor.js). */
add_action(
	'enqueue_block_editor_assets',
	static function () {
		$fs_screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( ! $fs_screen || 'proyecto' !== $fs_screen->post_type ) {
			return;
		}
		$fs_file = get_theme_file_path( 'inc/proy-ficha-editor.js' );
		wp_enqueue_script(
			'fs-proy-ficha-editor',
			get_theme_file_uri( 'inc/proy-ficha-editor.js' ),
			array( 'wp-plugins', 'wp-editor', 'wp-element', 'wp-components', 'wp-core-data', 'wp-data' ),
			(string) filemtime( $fs_file ),
			true
		);
		wp_add_inline_script(
			'fs-proy-ficha-editor',
			'window.fsProyEditorOpts = ' . wp_json_encode(
				array(
					'usos'     => fs_proy_usos_opciones(),
					'unidades' => fs_proy_unidades_opciones(),
				)
			) . ';',
			'before'
		);
	}
);

/** Columnas útiles en el listado del admin. */
add_filter(
	'manage_proyecto_posts_columns',
	static function ( $cols ) {
		$cols['fs_proy_anio']      = 'Año';
		$cols['fs_proy_potencia']  = 'Potencia';
		$cols['fs_proy_destacado'] = 'Destacado';
		return $cols;
	}
);
add_action(
	'manage_proyecto_posts_custom_column',
	static function ( $col, $id ) {
		if ( 'fs_proy_potencia' === $col ) {
			echo esc_html( trim( get_post_meta( $id, 'fs_proy_potencia', true ) . ' ' . get_post_meta( $id, 'fs_proy_unidad', true ) ) );
		} elseif ( 'fs_proy_destacado' === $col ) {
			$fs_d = (int) get_post_meta( $id, 'fs_proy_destacado', true );
			echo $fs_d ? esc_html( (string) $fs_d ) : '—';
		} elseif ( 'fs_proy_anio' === $col ) {
			echo esc_html( get_post_meta( $id, 'fs_proy_anio', true ) );
		}
	},
	10,
	2
);

/**
 * Traduce al inglés las etiquetas de país, sector, cuerpo de agua y uso cuando el idioma actual es 'en'.
 */
function fs_proy_traducir_meta( string $val, string $lang = '' ): string {
	if ( '' === $lang ) {
		$lang = function_exists( 'fs_idioma_actual' ) ? fs_idioma_actual() : 'es';
	}
	if ( 'en' !== $lang || '' === $val ) {
		return $val;
	}
	static $map = array(
		// Países
		'España'              => 'Spain',
		'Estados Unidos'      => 'United States',
		'Francia'             => 'France',
		'Países Bajos'        => 'Netherlands',
		'Alemania'            => 'Germany',
		'Kenia'               => 'Kenya',
		'Portugal'            => 'Portugal',
		'Seychelles'          => 'Seychelles',
		'Ecuador'             => 'Ecuador',
		'Colombia'            => 'Colombia',
		'Israel'              => 'Israel',
		'Chile'               => 'Chile',
		// Sectores
		'Riego'               => 'Irrigation',
		'Hidroeléctrica'      => 'Hydroelectric',
		'Industrial'          => 'Industrial',
		'Gestión del agua'    => 'Water management',
		'Otros usos'          => 'Other uses',
		'Acuicultura'         => 'Aquaculture',
		// Cuerpos de agua
		'Balsa de riego'      => 'Irrigation pond',
		'Embalse'             => 'Reservoir',
		'Cantera'             => 'Quarry',
		'Lago'                => 'Lake',
		'NearShore'           => 'NearShore',
		// Uso de energía
		'Autoconsumo'         => 'Self-consumption',
		'Conectada a red'     => 'Grid-connected',
	);
	return $map[ $val ] ?? $val;
}

/**
 * Datos de un proyecto listos para la card (los usan los bloques proy-listado y proy-destacados).
 *
 * @param WP_Post|int $post Proyecto.
 * @return array
 */
function fs_proy_card( $post ) {
	$post   = get_post( $post );
	$lang   = ( function_exists( 'pll_get_post_language' ) && $post ) ? (string) pll_get_post_language( $post->ID, 'slug' ) : '';
	if ( '' === $lang ) {
		$lang = function_exists( 'fs_idioma_actual' ) ? fs_idioma_actual() : 'es';
	}
	$pais   = get_the_terms( $post, 'proyecto_pais' );
	$sector = get_the_terms( $post, 'proyecto_sector' );
	$pais   = is_array( $pais ) ? $pais[0] : null;
	$sector = is_array( $sector ) ? $sector[0] : null;
	$m      = static fn( $k ) => (string) get_post_meta( $post->ID, $k, true );

	$flag = '';
	if ( $pais && file_exists( get_theme_file_path( 'assets/icons/banderas/' . $pais->slug . '.svg' ) ) ) {
		$flag = get_theme_file_uri( 'assets/icons/banderas/' . $pais->slug . '.svg' );
	}

	// Potencia en kW para el filtro (MW y MWp × 1000)
	$pot = (float) str_replace( ',', '.', preg_replace( '/[^0-9,.]/', '', $m( 'fs_proy_potencia' ) ) );
	$kw  = 0 === stripos( $m( 'fs_proy_unidad' ), 'mw' ) ? $pot * 1000 : $pot;

	return array(
		'id'          => $post->ID,
		'title'       => $post->post_title,
		'url'         => get_permalink( $post ),
		'thumb_id'    => (int) get_post_thumbnail_id( $post ),
		'pais'        => $pais ? fs_proy_traducir_meta( $pais->name, $lang ) : '',
		'pais_slug'   => $pais ? $pais->slug : '',
		'flag'        => $flag,
		'sector'      => $sector ? fs_proy_traducir_meta( $sector->name, $lang ) : '',
		'sector_slug' => $sector ? $sector->slug : '',
		'anio'        => $m( 'fs_proy_anio' ),
		'cuerpo'      => fs_proy_traducir_meta( $m( 'fs_proy_cuerpo' ), $lang ),
		'uso'         => fs_proy_traducir_meta( $m( 'fs_proy_uso' ), $lang ),
		'potencia'    => $m( 'fs_proy_potencia' ),
		'unidad'      => $m( 'fs_proy_unidad' ),
		'kw'          => $kw,
	);
}

/**
 * Texto escapado para las cards. El contenido de la página pasa por wptexturize (the_content), que cambia " - " por una raya
 * (–): Figma usa guion. El guion como entidad no lo toca.
 */
function fs_proy_txt( $text ) {
	return str_replace( '-', '&#45;', esc_html( $text ) );
}

/**
 * Texto del enlace de las fichas de proyecto ("Ver caso →" / "See project →"). Un solo lugar por idioma para todo el
 * sitio: Apariencia > Header y Footer > Proyectos (opción proy_enlace_texto). Vacío = el texto por defecto del idioma.
 * Lo usan el carrusel de Inicio, Proyectos destacados, el listado de Proyectos y "Otros proyectos" de cada ficha.
 */
function fs_proy_enlace_txt( string $lang = '' ): string {
	if ( '' === $lang ) {
		$lang = fs_idioma_actual();
	}
	$def = 'en' === $lang ? 'See project →' : 'Ver caso →';
	return function_exists( 'fs_hf_opt' ) ? fs_hf_opt( 'proy_enlace_texto', $def, $lang ) : $def;
}

/** El mismo texto sin la flecha, para el aria-label del enlace ("Ver caso: <proyecto>"): el nombre accesible coincide con lo que se lee. */
function fs_proy_enlace_label( string $lang = '' ): string {
	return trim( str_replace( '→', '', fs_proy_enlace_txt( $lang ) ) );
}

/** Rango de potencia del filtro (Figma 1131:33852: menos de 1 MW · entre 1 y 5 MW · más de 5 MW). */
function fs_proy_rango( $kw ) {
	if ( $kw < 1000 ) {
		return 'menos-1';
	}
	return $kw <= 5000 ? '1-5' : 'mas-5';
}

/** Foto de la card: la imagen destacada o, si no hay, la foto por defecto del tema. */
function fs_proy_foto( array $p, $size = 'medium_large' ) {
	if ( $p['thumb_id'] ) {
		return wp_get_attachment_image( $p['thumb_id'], $size, false, array( 'loading' => 'lazy', 'alt' => $p['title'] ) );
	}
	return '<img src="' . esc_url( get_theme_file_uri( 'assets/images/proyectos/proyecto.jpg' ) ) . '" alt="' . esc_attr( $p['title'] ) . '" loading="lazy">';
}

/**
 * Proyectos publicados en el orden del listado (Orden, después título).
 *
 * @param array $extra Argumentos extra de WP_Query.
 * @return WP_Post[]
 */
function fs_proy_query( array $extra = array() ) {
	$lang = function_exists( 'fs_idioma_actual' ) ? fs_idioma_actual() : 'es';
	return get_posts(
		array_merge(
			array(
				'post_type'        => 'proyecto',
				'post_status'      => 'publish',
				'posts_per_page'   => -1,
				'orderby'          => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
				'lang'             => $lang,
				'suppress_filters' => false,
			),
			$extra
		)
	);
}

/*
 * Carga inicial: los 31 proyectos del listado de Figma (1131:36635, 1131:37219) + los 4 destacados (1131:36830 / mobile 1131:42585).
 * Uso: docker compose exec -T wordpress wp --allow-root fs-proyectos-seed [--actualizar]
 * Idempotente: crea lo que falta (por slug); con --actualizar vuelve a escribir país, sector, campos y orden de los existentes.
 */
if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command(
		'fs-proyectos-seed',
		static function ( $args, $assoc ) {
			$actualizar = ! empty( $assoc['actualizar'] );
			$paises     = array(
				'espana'       => 'España',
				'usa'          => 'Estados Unidos',
				'portugal'     => 'Portugal',
				'francia'      => 'Francia',
				'seychelles'   => 'Seychelles',
				'ecuador'      => 'Ecuador',
				'paises-bajos' => 'Países Bajos',
				'colombia'     => 'Colombia',
				'kenia'        => 'Kenia',
				'alemania'     => 'Alemania',
				'israel'       => 'Israel',
				'chile'        => 'Chile',
			);
			foreach ( $paises as $slug => $name ) {
				if ( ! term_exists( $slug, 'proyecto_pais' ) ) {
					wp_insert_term( $name, 'proyecto_pais', array( 'slug' => $slug ) );
				}
			}
			$sectores = array( 'Riego', 'Hidroeléctrica', 'Industrial', 'Gestión del agua', 'Otros usos', 'Acuicultura' );
			foreach ( $sectores as $name ) {
				if ( ! term_exists( sanitize_title( $name ), 'proyecto_sector' ) ) {
					wp_insert_term( $name, 'proyecto_sector', array( 'slug' => sanitize_title( $name ) ) );
				}
			}

			// nombre | país | sector | año | cuerpo de agua | uso | potencia | unidad | destacado
			$filas = array(
				array( 'C.R Campo de Cartagena', 'espana', 'Riego', '2026', 'Balsa de riego', 'Autoconsumo', '1,56', 'MW', 2 ),
				array( 'EDF - Cheylas', 'francia', 'Hidroeléctrica', '2026', 'Embalse', 'Conectada a red', '42,9', 'MW', 0 ),
				array( 'White Pine - Pleasanton', 'usa', 'Industrial', '2026', 'Cantera', 'Autoconsumo', '11,9', 'MW', 1 ),
				array( 'EDIA - Beja', 'portugal', 'Riego', '2025', 'Embalse', 'Autoconsumo', '24,0', 'MW', 0 ),
				array( 'QAIR - Mahé', 'seychelles', 'Otros usos', '2025', 'NearShore', 'Conectada a red', '5,8', 'MWp', 0 ),
				array( 'Perpignan', 'francia', 'Riego', '2024', 'Balsa de riego', 'Autoconsumo', '500', 'kW', 0 ),
				array( 'Canal de Isabel II - Torrelaguna', 'espana', 'Gestión del agua', '2023', 'Balsa de riego', 'Autoconsumo', '1,7', 'MW', 3 ),
				array( 'Herdade dos Mourinhos - Ladoeiro', 'portugal', 'Riego', '2023', 'Lago', 'Autoconsumo', '450', 'kW', 0 ),
				array( 'C.R. del Zújar - Villagonzalo', 'espana', 'Riego', '2023', 'Balsa de riego', 'Autoconsumo', '2,0', 'MW', 0 ),
				array( 'Don Simón’s Juice Factory', 'espana', 'Riego', '2023', 'Balsa de riego', 'Autoconsumo', '540', 'kW', 0 ),
				array( 'Exportcambrit - Guayaquil', 'ecuador', 'Acuicultura', '2023', 'Acuicultura', 'Autoconsumo', '300', 'kW', 0 ),
				array( 'EDP - Alqueva', 'portugal', 'Hidroeléctrica', '2022', 'Embalse', 'Conectada a red', '5,0', 'MW', 4 ),
				array( 'BillyBird Park Drakenrijk - Limburg', 'paises-bajos', 'Otros usos', '2022', 'Lago', 'Conectada a red', '7,0', 'MW', 0 ),
				array( 'Urra Utility - Montería', 'colombia', 'Hidroeléctrica', '2022', 'Embalse', 'Conectada a red', '1,4', 'MW', 0 ),
				array( 'Dehesa de Yeguas', 'espana', 'Riego', '2022', 'Balsa de riego', 'Autoconsumo', '1,6', 'MW', 0 ),
				array( 'C.R. Surandevalo - Huelva', 'espana', 'Riego', '2022', 'Balsa de riego', 'Autoconsumo', '1,1', 'MW', 0 ),
				array( 'C.R. Aguilas - Murcia', 'espana', 'Riego', '2022', 'Balsa de riego', 'Autoconsumo', '786', 'kW', 0 ),
				array( 'Barrax - Albacete', 'espana', 'Riego', '2022', 'Balsa de riego', 'Autoconsumo', '628', 'kW', 0 ),
				array( 'Atens - Tarragona', 'espana', 'Industrial', '2022', 'Balsa de riego', 'Autoconsumo', '106', 'kW', 0 ),
				array( 'C.R. Lliria', 'espana', 'Riego', '2021', 'Balsa de riego', 'Autoconsumo', '870', 'kW', 0 ),
				array( 'Flower Farm - Naivasha', 'kenia', 'Riego', '2021', 'Balsa de riego', 'Autoconsumo', '69', 'kW', 0 ),
				array( 'C.R. Mérida', 'espana', 'Riego', '2020', 'Balsa de riego', 'Autoconsumo', '2,5', 'MW', 0 ),
				array( 'C.R. Guadiana', 'espana', 'Riego', '2020', 'Balsa de riego', 'Autoconsumo', '1,7', 'MW', 0 ),
				array( 'Heidelberger - Dettelbach', 'alemania', 'Industrial', '2020', 'Cantera', 'Autoconsumo', '739', 'kW', 0 ),
				array( 'Acciona - Sierra Brava', 'espana', 'Hidroeléctrica', '2020', 'Embalse', 'Conectada a red', '446', 'kW', 0 ),
				array( 'Rilland', 'paises-bajos', 'Riego', '2020', 'Balsa de riego', 'Conectada a red', '338', 'kW', 0 ),
				array( 'Hefer Magae', 'israel', 'Gestión del agua', '2020', 'Balsa de riego', 'Conectada a red', '234', 'kW', 0 ),
				array( 'Large Winery - San Felipe', 'chile', 'Riego', '2019', 'Balsa de riego', 'Autoconsumo', '230', 'kW', 0 ),
				array( 'Concha y Toro - Leyda', 'chile', 'Riego', '2019', 'Balsa de riego', 'Autoconsumo', '115', 'kW', 0 ),
				array( 'C.R. Lorca - Huerto Chico', 'espana', 'Riego', '2016', 'Balsa de riego', 'Autoconsumo', '400', 'kW', 0 ),
				array( 'C.R. Virgen de la Paz - Agost', 'espana', 'Riego', '2009', 'Balsa de riego', 'Conectada a red', '320', 'kW', 0 ),
			);

			$creados = 0;
			$actualizados = 0;
			foreach ( $filas as $i => $f ) {
				list( $nombre, $pais, $sector, $anio, $cuerpo, $uso, $pot, $unidad, $dest ) = $f;
				$slug     = sanitize_title( $nombre );
				$existing = get_page_by_path( $slug, OBJECT, 'proyecto' );
				if ( $existing && ! $actualizar ) {
					continue;
				}
				$data = array(
					'post_type'   => 'proyecto',
					'post_status' => 'publish',
					'post_title'  => $nombre,
					'post_name'   => $slug,
					'menu_order'  => $i + 1,
				);
				if ( $existing ) {
					$data['ID'] = $existing->ID;
				}
				$id = wp_insert_post( wp_slash( $data ), true );
				if ( is_wp_error( $id ) ) {
					WP_CLI::warning( "$nombre: " . $id->get_error_message() );
					continue;
				}
				wp_set_object_terms( $id, $pais, 'proyecto_pais' );
				wp_set_object_terms( $id, sanitize_title( $sector ), 'proyecto_sector' );
				$meta = array(
					'fs_proy_anio'      => $anio,
					'fs_proy_cuerpo'    => $cuerpo,
					'fs_proy_uso'       => $uso,
					'fs_proy_potencia'  => $pot,
					'fs_proy_unidad'    => $unidad,
					'fs_proy_destacado' => $dest,
				);
				foreach ( $meta as $k => $v ) {
					update_post_meta( $id, $k, $v );
				}
				$existing ? $actualizados++ : $creados++;
			}
			flush_rewrite_rules( false );
			WP_CLI::success( "Proyectos: $creados creados, $actualizados actualizados, " . ( count( $filas ) - $creados - $actualizados ) . ' sin cambios.' );
		},
		array(
			'shortdesc' => 'Carga los proyectos del Figma (tipo de contenido Proyecto). Idempotente.',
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

/** Filtros del listado (view.js del bloque proy-listado de la referencia): en todo el sitio; sin listado no hace nada. */
add_action(
	'wp_enqueue_scripts',
	static function () {
		$rel = 'assets/js/proy/listado.js';
		if ( file_exists( get_theme_file_path( $rel ) ) ) {
			wp_enqueue_script( 'fs-proy-listado', get_theme_file_uri( $rel ), array(), (string) filemtime( get_theme_file_path( $rel ) ), array( 'strategy' => 'defer', 'in_footer' => true ) );
		}
	}
);
