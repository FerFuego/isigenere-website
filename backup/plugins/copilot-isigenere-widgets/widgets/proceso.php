<?php
/**
 * Proceso (Home, franja 05: "La fiabilidad en solar flotante…" + 4 pasos) — widget de sección. Markup = pattern
 * "proceso" de la referencia (tema: assets/css/sections/proceso.css). Editable: título, intro, los 4 pasos y el botón.
 */

defined( 'ABSPATH' ) || exit;

class FS_Widget_Proceso extends FS_Widget_Base {

	public function get_name() {
		return 'fs-proceso';
	}

	public function get_title() {
		return 'Proceso en 4 pasos';
	}

	public function get_icon() {
		return 'eicon-number-field';
	}

	public static function editable(): array {
		return array(
			'titulo',
			'intro',
			'pasos' => array( 'campos' => array( 'numero', 'titulo', 'texto' ), 'filas' => 'libres' ),
			'boton_texto',
			'boton_enlace',
		);
	}

	protected function register_controls() {
		$this->campos(
			array(
				'titulo'       => array( 'html', 'Título' ),
				'intro'        => array( 'textarea', 'Introducción' ),
				'pasos'        => array(
					'lista',
					'Pasos',
					array(
						'numero' => array( 'text', 'Número' ),
						'titulo' => array( 'text', 'Título' ),
						'texto'  => array( 'html', 'Texto' ),
					),
					'{{{ numero }}} {{{ titulo }}}',
				),
				'boton_texto'  => array( 'text', 'Botón: texto' ),
				'boton_enlace' => array( 'enlace', 'Botón: enlace' ),
			)
		);
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		?>
<section class="wp-block-group alignfull fs-section fs-proceso is-layout-flow wp-block-group-is-layout-flow">
<h2 class="wp-block-heading fs-proceso__title"><?php echo self::html( $s['titulo'] ); ?></h2>
<div class="wp-block-group fs-proceso__intro is-layout-flow wp-block-group-is-layout-flow">
<?php echo self::parrafos( $s['intro'] ); ?>
</div>
<div class="wp-block-group fs-proceso__pasos is-layout-flow wp-block-group-is-layout-flow">
<?php foreach ( (array) $s['pasos'] as $p ) : ?>
<div class="wp-block-group fs-proceso__paso is-layout-flow wp-block-group-is-layout-flow">
<p class="fs-proceso__num"><?php echo self::txt( $p['numero'] ?? '' ); ?></p>
<h3 class="wp-block-heading fs-proceso__paso-title"><?php echo self::txt( $p['titulo'] ?? '' ); ?></h3>
<p class="fs-proceso__paso-text"><?php echo self::html( $p['texto'] ?? '' ); ?></p>
</div>
<?php endforeach; ?>
</div>
<?php echo self::boton( 'fs-proceso', $s['boton_texto'], $s['boton_enlace'] ); ?>
</section>
		<?php
	}
}
