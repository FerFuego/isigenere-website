<?php
/**
 * Tecnología · sección "tec-sistema-03" — widget de sección por plantilla (FS_Widget_Plantilla, DECISIONS ISE-030).
 * Markup = HTML renderizado de la referencia (http://localhost:8080/tecnologia/), generado con
 * SKILL-WORDPRESS-ELEMENTOR/figma-to-elementor/scripts/seccion-a-widget.mjs; CSS: assets/css/sections/tec-sistema-03.css del tema.
 * El contenido vive en elementor/paginas/tecnologia.json (y después en la base); lo editable lo dice definicion().
 */

defined( 'ABSPATH' ) || exit;

require_once FS_WIDGETS_DIR . '/includes/widget-plantilla.php';

class FS_Widget_Tec_Sistema_03 extends FS_Widget_Plantilla {

	public function get_name() {
		return 'fs-tec-sistema-03';
	}

	public function get_title() {
		return 'Tecnología · tec-sistema-03';
	}

	/** Listas libres: grilla de 2 columnas: los documentos de más forman filas nuevas (los elementos siguen fijos). */
	protected static function listas_libres(): array {
		return array( 'doc_filas' );
	}

	protected static function definicion(): array {
		return array(
			'eyebrow_pill' => array( 'text', 'Antetítulo píldora' ),
			'eyebrow_label' => array( 'text', 'Antetítulo etiqueta' ),
			'intro_title' => array( 'html', 'Intro título' ),
			'intro_text' => array( 'text', 'Intro texto' ),
			'elem_filas' => array( 'lista', 'Elem (lista)', array(
				'foto' => array( 'imagen', 'Foto' ),
				'foto_alt' => array( 'text', 'Foto texto alternativo' ),
				'elem_num' => array( 'text', 'Elem número' ),
				'elem_title' => array( 'text', 'Elem título' ),
				'elem_text' => array( 'text', 'Elem texto' ),
			), '{{{ elem_title }}}' ),
			'integrado_title' => array( 'text', 'Integrado título' ),
			'integrado_text' => array( 'text', 'Integrado texto' ),
			'integrado_label' => array( 'text', 'Integrado etiqueta' ),
			'doc_filas' => array( 'lista', 'Doc (lista)', array(
				'doc' => array( 'text', 'Doc' ),
			), '{{{ doc }}}' ),
		);
	}

	protected static function plantilla(): string {
		return <<<'FS_PLANTILLA'
<section id="sistema-03" class="wp-block-group alignfull fs-section fs-tec-sistema-03 is-layout-flow wp-block-group-is-layout-flow">
<div class="wp-block-group fs-tec-intro is-layout-flow wp-block-group-is-layout-flow">
<div class="wp-block-group fs-tec-intro__head is-layout-flow wp-block-group-is-layout-flow">
<div class="wp-block-group fs-tec-eyebrow is-layout-flow wp-block-group-is-layout-flow">
<p class="fs-tec-eyebrow__pill">{{t:eyebrow_pill}}</p>



<p class="fs-tec-eyebrow__label">{{t:eyebrow_label}}</p>
</div>



<h2 class="wp-block-heading fs-tec-intro__title">{{h:intro_title}}</h2>
</div>



<p class="fs-tec-intro__text">{{t:intro_text}}</p>
</div>



<div class="wp-block-group fs-tec-elems is-layout-flow wp-block-group-is-layout-flow">
{{#elem_filas}}<div class="wp-block-group fs-tec-elem is-layout-flow wp-block-group-is-layout-flow">
<figure class="wp-block-image fs-tec-ph fs-tec-ph--foto fs-tec-elem__ph"><img decoding="async" class="fs-tec-ph__img" src="{{src:foto}}" alt="{{a:foto_alt}}" loading="lazy"></figure>



<div class="wp-block-group fs-tec-elem__copy is-layout-flow wp-block-group-is-layout-flow">
<p class="fs-tec-elem__num">{{t:elem_num}}</p>



<h3 class="wp-block-heading fs-tec-elem__title">{{t:elem_title}}</h3>



<p class="fs-tec-elem__text">{{t:elem_text}}</p>
</div>
</div>{{,}}



{{/elem_filas}}
</div>



<div class="wp-block-group fs-tec-integrado is-layout-flow wp-block-group-is-layout-flow">
<div class="wp-block-group fs-tec-integrado__copy is-layout-flow wp-block-group-is-layout-flow">
<h3 class="wp-block-heading fs-tec-integrado__title">{{t:integrado_title}}</h3>



<p class="fs-tec-integrado__text">{{t:integrado_text}}</p>
</div>



<div class="wp-block-group fs-tec-integrado__docs is-layout-flow wp-block-group-is-layout-flow">
<p class="fs-tec-integrado__label">{{t:integrado_label}}</p>



<div class="wp-block-group fs-tec-integrado__grid is-layout-flow wp-block-group-is-layout-flow">
{{#doc_filas}}<p class="fs-tec-doc">{{t:doc}}</p>{{,}}



{{/doc_filas}}
</div>
</div>
</div>
</section>
FS_PLANTILLA;
	}
}
