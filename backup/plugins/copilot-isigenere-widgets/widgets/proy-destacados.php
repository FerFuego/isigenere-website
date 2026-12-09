<?php
/**
 * Proyectos — Destacados (Figma 1131:36825, franja 02; carrusel 1131:36830 / mobile 1131:42583) — widget de sección.
 * Markup = pattern "proy-destacados" + bloque "proy-destacados" de la referencia (tema: assets/css/sections/
 * proy-destacados-bloque.css + proy-destacados.css; flechas: assets/js/carousel-arrows.js por [data-fs-carousel]).
 * Editable: el título. Los proyectos salen del tipo de contenido Proyecto (los que tienen "Posición en Proyectos
 * destacados" > 0, en ese orden: tema, inc/proy.php); se editan desde Proyectos en el admin.
 */

defined( 'ABSPATH' ) || exit;

class FS_Widget_Proy_Destacados extends FS_Widget_Base {

	public function get_name() {
		return 'fs-proy-destacados';
	}

	public function get_title() {
		return 'Proyectos: destacados (carrusel)';
	}

	public function get_icon() {
		return 'eicon-slider-push';
	}

	public static function editable(): array {
		return array( 'aviso_fichas', 'titulo' );
	}

	protected function register_controls() {
		$this->campos(
			array(
				'aviso_fichas' => array( 'aviso', self::aviso_fichas() ),
				'titulo'       => array( 'html', 'Título' ),
			)
		);
	}

	protected function render() {
		$s     = $this->get_settings_for_display();
		$lang  = function_exists( 'fs_idioma_actual' ) ? fs_idioma_actual() : 'es';
		$is_en = ( 'en' === $lang );
		$posts = function_exists( 'fs_proy_query' ) ? fs_proy_query(
			array(
				'meta_key'     => 'fs_proy_destacado', // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_value'   => 0, // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_compare' => '>',
				'meta_type'    => 'NUMERIC',
				'orderby'      => array( 'meta_value_num' => 'ASC', 'menu_order' => 'ASC' ),
			)
		) : array();
		?>
<section class="wp-block-group alignfull fs-section fs-proy-destacados is-layout-flow wp-block-group-is-layout-flow">
<h2 class="wp-block-heading fs-proy-destacados__title"><?php echo self::html( $s['titulo'] ); ?></h2>
<div class="fs-proy-dcar wp-block-copilot-web-isigenere-proy-destacados" data-fs-carousel="">
	<button type="button" class="fs-proy-dcar__prev" data-prev aria-label="<?php echo esc_attr( $is_en ? 'Previous projects' : 'Proyectos anteriores' ); ?>"><img decoding="async" src="<?php echo self::tema( 'assets/icons/flecha-izq.svg' ); ?>" width="40" height="38" alt=""></button>
	<div class="fs-proy-dcar__track" data-track>
		<?php foreach ( $posts as $post ) : $p = fs_proy_card( $post ); ?>
		<article class="fs-proy-dcar__card fs-reveal fs-reveal--zoom">
			<div class="fs-proy-dcar__foto"><?php echo fs_proy_foto( $p, 'medium_large' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			<div class="fs-proy-dcar__chips">
				<?php if ( $p['flag'] ) : ?>
				<img decoding="async" class="fs-proy-dcar__flag" src="<?php echo esc_url( $p['flag'] ); ?>" width="29" height="29" alt="<?php echo esc_attr( $p['pais'] ); ?>">
				<?php endif; ?>
				<?php if ( $p['sector'] ) : ?>
				<span class="fs-proy-dcar__tag"><?php echo esc_html( $p['sector'] ); ?></span>
				<?php endif; ?>
			</div>
			<h3 class="fs-proy-dcar__title"><?php echo fs_proy_txt( $p['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h3>
			<p class="fs-proy-dcar__meta"><?php echo esc_html( $p['anio'] ); ?><br><?php echo esc_html( $p['cuerpo'] ); ?><br><?php echo esc_html( $p['uso'] ); ?></p>
			<?php if ( '' !== $p['potencia'] ) : ?>
			<p class="fs-proy-dcar__power"><span class="fs-count"><?php echo esc_html( $p['potencia'] ); ?></span> <?php echo esc_html( $p['unidad'] ); ?></p>
			<?php endif; ?>
			<a class="fs-proy-dcar__link" href="<?php echo esc_url( $p['url'] ); ?>" aria-label="<?php echo esc_attr( self::enlace_fichas_label( $is_en, $p['title'] ) ); ?>"><img decoding="async" src="<?php echo self::tema( 'assets/icons/ver-caso.svg' ); ?>" width="112" height="14" alt=""><span class="fs-proy-dcar__link-txt" aria-hidden="true"><?php echo esc_html( self::enlace_fichas_txt( $is_en ) ); ?></span></a>
		</article>
		<?php endforeach; ?>
	</div>
	<button type="button" class="fs-proy-dcar__next" data-next aria-label="<?php echo esc_attr( $is_en ? 'More projects' : 'Más proyectos' ); ?>"><img decoding="async" src="<?php echo self::tema( 'assets/icons/flecha-der.svg' ); ?>" width="40" height="38" alt=""></button>
</div>
</section>
		<?php
	}
}
