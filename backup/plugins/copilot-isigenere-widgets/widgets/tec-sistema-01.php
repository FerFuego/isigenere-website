<?php
/**
 * Tecnología · sección "tec-sistema-01" — widget de sección por plantilla (FS_Widget_Plantilla, DECISIONS ISE-030).
 * Markup = HTML renderizado de la referencia (http://localhost:8080/tecnologia/), generado con
 * SKILL-WORDPRESS-ELEMENTOR/figma-to-elementor/scripts/seccion-a-widget.mjs; CSS: assets/css/sections/tec-sistema-01.css del tema.
 * El contenido vive en elementor/paginas/tecnologia.json (y después en la base); lo editable lo dice definicion().
 */

defined( 'ABSPATH' ) || exit;

require_once FS_WIDGETS_DIR . '/includes/widget-plantilla.php';

class FS_Widget_Tec_Sistema_01 extends FS_Widget_Plantilla {

	public function get_name() {
		return 'fs-tec-sistema-01';
	}

	public function get_title() {
		return 'Tecnología · tec-sistema-01';
	}

	protected static function definicion(): array {
		return array(
			'eyebrow_pill' => array( 'text', 'Antetítulo píldora' ),
			'eyebrow_label' => array( 'text', 'Antetítulo etiqueta' ),
			'intro_title' => array( 'html', 'Intro título' ),
			'intro_text' => array( 'text', 'Intro texto' ),
			'reto_title' => array( 'text', 'Reto título' ),
			'reto_text' => array( 'text', 'Reto texto' ),
			'factor_filas' => array( 'lista', 'Factor (lista)', array(
				'factor_atributos' => array( 'diseno', 'Factor atributos (diseño)' ),
				'factor' => array( 'text', 'Factor' ),
			), '{{{ factor }}}' ),
		);
	}

	protected static function plantilla(): string {
		return <<<'FS_PLANTILLA'
<section id="sistema-01" class="wp-block-group alignfull fs-section fs-tec-sistema-01 is-layout-flow wp-block-group-is-layout-flow">
<div class="wp-block-group fs-tec-intro is-layout-flow wp-block-group-is-layout-flow">
<div class="wp-block-group fs-tec-intro__head is-layout-flow wp-block-group-is-layout-flow">
<div class="wp-block-group fs-tec-eyebrow is-layout-flow wp-block-group-is-layout-flow">
<p class="fs-tec-eyebrow__pill">{{t:eyebrow_pill}}</p>



<p class="fs-tec-eyebrow__label">{{t:eyebrow_label}}</p>
</div>



<h2 class="wp-block-heading fs-tec-intro__title">{{h:intro_title}}</h2>
</div>



<p class="fs-tec-intro__text">{{t:intro_text}}</p>
</div>



<div class="wp-block-group fs-tec-reto is-layout-flow wp-block-group-is-layout-flow">
<div class="wp-block-group fs-tec-reto__copy is-layout-flow wp-block-group-is-layout-flow">
<h3 class="wp-block-heading fs-tec-reto__title">{{t:reto_title}}</h3>



<p class="fs-tec-reto__text">{{t:reto_text}}</p>
</div>



<div class="wp-block-group fs-tec-reto__factores is-layout-flow wp-block-group-is-layout-flow">
{{#factor_filas}}<p{{d:factor_atributos}}>{{t:factor}}</p>{{,}}



{{/factor_filas}}
</div>
</div>
</section>
FS_PLANTILLA;
	}
}
