<?php
/**
 * Tecnología · sección "tec-anclaje" — widget de sección por plantilla (FS_Widget_Plantilla, DECISIONS ISE-030).
 * Markup = HTML renderizado de la referencia (http://localhost:8080/tecnologia/), generado con
 * SKILL-WORDPRESS-ELEMENTOR/figma-to-elementor/scripts/seccion-a-widget.mjs; CSS: assets/css/sections/tec-anclaje.css del tema.
 * El contenido vive en elementor/paginas/tecnologia.json (y después en la base); lo editable lo dice definicion().
 */

defined( 'ABSPATH' ) || exit;

require_once FS_WIDGETS_DIR . '/includes/widget-plantilla.php';

class FS_Widget_Tec_Anclaje extends FS_Widget_Plantilla {

	public function get_name() {
		return 'fs-tec-anclaje';
	}

	public function get_title() {
		return 'Tecnología · tec-anclaje';
	}

	/** Listas libres: grilla de 2 columnas: los ítems de más forman filas nuevas. */
	protected static function listas_libres(): array {
		return array( 'anclaje_item_filas', 'anclaje_item_filas_2' );
	}

	protected static function definicion(): array {
		return array(
			'anclaje_title' => array( 'html', 'Anclaje título' ),
			'check' => array( 'text', 'Punto' ),
			'check_2' => array( 'text', 'Punto 2' ),
			'check_3' => array( 'text', 'Punto 3' ),
			'check_4' => array( 'html', 'Punto 4' ),
			'anclaje_box_title' => array( 'text', 'Anclaje box título' ),
			'anclaje_item_filas' => array( 'lista', 'Anclaje ítem (lista)', array(
				'anclaje_item' => array( 'text', 'Anclaje ítem' ),
			), '{{{ anclaje_item }}}' ),
			'anclaje_box_title_2' => array( 'text', 'Anclaje box título 2' ),
			'anclaje_item_filas_2' => array( 'lista', 'Anclaje ítem (lista)', array(
				'anclaje_item' => array( 'text', 'Anclaje ítem' ),
			), '{{{ anclaje_item }}}' ),
		);
	}

	protected static function plantilla(): string {
		return <<<'FS_PLANTILLA'
<section class="wp-block-group alignfull fs-section fs-tec-anclaje is-layout-flow wp-block-group-is-layout-flow">
<div class="wp-block-group fs-tec-anclaje__copy is-layout-flow wp-block-group-is-layout-flow">
<h2 class="wp-block-heading fs-tec-anclaje__title">{{h:anclaje_title}}</h2>



<div class="wp-block-group fs-tec-checks fs-tec-anclaje__puntos is-layout-flow wp-block-group-is-layout-flow">
<p class="fs-tec-check">{{t:check}}</p>



<p class="fs-tec-check">{{t:check_2}}</p>



<p class="fs-tec-check">{{t:check_3}}</p>



<p class="fs-tec-check">{{h:check_4}}</p>
</div>
</div>



<div class="wp-block-group fs-tec-anclaje__boxes is-layout-flow wp-block-group-is-layout-flow">
<div class="wp-block-group fs-tec-anclaje__box is-layout-flow wp-block-group-is-layout-flow">
<h3 class="wp-block-heading fs-tec-anclaje__box-title">{{t:anclaje_box_title}}</h3>



<div class="wp-block-group fs-tec-anclaje__items is-layout-flow wp-block-group-is-layout-flow">
{{#anclaje_item_filas}}<p class="fs-tec-anclaje__item">{{t:anclaje_item}}</p>{{,}}



{{/anclaje_item_filas}}
</div>
</div>



<div class="wp-block-group fs-tec-anclaje__box is-layout-flow wp-block-group-is-layout-flow">
<h3 class="wp-block-heading fs-tec-anclaje__box-title">{{t:anclaje_box_title_2}}</h3>



<div class="wp-block-group fs-tec-anclaje__items is-layout-flow wp-block-group-is-layout-flow">
{{#anclaje_item_filas_2}}<p class="fs-tec-anclaje__item">{{t:anclaje_item}}</p>{{,}}



{{/anclaje_item_filas_2}}
</div>
</div>
</div>
</section>
FS_PLANTILLA;
	}
}
