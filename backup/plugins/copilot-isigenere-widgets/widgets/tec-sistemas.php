<?php
/**
 * Tecnología · sección "tec-sistemas" — widget de sección por plantilla (FS_Widget_Plantilla, DECISIONS ISE-030).
 * Markup = HTML renderizado de la referencia (http://localhost:8080/tecnologia/), generado con
 * SKILL-WORDPRESS-ELEMENTOR/figma-to-elementor/scripts/seccion-a-widget.mjs; CSS: assets/css/sections/tec-sistemas.css del tema.
 * El contenido vive en elementor/paginas/tecnologia.json (y después en la base); lo editable lo dice definicion().
 */

defined( 'ABSPATH' ) || exit;

require_once FS_WIDGETS_DIR . '/includes/widget-plantilla.php';

class FS_Widget_Tec_Sistemas extends FS_Widget_Plantilla {

	public function get_name() {
		return 'fs-tec-sistemas';
	}

	public function get_title() {
		return 'Tecnología · tec-sistemas';
	}

	protected static function definicion(): array {
		return array(
			'sistemas_title' => array( 'html', 'Sistemas título' ),
			'sistemas_intro' => array( 'text', 'Sistemas intro' ),
			'sistemas_card_filas' => array( 'lista', 'Sistemas tarjeta (lista)', array(
				'foto' => array( 'imagen', 'Foto' ),
				'foto_alt' => array( 'text', 'Foto texto alternativo' ),
				'sistemas_num' => array( 'text', 'Sistemas número' ),
				'sistemas_card_title' => array( 'html', 'Sistemas tarjeta título' ),
				'sistemas_text' => array( 'text', 'Sistemas texto' ),
				'sistemas_link_enlace' => array( 'enlace', 'Sistemas enlace enlace' ),
				'sistemas_link' => array( 'text', 'Sistemas enlace' ),
			), '{{{ sistemas_card_title }}}' ),
		);
	}

	protected static function plantilla(): string {
		return <<<'FS_PLANTILLA'
<section class="wp-block-group alignfull fs-section fs-tec-sistemas is-layout-flow wp-block-group-is-layout-flow">
<h2 class="wp-block-heading fs-tec-sistemas__title fs-tec-h2">{{h:sistemas_title}}</h2>



<p class="fs-tec-sistemas__intro">{{t:sistemas_intro}}</p>



<div class="wp-block-group fs-tec-sistemas__cards is-layout-flow wp-block-group-is-layout-flow">
{{#sistemas_card_filas}}<div class="wp-block-group fs-tec-sistemas__card is-layout-flow wp-block-group-is-layout-flow">
<figure class="wp-block-image fs-tec-ph fs-tec-ph--foto fs-tec-sistemas__ph"><img decoding="async" class="fs-tec-ph__img" src="{{src:foto}}" alt="{{a:foto_alt}}" loading="lazy"></figure>



<p class="fs-tec-sistemas__num">{{t:sistemas_num}}</p>



<h3 class="wp-block-heading fs-tec-sistemas__card-title">{{h:sistemas_card_title}}</h3>



<p class="fs-tec-sistemas__text">{{t:sistemas_text}}</p>



<p class="fs-tec-sistemas__link"><a href="{{href:sistemas_link_enlace}}">{{t:sistemas_link}}</a></p>
</div>{{,}}



{{/sistemas_card_filas}}
</div>
</section>
FS_PLANTILLA;
	}
}
