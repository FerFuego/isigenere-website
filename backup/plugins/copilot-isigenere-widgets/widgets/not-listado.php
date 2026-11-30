<?php
/**
 * Noticias — Blog, prensa y sector (migas, título, bajada + filtros, buscador, destacada, grilla y "Cargar más") — widget
 * de sección. Markup = pattern "not-listado" + bloque "not-listado" (render.php) de la referencia (tema:
 * sections/not-listado.css y not-card.css; desplegables y "Cargar más": assets/js/not/listado.js). Filtros y búsqueda
 * del lado del servidor (parámetros tema, tipo, anio, buscar, pag). Las noticias son entradas de WordPress (tema:
 * inc/not.php; admin → Noticias): el cliente las carga ahí. Editable acá: migas, título y bajada.
 */

defined( 'ABSPATH' ) || exit;

class FS_Widget_Not_Listado extends FS_Widget_Base {

	public function get_name() {
		return 'fs-not-listado';
	}

	public function get_title() {
		return 'Noticias — Listado';
	}

	public function get_icon() {
		return 'eicon-posts-grid';
	}

	public static function editable(): array {
		return array( 'migas', 'titulo', 'texto' );
	}

	protected function register_controls() {
		$this->campos(
			array(
				'migas'  => array( 'html', 'Migas (links y negrita)' ),
				'titulo' => array( 'text', 'Título' ),
				'texto'  => array( 'text', 'Bajada' ),
			)
		);
		$this->start_controls_section( 'noticias', array( 'label' => 'Noticias' ) );
		$this->add_control(
			'noticias_aviso',
			array(
				'type' => \Elementor\Controls_Manager::RAW_HTML,
				'raw'  => 'Las tarjetas, los filtros y la destacada salen de <strong>Noticias</strong> en el menú del administrador (la destacada es la noticia fijada en la parte superior del blog).',
			)
		);
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		?>
<section class="wp-block-group alignfull fs-section fs-not-listado is-layout-flow wp-block-group-is-layout-flow">
<p class="fs-not-listado__crumbs"><?php echo self::html( $s['migas'] ); ?></p>
<h1 class="wp-block-heading fs-not-listado__title"><?php echo self::txt( $s['titulo'] ); ?></h1>
<p class="fs-not-listado__text"><?php echo self::txt( $s['texto'] ); ?></p>
<?php $this->listado(); ?>
</section>
		<?php
	}

