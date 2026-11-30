<?php
/**
 * Compañía · sección "emp-historia" — widget de sección por plantilla (FS_Widget_Plantilla, DECISIONS ISE-030).
 * Markup = HTML renderizado de la referencia (http://localhost:8080/compania/), generado con
 * SKILL-WORDPRESS-ELEMENTOR/figma-to-elementor/scripts/seccion-a-widget.mjs; CSS: assets/css/sections/emp-historia.css del tema.
 * El contenido vive en elementor/paginas/compania.json (y después en la base); lo editable lo dice definicion().
 */

defined( 'ABSPATH' ) || exit;

require_once FS_WIDGETS_DIR . '/includes/widget-plantilla.php';

class FS_Widget_Emp_Historia extends FS_Widget_Plantilla {

	public function get_name() {
		return 'fs-emp-historia';
	}

	public function get_title() {
		return 'Compañía · emp-historia';
	}

	protected static function definicion(): array {
		return array(
			'historia_title' => array( 'html', 'Historia título' ),
			'historia_intro' => array( 'text', 'Historia intro' ),
			'hcar_year' => array( 'html', 'Hcar year' ),
			'hcar_title' => array( 'text', 'Hcar título' ),
			'hcar_text' => array( 'text', 'Hcar texto' ),
			'hcar_year_2' => array( 'html', 'Hcar year 2' ),
			'hcar_title_2' => array( 'text', 'Hcar título 2' ),
			'hcar_text_2' => array( 'text', 'Hcar texto 2' ),
			'hcar_year_3' => array( 'html', 'Hcar year 3' ),
			'hcar_title_3' => array( 'text', 'Hcar título 3' ),
			'hcar_text_3' => array( 'text', 'Hcar texto 3' ),
			'hcar_year_4' => array( 'html', 'Hcar year 4' ),
			'hcar_title_4' => array( 'text', 'Hcar título 4' ),
			'hcar_text_4' => array( 'text', 'Hcar texto 4' ),
			'hcar_year_5' => array( 'html', 'Hcar year 5' ),
			'hcar_title_filas' => array( 'lista', 'Hcar título (lista)', array(
				'hcar_title' => array( 'text', 'Hcar título' ),
			), '{{{ hcar_title }}}' ),
			'hcar_text_5' => array( 'text', 'Hcar texto 5' ),
			'hcar_year_6' => array( 'html', 'Hcar year 6' ),
			'hcar_title_filas_2' => array( 'lista', 'Hcar título (lista)', array(
				'hcar_title' => array( 'text', 'Hcar título' ),
			), '{{{ hcar_title }}}' ),
			'hcar_text_6' => array( 'html', 'Hcar texto 6' ),
			'hcar_year_7' => array( 'html', 'Hcar year 7' ),
			'hcar_title_filas_3' => array( 'lista', 'Hcar título (lista)', array(
				'hcar_title' => array( 'text', 'Hcar título' ),
			), '{{{ hcar_title }}}' ),
			'hcar_text_7' => array( 'html', 'Hcar texto 7' ),
			'hcar_year_8' => array( 'html', 'Hcar year 8' ),
			'hcar_title_5' => array( 'text', 'Hcar título 5' ),
			'hcar_text_8' => array( 'text', 'Hcar texto 8' ),
			'hcar_year_9' => array( 'html', 'Hcar year 9' ),
			'hcar_title_6' => array( 'text', 'Hcar título 6' ),
			'hcar_text_9' => array( 'text', 'Hcar texto 9' ),
			'hcar_year_10' => array( 'html', 'Hcar year 10' ),
			'hcar_title_7' => array( 'text', 'Hcar título 7' ),
			'hcar_text_10' => array( 'text', 'Hcar texto 10' ),
			'hcar_item_filas' => array( 'lista', 'Hcar ítem (lista)', array(
				'hcar_year' => array( 'html', 'Hcar year' ),
				'hcar_title' => array( 'text', 'Hcar título' ),
				'hcar_title_2' => array( 'text', 'Hcar título 2' ),
				'hcar_text' => array( 'text', 'Hcar texto' ),
			), '{{{ hcar_title }}}' ),
		);
	}

