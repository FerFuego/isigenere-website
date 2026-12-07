<?php
/**
 * Compañía · sección "emp-equipo" — widget de sección por plantilla (FS_Widget_Plantilla, DECISIONS ISE-030).
 * Markup = HTML renderizado de la referencia (http://localhost:8080/compania/), generado con
 * SKILL-WORDPRESS-ELEMENTOR/figma-to-elementor/scripts/seccion-a-widget.mjs; CSS: assets/css/sections/emp-equipo.css del tema.
 * El contenido vive en elementor/paginas/compania.json (y después en la base); lo editable lo dice definicion().
 */

defined( 'ABSPATH' ) || exit;

require_once FS_WIDGETS_DIR . '/includes/widget-plantilla.php';

class FS_Widget_Emp_Equipo extends FS_Widget_Plantilla {

	public function get_name() {
		return 'fs-emp-equipo';
	}

	public function get_title() {
		return 'Compañía · emp-equipo';
	}

	/** Listas libres: emp-bloque-personas.css reparte cualquier cantidad de tarjetas (de a 5 por fila). */
	protected static function listas_libres(): array {
		return array( 'personas_card_filas', 'personas_card_filas_2' );
	}

	protected static function definicion(): array {
		return array(
			'equipo_title' => array( 'html', 'Equipo título' ),
			'personas_card_filas' => array( 'lista', 'Personas tarjeta (lista)', array(
				'personas_photo' => array( 'imagen', 'Personas photo (imagen)' ),
				'personas_photo_alt' => array( 'text', 'Personas photo texto alternativo' ),
				'personas_name' => array( 'text', 'Personas nombre' ),
				'personas_role' => array( 'text', 'Personas cargo' ),
				'personas_linkedin' => array( 'enlace', 'Personas LinkedIn (URL del perfil)' ),
			), '{{{ personas_name }}}' ),
			'equipo_intro' => array( 'html', 'Equipo intro' ),
			'personas_card_filas_2' => array( 'lista', 'Personas tarjeta (lista)', array(
				'personas_photo' => array( 'imagen', 'Personas photo (imagen)' ),
				'personas_photo_alt' => array( 'text', 'Personas photo texto alternativo' ),
				'personas_name' => array( 'text', 'Personas nombre' ),
				'personas_role' => array( 'text', 'Personas cargo' ),
				'personas_linkedin' => array( 'enlace', 'Personas LinkedIn (URL del perfil)' ),
			), '{{{ personas_name }}}' ),
			'equipo_cta_enlace' => array( 'enlace', 'Equipo botón enlace' ),
			'equipo_cta' => array( 'text', 'Equipo botón' ),
		);
	}

	/** ISE-047: el ícono de LinkedIn es enlace solo si la persona tiene URL; si no, queda como antes (sin enlace). */
	protected function render() {
		ob_start();
		parent::render();
		echo preg_replace( '#<a class="fs-emp-personas__in" href=""[^>]*>(.*?)</a>#s', '<span class="fs-emp-personas__in">$1</span>', (string) ob_get_clean() ); // phpcs:ignore WordPress.Security.EscapeOutput
	}

