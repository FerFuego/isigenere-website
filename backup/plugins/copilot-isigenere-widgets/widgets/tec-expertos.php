<?php
/**
 * Tecnología · sección "tec-expertos" — widget de sección por plantilla (FS_Widget_Plantilla, DECISIONS ISE-030).
 * Markup = HTML renderizado de la referencia (http://localhost:8080/tecnologia/), generado con
 * SKILL-WORDPRESS-ELEMENTOR/figma-to-elementor/scripts/seccion-a-widget.mjs; CSS: assets/css/sections/tec-expertos.css del tema.
 * El contenido vive en elementor/paginas/tecnologia.json (y después en la base); lo editable lo dice definicion().
 */

defined( 'ABSPATH' ) || exit;

require_once FS_WIDGETS_DIR . '/includes/widget-plantilla.php';

class FS_Widget_Tec_Expertos extends FS_Widget_Plantilla {

	public function get_name() {
		return 'fs-tec-expertos';
	}

	public function get_title() {
		return 'Tecnología · tec-expertos';
	}

	protected static function definicion(): array {
		return array(
			'expertos_title' => array( 'html', 'Expertos título' ),
			'expertos_intro' => array( 'text', 'Expertos intro' ),
			'expertos_foto' => array( 'imagen', 'Expertos foto (imagen)' ),
			'expertos_foto_alt' => array( 'text', 'Expertos foto texto alternativo' ),
			'expertos_card_filas' => array( 'lista', 'Expertos tarjeta (lista)', array(
				'expertos_card_atributos' => array( 'diseno', 'Expertos tarjeta atributos (diseño)' ),
				'expertos_card_title' => array( 'text', 'Expertos tarjeta título' ),
				'expertos_text' => array( 'text', 'Expertos texto' ),
			), '{{{ expertos_card_title }}}' ),
		);
	}

	protected static function plantilla(): string {
		return <<<'FS_PLANTILLA'
<section class="wp-block-group alignfull fs-section fs-tec-expertos is-layout-flow wp-block-group-is-layout-flow">
<h2 class="wp-block-heading fs-tec-expertos__title fs-tec-h2">{{h:expertos_title}}</h2>



<p class="fs-tec-expertos__intro">{{t:expertos_intro}}</p>



<div class="wp-block-group fs-tec-expertos__row is-layout-flow wp-block-group-is-layout-flow">
<figure class="wp-block-image size-full fs-tec-expertos__foto"><img decoding="async" src="{{src:expertos_foto}}" alt="{{a:expertos_foto_alt}}"/></figure>



<div class="wp-block-group fs-tec-expertos__cards is-layout-flow wp-block-group-is-layout-flow">
{{#expertos_card_filas}}<div{{d:expertos_card_atributos}}>
<h3 class="wp-block-heading fs-tec-expertos__card-title">{{t:expertos_card_title}}</h3>



<p class="fs-tec-expertos__text">{{t:expertos_text}}</p>
</div>{{,}}



{{/expertos_card_filas}}
</div>
</div>
</section>
FS_PLANTILLA;
	}
}
