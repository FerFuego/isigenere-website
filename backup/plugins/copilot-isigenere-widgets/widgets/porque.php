<?php
/**
 * ¿Por qué el sistema flotante sí importa? (Home, franja 11: texto + lista con tic + foto) — widget de sección. Markup =
 * pattern "porque-sistema-flotante" de la referencia (tema: assets/css/sections/porque-sistema-flotante.css).
 * Editable: título, intro, puntos de la lista (agregar/quitar) y foto.
 */

defined( 'ABSPATH' ) || exit;

class FS_Widget_Porque extends FS_Widget_Base {

	public function get_name() {
		return 'fs-porque';
	}

	public function get_title() {
		return '¿Por qué el sistema flotante?';
	}

	public function get_icon() {
		return 'eicon-bullet-list';
	}

	public static function editable(): array {
		return array(
			'titulo',
			'intro',
			'puntos' => array( 'campos' => array( 'texto' ), 'filas' => 'libres' ),
			'foto',
			'foto_alt',
		);
	}

	protected function register_controls() {
		$this->campos(
			array(
				'titulo'   => array( 'html', 'Título' ),
				'intro'    => array( 'textarea', 'Introducción' ),
				'puntos'   => array( 'lista', 'Puntos de la lista', array( 'texto' => array( 'html', 'Texto' ) ), '{{{ texto }}}' ),
				'foto'     => array( 'imagen', 'Foto' ),
				'foto_alt' => array( 'text', 'Foto: texto alternativo' ),
			)
		);
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		?>
<section class="wp-block-group alignfull fs-section fs-porque is-layout-flow wp-block-group-is-layout-flow">
<div class="wp-block-group fs-porque__inner is-layout-flow wp-block-group-is-layout-flow">
<div class="wp-block-group fs-porque__col is-layout-flow wp-block-group-is-layout-flow">
<h2 class="wp-block-heading fs-porque__title"><?php echo self::html( $s['titulo'] ); ?></h2>
<div class="wp-block-group fs-porque__intro is-layout-flow wp-block-group-is-layout-flow">
<?php echo self::parrafos( $s['intro'] ); ?>
</div>
<ul class="wp-block-list fs-porque__lista fs-tic-list">
<?php foreach ( (array) $s['puntos'] as $p ) : ?>
<li><?php echo self::html( $p['texto'] ?? '' ); ?></li>
<?php endforeach; ?>
</ul>
</div>
<?php echo self::figura( 'fs-porque__foto', $s['foto'], $s['foto_alt'] ); ?>
</div>
</section>
		<?php
	}
}
