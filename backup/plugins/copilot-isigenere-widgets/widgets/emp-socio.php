<?php
/**
 * Compañía · sección "emp-socio" — widget de sección por plantilla (FS_Widget_Plantilla, DECISIONS ISE-030).
 * Markup = HTML renderizado de la referencia (http://localhost:8080/compania/), generado con
 * SKILL-WORDPRESS-ELEMENTOR/figma-to-elementor/scripts/seccion-a-widget.mjs; CSS: assets/css/sections/emp-socio.css del tema.
 * El contenido vive en elementor/paginas/compania.json (y después en la base); lo editable lo dice definicion().
 */

defined( 'ABSPATH' ) || exit;

require_once FS_WIDGETS_DIR . '/includes/widget-plantilla.php';

class FS_Widget_Emp_Socio extends FS_Widget_Plantilla {

	public function get_name() {
		return 'fs-emp-socio';
	}

	public function get_title() {
		return 'Compañía · emp-socio';
	}

	protected static function definicion(): array {
		return array(
			'socio_title' => array( 'text', 'Socio título' ),
			'socio_intro' => array( 'text', 'Socio intro' ),
			'socio_card_filas' => array( 'lista', 'Socio tarjeta (lista)', array(
				'socio_card_atributos' => array( 'diseno', 'Socio tarjeta atributos (diseño)' ),
				'socio_card_title' => array( 'text', 'Socio tarjeta título' ),
				'socio_card_text' => array( 'html', 'Socio tarjeta texto' ),
			), '{{{ socio_card_title }}}' ),
		);
	}

	protected static function plantilla(): string {
		return <<<'FS_PLANTILLA'
<section class="wp-block-group alignfull fs-section fs-emp-socio is-layout-flow wp-block-group-is-layout-flow">
<h2 class="wp-block-heading fs-emp-socio__title">{{t:socio_title}}</h2>



<p class="fs-emp-socio__intro">{{t:socio_intro}}</p>



<div class="wp-block-group fs-emp-socio__cards is-layout-flow wp-block-group-is-layout-flow">
{{#socio_card_filas}}<div{{d:socio_card_atributos}}>
<h3 class="wp-block-heading fs-emp-socio__card-title">{{t:socio_card_title}}</h3>



<p class="fs-emp-socio__card-text">{{h:socio_card_text}}</p>
</div>{{,}}



{{/socio_card_filas}}
</div>
</section>
FS_PLANTILLA;
	}
}
