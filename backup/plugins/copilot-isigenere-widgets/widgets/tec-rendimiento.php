<?php
/**
 * Tecnología · sección "tec-rendimiento" — widget de sección por plantilla (FS_Widget_Plantilla, DECISIONS ISE-030).
 * Markup = HTML renderizado de la referencia (http://localhost:8080/tecnologia/), generado con
 * SKILL-WORDPRESS-ELEMENTOR/figma-to-elementor/scripts/seccion-a-widget.mjs; CSS: assets/css/sections/tec-rendimiento.css del tema.
 * El contenido vive en elementor/paginas/tecnologia.json (y después en la base); lo editable lo dice definicion().
 */

defined( 'ABSPATH' ) || exit;

require_once FS_WIDGETS_DIR . '/includes/widget-plantilla.php';

class FS_Widget_Tec_Rendimiento extends FS_Widget_Plantilla {

	public function get_name() {
		return 'fs-tec-rendimiento';
	}

	public function get_title() {
		return 'Tecnología · tec-rendimiento';
	}

	/** Listas libres: los chips se acomodan en líneas (las 2 cifras siguen fijas). */
	protected static function listas_libres(): array {
		return array( 'chip_filas' );
	}

	protected static function definicion(): array {
		return array(
			'rendimiento_foto' => array( 'imagen', 'Rendimiento foto (imagen)' ),
			'rendimiento_foto_alt' => array( 'text', 'Rendimiento foto texto alternativo' ),
			'rendimiento_title' => array( 'html', 'Rendimiento título' ),
			'rendimiento_text' => array( 'text', 'Rendimiento texto' ),
			'rendimiento_stat_filas' => array( 'lista', 'Rendimiento stat (lista)', array(
				'rendimiento_num' => array( 'text', 'Rendimiento número' ),
				'rendimiento_label' => array( 'html', 'Rendimiento etiqueta' ),
			), '{{{ rendimiento_label }}}' ),
			'rendimiento_lead' => array( 'text', 'Rendimiento bajada' ),
			'chip_filas' => array( 'lista', 'Chip (lista)', array(
				'chip' => array( 'text', 'Chip' ),
			), '{{{ chip }}}' ),
		);
	}

	protected static function plantilla(): string {
		return <<<'FS_PLANTILLA'
<section class="wp-block-group alignfull fs-section fs-tec-rendimiento is-layout-flow wp-block-group-is-layout-flow">
<div class="wp-block-group fs-tec-rendimiento__inner is-layout-flow wp-block-group-is-layout-flow">
<figure class="wp-block-image size-full fs-tec-rendimiento__foto"><img decoding="async" src="{{src:rendimiento_foto}}" alt="{{a:rendimiento_foto_alt}}"/></figure>



<div class="wp-block-group fs-tec-rendimiento__copy is-layout-flow wp-block-group-is-layout-flow">
<h2 class="wp-block-heading fs-tec-rendimiento__title">{{h:rendimiento_title}}</h2>



<p class="fs-tec-rendimiento__text">{{t:rendimiento_text}}</p>



<div class="wp-block-group fs-tec-rendimiento__stats is-layout-flow wp-block-group-is-layout-flow">
{{#rendimiento_stat_filas}}<div class="wp-block-group fs-tec-rendimiento__stat is-layout-flow wp-block-group-is-layout-flow">
<p class="fs-tec-rendimiento__num">{{t:rendimiento_num}}</p>



<p class="fs-tec-rendimiento__label">{{h:rendimiento_label}}</p>
</div>{{,}}



{{/rendimiento_stat_filas}}
</div>



<p class="fs-tec-rendimiento__lead">{{t:rendimiento_lead}}</p>



<div class="wp-block-group fs-tec-rendimiento__chips is-layout-flow wp-block-group-is-layout-flow">
{{#chip_filas}}<p class="fs-tec-chip">{{t:chip}}</p>{{,}}



{{/chip_filas}}
</div>
</div>
</div>
</section>
FS_PLANTILLA;
	}
}