	protected static function plantilla(): string {
		return <<<'FS_PLANTILLA'
<section class="wp-block-group alignfull fs-section fs-emp-equipo is-layout-flow wp-block-group-is-layout-flow">
<h2 class="wp-block-heading fs-emp-equipo__title">{{h:equipo_title}}</h2>


<div class="fs-emp-personas fs-emp-personas--directivos wp-block-copilot-web-isigenere-emp-personas">
					{{#personas_card_filas}}<div class="fs-emp-personas__card">
							<img decoding="async" class="fs-emp-personas__photo" src="{{src:personas_photo}}" alt="{{a:personas_photo_alt}}" loading="lazy">
						<h3 class="fs-emp-personas__name">{{t:personas_name}}</h3>
			<p class="fs-emp-personas__role">{{t:personas_role}}</p>
							<a class="fs-emp-personas__in" href="{{href:personas_linkedin}}" target="_blank" rel="noopener" aria-label="LinkedIn de {{a:personas_name}}"><svg aria-hidden="true" focusable="false" width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M16 0C16.5304 0 17.0391 0.210714 17.4142 0.585786C17.7893 0.960859 18 1.46957 18 2V16C18 16.5304 17.7893 17.0391 17.4142 17.4142C17.0391 17.7893 16.5304 18 16 18H2C1.46957 18 0.960859 17.7893 0.585786 17.4142C0.210714 17.0391 0 16.5304 0 16V2C0 1.46957 0.210714 0.960859 0.585786 0.585786C0.960859 0.210714 1.46957 0 2 0H16ZM15.5 15.5V10.2C15.5 9.33539 15.1565 8.5062 14.5452 7.89483C13.9338 7.28346 13.1046 6.94 12.24 6.94C11.39 6.94 10.4 7.46 9.92 8.24V7.13H7.13V15.5H9.92V10.57C9.92 9.8 10.54 9.17 11.31 9.17C11.6813 9.17 12.0374 9.3175 12.2999 9.58005C12.5625 9.8426 12.71 10.1987 12.71 10.57V15.5H15.5ZM3.88 5.56C4.32556 5.56 4.75288 5.383 5.06794 5.06794C5.383 4.75288 5.56 4.32556 5.56 3.88C5.56 2.95 4.81 2.19 3.88 2.19C3.43178 2.19 3.00193 2.36805 2.68499 2.68499C2.36805 3.00193 2.19 3.43178 2.19 3.88C2.19 4.81 2.95 5.56 3.88 5.56ZM5.27 15.5V7.13H2.5V15.5H5.27Z" fill="#57A232"/>
</svg>
</a>
					</div>{{,}}
					{{/personas_card_filas}}
	</div>



<p class="fs-emp-equipo__intro">{{h:equipo_intro}}</p>


<div class="fs-emp-personas fs-emp-personas--negocio wp-block-copilot-web-isigenere-emp-personas">
					{{#personas_card_filas_2}}<div class="fs-emp-personas__card">
							<img decoding="async" class="fs-emp-personas__photo" src="{{src:personas_photo}}" alt="{{a:personas_photo_alt}}" loading="lazy">
						<h3 class="fs-emp-personas__name">{{t:personas_name}}</h3>
			<p class="fs-emp-personas__role">{{t:personas_role}}</p>
							<a class="fs-emp-personas__in" href="{{href:personas_linkedin}}" target="_blank" rel="noopener" aria-label="LinkedIn de {{a:personas_name}}"><svg aria-hidden="true" focusable="false" width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M16 0C16.5304 0 17.0391 0.210714 17.4142 0.585786C17.7893 0.960859 18 1.46957 18 2V16C18 16.5304 17.7893 17.0391 17.4142 17.4142C17.0391 17.7893 16.5304 18 16 18H2C1.46957 18 0.960859 17.7893 0.585786 17.4142C0.210714 17.0391 0 16.5304 0 16V2C0 1.46957 0.210714 0.960859 0.585786 0.585786C0.960859 0.210714 1.46957 0 2 0H16ZM15.5 15.5V10.2C15.5 9.33539 15.1565 8.5062 14.5452 7.89483C13.9338 7.28346 13.1046 6.94 12.24 6.94C11.39 6.94 10.4 7.46 9.92 8.24V7.13H7.13V15.5H9.92V10.57C9.92 9.8 10.54 9.17 11.31 9.17C11.6813 9.17 12.0374 9.3175 12.2999 9.58005C12.5625 9.8426 12.71 10.1987 12.71 10.57V15.5H15.5ZM3.88 5.56C4.32556 5.56 4.75288 5.383 5.06794 5.06794C5.383 4.75288 5.56 4.32556 5.56 3.88C5.56 2.95 4.81 2.19 3.88 2.19C3.43178 2.19 3.00193 2.36805 2.68499 2.68499C2.36805 3.00193 2.19 3.43178 2.19 3.88C2.19 4.81 2.95 5.56 3.88 5.56ZM5.27 15.5V7.13H2.5V15.5H5.27Z" fill="#57A232"/>
</svg>
</a>
					</div>{{,}}
					{{/personas_card_filas_2}}
	</div>



<div class="wp-block-buttons fs-emp-equipo__ctas is-layout-flex wp-block-buttons-is-layout-flex">
<div class="wp-block-button fs-emp-equipo__cta"><a class="wp-block-button__link wp-element-button" href="{{href:equipo_cta_enlace}}">{{t:equipo_cta}}</a></div>
</div>
</section>
FS_PLANTILLA;
	}
}
