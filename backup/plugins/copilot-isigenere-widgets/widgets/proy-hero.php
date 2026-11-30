<?php
/**
 * Proyectos — Hero (Figma 1131:36635, franja 01: foto 1131:36642, velo 1131:36643, textos 1131:36681; mobile 1131:42576)
 * — widget de sección. Markup = pattern "proy-hero" de la referencia (tema: assets/css/sections/proy-hero.css).
 * Editable: foto, migas, título, bajada y botón.
 */

defined( 'ABSPATH' ) || exit;

class FS_Widget_Proy_Hero extends FS_Widget_Base {

	public function get_name() {
		return 'fs-proy-hero';
	}

	public function get_title() {
		return 'Proyectos: hero';
	}

	public function get_icon() {
		return 'eicon-header';
	}

	public static function editable(): array {
		return array( 'foto', 'foto_alt', 'migas', 'titulo', 'texto', 'boton_texto', 'boton_enlace' );
	}

	protected function register_controls() {
		$this->campos(
			array(
				'foto'         => array( 'imagen', 'Foto de fondo' ),
				'foto_alt'     => array( 'text', 'Foto: texto alternativo' ),
				'migas'        => array( 'html', 'Migas de pan' ),
				'titulo'       => array( 'html', 'Título' ),
				'texto'        => array( 'html', 'Bajada' ),
				'boton_texto'  => array( 'text', 'Botón: texto' ),
				'boton_enlace' => array( 'enlace', 'Botón: enlace' ),
			)
		);
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		?>
<section class="wp-block-group alignfull fs-section fs-proy-hero is-layout-flow wp-block-group-is-layout-flow">
<?php echo self::figura( 'fs-proy-hero__bg', $s['foto'], $s['foto_alt'] ); ?>
<div class="wp-block-group fs-proy-hero__content is-layout-flow wp-block-group-is-layout-flow">
<p class="fs-proy-hero__crumbs"><?php echo self::html( $s['migas'] ); ?></p>
<h1 class="wp-block-heading fs-proy-hero__title"><?php echo self::html( $s['titulo'] ); ?></h1>
<p class="fs-proy-hero__text"><?php echo self::html( $s['texto'] ); ?></p>
<?php echo self::boton( 'fs-proy-hero', $s['boton_texto'], $s['boton_enlace'] ); ?>
</div>
</section>
		<?php
	}
}
