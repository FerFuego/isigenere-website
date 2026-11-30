<?php
/**
 * Conocimiento — Accesos (página Conocimiento: migas, título, bajada y dos tarjetas) — widget de sección. Markup = pattern
 * "con-hub" de la referencia (tema: assets/css/sections/con-hub.css; íconos de las tarjetas por CSS, según la variante
 * docs/blog; animación: assets/js/conocimiento/anim.js + motion.js). Editable: migas, título, bajada y título, texto y
 * botón de cada tarjeta (dos tarjetas fijas: el diseño es de dos columnas con ícono propio).
 */

defined( 'ABSPATH' ) || exit;

class FS_Widget_Con_Hub extends FS_Widget_Base {

	public function get_name() {
		return 'fs-con-hub';
	}

	public function get_title() {
		return 'Conocimiento — Accesos';
	}

	public function get_icon() {
		return 'eicon-info-box';
	}

	public static function editable(): array {
		return array(
			'migas',
			'titulo',
			'texto',
			'tarjetas' => array( 'campos' => array( 'titulo', 'texto', 'boton_texto', 'boton_enlace' ), 'filas' => 'fijas' ),
		);
	}

	protected function register_controls() {
		$this->campos(
			array(
				'migas'    => array( 'html', 'Migas (links y negrita)' ),
				'titulo'   => array( 'html', 'Título' ),
				'texto'    => array( 'text', 'Bajada' ),
				'tarjetas' => array(
					'lista',
					'Tarjetas',
					array(
						'variante'     => array( 'diseno', 'Variante (diseño: docs / blog)' ),
						'titulo'       => array( 'text', 'Título' ),
						'texto'        => array( 'textarea', 'Texto' ),
						'boton_texto'  => array( 'text', 'Botón: texto' ),
						'boton_enlace' => array( 'enlace', 'Botón: enlace' ),
					),
					'{{{ titulo }}}',
				),
			)
		);
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		?>
<section class="wp-block-group alignfull fs-section fs-con-hub is-layout-flow wp-block-group-is-layout-flow">
<p class="fs-con-hub__crumbs"><?php echo self::html( $s['migas'] ); ?></p>
<h1 class="wp-block-heading fs-con-hub__title"><?php echo self::html( $s['titulo'] ); ?></h1>
<p class="fs-con-hub__text"><?php echo self::txt( $s['texto'] ); ?></p>
<div class="wp-block-group fs-con-hub__cards is-layout-flow wp-block-group-is-layout-flow">
<?php foreach ( (array) $s['tarjetas'] as $t ) : ?>
<div class="wp-block-group fs-con-hub__card fs-con-hub__card--<?php echo esc_attr( sanitize_html_class( $t['variante'] ?? '' ) ); ?> is-layout-flow wp-block-group-is-layout-flow">
<h2 class="wp-block-heading fs-con-hub__card-title"><?php echo self::txt( $t['titulo'] ?? '' ); ?></h2>
<?php echo self::parrafos( $t['texto'] ?? '', 'fs-con-hub__card-text' ); ?>
<div class="wp-block-buttons fs-con-hub__actions is-layout-flex wp-block-buttons-is-layout-flex">
<div class="wp-block-button fs-con-hub__cta"><a class="wp-block-button__link wp-element-button" href="<?php echo self::href( $t['boton_enlace'] ?? '' ); ?>"><?php echo self::txt( $t['boton_texto'] ?? '' ); ?></a></div>
</div>
</div>
<?php endforeach; ?>
</div>
</section>
		<?php
	}
}
