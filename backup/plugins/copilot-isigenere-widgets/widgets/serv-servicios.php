<?php
/**
 * Servicios · sección "serv-servicios" — widget de sección por plantilla (FS_Widget_Plantilla, DECISIONS ISE-030).
 * Markup = HTML renderizado de la referencia (http://localhost:8080/servicios/), generado con
 * SKILL-WORDPRESS-ELEMENTOR/figma-to-elementor/scripts/seccion-a-widget.mjs; CSS: assets/css/sections/serv-servicios.css del tema.
 * El contenido vive en elementor/paginas/servicios.json (y después en la base); lo editable lo dice definicion().
 */

defined( 'ABSPATH' ) || exit;

require_once FS_WIDGETS_DIR . '/includes/widget-plantilla.php';

class FS_Widget_Serv_Servicios extends FS_Widget_Plantilla {

	public function get_name() {
		return 'fs-serv-servicios';
	}

	public function get_title() {
		return 'Servicios · serv-servicios';
	}

	protected static function definicion(): array {
		return array(
			'tab_filas' => array( 'lista', 'Pestaña (lista)', array(
				'tab_num' => array( 'text', 'Pestaña número' ),
				'tab_title_enlace' => array( 'enlace', 'Pestaña título enlace' ),
				'tab_title' => array( 'text', 'Pestaña título' ),
				'tab_text' => array( 'text', 'Pestaña texto' ),
			), '{{{ tab_title }}}' ),
			'row_filas' => array( 'lista', 'Fila (lista)', array(
				'row_atributos' => array( 'diseno', 'Fila atributos (diseño)' ),
				'row_img' => array( 'imagen', 'Fila imagen (imagen)' ),
				'row_img_alt' => array( 'text', 'Fila imagen texto alternativo' ),
				'eyebrow_num' => array( 'text', 'Antetítulo número' ),
				'eyebrow_label' => array( 'text', 'Antetítulo etiqueta' ),
				'row_title' => array( 'text', 'Fila título' ),
				'row_text' => array( 'html', 'Fila texto' ),
				'item_title' => array( 'text', 'Ítem título' ),
				'item_text' => array( 'html', 'Ítem texto' ),
				'item_title_2' => array( 'text', 'Ítem título 2' ),
				'item_text_2' => array( 'html', 'Ítem texto 2' ),
				'item_title_3' => array( 'text', 'Ítem título 3' ),
				'item_text_3' => array( 'html', 'Ítem texto 3' ),
				'item_title_4' => array( 'text', 'Ítem título 4' ),
				'item_text_4' => array( 'html', 'Ítem texto 4' ),
				'row_cta_enlace' => array( 'enlace', 'Fila botón enlace' ),
				'row_cta' => array( 'text', 'Fila botón' ),
			), '{{{ eyebrow_label }}}' ),
		);
	}

	protected static function plantilla(): string {
		return <<<'FS_PLANTILLA'
<section class="wp-block-group alignfull fs-section fs-serv-servicios is-layout-flow wp-block-group-is-layout-flow">
<div class="wp-block-group fs-serv-tabs fs-no-reveal is-layout-flow wp-block-group-is-layout-flow">
<div class="wp-block-group fs-serv-tabs__bar is-layout-flow wp-block-group-is-layout-flow">
{{#tab_filas}}<div class="wp-block-group fs-serv-tab is-layout-flow wp-block-group-is-layout-flow">
<p class="fs-serv-tab__num">{{t:tab_num}}</p>



<p class="fs-serv-tab__title"><a href="{{href:tab_title_enlace}}">{{t:tab_title}}</a></p>



<p class="fs-serv-tab__text">{{t:tab_text}}</p>
</div>{{,}}



{{/tab_filas}}
</div>
</div>



{{#row_filas}}<div{{d:row_atributos}}>
<figure class="wp-block-image size-full fs-serv-row__img"><img decoding="async" src="{{src:row_img}}" alt="{{a:row_img_alt}}"/></figure>



<div class="wp-block-group fs-serv-row__body is-layout-flow wp-block-group-is-layout-flow">
<div class="wp-block-group fs-serv-eyebrow fs-reveal is-layout-flow wp-block-group-is-layout-flow">
<p class="fs-serv-eyebrow__num">{{t:eyebrow_num}}</p>



<p class="fs-serv-eyebrow__label">{{t:eyebrow_label}}</p>
</div>



<h3 class="wp-block-heading fs-serv-row__title">{{t:row_title}}</h3>



<p class="fs-serv-row__text">{{h:row_text}}</p>



<div class="wp-block-group fs-serv-row__items is-layout-flow wp-block-group-is-layout-flow">
<div class="wp-block-group fs-serv-item is-layout-flow wp-block-group-is-layout-flow">
<p class="fs-serv-item__title">{{t:item_title}}</p>



<p class="fs-serv-item__text">{{h:item_text}}</p>
</div>



<div class="wp-block-group fs-serv-item is-layout-flow wp-block-group-is-layout-flow">
<p class="fs-serv-item__title">{{t:item_title_2}}</p>



<p class="fs-serv-item__text">{{h:item_text_2}}</p>
</div>



<div class="wp-block-group fs-serv-item is-layout-flow wp-block-group-is-layout-flow">
<p class="fs-serv-item__title">{{t:item_title_3}}</p>



<p class="fs-serv-item__text">{{h:item_text_3}}</p>
</div>



<div class="wp-block-group fs-serv-item is-layout-flow wp-block-group-is-layout-flow">
<p class="fs-serv-item__title">{{t:item_title_4}}</p>



<p class="fs-serv-item__text">{{h:item_text_4}}</p>
</div>
</div>



<div class="wp-block-buttons fs-serv-row__ctas is-layout-flex wp-block-buttons-is-layout-flex">
<div class="wp-block-button fs-serv-row__cta"><a class="wp-block-button__link wp-element-button" href="{{href:row_cta_enlace}}">{{t:row_cta}}</a></div>
</div>
</div>
</div>{{,}}



{{/row_filas}}
</section>
FS_PLANTILLA;
	}
}
