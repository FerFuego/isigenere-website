<?php
/**
 * Página legal (aviso legal, condiciones de descarga y de uso, cookies, privacidad: título, fecha y cuerpo) — widget de
 * sección. Markup = patterns "leg-*" de la referencia renderizados (tema: sections/leg-documento.css; animación:
 * assets/js/leg/anim.js + motion.js). El cuerpo es texto enriquecido libre (títulos h2/h3, párrafos y listas, como el
 * grupo "cuerpo" sin bloqueo de la referencia): el CSS le da diseño a cualquier h2, h3, p, ul u ol que tenga.
 * La variante (slug de la página: clase fs-leg-<slug>) es diseño. Editable: título, fecha y cuerpo.
 */

defined( 'ABSPATH' ) || exit;

class FS_Widget_Leg extends FS_Widget_Base {

	public function get_name() {
		return 'fs-leg';
	}

	public function get_title() {
		return 'Página legal';
	}

	public function get_icon() {
		return 'eicon-document-file';
	}

	public static function editable(): array {
		return array( 'titulo', 'fecha', 'cuerpo' );
	}

	protected function register_controls() {
		$this->campos(
			array(
				'variante' => array( 'diseno', 'Variante (diseño: slug de la página)' ),
				'titulo'   => array( 'text', 'Título' ),
				'fecha'    => array( 'text', 'Fecha' ),
			)
		);
		$this->start_controls_section( 'texto', array( 'label' => 'Texto' ) );
		$this->add_control(
			'cuerpo',
			array(
				'label'       => 'Cuerpo',
				'type'        => \Elementor\Controls_Manager::WYSIWYG,
				'description' => 'Títulos de sección (h2/h3), párrafos y listas. El diseño lo pone el sitio.',
			)
		);
		$this->end_controls_section();
	}

	protected function render() {
		$s   = $this->get_settings_for_display();
		$var = sanitize_html_class( (string) $s['variante'] );
		?>
<section class="wp-block-group alignfull fs-section fs-leg<?php echo $var ? ' fs-leg-' . esc_attr( $var ) : ''; ?> is-layout-flow wp-block-group-is-layout-flow">
<div class="wp-block-group fs-leg__cabecera is-layout-flow wp-block-group-is-layout-flow">
<h1 class="wp-block-heading fs-leg__titulo"><?php echo self::txt( $s['titulo'] ); ?></h1>
<p class="fs-leg__fecha"><?php echo self::txt( $s['fecha'] ); ?></p>
</div>
<div class="wp-block-group fs-leg__cuerpo is-layout-flow wp-block-group-is-layout-flow">
<?php echo wp_kses_post( (string) $s['cuerpo'] ); ?>
</div>
</section>
		<?php
	}
}
