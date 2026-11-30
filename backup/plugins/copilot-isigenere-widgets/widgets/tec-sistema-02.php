<?php
/**
 * Tecnología · sección "tec-sistema-02" — widget de sección por plantilla (FS_Widget_Plantilla, DECISIONS ISE-030).
 * Markup = HTML renderizado de la referencia (http://localhost:8080/tecnologia/), generado con
 * SKILL-WORDPRESS-ELEMENTOR/figma-to-elementor/scripts/seccion-a-widget.mjs; CSS: assets/css/sections/tec-sistema-02.css del tema.
 * El contenido vive en elementor/paginas/tecnologia.json (y después en la base); lo editable lo dice definicion().
 */

defined( 'ABSPATH' ) || exit;

require_once FS_WIDGETS_DIR . '/includes/widget-plantilla.php';

class FS_Widget_Tec_Sistema_02 extends FS_Widget_Plantilla {

	public function get_name() {
		return 'fs-tec-sistema-02';
	}

	public function get_title() {
		return 'Tecnología · tec-sistema-02';
	}

	protected static function definicion(): array {
		return array(
			'eyebrow_pill' => array( 'text', 'Antetítulo píldora' ),
			'eyebrow_label' => array( 'text', 'Antetítulo etiqueta' ),
			'intro_title' => array( 'html', 'Intro título' ),
			'intro_text' => array( 'text', 'Intro texto' ),
			'decision_title' => array( 'text', 'Decision título' ),
			'decision_text' => array( 'text', 'Decision texto' ),
			'decision_lead' => array( 'text', 'Decision bajada' ),
			'paso_filas' => array( 'lista', 'Paso (lista)', array(
				'paso_pill' => array( 'text', 'Paso píldora' ),
				'paso_title' => array( 'text', 'Paso título' ),
				'paso_text' => array( 'text', 'Paso texto' ),
			), '{{{ paso_title }}}' ),
		);
	}

	protected static function plantilla(): string {
		return <<<'FS_PLANTILLA'
<section id="sistema-02" class="wp-block-group alignfull fs-section fs-tec-sistema-02 is-layout-flow wp-block-group-is-layout-flow">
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



<div class="wp-block-group fs-tec-decision is-layout-flow wp-block-group-is-layout-flow">
<div class="wp-block-group fs-tec-decision__top is-layout-flow wp-block-group-is-layout-flow">
<div class="wp-block-group fs-tec-decision__copy is-layout-flow wp-block-group-is-layout-flow">
<h3 class="wp-block-heading fs-tec-decision__title">{{t:decision_title}}</h3>



<p class="fs-tec-decision__text">{{t:decision_text}}</p>
</div>



<p class="fs-tec-decision__lead">{{t:decision_lead}}</p>
</div>



<div class="wp-block-group fs-tec-decision__pasos is-layout-flow wp-block-group-is-layout-flow">
{{#paso_filas}}<div class="wp-block-group fs-tec-paso is-layout-flow wp-block-group-is-layout-flow">
<p class="fs-tec-paso__pill">{{t:paso_pill}}</p>



<h4 class="wp-block-heading fs-tec-paso__title">{{t:paso_title}}</h4>



<p class="fs-tec-paso__text">{{t:paso_text}}</p>
</div>{{,}}



{{/paso_filas}}
</div>
</div>
</section>
FS_PLANTILLA;
	}
}
