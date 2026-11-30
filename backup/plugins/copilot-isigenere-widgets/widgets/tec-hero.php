<?php
/**
 * Tecnología · sección "tec-hero" — widget de sección por plantilla (FS_Widget_Plantilla, DECISIONS ISE-030).
 * Markup = HTML renderizado de la referencia (http://localhost:8080/tecnologia/), generado con
 * SKILL-WORDPRESS-ELEMENTOR/figma-to-elementor/scripts/seccion-a-widget.mjs; CSS: assets/css/sections/tec-hero.css del tema.
 * El contenido vive en elementor/paginas/tecnologia.json (y después en la base); lo editable lo dice definicion().
 */

defined( 'ABSPATH' ) || exit;

require_once FS_WIDGETS_DIR . '/includes/widget-plantilla.php';

class FS_Widget_Tec_Hero extends FS_Widget_Plantilla {

	public function get_name() {
		return 'fs-tec-hero';
	}

	public function get_title() {
		return 'Tecnología · tec-hero';
	}

	protected static function definicion(): array {
		return array(
			'hero_bg' => array( 'imagen', 'Hero fondo (imagen)' ),
			'hero_bg_alt' => array( 'text', 'Hero fondo texto alternativo' ),
			'hero_logo' => array( 'imagen', 'Hero logo (imagen)' ),
			'hero_logo_alt' => array( 'text', 'Hero logo texto alternativo' ),
			'hero_title' => array( 'html', 'Hero título' ),
			'hero_text' => array( 'text', 'Hero texto' ),
			'hero_cta_enlace' => array( 'enlace', 'Hero botón enlace' ),
			'hero_cta' => array( 'text', 'Hero botón' ),
		);
	}

	protected static function plantilla(): string {
		return <<<'FS_PLANTILLA'
<section class="wp-block-group alignfull fs-section fs-tec-hero is-layout-flow wp-block-group-is-layout-flow">
<figure class="wp-block-image size-full fs-tec-hero__bg"><img decoding="async" src="{{src:hero_bg}}" alt="{{a:hero_bg_alt}}"/></figure>



<div class="wp-block-group fs-tec-hero__content is-layout-flow wp-block-group-is-layout-flow">
<figure class="wp-block-image size-full fs-tec-hero__logo"><img decoding="async" src="{{src:hero_logo}}" alt="{{a:hero_logo_alt}}"/></figure>



<h1 class="wp-block-heading fs-tec-hero__title">{{h:hero_title}}</h1>



<p class="fs-tec-hero__text">{{t:hero_text}}</p>



<div class="wp-block-buttons fs-tec-hero__ctas is-layout-flex wp-block-buttons-is-layout-flex">
<div class="wp-block-button fs-tec-hero__cta"><a class="wp-block-button__link wp-element-button" href="{{href:hero_cta_enlace}}">{{t:hero_cta}}</a></div>
</div>
</div>
</section>
FS_PLANTILLA;
	}
}
