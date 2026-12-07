<?php
/**
 * Compañía · sección "emp-modelo" — widget de sección por plantilla (FS_Widget_Plantilla, DECISIONS ISE-030).
 * Markup = HTML renderizado de la referencia (http://localhost:8080/compania/), generado con
 * SKILL-WORDPRESS-ELEMENTOR/figma-to-elementor/scripts/seccion-a-widget.mjs; CSS: assets/css/sections/emp-modelo.css del tema.
 * El contenido vive en elementor/paginas/compania.json (y después en la base); lo editable lo dice definicion().
 */

defined( 'ABSPATH' ) || exit;

require_once FS_WIDGETS_DIR . '/includes/widget-plantilla.php';

class FS_Widget_Emp_Modelo extends FS_Widget_Plantilla {

	public function get_name() {
		return 'fs-emp-modelo';
	}

	public function get_title() {
		return 'Compañía · emp-modelo';
	}

	/** Listas libres: la lista crece hacia abajo. */
	protected static function listas_libres(): array {
		return array( 'modelo_list_li_filas' );
	}

	protected static function definicion(): array {
		return array(
			'modelo_title' => array( 'text', 'Modelo título' ),
			'modelo_list_li_filas' => array( 'lista', 'Modelo lista ítem (lista)', array(
				'li' => array( 'text', 'Ítem' ),
			), '{{{ li }}}' ),
			'modelo_quote' => array( 'text', 'Modelo cita' ),
			'modelo_author' => array( 'text', 'Modelo author' ),
		);
	}

	protected static function plantilla(): string {
		return <<<'FS_PLANTILLA'
<section class="wp-block-group alignfull fs-section fs-emp-modelo is-layout-flow wp-block-group-is-layout-flow">
<div class="wp-block-group fs-emp-modelo__inner is-layout-flow wp-block-group-is-layout-flow">
<div class="wp-block-group fs-emp-modelo__col is-layout-flow wp-block-group-is-layout-flow">
<h2 class="wp-block-heading fs-emp-modelo__title">{{t:modelo_title}}</h2>



<ul class="wp-block-list fs-emp-modelo__list">
{{#modelo_list_li_filas}}<li>{{t:li}}</li>{{,}}



{{/modelo_list_li_filas}}
</ul>
</div>



<div class="wp-block-group fs-emp-modelo__cita is-layout-flow wp-block-group-is-layout-flow">
<p class="fs-emp-modelo__quote">{{t:modelo_quote}}</p>



<p class="fs-emp-modelo__author">{{t:modelo_author}}</p>
</div>
</div>
</section>
FS_PLANTILLA;
	}
}
