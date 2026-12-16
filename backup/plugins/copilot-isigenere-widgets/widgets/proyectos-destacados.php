<?php
/**
 * Proyectos destacados (Home, franja 09: título + carrusel de cards con flechas + botón) — widget de sección. Markup =
 * pattern "proyectos-destacados" + bloque "proyectos-carrusel" de la referencia (tema: assets/css/sections/
 * proyectos-destacados.css + proyectos-carrusel.css; flechas: assets/js/carousel-arrows.js por [data-fs-carousel]).
 * Editable: título, intro, botón y los proyectos del carrusel (el cliente puede agregar, quitar y ordenar).
 * Cuando exista el tipo de contenido "proyecto" (Páginas B) el carrusel puede pasar a leerlos de ahí.
 */

defined( 'ABSPATH' ) || exit;

class FS_Widget_Proyectos_Destacados extends FS_Widget_Base {

	public function get_name() {
		return 'fs-proyectos-destacados';
	}

	public function get_title() {
		return 'Proyectos destacados (carrusel)';
	}

	public function get_icon() {
		return 'eicon-slider-push';
	}

	public static function editable(): array {
		return array(
			'aviso_fichas',
			'titulo',
			'intro',
			'proyectos' => array( 'campos' => array( 'proyecto_id' ), 'filas' => 'libres' ),
			'boton_texto',
			'boton_enlace',
		);
	}

	/**
	 * Opciones para el selector con buscador: todos los proyectos publicados (ES/EN).
	 *
	 * @return array<string, string>
	 */
	protected static function opciones_proyectos(): array {
		$opts  = array( '' => '— Seleccionar proyecto —' );
		$posts = get_posts(
			array(
				'post_type'        => 'proyecto',
				'post_status'      => 'publish',
				'posts_per_page'   => -1,
				'orderby'          => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
				'lang'             => '',
				'suppress_filters' => false,
			)
		);
		foreach ( $posts as $post ) {
			$plang = function_exists( 'pll_get_post_language' ) ? strtoupper( (string) pll_get_post_language( $post->ID, 'slug' ) ) : '';
			$pref  = $plang ? '[' . $plang . '] ' : '';
			$opts[ (string) $post->ID ] = $pref . $post->post_title;
		}
		return $opts;
	}

	/**
	 * Devuelve hasta $limit proyectos destacados (fs_proy_destacado > 0) en el idioma indicado,
	 * completando con los siguientes proyectos publicados si hay menos de $limit destacados.
	 *
	 * @return WP_Post[]
	 */
	protected static function proyectos_por_defecto( string $lang = '', int $limit = 5 ): array {
		if ( '' === $lang ) {
			$lang = function_exists( 'fs_idioma_actual' ) ? fs_idioma_actual() : 'es';
		}
		$destacados = get_posts(
			array(
				'post_type'        => 'proyecto',
				'post_status'      => 'publish',
				'posts_per_page'   => $limit,
				'meta_key'         => 'fs_proy_destacado', // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_value'       => 0, // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_compare'     => '>',
				'meta_type'        => 'NUMERIC',
				'orderby'          => array( 'meta_value_num' => 'ASC', 'menu_order' => 'ASC' ),
				'lang'             => $lang,
				'suppress_filters' => false,
			)
		);
		if ( count( $destacados ) >= $limit ) {
			return $destacados;
		}
		$ids_excluidos = array_map( static fn( $p ) => $p->ID, $destacados );
		$restantes     = get_posts(
			array(
				'post_type'        => 'proyecto',
				'post_status'      => 'publish',
				'posts_per_page'   => $limit - count( $destacados ),
				'post__not_in'     => $ids_excluidos,
				'orderby'          => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
				'lang'             => $lang,
				'suppress_filters' => false,
			)
		);
		return array_merge( $destacados, $restantes );
	}

	/** Filas por defecto del repeater (los 5 destacados del idioma actual). */
	protected static function default_repeater_items(): array {
		$items = array();
		foreach ( self::proyectos_por_defecto( '', 5 ) as $post ) {
			$items[] = array( 'proyecto_id' => (string) $post->ID );
		}
		return $items;
	}

	protected function register_controls() {
		$this->campos(
			array(
				'aviso_fichas' => array( 'aviso', self::aviso_fichas( true ) ),
				'titulo'       => array( 'html', 'Título' ),
				'intro'        => array( 'html', 'Introducción' ),
				'proyectos'    => array(
					'lista',
					'Proyectos',
					array(
						'proyecto_id' => array( 'select2', 'Proyecto', self::opciones_proyectos() ),
					),
					'Proyecto #{{{ proyecto_id }}}',
					self::default_repeater_items(),
				),
				'boton_texto'  => array( 'text', 'Botón: texto' ),
				'boton_enlace' => array( 'enlace', 'Botón: enlace' ),
			)
		);
	}

