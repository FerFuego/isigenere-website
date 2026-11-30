<?php
/**
 * Aplicaciones · sección "apl-usos" — widget de sección por plantilla (FS_Widget_Plantilla, DECISIONS ISE-030).
 * Markup = HTML renderizado de la referencia (http://localhost:8080/aplicaciones/), generado con
 * SKILL-WORDPRESS-ELEMENTOR/figma-to-elementor/scripts/seccion-a-widget.mjs; CSS: assets/css/sections/apl-usos.css del tema.
 * El contenido vive en elementor/paginas/aplicaciones.json (y después en la base); lo editable lo dice definicion().
 */

defined( 'ABSPATH' ) || exit;

require_once FS_WIDGETS_DIR . '/includes/widget-plantilla.php';

class FS_Widget_Apl_Usos extends FS_Widget_Plantilla {

	public function get_name() {
		return 'fs-apl-usos';
	}

	public function get_title() {
		return 'Aplicaciones · apl-usos';
	}

	protected static function definicion(): array {
		return array(
			'usos_title' => array( 'html', 'Usos título' ),
			'usos_item_filas' => array( 'lista', 'Usos ítem (lista)', array(
				'usos_icon_atributos' => array( 'diseno', 'Usos icon atributos (diseño)' ),
				'usos_item_title' => array( 'text', 'Usos ítem título' ),
				'usos_text' => array( 'text', 'Usos texto' ),
			), '{{{ usos_item_title }}}' ),
		);
	}

	protected static function plantilla(): string {
		return <<<'FS_PLANTILLA'
<section class="wp-block-group alignfull fs-section fs-apl-usos is-layout-flow wp-block-group-is-layout-flow">
<h2 class="wp-block-heading fs-apl-usos__title">{{h:usos_title}}</h2>



<div class="wp-block-group fs-apl-usos__grid is-layout-flow wp-block-group-is-layout-flow">
{{#usos_item_filas}}<div class="wp-block-group fs-apl-usos__item is-layout-flow wp-block-group-is-layout-flow">
<figure class="wp-block-image size-full fs-apl-usos__icon"><img{{d:usos_icon_atributos}}/></figure>



<h3 class="wp-block-heading fs-apl-usos__item-title">{{t:usos_item_title}}</h3>



<p class="fs-apl-usos__text">{{t:usos_text}}</p>
</div>{{,}}

{{/usos_item_filas}}
</div>
</section>
FS_PLANTILLA;
	}
}
