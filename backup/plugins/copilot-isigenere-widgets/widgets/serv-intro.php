<?php
/**
 * Servicios · sección "serv-intro" — widget de sección por plantilla (FS_Widget_Plantilla, DECISIONS ISE-030).
 * Markup = HTML renderizado de la referencia (http://localhost:8080/servicios/), generado con
 * SKILL-WORDPRESS-ELEMENTOR/figma-to-elementor/scripts/seccion-a-widget.mjs; CSS: assets/css/sections/serv-intro.css del tema.
 * El contenido vive en elementor/paginas/servicios.json (y después en la base); lo editable lo dice definicion().
 */

defined( 'ABSPATH' ) || exit;

require_once FS_WIDGETS_DIR . '/includes/widget-plantilla.php';

class FS_Widget_Serv_Intro extends FS_Widget_Plantilla {

	public function get_name() {
		return 'fs-serv-intro';
	}

	public function get_title() {
		return 'Servicios · serv-intro';
	}

	protected static function definicion(): array {
		return array(
			'intro_title' => array( 'html', 'Intro título' ),
			'intro_text' => array( 'text', 'Intro texto' ),
		);
	}

	protected static function plantilla(): string {
		return <<<'FS_PLANTILLA'
<section id="servicios" class="wp-block-group alignfull fs-section fs-serv-intro is-layout-flow wp-block-group-is-layout-flow">
<h2 class="wp-block-heading fs-serv-intro__title">{{h:intro_title}}</h2>



<p class="fs-serv-intro__text">{{t:intro_text}}</p>
</section>
FS_PLANTILLA;
	}
}