	/**
	 * Carrusel de fichas (div .fs-pcar con flechas): lo comparten este widget y fs-proyectos-carrusel (Home nativa).
	 * Cada fila del repeater trae un proyecto_id; se muestra su traducción al idioma actual (Polylang), sin repetidos ni
	 * borradores. Sin filas válidas: los destacados del idioma (fs_proy_destacado), completando hasta 5.
	 *
	 * @param array $items Filas del repeater "proyectos".
	 */
	protected static function carrusel_html( array $items ): string {
		$lang  = function_exists( 'fs_idioma_actual' ) ? fs_idioma_actual() : 'es';
		$is_en = ( 'en' === $lang );

		$posts = array();
		$seen  = array();
		foreach ( $items as $item ) {
			$pid = isset( $item['proyecto_id'] ) ? (int) $item['proyecto_id'] : 0;
			if ( $pid <= 0 ) {
				continue;
			}
			if ( function_exists( 'pll_get_post' ) ) {
				$tr_id = (int) pll_get_post( $pid, $lang );
				if ( $tr_id > 0 ) {
					$pid = $tr_id;
				}
			}
			if ( isset( $seen[ $pid ] ) ) {
				continue;
			}
			$post = get_post( $pid );
			if ( $post && 'proyecto' === $post->post_type && 'publish' === $post->post_status ) {
				$seen[ $pid ] = true;
				$posts[]      = $post;
			}
		}

		// Fallback automatico si la instancia aun tiene datos legacy sin proyecto_id o el repeater vacio.
		if ( empty( $posts ) ) {
			$posts = self::proyectos_por_defecto( $lang, 5 );
		}
		ob_start();
		?>
<div class="fs-pcar wp-block-copilot-web-isigenere-proyectos-carrusel" data-fs-carousel="">
	<button type="button" class="fs-pcar__prev" data-prev aria-label="<?php echo esc_attr( $is_en ? 'Previous projects' : 'Proyectos anteriores' ); ?>"><img decoding="async" src="<?php echo self::tema( 'assets/icons/flecha-izq.svg' ); ?>" width="40" height="38" alt=""></button>
	<div class="fs-pcar__track" data-track>
		<?php
		foreach ( $posts as $post ) :
			$p = function_exists( 'fs_proy_card' ) ? fs_proy_card( $post ) : array();
			if ( empty( $p ) ) {
				continue;
			}
			?>
			<article class="fs-pcar__card">
				<div class="fs-pcar__foto">
					<?php echo function_exists( 'fs_proy_foto' ) ? fs_proy_foto( $p, 'medium_large' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput ?>
				</div>
				<div class="fs-pcar__chips">
					<?php if ( ! empty( $p['flag'] ) ) : ?>
						<img class="fs-pcar__flag" src="<?php echo esc_url( $p['flag'] ); ?>" width="29" height="29" alt="<?php echo esc_attr( $p['pais'] ); ?>">
					<?php endif; ?>
					<?php if ( ! empty( $p['sector'] ) ) : ?>
						<span class="fs-pcar__tag"><?php echo esc_html( $p['sector'] ); ?></span>
					<?php endif; ?>
				</div>
				<h3 class="fs-pcar__title"><?php echo function_exists( 'fs_proy_txt' ) ? fs_proy_txt( $p['title'] ) : esc_html( $p['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h3>
				<p class="fs-pcar__meta"><?php echo esc_html( $p['anio'] ); ?><br><?php echo esc_html( $p['cuerpo'] ); ?><br><?php echo esc_html( $p['uso'] ); ?></p>
				<?php if ( '' !== $p['potencia'] ) : ?>
					<p class="fs-pcar__power"><span><?php echo esc_html( $p['potencia'] ); ?></span> <?php echo esc_html( $p['unidad'] ); ?></p>
				<?php endif; ?>
				<a class="fs-pcar__link" href="<?php echo esc_url( $p['url'] ); ?>" aria-label="<?php echo esc_attr( self::enlace_fichas_label( $is_en, $p['title'] ) ); ?>"><img decoding="async" src="<?php echo self::tema( 'assets/icons/ver-caso.svg' ); ?>" width="112" height="14" alt=""><span class="fs-pcar__link-txt" aria-hidden="true"><?php echo esc_html( self::enlace_fichas_txt( $is_en ) ); ?></span></a>
			</article>
		<?php endforeach; ?>
	</div>
	<button type="button" class="fs-pcar__next" data-next aria-label="<?php echo esc_attr( $is_en ? 'More projects' : 'Más proyectos' ); ?>"><img decoding="async" src="<?php echo self::tema( 'assets/icons/flecha-der.svg' ); ?>" width="40" height="38" alt=""></button>
</div>
		<?php
		return rtrim( (string) ob_get_clean() ) . "\n";
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		?>
<section class="wp-block-group alignfull fs-section fs-proyectos is-layout-flow wp-block-group-is-layout-flow">
<h2 class="wp-block-heading fs-proyectos__title"><?php echo self::html( $s['titulo'] ); ?></h2>
<p class="fs-proyectos__intro"><?php echo self::html( $s['intro'] ); ?></p>
<?php echo static::carrusel_html( (array) ( $s['proyectos'] ?? array() ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
<?php echo self::boton( 'fs-proyectos', $s['boton_texto'], $s['boton_enlace'] ); ?>
</section>
		<?php
	}
}