	/** Filtros + destacada + grilla: render.php del bloque not-listado de la referencia (funciones del tema: inc/not.php). */
	private function listado(): void {
		if ( ! function_exists( 'fs_not_card_html' ) ) {
			return;
		}
		$fs_lang      = function_exists( 'fs_idioma_actual' ) ? fs_idioma_actual() : 'es';
		$fs_is_en     = ( 'en' === $fs_lang );
		$fs_por_tanda = 9;
		$fs_get       = static fn( $k ) => isset( $_GET[ $k ] ) ? sanitize_text_field( wp_unslash( $_GET[ $k ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		// ISE-047 (pedido de la clienta): varias opciones por filtro, como en Proyectos. En la URL van separadas por coma
		// (?tema=a,b), en el orden en que se eligieron; dentro de un filtro se suman (O) y los filtros se combinan (Y).
		$fs_lista = static fn( $k, $limpiar ) => array_values( array_unique( array_filter( array_map( $limpiar, explode( ',', $fs_get( $k ) ) ), 'strlen' ) ) );
		$fs_f     = array(
			'tema'   => $fs_lista( 'tema', 'sanitize_title' ),
			'tipo'   => $fs_lista( 'tipo', 'sanitize_title' ),
			'anio'   => $fs_lista( 'anio', static fn( $y ) => preg_match( '/^\d{4}$/', trim( $y ) ) ? trim( $y ) : '' ),
			'buscar' => $fs_get( 'buscar' ),
		);
		$fs_tanda   = max( 1, (int) $fs_get( 'pag' ) );
		$fs_activos = array_filter( $fs_f );
		$fs_base    = is_singular() ? get_permalink( get_queried_object_id() ) : fs_not_listado_url();
		$fs_url     = static function ( array $over ) use ( $fs_f, $fs_base ) {
			$q = array_map( static fn( $v ) => is_array( $v ) ? implode( ',', $v ) : $v, array_merge( $fs_f, array( 'pag' => '' ) ) );
			return esc_url( add_query_arg( array_filter( array_merge( $q, $over ), 'strlen' ), $fs_base ) );
		};
		// URL con un valor puesto o quitado de un filtro
		$fs_toggle = static function ( $key, $val ) use ( $fs_f, $fs_url ) {
			$l = $fs_f[ $key ];
			$l = in_array( (string) $val, $l, true ) ? array_diff( $l, array( (string) $val ) ) : array_merge( $l, array( (string) $val ) );
			return $fs_url( array( $key => implode( ',', $l ) ) );
		};

		// Noticias publicadas en el idioma actual para calcular filtros reales (temas, tipos y años) sin mezclar idiomas ni papelera
		$fs_all_ids = get_posts(
			array(
				'post_type'        => 'post',
				'post_status'      => 'publish',
				'posts_per_page'   => -1,
				'lang'             => $fs_lang,
				'suppress_filters' => false,
				'fields'           => 'ids',
			)
		);

		$fs_opts = array(
			'tema' => array(),
			'tipo' => array(),
			'anio' => array(),
		);
		if ( $fs_all_ids ) {
			$fs_tags = wp_get_object_terms( $fs_all_ids, 'post_tag' );
			if ( is_array( $fs_tags ) ) {
				foreach ( $fs_tags as $fs_t ) {
					if ( function_exists( 'pll_get_term_language' ) ) {
						$t_lang = (string) pll_get_term_language( $fs_t->term_id, 'slug' );
						if ( '' !== $t_lang && $t_lang !== $fs_lang ) {
							continue;
						}
					}
					$fs_opts['tema'][ $fs_t->slug ] = $fs_t->name;
				}
				asort( $fs_opts['tema'], SORT_LOCALE_STRING );
			}
			$def_cat  = (int) get_option( 'default_category' );
			$def_tr   = ( function_exists( 'pll_get_term' ) && $def_cat ) ? (int) pll_get_term( $def_cat, $fs_lang ) : 0;
			$fs_cats  = wp_get_object_terms( $fs_all_ids, 'category' );
			if ( is_array( $fs_cats ) ) {
				foreach ( $fs_cats as $fs_t ) {
					$cid = (int) $fs_t->term_id;
					if ( $cid === $def_cat || ( $def_tr && $cid === $def_tr ) || 0 === strpos( $fs_t->slug, 'uncategorized' ) || 0 === strpos( $fs_t->slug, 'sin-categoria' ) ) {
						continue;
					}
					if ( function_exists( 'pll_get_term_language' ) ) {
						$t_lang = (string) pll_get_term_language( $cid, 'slug' );
						if ( '' !== $t_lang && $t_lang !== $fs_lang ) {
							continue;
						}
					}
					$fs_opts['tipo'][ $fs_t->slug ] = $fs_t->name;
				}
				asort( $fs_opts['tipo'], SORT_LOCALE_STRING );
			}
			foreach ( $fs_all_ids as $fs_pid ) {
				$fs_y = (string) get_post_time( 'Y', false, $fs_pid );
				if ( '' !== $fs_y ) {
					$fs_opts['anio'][ $fs_y ] = $fs_y;
				}
			}
			krsort( $fs_opts['anio'] );
		}

		$fs_labels = $fs_is_en ? array(
			'tema' => 'Topics',
			'tipo' => 'Content type',
			'anio' => 'Year',
		) : array(
			'tema' => 'Temas',
			'tipo' => 'Tipo de contenido',
			'anio' => 'Año',
		);

		// Destacada: solo sin filtros ni búsqueda, restringida al idioma activo
		$fs_dest = null;
		if ( ! $fs_activos ) {
			$fs_sticky = array_map( 'intval', (array) get_option( 'sticky_posts', array() ) );
			if ( $fs_sticky ) {
				$fs_dest = get_posts(
					array(
						'post__in'            => $fs_sticky,
						'numberposts'         => 1,
						'ignore_sticky_posts' => true,
						'lang'                => $fs_lang,
						'suppress_filters'    => false,
					)
				);
			}
			if ( empty( $fs_dest ) ) {
				$fs_dest = get_posts(
					array(
						'numberposts'         => 1,
						'ignore_sticky_posts' => true,
						'lang'                => $fs_lang,
						'suppress_filters'    => false,
					)
				);
			}
			$fs_dest = $fs_dest ? $fs_dest[0] : null;
		}

		$fs_args = array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => $fs_por_tanda * $fs_tanda,
			'ignore_sticky_posts' => true,
			'orderby'             => 'date',
			'order'               => 'DESC',
			'post__not_in'        => $fs_dest ? array( $fs_dest->ID ) : array(),
			'lang'                => $fs_lang,
			'tax_query'           => array(), // phpcs:ignore WordPress.DB.SlowDBQuery
		);
		if ( $fs_f['tema'] ) {
			$fs_args['tax_query'][] = array( 'taxonomy' => 'post_tag', 'field' => 'slug', 'terms' => $fs_f['tema'], 'operator' => 'IN' );
		}
		if ( $fs_f['tipo'] ) {
			$fs_args['tax_query'][] = array( 'taxonomy' => 'category', 'field' => 'slug', 'terms' => $fs_f['tipo'], 'operator' => 'IN' );
		}
		if ( $fs_f['anio'] ) {
			$fs_args['date_query'] = array_merge( array( 'relation' => 'OR' ), array_map( static fn( $y ) => array( 'year' => (int) $y ), $fs_f['anio'] ) );
		}
		if ( '' !== $fs_f['buscar'] ) {
			$fs_args['s'] = $fs_f['buscar'];
		}
		$fs_q   = new WP_Query( $fs_args );
		$fs_mas = $fs_q->found_posts > count( $fs_q->posts );
		$fs_uid = wp_unique_id( 'fs-not-lis-' );
		?>
		<div class="fs-not-lis wp-block-copilot-web-isigenere-not-listado" data-fs-not-lis>
			<div class="fs-not-lis__tools fs-reveal">
				<div class="fs-not-lis__bar">
					<span class="fs-not-lis__label"><?php echo esc_html( $fs_is_en ? 'Filter by:' : 'Filtrar por:' ); ?></span>
					<?php foreach ( $fs_labels as $fs_key => $fs_label ) : ?>
						<div class="fs-not-lis__dd fs-not-lis__dd--<?php echo esc_attr( $fs_key ); ?><?php echo $fs_f[ $fs_key ] ? ' is-active' : ''; ?>">
							<button type="button" class="fs-not-lis__pill" aria-expanded="false" aria-controls="<?php echo esc_attr( "$fs_uid-$fs_key" ); ?>"><?php echo esc_html( $fs_label ); ?></button>
							<div class="fs-not-lis__panel" id="<?php echo esc_attr( "$fs_uid-$fs_key" ); ?>" hidden>
								<button type="button" class="fs-not-lis__head" data-close aria-label="<?php echo esc_attr( ( $fs_is_en ? 'Close ' : 'Cerrar ' ) . $fs_label ); ?>"><?php echo esc_html( $fs_label ); ?></button>
								<ul class="fs-not-lis__opts">
									<?php if ( ! $fs_opts[ $fs_key ] ) : ?>
										<li class="fs-not-lis__none"><?php echo esc_html( $fs_is_en ? 'No options yet' : 'Sin opciones todavía' ); ?></li>
									<?php endif; ?>
									<?php foreach ( $fs_opts[ $fs_key ] as $fs_val => $fs_txt ) : ?>
										<?php $fs_on = in_array( (string) $fs_val, $fs_f[ $fs_key ], true ); ?>
										<li><a class="fs-not-lis__opt" data-key="<?php echo esc_attr( $fs_key ); ?>" data-value="<?php echo esc_attr( (string) $fs_val ); ?>" href="<?php echo $fs_toggle( $fs_key, $fs_val ); // phpcs:ignore WordPress.Security.EscapeOutput ?>"<?php echo $fs_on ? ' aria-current="true"' : ''; ?>><?php echo esc_html( $fs_txt ); ?></a></li>
									<?php endforeach; ?>
								</ul>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
				<form class="fs-not-lis__search fs-field-fx" role="search" method="get" action="<?php echo esc_url( $fs_base ); ?>">
					<?php foreach ( array( 'tema', 'tipo', 'anio' ) as $fs_key ) : ?>
						<?php if ( $fs_f[ $fs_key ] ) : ?>
							<input type="hidden" name="<?php echo esc_attr( $fs_key ); ?>" value="<?php echo esc_attr( implode( ',', $fs_f[ $fs_key ] ) ); ?>">
						<?php endif; ?>
					<?php endforeach; ?>
					<label class="screen-reader-text" for="<?php echo esc_attr( "$fs_uid-q" ); ?>"><?php echo esc_html( $fs_is_en ? 'Search news' : 'Buscar noticias' ); ?></label>
					<input class="fs-not-lis__input" id="<?php echo esc_attr( "$fs_uid-q" ); ?>" type="search" name="buscar" value="<?php echo esc_attr( $fs_f['buscar'] ); ?>" placeholder="<?php echo esc_attr( $fs_is_en ? 'Search' : 'Buscar' ); ?>">
					<button class="fs-not-lis__go" type="submit" aria-label="<?php echo esc_attr( $fs_is_en ? 'Search' : 'Buscar' ); ?>"></button>
				</form>
			</div>

			<?php // Filtros aplicados (ISE-043): una línea debajo de «Filtrar por:» con cada filtro (y la búsqueda) y su ×, como en Proyectos ?>
			<?php if ( $fs_activos ) : ?>
				<div class="fs-not-lis__applied" aria-label="<?php echo esc_attr( $fs_is_en ? 'Applied filters' : 'Filtros aplicados' ); ?>">
					<?php foreach ( $fs_labels as $fs_key => $fs_label ) : ?>
						<?php foreach ( $fs_f[ $fs_key ] as $fs_val ) : ?>
							<?php $fs_txt = (string) ( $fs_opts[ $fs_key ][ $fs_val ] ?? $fs_val ); ?>
							<a class="fs-not-lis__chip" href="<?php echo $fs_toggle( $fs_key, $fs_val ); // phpcs:ignore WordPress.Security.EscapeOutput ?>" aria-label="<?php echo esc_attr( ( $fs_is_en ? 'Remove filter ' : 'Quitar filtro ' ) . $fs_txt ); ?>"><?php echo esc_html( $fs_txt ); ?> <span aria-hidden="true">×</span></a>
						<?php endforeach; ?>
					<?php endforeach; ?>
					<?php if ( '' !== $fs_f['buscar'] ) : ?>
						<a class="fs-not-lis__chip" href="<?php echo $fs_url( array( 'buscar' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>" aria-label="<?php echo esc_attr( $fs_is_en ? 'Remove search' : 'Quitar búsqueda' ); ?>">«<?php echo esc_html( $fs_f['buscar'] ); ?>» <span aria-hidden="true">×</span></a>
					<?php endif; ?>
					<a class="fs-not-lis__clear" href="<?php echo esc_url( $fs_base ); ?>"><?php echo esc_html( $fs_is_en ? 'Clear filters' : 'Limpiar filtros' ); ?> <span aria-hidden="true">×</span></a>
				</div>
			<?php endif; ?>

			<?php if ( $fs_dest ) : ?>
				<div class="fs-not-lis__destacada">
					<?php echo fs_not_card_html( $fs_dest, 'destacada', 'h2' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				</div>
			<?php endif; ?>

			<div class="fs-not-lis__grid" id="<?php echo esc_attr( "$fs_uid-grid" ); ?>">
				<?php foreach ( $fs_q->posts as $fs_p ) : ?>
					<?php echo fs_not_card_html( $fs_p, 'card', 'h3' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<?php endforeach; ?>
			</div>
			<?php if ( ! $fs_q->posts && ! $fs_dest ) : ?>
				<p class="fs-not-lis__empty"><?php echo esc_html( $fs_is_en ? 'No news match these filters.' : 'No hay noticias con estos filtros.' ); ?></p>
			<?php endif; ?>
			<?php if ( $fs_mas ) : ?>
				<p class="fs-not-lis__more"><a class="fs-not-lis__more-link fs-btn-fx fs-btn-fx--claro" href="<?php echo $fs_url( array( 'pag' => (string) ( $fs_tanda + 1 ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>" data-more><?php echo esc_html( $fs_is_en ? 'Load more' : 'Cargar más' ); ?></a></p>
			<?php endif; ?>
		</div>
		<?php
	}
}
