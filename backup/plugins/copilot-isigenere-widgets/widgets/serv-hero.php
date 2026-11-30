<?php
/**
 * Servicios · sección "serv-hero" — widget de sección por plantilla (FS_Widget_Plantilla, DECISIONS ISE-030).
 * Markup = HTML renderizado de la referencia (http://localhost:8080/servicios/), generado con
 * SKILL-WORDPRESS-ELEMENTOR/figma-to-elementor/scripts/seccion-a-widget.mjs; CSS: assets/css/sections/serv-hero.css del tema.
 * El contenido vive en elementor/paginas/servicios.json (y después en la base); lo editable lo dice definicion().
 */

defined( 'ABSPATH' ) || exit;

require_once FS_WIDGETS_DIR . '/includes/widget-plantilla.php';

class FS_Widget_Serv_Hero extends FS_Widget_Plantilla {

	public function get_name() {
		return 'fs-serv-hero';
	}

	public function get_title() {
		return 'Servicios · serv-hero';
	}

	protected static function definicion(): array {
		return array(
			'hero_bg' => array( 'imagen', 'Hero fondo (imagen)' ),
			'hero_bg_alt' => array( 'text', 'Hero fondo texto alternativo' ),
			'hero_title' => array( 'html', 'Hero título' ),
			'hero_text' => array( 'text', 'Hero texto' ),
			'hero_cta_enlace' => array( 'enlace', 'Hero botón enlace' ),
			'hero_cta' => array( 'text', 'Hero botón' ),
		);
	}

	protected static function plantilla(): string {
		return <<<'FS_PLANTILLA'
<section class="wp-block-group alignfull fs-section fs-serv-hero is-layout-flow wp-block-group-is-layout-flow">
<figure class="wp-block-image size-full fs-serv-hero__bg"><img decoding="async" src="{{src:hero_bg}}" alt="{{a:hero_bg_alt}}"/></figure>



<div class="wp-block-group fs-serv-hero__content is-layout-flow wp-block-group-is-layout-flow">
<h1 class="wp-block-heading fs-serv-hero__title">{{h:hero_title}}</h1>



<p class="fs-serv-hero__text">{{t:hero_text}}</p>



<div class="wp-block-buttons fs-serv-hero__ctas is-layout-flex wp-block-buttons-is-layout-flex">
<div class="wp-block-button fs-serv-hero__cta"><a class="wp-block-button__link wp-element-button" href="{{href:hero_cta_enlace}}">{{t:hero_cta}}</a></div>
</div>
</div>
</section>
FS_PLANTILLA;
	}
}
