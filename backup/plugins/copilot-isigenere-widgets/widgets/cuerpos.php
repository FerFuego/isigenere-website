<?php
/**
 * Tipos de cuerpo de agua (Home, franja 07: 4 cards; en mobile, carrusel con flechas .fs-mcarousel) — widget de sección.
 * Markup = pattern "cuerpos-de-agua" de la referencia (tema: assets/css/sections/cuerpos-de-agua.css,
 * assets/js/carousel-arrows.js). Editable: título, intro y las 4 cards (foto, etiqueta, título, texto, link).
 */

defined( 'ABSPATH' ) || exit;

class FS_Widget_Cuerpos extends FS_Widget_Base {

	public function get_name() {
		return 'fs-cuerpos';
	}

	public function get_title() {
		return 'Tipos de cuerpo de agua';
	}

	public function get_icon() {
		return 'eicon-gallery-grid';
	}

	public static function editable(): array {
		return array(
			'titulo',
			'intro',
			'cards' => array( 'campos' => array( 'foto', 'etiqueta', 'titulo', 'texto', 'link_texto', 'link' ), 'filas' => 'libres' ),
		);
	}

	protected function register_controls() {
		$this->campos(
			array(
				'titulo' => array( 'html', 'Título' ),
				'intro'  => array( 'html', 'Introducción' ),
				'cards'  => array(
					'lista',
					'Cards',
					array(
						'foto'       => array( 'imagen', 'Foto' ),
						'etiqueta'   => array( 'text', 'Etiqueta' ),
						'titulo'     => array( 'text', 'Título (también texto alternativo de la foto)' ),
						'texto'      => array( 'html', 'Texto' ),
						'link_texto' => array( 'text', 'Link: texto' ),
						'link'       => array( 'enlace', 'Link: destino' ),
					),
					'{{{ titulo }}}',
				),
			)
		);
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		?>
<section class="wp-block-group alignfull fs-section fs-cuerpos is-layout-flow wp-block-group-is-layout-flow">
<h2 class="wp-block-heading fs-cuerpos__title"><?php echo self::html( $s['titulo'] ); ?></h2>
<p class="fs-cuerpos__intro"><?php echo self::html( $s['intro'] ); ?></p>
<div class="wp-block-group fs-cuerpos__cards fs-mcarousel is-layout-flow wp-block-group-is-layout-flow">
<?php foreach ( (array) $s['cards'] as $c ) : ?>
<div class="wp-block-group fs-cuerpos__card is-layout-flow wp-block-group-is-layout-flow">
<?php echo self::figura( 'fs-cuerpos__foto', $c['foto'] ?? array(), $c['titulo'] ?? '' ); ?>
<p class="fs-cuerpos__badge"><?php echo self::txt( $c['etiqueta'] ?? '' ); ?></p>
<h3 class="wp-block-heading fs-cuerpos__card-title"><?php echo self::txt( $c['titulo'] ?? '' ); ?></h3>
<p class="fs-cuerpos__text"><?php echo self::html( $c['texto'] ?? '' ); ?></p>
<p class="fs-cuerpos__link"><a href="<?php echo self::href( $c['link'] ?? '' ); ?>"><?php echo self::txt( $c['link_texto'] ?? '' ); ?></a></p>
</div>
<?php endforeach; ?>
</div>
</section>
		<?php
	}
}
