<?php
/**
 * Tecnología · sección "tec-componentes" — widget de sección por plantilla (FS_Widget_Plantilla, DECISIONS ISE-030).
 * Markup = HTML renderizado de la referencia (http://localhost:8080/tecnologia/), generado con
 * SKILL-WORDPRESS-ELEMENTOR/figma-to-elementor/scripts/seccion-a-widget.mjs; CSS: assets/css/sections/tec-componentes.css del tema.
 * El contenido vive en elementor/paginas/tecnologia.json (y después en la base); lo editable lo dice definicion().
 * Las listas de puntos de las 3 tarjetas ("Flotador principal", "Flotador secundario" y "Sistema de uniones") están
 * unificadas como listas (repeaters) igual que en la 3.ª tarjeta, con compatibilidad automática para datos previos.
 */

defined( 'ABSPATH' ) || exit;

require_once FS_WIDGETS_DIR . '/includes/widget-plantilla.php';

class FS_Widget_Tec_Componentes extends FS_Widget_Plantilla {

	public function get_name() {
		return 'fs-tec-componentes';
	}

	public function get_title() {
		return 'Tecnología · tec-componentes';
	}

	protected static function definicion(): array {
		return array(
			'componentes_title' => array( 'html', 'Componentes título' ),
			'foto'              => array( 'imagen', 'Foto' ),
			'foto_alt'          => array( 'text', 'Foto texto alternativo' ),
			'comp_eyebrow'      => array( 'text', 'Comp antetítulo' ),
			'comp_card_title'   => array( 'text', 'Comp tarjeta título' ),
			'comp_text'         => array( 'text', 'Comp texto' ),
			'check_filas_1'     => array(
				'lista',
				'Punto (lista)',
				array(
					'check' => array( 'html', 'Punto' ),
				),
				'{{{ check }}}',
			),
			'foto_2'            => array( 'imagen', 'Foto 2' ),
			'foto_2_alt'        => array( 'text', 'Foto 2 texto alternativo' ),
			'comp_eyebrow_2'    => array( 'text', 'Comp antetítulo 2' ),
			'comp_card_title_2' => array( 'text', 'Comp tarjeta título 2' ),
			'comp_text_2'       => array( 'text', 'Comp texto 2' ),
			'check_filas_sec'   => array(
				'lista',
				'Punto 2 (lista)',
				array(
					'check' => array( 'html', 'Punto' ),
				),
				'{{{ check }}}',
			),
			'foto_3'            => array( 'imagen', 'Foto 3' ),
			'foto_3_alt'        => array( 'text', 'Foto 3 texto alternativo' ),
			'comp_eyebrow_3'    => array( 'text', 'Comp antetítulo 3' ),
			'comp_card_title_3' => array( 'text', 'Comp tarjeta título 3' ),
			'comp_text_3'       => array( 'text', 'Comp texto 3' ),
			'check_filas'       => array(
				'lista',
				'Punto 3 (lista)',
				array(
					'check' => array( 'html', 'Punto' ),
				),
				'{{{ check }}}',
			),
			'foto_4'            => array( 'imagen', 'Foto 4' ),
			'foto_4_alt'        => array( 'text', 'Foto 4 texto alternativo' ),
			'comp_eyebrow_4'    => array( 'text', 'Comp antetítulo 4' ),
			'comp_card_title_4' => array( 'text', 'Comp tarjeta título 4' ),
			'romp_text'         => array( 'text', 'Romp texto' ),
			'romp_prot_filas'   => array(
				'lista',
				'Romp prot (lista)',
				array(
					'romp_prot_title' => array( 'text', 'Romp prot título' ),
					'romp_prot_text'  => array( 'text', 'Romp prot texto' ),
				),
				'{{{ romp_prot_title }}}',
			),
			'romp_lead'         => array( 'text', 'Romp bajada' ),
			'check_filas_2'     => array(
				'lista',
				'Romp punto (lista)',
				array(
					'check' => array( 'html', 'Punto' ),
				),
				'{{{ check }}}',
			),
			'romp_nota'         => array( 'text', 'Romp nota' ),
		);
	}

	protected function render() {
		$s = $this->get_settings_for_display();

		// Fallback de compatibilidad si alguna página aún guarda check..check_5 o check_6..check_9 sueltos
		if ( empty( $s['check_filas_1'] ) ) {
			$s['check_filas_1'] = array();
			foreach ( array( 'check', 'check_2', 'check_3', 'check_4', 'check_5' ) as $k ) {
				if ( '' !== trim( (string) ( $s[ $k ] ?? '' ) ) ) {
					$s['check_filas_1'][] = array( 'check' => $s[ $k ] );
				}
			}
		}
		if ( empty( $s['check_filas_sec'] ) ) {
			$s['check_filas_sec'] = array();
			foreach ( array( 'check_6', 'check_7', 'check_8', 'check_9' ) as $k ) {
				if ( '' !== trim( (string) ( $s[ $k ] ?? '' ) ) ) {
					$s['check_filas_sec'][] = array( 'check' => $s[ $k ] );
				}
			}
		}

		$tpl = preg_replace_callback(
			'/\{\{#(\w+)\}\}(.*?)\{\{,\}\}(.*?)\{\{\/\1\}\}/s',
			static function ( $m ) use ( $s ) {
				$filas = array();
				foreach ( (array) ( $s[ $m[1] ] ?? array() ) as $fila ) {
					$filas[] = self::llenar( $m[2], (array) $fila );
				}
				return implode( $m[3], $filas );
			},
			static::plantilla()
		);
		$html = self::llenar( $tpl, $s );
		echo preg_replace_callback( '/\{\{tema:([^}]+)\}\}/', static fn( $m ) => self::tema( $m[1] ), $html ); // phpcs:ignore WordPress.Security.EscapeOutput
	}