	protected static function plantilla(): string {
		return <<<'FS_PLANTILLA'
<section class="wp-block-group alignfull fs-section fs-emp-historia is-layout-flow wp-block-group-is-layout-flow">
<h2 class="wp-block-heading fs-emp-historia__title">{{h:historia_title}}</h2>



<p class="fs-emp-historia__intro">{{t:historia_intro}}</p>


<div class="fs-emp-hcar wp-block-copilot-web-isigenere-emp-historia" data-fs-emp-hcar>
	<div class="fs-emp-hcar__track" data-track>
					<div class="fs-emp-hcar__item">
				<p class="fs-emp-hcar__year">{{h:hcar_year}}</p>
				<div class="fs-emp-hcar__titles">
											<h3 class="fs-emp-hcar__title">{{t:hcar_title}}</h3>
									</div>
				<p class="fs-emp-hcar__text">{{t:hcar_text}}</p>
			</div>
					<div class="fs-emp-hcar__item">
				<p class="fs-emp-hcar__year">{{h:hcar_year_2}}</p>
				<div class="fs-emp-hcar__titles">
											<h3 class="fs-emp-hcar__title">{{t:hcar_title_2}}</h3>
									</div>
				<p class="fs-emp-hcar__text">{{t:hcar_text_2}}</p>
			</div>
					<div class="fs-emp-hcar__item">
				<p class="fs-emp-hcar__year">{{h:hcar_year_3}}</p>
				<div class="fs-emp-hcar__titles">
											<h3 class="fs-emp-hcar__title">{{t:hcar_title_3}}</h3>
									</div>
				<p class="fs-emp-hcar__text">{{t:hcar_text_3}}</p>
			</div>
					<div class="fs-emp-hcar__item">
				<p class="fs-emp-hcar__year">{{h:hcar_year_4}}</p>
				<div class="fs-emp-hcar__titles">
											<h3 class="fs-emp-hcar__title">{{t:hcar_title_4}}</h3>
									</div>
				<p class="fs-emp-hcar__text">{{t:hcar_text_4}}</p>
			</div>
					<div class="fs-emp-hcar__item">
				<p class="fs-emp-hcar__year">{{h:hcar_year_5}}</p>
				<div class="fs-emp-hcar__titles">
											{{#hcar_title_filas}}<h3 class="fs-emp-hcar__title">{{t:hcar_title}}</h3>{{,}}
											{{/hcar_title_filas}}
									</div>
				<p class="fs-emp-hcar__text">{{t:hcar_text_5}}</p>
			</div>
					<div class="fs-emp-hcar__item">
				<p class="fs-emp-hcar__year">{{h:hcar_year_6}}</p>
				<div class="fs-emp-hcar__titles">
											{{#hcar_title_filas_2}}<h3 class="fs-emp-hcar__title">{{t:hcar_title}}</h3>{{,}}
											{{/hcar_title_filas_2}}
									</div>
				<p class="fs-emp-hcar__text">{{h:hcar_text_6}}</p>
			</div>
					<div class="fs-emp-hcar__item">
				<p class="fs-emp-hcar__year">{{h:hcar_year_7}}</p>
				<div class="fs-emp-hcar__titles">
											{{#hcar_title_filas_3}}<h3 class="fs-emp-hcar__title">{{t:hcar_title}}</h3>{{,}}
											{{/hcar_title_filas_3}}
									</div>
				<p class="fs-emp-hcar__text">{{h:hcar_text_7}}</p>
			</div>
					<div class="fs-emp-hcar__item">
				<p class="fs-emp-hcar__year">{{h:hcar_year_8}}</p>
				<div class="fs-emp-hcar__titles">
											<h3 class="fs-emp-hcar__title">{{t:hcar_title_5}}</h3>
									</div>
				<p class="fs-emp-hcar__text">{{t:hcar_text_8}}</p>
			</div>
					<div class="fs-emp-hcar__item">
				<p class="fs-emp-hcar__year">{{h:hcar_year_9}}</p>
				<div class="fs-emp-hcar__titles">
											<h3 class="fs-emp-hcar__title">{{t:hcar_title_6}}</h3>
									</div>
				<p class="fs-emp-hcar__text">{{t:hcar_text_9}}</p>
			</div>
					<div class="fs-emp-hcar__item">
				<p class="fs-emp-hcar__year">{{h:hcar_year_10}}</p>
				<div class="fs-emp-hcar__titles">
											<h3 class="fs-emp-hcar__title">{{t:hcar_title_7}}</h3>
									</div>
				<p class="fs-emp-hcar__text">{{t:hcar_text_10}}</p>
			</div>
					{{#hcar_item_filas}}<div class="fs-emp-hcar__item">
				<p class="fs-emp-hcar__year">{{h:hcar_year}}</p>
				<div class="fs-emp-hcar__titles">
											<h3 class="fs-emp-hcar__title">{{t:hcar_title}}</h3>
											<h3 class="fs-emp-hcar__title">{{t:hcar_title_2}}</h3>
									</div>
				<p class="fs-emp-hcar__text">{{t:hcar_text}}</p>
			</div>{{,}}
					{{/hcar_item_filas}}
			</div>
	<button type="button" class="fs-emp-hcar__btn fs-emp-hcar__btn--prev" data-prev aria-label="Hitos anteriores" hidden><svg aria-hidden="true" focusable="false" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M7.5 5L12.5 10L7.5 15" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
</button>
	<button type="button" class="fs-emp-hcar__btn fs-emp-hcar__btn--next" data-next aria-label="Hitos siguientes"><svg aria-hidden="true" focusable="false" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M7.5 5L12.5 10L7.5 15" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
</button>
</div>
</section>
FS_PLANTILLA;
	}
}
