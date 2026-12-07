<?php
/**
 * Compañía · sección "emp-decisiones" — widget de sección por plantilla (FS_Widget_Plantilla, DECISIONS ISE-030).
 * Markup = HTML renderizado de la referencia (http://localhost:8080/compania/), generado con
 * SKILL-WORDPRESS-ELEMENTOR/figma-to-elementor/scripts/seccion-a-widget.mjs; CSS: assets/css/sections/emp-decisiones.css del tema.
 * El contenido vive en elementor/paginas/compania.json (y después en la base); lo editable lo dice definicion().
 */

defined( 'ABSPATH' ) || exit;

require_once FS_WIDGETS_DIR . '/includes/widget-plantilla.php';

class FS_Widget_Emp_Decisiones extends FS_Widget_Plantilla {

	public function get_name() {
		return 'fs-emp-decisiones';
	}

	public function get_title() {
		return 'Compañía · emp-decisiones';
	}

	/** Listas libres: la lista de puntos crece hacia abajo (las cifras 2×2 siguen fijas). */
	protected static function listas_libres(): array {
		return array( 'decisiones_list_li_filas' );
	}

	protected static function definicion(): array {
		return array(
			'decisiones_title' => array( 'html', 'Decisiones título' ),
			'decisiones_list_li_filas' => array( 'lista', 'Decisiones lista ítem (lista)', array(
				'li' => array( 'html', 'Ítem' ),
			), '{{{ li }}}' ),
			'decisiones_kpi_filas' => array( 'lista', 'Decisiones cifra (lista)', array(
				'decisiones_num' => array( 'text', 'Decisiones número' ),
				'decisiones_label' => array( 'text', 'Decisiones etiqueta' ),
			), '{{{ decisiones_label }}}' ),
		);
	}

	protected static function plantilla(): string {
		return <<<'FS_PLANTILLA'
<section class="wp-block-group alignfull fs-section fs-emp-decisiones is-layout-flow wp-block-group-is-layout-flow">
<div class="wp-block-group fs-emp-decisiones__inner is-layout-flow wp-block-group-is-layout-flow">
<div class="wp-block-group fs-emp-decisiones__col is-layout-flow wp-block-group-is-layout-flow">
<h2 class="wp-block-heading fs-emp-decisiones__title">{{h:decisiones_title}}</h2>



<ul class="wp-block-list fs-emp-decisiones__list">
{{#decisiones_list_li_filas}}<li>{{h:li}}</li>{{,}}



{{/decisiones_list_li_filas}}
</ul>
</div>



<div class="wp-block-group fs-emp-decisiones__kpis is-layout-flow wp-block-group-is-layout-flow">
{{#decisiones_kpi_filas}}<div class="wp-block-group fs-emp-decisiones__kpi is-layout-flow wp-block-group-is-layout-flow">
<p class="fs-emp-decisiones__num">{{t:decisiones_num}}</p>



<p class="fs-emp-decisiones__label">{{t:decisiones_label}}</p>
</div>{{,}}



{{/decisiones_kpi_filas}}
</div>
</div>
</section>
FS_PLANTILLA;
	}
}
