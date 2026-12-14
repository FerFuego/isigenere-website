<?php
/**
 * Tecnología (Home, franja 06: foto + logo Isifloating + 4 claves) — widget de sección. Markup = pattern "tecnologia"
 * de la referencia (tema: assets/css/sections/tecnologia.css). Editable: foto, logo, título, intro y las 4 claves.
 */

defined( 'ABSPATH' ) || exit;

class FS_Widget_Tecnologia extends FS_Widget_Base {

	public function get_name() {
		return 'fs-tecnologia';
	}

	public function get_title() {
		return 'Tecnología (Home)';
	}

	public function get_icon() {
		return 'eicon-image-box';
	}

	public static function editable(): array {
		return array(
			'foto',
			'foto_alt',
			'logo',
			'logo_alt',
			'titulo',
			'intro',
			'claves' => array( 'campos' => array( 'titulo', 'texto' ), 'filas' => 'libres' ),
		);
	}

	protected function register_controls() {
		$this->campos(
			array(
				'foto'     => array( 'imagen', 'Foto' ),
				'foto_alt' => array( 'text', 'Foto: texto alternativo' ),
				'logo'     => array( 'imagen', 'Logo' ),
				'logo_alt' => array( 'text', 'Logo: texto alternativo' ),
				'titulo'   => array( 'html', 'Título' ),
				'intro'    => array( 'textarea', 'Introducción' ),
				'claves'   => array(
					'lista',
					'Claves',
					array(
						'titulo' => array( 'text', 'Título' ),
						'texto'  => array( 'html', 'Texto' ),
					),
				),
			)
		);
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		?>
<section class="wp-block-group alignfull fs-section fs-tecno is-layout-flow wp-block-group-is-layout-flow">
<div class="wp-block-group fs-tecno__inner is-layout-flow wp-block-group-is-layout-flow">
<?php echo self::figura( 'fs-tecno__foto', $s['foto'], $s['foto_alt'] ); ?>
<div class="wp-block-group fs-tecno__col is-layout-flow wp-block-group-is-layout-flow">
<?php echo self::figura( 'fs-tecno__logo', $s['logo'], $s['logo_alt'] ); ?>
<h2 class="wp-block-heading fs-tecno__title"><?php echo self::html( $s['titulo'] ); ?></h2>
<div class="wp-block-group fs-tecno__intro is-layout-flow wp-block-group-is-layout-flow">
<?php echo self::parrafos( $s['intro'] ); ?>
</div>
<div class="wp-block-group fs-tecno__features is-layout-flow wp-block-group-is-layout-flow">
<?php foreach ( (array) $s['claves'] as $c ) : ?>
<div class="wp-block-group fs-tecno__feature is-layout-flow wp-block-group-is-layout-flow">
<h3 class="wp-block-heading fs-tecno__feature-title"><?php echo self::txt( $c['titulo'] ?? '' ); ?></h3>
<p class="fs-tecno__feature-text"><?php echo self::html( $c['texto'] ?? '' ); ?></p>
</div>
<?php endforeach; ?>
</div>
</div>
</div>
</section>
		<?php
	}
}
