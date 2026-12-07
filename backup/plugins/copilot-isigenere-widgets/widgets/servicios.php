<?php
/**
 * Servicios (Home, franja 08: "Mucho más que suministrar…" + 4 cards; en mobile, carrusel .fs-mcarousel) — widget de
 * sección. Markup = pattern "servicios" de la referencia (tema: assets/css/sections/servicios.css). Editable: título,
 * intro, las 4 cards (foto, título, texto) y el botón.
 */

defined( 'ABSPATH' ) || exit;

class FS_Widget_Servicios extends FS_Widget_Base {

	public function get_name() {
		return 'fs-servicios';
	}

	public function get_title() {
		return 'Servicios (Home)';
	}

	public function get_icon() {
		return 'eicon-info-box';
	}

	public static function editable(): array {
		return array(
			'titulo',
			'intro',
			'cards' => array( 'campos' => array( 'foto', 'titulo', 'texto' ), 'filas' => 'libres' ),
			'boton_texto',
			'boton_enlace',
		);
	}

	protected function register_controls() {
		$this->campos(
			array(
				'titulo'       => array( 'html', 'Título' ),
				'intro'        => array( 'html', 'Introducción' ),
				'cards'        => array(
					'lista',
					'Cards',
					array(
						'foto'   => array( 'imagen', 'Foto' ),
						'titulo' => array( 'text', 'Título' ),
						'texto'  => array( 'html', 'Texto' ),
					),
					'{{{ titulo }}}',
				),
				'boton_texto'  => array( 'text', 'Botón: texto' ),
				'boton_enlace' => array( 'enlace', 'Botón: enlace' ),
			)
		);
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		?>
<section class="wp-block-group alignfull fs-section fs-servicios is-layout-flow wp-block-group-is-layout-flow">
<h2 class="wp-block-heading fs-servicios__title"><?php echo self::html( $s['titulo'] ); ?></h2>
<p class="fs-servicios__intro"><?php echo self::html( $s['intro'] ); ?></p>
<div class="wp-block-group fs-servicios__cards fs-mcarousel is-layout-flow wp-block-group-is-layout-flow">
<?php foreach ( (array) $s['cards'] as $c ) : ?>
<div class="wp-block-group fs-servicios__card is-layout-flow wp-block-group-is-layout-flow">
<?php echo self::figura( 'fs-servicios__foto', $c['foto'] ?? array(), '' ); ?>
<h3 class="wp-block-heading fs-servicios__card-title"><?php echo self::txt( $c['titulo'] ?? '' ); ?></h3>
<p class="fs-servicios__text"><?php echo self::html( $c['texto'] ?? '' ); ?></p>
</div>
<?php endforeach; ?>
</div>
<?php echo self::boton( 'fs-servicios', $s['boton_texto'], $s['boton_enlace'] ); ?>
</section>
		<?php
	}
}
