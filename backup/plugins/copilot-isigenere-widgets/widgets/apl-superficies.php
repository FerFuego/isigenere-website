<?php
/**
 * Aplicaciones · sección "apl-superficies" — widget de sección por plantilla (FS_Widget_Plantilla, DECISIONS ISE-030).
 * Markup = HTML renderizado de la referencia (http://localhost:8080/aplicaciones/), generado con
 * SKILL-WORDPRESS-ELEMENTOR/figma-to-elementor/scripts/seccion-a-widget.mjs; CSS: assets/css/sections/apl-superficies.css del tema.
 * El contenido vive en elementor/paginas/aplicaciones.json (y después en la base); lo editable lo dice definicion().
 */

defined( 'ABSPATH' ) || exit;

require_once FS_WIDGETS_DIR . '/includes/widget-plantilla.php';

class FS_Widget_Apl_Superficies extends FS_Widget_Plantilla {

	public function get_name() {
		return 'fs-apl-superficies';
	}

	public function get_title() {
		return 'Aplicaciones · apl-superficies';
	}

	protected static function definicion(): array {
		return array(
			'superficies_title' => array( 'html', 'Superficies título' ),
			'superficies_intro' => array( 'text', 'Superficies intro' ),
			'superficies_img' => array( 'imagen', 'Superficies imagen (imagen)' ),
			'superficies_img_alt' => array( 'text', 'Superficies imagen texto alternativo' ),
			'superficies_card_title' => array( 'text', 'Superficies tarjeta título' ),
			'superficies_text' => array( 'text', 'Superficies texto' ),
			'superficies_tag_filas' => array( 'lista', 'Superficies tag (lista)', array(
				'superficies_tag' => array( 'text', 'Superficies tag' ),
			), '{{{ superficies_tag }}}' ),
			'superficies_img_2' => array( 'imagen', 'Superficies imagen 2 (imagen)' ),
			'superficies_img_alt_2' => array( 'text', 'Superficies imagen texto alternativo 2' ),
			'superficies_card_title_2' => array( 'text', 'Superficies tarjeta título 2' ),
			'superficies_text_2' => array( 'text', 'Superficies texto 2' ),
			'superficies_tag_filas_2' => array( 'lista', 'Superficies tag (lista)', array(
				'superficies_tag' => array( 'text', 'Superficies tag' ),
			), '{{{ superficies_tag }}}' ),
			'superficies_card_filas' => array( 'lista', 'Superficies tarjeta (lista)', array(
				'superficies_img' => array( 'imagen', 'Superficies imagen (imagen)' ),
				'superficies_img_alt' => array( 'text', 'Superficies imagen texto alternativo' ),
				'superficies_card_title' => array( 'text', 'Superficies tarjeta título' ),
				'superficies_text' => array( 'text', 'Superficies texto' ),
				'superficies_tag' => array( 'text', 'Superficies tag' ),
				'superficies_tag_2' => array( 'text', 'Superficies tag 2' ),
				'superficies_tag_3' => array( 'text', 'Superficies tag 3' ),
			), '{{{ superficies_card_title }}}' ),
		);
	}

	protected static function plantilla(): string {
		return <<<'FS_PLANTILLA'
<section class="wp-block-group alignfull fs-section fs-apl-superficies is-layout-flow wp-block-group-is-layout-flow">
<h2 class="wp-block-heading fs-apl-superficies__title">{{h:superficies_title}}</h2>



<p class="fs-apl-superficies__intro">{{t:superficies_intro}}</p>



<div class="wp-block-group fs-apl-superficies__cards is-layout-flow wp-block-group-is-layout-flow">
<div class="wp-block-group fs-apl-superficies__card is-layout-flow wp-block-group-is-layout-flow">
<figure class="wp-block-image size-full fs-apl-superficies__img"><img decoding="async" src="{{src:superficies_img}}" alt="{{a:superficies_img_alt}}"/></figure>



<h3 class="wp-block-heading fs-apl-superficies__card-title">{{t:superficies_card_title}}</h3>



<p class="fs-apl-superficies__text">{{t:superficies_text}}</p>



<div class="wp-block-group fs-apl-superficies__tags is-layout-flow wp-block-group-is-layout-flow">
{{#superficies_tag_filas}}<p class="fs-apl-superficies__tag">{{t:superficies_tag}}</p>{{,}}



{{/superficies_tag_filas}}
</div>
</div>

<div class="wp-block-group fs-apl-superficies__card is-layout-flow wp-block-group-is-layout-flow">
<figure class="wp-block-image size-full fs-apl-superficies__img"><img decoding="async" src="{{src:superficies_img_2}}" alt="{{a:superficies_img_alt_2}}"/></figure>



<h3 class="wp-block-heading fs-apl-superficies__card-title">{{t:superficies_card_title_2}}</h3>



<p class="fs-apl-superficies__text">{{t:superficies_text_2}}</p>



<div class="wp-block-group fs-apl-superficies__tags is-layout-flow wp-block-group-is-layout-flow">
{{#superficies_tag_filas_2}}<p class="fs-apl-superficies__tag">{{t:superficies_tag}}</p>{{,}}



{{/superficies_tag_filas_2}}
</div>
</div>

{{#superficies_card_filas}}<div class="wp-block-group fs-apl-superficies__card is-layout-flow wp-block-group-is-layout-flow">
<figure class="wp-block-image size-full fs-apl-superficies__img"><img decoding="async" src="{{src:superficies_img}}" alt="{{a:superficies_img_alt}}"/></figure>



<h3 class="wp-block-heading fs-apl-superficies__card-title">{{t:superficies_card_title}}</h3>



<p class="fs-apl-superficies__text">{{t:superficies_text}}</p>



<div class="wp-block-group fs-apl-superficies__tags is-layout-flow wp-block-group-is-layout-flow">
<p class="fs-apl-superficies__tag">{{t:superficies_tag}}</p>



<p class="fs-apl-superficies__tag">{{t:superficies_tag_2}}</p>



<p class="fs-apl-superficies__tag">{{t:superficies_tag_3}}</p>
</div>
</div>{{,}}

{{/superficies_card_filas}}
</div>
</section>
FS_PLANTILLA;
	}
}
