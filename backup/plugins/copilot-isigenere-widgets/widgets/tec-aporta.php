<?php
/**
 * Tecnología · sección "tec-aporta" — widget de sección por plantilla (FS_Widget_Plantilla, DECISIONS ISE-030).
 * Markup = HTML renderizado de la referencia (http://localhost:8080/tecnologia/), generado con
 * SKILL-WORDPRESS-ELEMENTOR/figma-to-elementor/scripts/seccion-a-widget.mjs; CSS: assets/css/sections/tec-aporta.css del tema.
 * El contenido vive en elementor/paginas/tecnologia.json (y después en la base); lo editable lo dice definicion().
 */

defined( 'ABSPATH' ) || exit;

require_once FS_WIDGETS_DIR . '/includes/widget-plantilla.php';

class FS_Widget_Tec_Aporta extends FS_Widget_Plantilla {

	public function get_name() {
		return 'fs-tec-aporta';
	}

	public function get_title() {
		return 'Tecnología · tec-aporta';
	}

	protected static function definicion(): array {
		return array(
			'aporta_title' => array( 'html', 'Aporta título' ),
			'kpi_filas' => array( 'lista', 'Cifra (lista)', array(
				'kpi_num' => array( 'html', 'Cifra número' ),
				'kpi_label' => array( 'text', 'Cifra etiqueta' ),
			), '{{{ kpi_label }}}' ),
			'col_filas' => array( 'lista', 'Columna (lista)', array(
				'col_head_atributos' => array( 'diseno', 'Columna cabecera atributos (diseño)' ),
				'col_head' => array( 'text', 'Columna cabecera' ),
				'col_title' => array( 'text', 'Columna título' ),
				'col_text' => array( 'text', 'Columna texto' ),
				'col_title_2' => array( 'text', 'Columna título 2' ),
				'col_text_2' => array( 'text', 'Columna texto 2' ),
				'col_title_3' => array( 'text', 'Columna título 3' ),
				'col_text_3' => array( 'text', 'Columna texto 3' ),
			), '{{{ col_title }}}' ),
		);
	}

	protected static function plantilla(): string {
		return <<<'FS_PLANTILLA'
<section class="wp-block-group alignfull fs-section fs-tec-aporta is-layout-flow wp-block-group-is-layout-flow">
<h2 class="wp-block-heading fs-tec-aporta__title fs-tec-h2">{{h:aporta_title}}</h2>



<div class="wp-block-group fs-tec-kpis is-layout-flow wp-block-group-is-layout-flow">
{{#kpi_filas}}<div class="wp-block-group fs-tec-kpi is-layout-flow wp-block-group-is-layout-flow">
<p class="fs-tec-kpi__num">{{h:kpi_num}}</p>



<p class="fs-tec-kpi__label">{{t:kpi_label}}</p>
</div>{{,}}



{{/kpi_filas}}
</div>



<div class="wp-block-group fs-tec-cols is-layout-flow wp-block-group-is-layout-flow">
{{#col_filas}}<div class="wp-block-group fs-tec-col is-layout-flow wp-block-group-is-layout-flow">
<h3{{d:col_head_atributos}}>{{t:col_head}}</h3>



<div class="wp-block-group fs-tec-col__punto is-layout-flow wp-block-group-is-layout-flow">
<h4 class="wp-block-heading fs-tec-col__title">{{t:col_title}}</h4>



<p class="fs-tec-col__text">{{t:col_text}}</p>
</div>



<div class="wp-block-group fs-tec-col__punto is-layout-flow wp-block-group-is-layout-flow">
<h4 class="wp-block-heading fs-tec-col__title">{{t:col_title_2}}</h4>



<p class="fs-tec-col__text">{{t:col_text_2}}</p>
</div>



<div class="wp-block-group fs-tec-col__punto is-layout-flow wp-block-group-is-layout-flow">
<h4 class="wp-block-heading fs-tec-col__title">{{t:col_title_3}}</h4>



<p class="fs-tec-col__text">{{t:col_text_3}}</p>
</div>
</div>{{,}}



{{/col_filas}}
</div>
</section>
FS_PLANTILLA;
	}
}
