<?php
/**
 * Tecnología · sección "tec-agua" — widget de sección por plantilla (FS_Widget_Plantilla, DECISIONS ISE-030).
 * Markup = HTML renderizado de la referencia (http://localhost:8080/tecnologia/), generado con
 * SKILL-WORDPRESS-ELEMENTOR/figma-to-elementor/scripts/seccion-a-widget.mjs; CSS: assets/css/sections/tec-agua.css del tema.
 * El contenido vive en elementor/paginas/tecnologia.json (y después en la base); lo editable lo dice definicion().
 */

defined( 'ABSPATH' ) || exit;

require_once FS_WIDGETS_DIR . '/includes/widget-plantilla.php';

class FS_Widget_Tec_Agua extends FS_Widget_Plantilla {

	public function get_name() {
		return 'fs-tec-agua';
	}

	public function get_title() {
		return 'Tecnología · tec-agua';
	}

	protected static function definicion(): array {
		return array(
			'agua_title' => array( 'html', 'Agua título' ),
			'agua_text' => array( 'text', 'Agua texto' ),
			'tab_filas' => array( 'lista', 'Pestaña (lista)', array(
				'tab_enlace' => array( 'enlace', 'Pestaña enlace' ),
				'tab' => array( 'html', 'Pestaña' ),
			), '{{{ tab }}}' ),
		);
	}

	protected static function plantilla(): string {
		return <<<'FS_PLANTILLA'
<section class="wp-block-group alignfull fs-section fs-tec-agua is-layout-flow wp-block-group-is-layout-flow">
<h2 class="wp-block-heading fs-tec-agua__title fs-tec-h2">{{h:agua_title}}</h2>



<p class="fs-tec-agua__text">{{t:agua_text}}</p>



<div class="wp-block-group fs-tec-subnav is-layout-flow wp-block-group-is-layout-flow">
<div class="wp-block-group fs-tec-subnav__tabs is-layout-flow wp-block-group-is-layout-flow">
{{#tab_filas}}<p class="fs-tec-tab"><a href="{{href:tab_enlace}}">{{h:tab}}</a></p>{{,}}



{{/tab_filas}}
</div>
</div>
</section>
FS_PLANTILLA;
	}
}
