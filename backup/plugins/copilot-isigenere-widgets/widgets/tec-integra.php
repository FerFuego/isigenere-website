<?php
/**
 * Tecnología · sección "tec-integra" — widget de sección por plantilla (FS_Widget_Plantilla, DECISIONS ISE-030).
 * Markup = HTML renderizado de la referencia (http://localhost:8080/tecnologia/), generado con
 * SKILL-WORDPRESS-ELEMENTOR/figma-to-elementor/scripts/seccion-a-widget.mjs; CSS: assets/css/sections/tec-integra.css del tema.
 * El contenido vive en elementor/paginas/tecnologia.json (y después en la base); lo editable lo dice definicion().
 */

defined( 'ABSPATH' ) || exit;

require_once FS_WIDGETS_DIR . '/includes/widget-plantilla.php';

class FS_Widget_Tec_Integra extends FS_Widget_Plantilla {

	public function get_name() {
		return 'fs-tec-integra';
	}

	public function get_title() {
		return 'Tecnología · tec-integra';
	}

	/** Listas libres: las etiquetas se acomodan en líneas. */
	protected static function listas_libres(): array {
		return array( 'chip_filas' );
	}

	protected static function definicion(): array {
		return array(
			'integra_bg' => array( 'imagen', 'Integra fondo (imagen)' ),
			'integra_bg_alt' => array( 'text', 'Integra fondo texto alternativo' ),
			'integra_title' => array( 'html', 'Integra título' ),
			'integra_text' => array( 'text', 'Integra texto' ),
			'chip_filas' => array( 'lista', 'Chip (lista)', array(
				'chip' => array( 'text', 'Chip' ),
			), '{{{ chip }}}' ),
		);
	}

	protected static function plantilla(): string {
		return <<<'FS_PLANTILLA'
<section class="wp-block-group alignfull fs-section fs-tec-integra is-layout-flow wp-block-group-is-layout-flow">
<div class="wp-block-group fs-tec-integra__card is-layout-flow wp-block-group-is-layout-flow">
<figure class="wp-block-image size-full fs-tec-integra__bg"><img decoding="async" src="{{src:integra_bg}}" alt="{{a:integra_bg_alt}}"/></figure>



<div class="wp-block-group fs-tec-integra__copy is-layout-flow wp-block-group-is-layout-flow">
<h2 class="wp-block-heading fs-tec-integra__title">{{h:integra_title}}</h2>



<p class="fs-tec-integra__text">{{t:integra_text}}</p>



<div class="wp-block-group fs-tec-integra__tags is-layout-flow wp-block-group-is-layout-flow">
{{#chip_filas}}<p class="fs-tec-chip fs-tec-chip--tag">{{t:chip}}</p>{{,}}



{{/chip_filas}}
</div>
</div>
</div>
</section>
FS_PLANTILLA;
	}
}
