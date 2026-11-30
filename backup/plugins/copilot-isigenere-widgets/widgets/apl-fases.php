<?php
/**
 * Aplicaciones · sección "apl-fases" — widget de sección por plantilla (FS_Widget_Plantilla, DECISIONS ISE-030).
 * Markup = HTML renderizado de la referencia (http://localhost:8080/aplicaciones/), generado con
 * SKILL-WORDPRESS-ELEMENTOR/figma-to-elementor/scripts/seccion-a-widget.mjs; CSS: assets/css/sections/apl-fases.css del tema.
 * El contenido vive en elementor/paginas/aplicaciones.json (y después en la base); lo editable lo dice definicion().
 */

defined( 'ABSPATH' ) || exit;

require_once FS_WIDGETS_DIR . '/includes/widget-plantilla.php';

class FS_Widget_Apl_Fases extends FS_Widget_Plantilla {

	public function get_name() {
		return 'fs-apl-fases';
	}

	public function get_title() {
		return 'Aplicaciones · apl-fases';
	}

	protected static function definicion(): array {
		return array(
			'fases_title' => array( 'html', 'Fases título' ),
			'fases_step_filas' => array( 'lista', 'Fases step (lista)', array(
				'fases_num' => array( 'text', 'Fases número' ),
				'fases_step_title' => array( 'text', 'Fases step título' ),
				'fases_text' => array( 'text', 'Fases texto' ),
			), '{{{ fases_step_title }}}' ),
			'fases_cta_enlace' => array( 'enlace', 'Fases botón enlace' ),
			'fases_cta' => array( 'text', 'Fases botón' ),
		);
	}

	protected static function plantilla(): string {
		return <<<'FS_PLANTILLA'
<section class="wp-block-group alignfull fs-section fs-apl-fases is-layout-flow wp-block-group-is-layout-flow">
<h2 class="wp-block-heading fs-apl-fases__title">{{h:fases_title}}</h2>



<div class="wp-block-group fs-apl-fases__steps is-layout-flow wp-block-group-is-layout-flow">
{{#fases_step_filas}}<div class="wp-block-group fs-apl-fases__step is-layout-flow wp-block-group-is-layout-flow">
<p class="fs-apl-fases__num">{{t:fases_num}}</p>



<h3 class="wp-block-heading fs-apl-fases__step-title">{{t:fases_step_title}}</h3>



<p class="fs-apl-fases__text">{{t:fases_text}}</p>
</div>{{,}}

{{/fases_step_filas}}
</div>



<div class="wp-block-buttons fs-apl-fases__actions is-layout-flex wp-block-buttons-is-layout-flex">
<div class="wp-block-button fs-apl-fases__cta"><a class="wp-block-button__link wp-element-button" href="{{href:fases_cta_enlace}}">{{t:fases_cta}}</a></div>
</div>
</section>
FS_PLANTILLA;
	}
}
