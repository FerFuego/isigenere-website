<?php
/**
 * Compañía · sección "emp-logos" — widget de sección por plantilla (FS_Widget_Plantilla, DECISIONS ISE-030).
 * Markup = HTML renderizado de la referencia (http://localhost:8080/compania/), generado con
 * SKILL-WORDPRESS-ELEMENTOR/figma-to-elementor/scripts/seccion-a-widget.mjs; CSS: assets/css/sections/emp-logos.css del tema.
 * TERMINADO A MANO (no regenerar con el script): la segunda mitad de la cinta (copia aria-hidden para el bucle infinito)
 * repite la misma lista de logos, así el Editor carga cada logo una sola vez.
 * El contenido vive en elementor/paginas/compania.json (y después en la base); lo editable lo dice definicion().
 */

defined( 'ABSPATH' ) || exit;

require_once FS_WIDGETS_DIR . '/includes/widget-plantilla.php';

class FS_Widget_Emp_Logos extends FS_Widget_Plantilla {

	public function get_name() {
		return 'fs-emp-logos';
	}

	public function get_title() {
		return 'Compañía · emp-logos';
	}

	/** Lista libre: la cinta acepta cualquier cantidad; un logo nuevo (sin atributos) toma la clase y el alto por defecto. */
	protected static function listas_libres(): array {
		return array( 'marquee_logo_filas' );
	}

	protected static function definicion(): array {
		return array(
			'logos_text' => array( 'html', 'Logos texto' ),
			'marquee_logo_filas' => array( 'lista', 'Marquee logo (lista)', array(
				'marquee_logo' => array( 'imagen', 'Marquee logo (imagen)' ),
				'marquee_logo_alt' => array( 'text', 'Marquee logo texto alternativo' ),
				'marquee_logo_atributos' => array( 'diseno', 'Marquee logo atributos (diseño)' ),
			), '{{{ marquee_logo_alt }}}' ),
		);
	}

	protected static function plantilla(): string {
		return <<<'FS_PLANTILLA'
<section class="wp-block-group alignfull fs-section fs-emp-logos is-layout-flow wp-block-group-is-layout-flow">
<div class="wp-block-group fs-emp-logos__inner is-layout-flow wp-block-group-is-layout-flow">
<p class="fs-emp-logos__text">{{h:logos_text}}</p>


<div style="--d:30s" class="fs-emp-marquee wp-block-copilot-web-isigenere-emp-logos">
	<div class="fs-emp-marquee__track">
		<div class="fs-emp-marquee__half">{{#marquee_logo_filas}}<img class="fs-emp-marquee__logo"{{d:marquee_logo_atributos}} src="{{src:marquee_logo}}" alt="{{a:marquee_logo_alt}}">{{,}}{{/marquee_logo_filas}}</div>
		<div class="fs-emp-marquee__half" aria-hidden="true">{{#marquee_logo_filas}}<img class="fs-emp-marquee__logo"{{d:marquee_logo_atributos}} src="{{src:marquee_logo}}" alt="" data-alt="{{a:marquee_logo_alt}}">{{,}}{{/marquee_logo_filas}}</div>
	</div>
</div>
</div>
</section>
FS_PLANTILLA;
	}
}
