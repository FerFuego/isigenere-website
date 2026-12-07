<?php
/**
 * Compañía · sección "emp-ecosistema" — widget de sección por plantilla (FS_Widget_Plantilla, DECISIONS ISE-030).
 * Markup = HTML renderizado de la referencia (http://localhost:8080/compania/), generado con
 * SKILL-WORDPRESS-ELEMENTOR/figma-to-elementor/scripts/seccion-a-widget.mjs; CSS: assets/css/sections/emp-ecosistema.css del tema.
 * El contenido vive en elementor/paginas/compania.json (y después en la base); lo editable lo dice definicion().
 */

defined( 'ABSPATH' ) || exit;

require_once FS_WIDGETS_DIR . '/includes/widget-plantilla.php';

class FS_Widget_Emp_Ecosistema extends FS_Widget_Plantilla {

	public function get_name() {
		return 'fs-emp-ecosistema';
	}

	public function get_title() {
		return 'Compañía · emp-ecosistema';
	}

	/** Listas libres: las listas de los roles crecen (las tarjetas tienen alto mínimo, no fijo); las etiquetas del triángulo siguen fijas. */
	protected static function listas_libres(): array {
		return array( 'ecosistema_rol_list_li_filas', 'ecosistema_rol_list_li_filas_2', 'ecosistema_rol_list_li_filas_3' );
	}

	protected static function definicion(): array {
		return array(
			'ecosistema_title' => array( 'html', 'Ecosistema título' ),
			'ecosistema_intro' => array( 'text', 'Ecosistema intro' ),
			'ecosistema_tag_filas' => array( 'lista', 'Ecosistema tag (lista)', array(
				'ecosistema_tag_atributos' => array( 'diseno', 'Ecosistema tag atributos (diseño)' ),
				'ecosistema_tag' => array( 'text', 'Ecosistema tag' ),
			), '{{{ ecosistema_tag }}}' ),
			'ecosistema_rol_title' => array( 'text', 'Ecosistema rol título' ),
			'ecosistema_rol_list_li_filas' => array( 'lista', 'Ecosistema rol lista ítem (lista)', array(
				'li' => array( 'text', 'Ítem' ),
			), '{{{ li }}}' ),
			'ecosistema_rol_title_2' => array( 'text', 'Ecosistema rol título 2' ),
			'ecosistema_rol_list_li_filas_2' => array( 'lista', 'Ecosistema rol lista ítem (lista)', array(
				'li' => array( 'text', 'Ítem' ),
			), '{{{ li }}}' ),
			'ecosistema_rol_title_3' => array( 'text', 'Ecosistema rol título 3' ),
			'ecosistema_rol_text' => array( 'text', 'Ecosistema rol texto' ),
			'ecosistema_rol_list_li_filas_3' => array( 'lista', 'Ecosistema rol lista ítem (lista)', array(
				'li' => array( 'text', 'Ítem' ),
			), '{{{ li }}}' ),
		);
	}

	protected static function plantilla(): string {
		return <<<'FS_PLANTILLA'
<section class="wp-block-group alignfull fs-section fs-emp-ecosistema is-layout-flow wp-block-group-is-layout-flow">
<h2 class="wp-block-heading fs-emp-ecosistema__title">{{h:ecosistema_title}}</h2>



<p class="fs-emp-ecosistema__intro">{{t:ecosistema_intro}}</p>



<div class="wp-block-group fs-emp-ecosistema__tri is-layout-flow wp-block-group-is-layout-flow">
<div class="wp-block-group fs-emp-ecosistema__stage is-layout-flow wp-block-group-is-layout-flow">
{{#ecosistema_tag_filas}}<p{{d:ecosistema_tag_atributos}}>{{t:ecosistema_tag}}</p>{{,}}



{{/ecosistema_tag_filas}}
</div>
</div>



<div class="wp-block-group fs-emp-ecosistema__roles is-layout-flow wp-block-group-is-layout-flow">
<div class="wp-block-group fs-emp-ecosistema__rol fs-emp-ecosistema__rol--epc is-layout-flow wp-block-group-is-layout-flow">
<h3 class="wp-block-heading fs-emp-ecosistema__rol-title">{{t:ecosistema_rol_title}}</h3>



<ul class="wp-block-list fs-emp-ecosistema__rol-list">
{{#ecosistema_rol_list_li_filas}}<li>{{t:li}}</li>{{,}}



{{/ecosistema_rol_list_li_filas}}
</ul>
</div>



<div class="wp-block-group fs-emp-ecosistema__rol fs-emp-ecosistema__rol--isigenere is-layout-flow wp-block-group-is-layout-flow">
<h3 class="wp-block-heading fs-emp-ecosistema__rol-title">{{t:ecosistema_rol_title_2}}</h3>



<ul class="wp-block-list fs-emp-ecosistema__rol-list">
{{#ecosistema_rol_list_li_filas_2}}<li>{{t:li}}</li>{{,}}



{{/ecosistema_rol_list_li_filas_2}}
</ul>
</div>



<div class="wp-block-group fs-emp-ecosistema__rol fs-emp-ecosistema__rol--banca is-layout-flow wp-block-group-is-layout-flow">
<h3 class="wp-block-heading fs-emp-ecosistema__rol-title">{{t:ecosistema_rol_title_3}}</h3>



<p class="fs-emp-ecosistema__rol-text">{{t:ecosistema_rol_text}}</p>



<ul class="wp-block-list fs-emp-ecosistema__rol-list">
{{#ecosistema_rol_list_li_filas_3}}<li>{{t:li}}</li>{{,}}



{{/ecosistema_rol_list_li_filas_3}}
</ul>
</div>
</div>
</section>
FS_PLANTILLA;
	}
}
