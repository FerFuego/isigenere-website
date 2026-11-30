<?php
/**
 * Aplicaciones · sección "apl-entornos" — widget de sección por plantilla (FS_Widget_Plantilla, DECISIONS ISE-030).
 * Markup = HTML renderizado de la referencia (http://localhost:8080/aplicaciones/), generado con
 * SKILL-WORDPRESS-ELEMENTOR/figma-to-elementor/scripts/seccion-a-widget.mjs; CSS: assets/css/sections/apl-entornos.css del tema.
 * El contenido vive en elementor/paginas/aplicaciones.json (y después en la base); lo editable lo dice definicion().
 * Pestañas 01–04 arriba de las filas (ISE-043, pedido del cliente): el componente de Servicios (.fs-serv-tabs, fijas al
 * recorrer las filas y con la activa marcada por assets/js/serv/tabs.js); salen de las mismas filas.
 */

defined( 'ABSPATH' ) || exit;

require_once FS_WIDGETS_DIR . '/includes/widget-plantilla.php';

class FS_Widget_Apl_Entornos extends FS_Widget_Plantilla {

	public function get_name() {
		return 'fs-apl-entornos';
	}

	public function get_title() {
		return 'Aplicaciones · apl-entornos';
	}

	protected static function definicion(): array {
		return array(
			'entornos_title' => array( 'html', 'Entornos título' ),
			'entornos_intro' => array( 'text', 'Entornos intro' ),
			'entornos_row_filas' => array( 'lista', 'Entornos fila (lista)', array(
				'entornos_row_atributos' => array( 'diseno', 'Entornos fila atributos (diseño)' ),
				'entornos_img' => array( 'imagen', 'Entornos imagen (imagen)' ),
				'entornos_img_alt' => array( 'text', 'Entornos imagen texto alternativo' ),
				'entornos_num' => array( 'text', 'Entornos número' ),
				'entornos_label' => array( 'text', 'Entornos etiqueta' ),
				'entornos_tab_text' => array( 'text', 'Entornos pestaña texto' ),
				'entornos_tab_href' => array( 'diseno', 'Entornos pestaña ancla (diseño)' ),
				'entornos_heading' => array( 'text', 'Entornos heading' ),
				'entornos_text' => array( 'text', 'Entornos texto' ),
				'entornos_list_li' => array( 'text', 'Entornos lista ítem' ),
				'entornos_list_li_2' => array( 'text', 'Entornos lista ítem 2' ),
				'entornos_list_li_3' => array( 'text', 'Entornos lista ítem 3' ),
				'entornos_list_li_4' => array( 'text', 'Entornos lista ítem 4' ),
				'entornos_cta_enlace' => array( 'enlace', 'Entornos botón enlace' ),
				'entornos_cta' => array( 'text', 'Entornos botón' ),
			), '{{{ entornos_label }}}' ),
		);
	}

	protected static function plantilla(): string {
		return <<<'FS_PLANTILLA'
<section class="wp-block-group alignfull fs-section fs-apl-entornos is-layout-flow wp-block-group-is-layout-flow">
<h2 class="wp-block-heading fs-apl-entornos__title">{{h:entornos_title}}</h2>



<p class="fs-apl-entornos__intro">{{t:entornos_intro}}</p>



<div class="wp-block-group fs-serv-tabs fs-apl-entornos__tabs fs-no-reveal is-layout-flow wp-block-group-is-layout-flow">
<div class="wp-block-group fs-serv-tabs__bar is-layout-flow wp-block-group-is-layout-flow">
{{#entornos_row_filas}}<div class="wp-block-group fs-serv-tab is-layout-flow wp-block-group-is-layout-flow">
<p class="fs-serv-tab__num">{{t:entornos_num}}</p>
<p class="fs-serv-tab__title"><a{{d:entornos_tab_href}}>{{t:entornos_label}}</a></p>
<p class="fs-serv-tab__text">{{t:entornos_tab_text}}</p>
</div>{{,}}
{{/entornos_row_filas}}
</div>
</div>



<div class="wp-block-group fs-apl-entornos__rows is-layout-flow wp-block-group-is-layout-flow">
{{#entornos_row_filas}}<div{{d:entornos_row_atributos}}>
<figure class="wp-block-image size-full fs-apl-entornos__img"><img decoding="async" src="{{src:entornos_img}}" alt="{{a:entornos_img_alt}}"/></figure>



<div class="wp-block-group fs-apl-entornos__body is-layout-flow wp-block-group-is-layout-flow">
<div class="wp-block-group fs-apl-entornos__badge is-layout-flow wp-block-group-is-layout-flow">
<p class="fs-apl-entornos__num">{{t:entornos_num}}</p>



<p class="fs-apl-entornos__label">{{t:entornos_label}}</p>
</div>



<h3 class="wp-block-heading fs-apl-entornos__heading">{{t:entornos_heading}}</h3>



<p class="fs-apl-entornos__text">{{t:entornos_text}}</p>



<ul class="wp-block-list fs-apl-entornos__list">
<li>{{t:entornos_list_li}}</li>



<li>{{t:entornos_list_li_2}}</li>



<li>{{t:entornos_list_li_3}}</li>



<li>{{t:entornos_list_li_4}}</li>
</ul>



<div class="wp-block-buttons fs-apl-entornos__actions is-layout-flex wp-block-buttons-is-layout-flex">
<div class="wp-block-button fs-apl-entornos__cta"><a class="wp-block-button__link wp-element-button" href="{{href:entornos_cta_enlace}}">{{t:entornos_cta}}</a></div>
</div>
</div>
</div>{{,}}

{{/entornos_row_filas}}
</div>
</section>
FS_PLANTILLA;
	}
}