	protected static function plantilla(): string {
		return <<<'FS_PLANTILLA'
<section class="wp-block-group alignfull fs-section fs-tec-componentes is-layout-flow wp-block-group-is-layout-flow">
<h2 class="wp-block-heading fs-tec-componentes__title">{{h:componentes_title}}</h2>



<div class="wp-block-group fs-tec-comp__cards is-layout-flow wp-block-group-is-layout-flow">
<div class="wp-block-group fs-tec-comp__card is-layout-flow wp-block-group-is-layout-flow">
<figure class="wp-block-image fs-tec-ph fs-tec-ph--foto fs-tec-comp__ph"><img decoding="async" class="fs-tec-ph__img" src="{{src:foto}}" alt="{{a:foto_alt}}" loading="lazy"></figure>



<p class="fs-tec-comp__eyebrow">{{t:comp_eyebrow}}</p>



<h3 class="wp-block-heading fs-tec-comp__card-title">{{t:comp_card_title}}</h3>



<p class="fs-tec-comp__text">{{t:comp_text}}</p>



<div class="wp-block-group fs-tec-checks fs-tec-comp__specs is-layout-flow wp-block-group-is-layout-flow">
{{#check_filas_1}}<p class="fs-tec-check">{{h:check}}</p>{{,}}



{{/check_filas_1}}
</div>
</div>



<div class="wp-block-group fs-tec-comp__card is-layout-flow wp-block-group-is-layout-flow">
<figure class="wp-block-image fs-tec-ph fs-tec-ph--foto fs-tec-comp__ph"><img decoding="async" class="fs-tec-ph__img" src="{{src:foto_2}}" alt="{{a:foto_2_alt}}" loading="lazy"></figure>



<p class="fs-tec-comp__eyebrow">{{t:comp_eyebrow_2}}</p>



<h3 class="wp-block-heading fs-tec-comp__card-title">{{t:comp_card_title_2}}</h3>



<p class="fs-tec-comp__text">{{t:comp_text_2}}</p>



<div class="wp-block-group fs-tec-checks fs-tec-comp__specs is-layout-flow wp-block-group-is-layout-flow">
{{#check_filas_sec}}<p class="fs-tec-check">{{h:check}}</p>{{,}}



{{/check_filas_sec}}
</div>
</div>



<div class="wp-block-group fs-tec-comp__card is-layout-flow wp-block-group-is-layout-flow">
<figure class="wp-block-image fs-tec-ph fs-tec-ph--foto fs-tec-comp__ph"><img decoding="async" class="fs-tec-ph__img" src="{{src:foto_3}}" alt="{{a:foto_3_alt}}" loading="lazy"></figure>



<p class="fs-tec-comp__eyebrow">{{t:comp_eyebrow_3}}</p>



<h3 class="wp-block-heading fs-tec-comp__card-title">{{t:comp_card_title_3}}</h3>



<p class="fs-tec-comp__text">{{t:comp_text_3}}</p>



<div class="wp-block-group fs-tec-checks fs-tec-comp__specs is-layout-flow wp-block-group-is-layout-flow">
{{#check_filas}}<p class="fs-tec-check">{{h:check}}</p>{{,}}



{{/check_filas}}
</div>
</div>
</div>



<div class="wp-block-group fs-tec-romp is-layout-flow wp-block-group-is-layout-flow">
<figure class="wp-block-image fs-tec-ph fs-tec-ph--foto fs-tec-romp__ph"><img decoding="async" class="fs-tec-ph__img" src="{{src:foto_4}}" alt="{{a:foto_4_alt}}" loading="lazy"></figure>



<div class="wp-block-group fs-tec-romp__copy is-layout-flow wp-block-group-is-layout-flow">
<p class="fs-tec-comp__eyebrow">{{t:comp_eyebrow_4}}</p>



<h3 class="wp-block-heading fs-tec-comp__card-title">{{t:comp_card_title_4}}</h3>



<p class="fs-tec-romp__text">{{t:romp_text}}</p>



<div class="wp-block-group fs-tec-romp__prots is-layout-flow wp-block-group-is-layout-flow">
{{#romp_prot_filas}}<div class="wp-block-group fs-tec-romp__prot is-layout-flow wp-block-group-is-layout-flow">
<h4 class="wp-block-heading fs-tec-romp__prot-title">{{t:romp_prot_title}}</h4>



<p class="fs-tec-romp__prot-text">{{t:romp_prot_text}}</p>
</div>{{,}}



{{/romp_prot_filas}}
</div>



<p class="fs-tec-romp__lead">{{t:romp_lead}}</p>



<div class="wp-block-group fs-tec-checks fs-tec-romp__specs is-layout-flow wp-block-group-is-layout-flow">
{{#check_filas_2}}<p class="fs-tec-check">{{h:check}}</p>{{,}}



{{/check_filas_2}}
</div>



<p class="fs-tec-romp__nota">{{t:romp_nota}}</p>
</div>
</div>
</section>
FS_PLANTILLA;
	}
}
