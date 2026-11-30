<?php
/**
 * Tecnología · sección "tec-amarre" — widget de sección por plantilla (FS_Widget_Plantilla, DECISIONS ISE-030).
 * Markup = HTML renderizado de la referencia (http://localhost:8080/tecnologia/), generado con
 * SKILL-WORDPRESS-ELEMENTOR/figma-to-elementor/scripts/seccion-a-widget.mjs; CSS: assets/css/sections/tec-amarre.css del tema.
 * El contenido vive en elementor/paginas/tecnologia.json (y después en la base); lo editable lo dice definicion().
 */

defined( 'ABSPATH' ) || exit;

require_once FS_WIDGETS_DIR . '/includes/widget-plantilla.php';

class FS_Widget_Tec_Amarre extends FS_Widget_Plantilla {

	public function get_name() {
		return 'fs-tec-amarre';
	}

	public function get_title() {
		return 'Tecnología · tec-amarre';
	}

	protected static function definicion(): array {
		return array(
			'amarre_eyebrow' => array( 'text', 'Amarre antetítulo' ),
			'amarre_title' => array( 'text', 'Amarre título' ),
			'amarre_text' => array( 'text', 'Amarre texto' ),
			'amarre_isigenere' => array( 'imagen', 'Amarre isigenere (imagen)' ),
			'amarre_isigenere_alt' => array( 'text', 'Amarre isigenere texto alternativo' ),
			'amarre_seaflex' => array( 'imagen', 'Amarre seaflex (imagen)' ),
			'amarre_seaflex_alt' => array( 'text', 'Amarre seaflex texto alternativo' ),
		);
	}

	protected static function plantilla(): string {
		return <<<'FS_PLANTILLA'
<section class="wp-block-group alignfull fs-section fs-tec-amarre is-layout-flow wp-block-group-is-layout-flow">
<div class="wp-block-group fs-tec-amarre__card is-layout-flow wp-block-group-is-layout-flow">
<div class="wp-block-group fs-tec-amarre__copy is-layout-flow wp-block-group-is-layout-flow">
<p class="fs-tec-amarre__eyebrow">{{t:amarre_eyebrow}}</p>



<h3 class="wp-block-heading fs-tec-amarre__title">{{t:amarre_title}}</h3>



<p class="fs-tec-amarre__text">{{t:amarre_text}}</p>
</div>



<div class="wp-block-group fs-tec-amarre__logos is-layout-flow wp-block-group-is-layout-flow">
<figure class="wp-block-image size-full fs-tec-amarre__isigenere"><img decoding="async" src="{{src:amarre_isigenere}}" alt="{{a:amarre_isigenere_alt}}"/></figure>



<figure class="wp-block-image size-full fs-tec-amarre__seaflex"><img decoding="async" src="{{src:amarre_seaflex}}" alt="{{a:amarre_seaflex_alt}}"/></figure>
</div>
</div>
</section>
FS_PLANTILLA;
	}
}
