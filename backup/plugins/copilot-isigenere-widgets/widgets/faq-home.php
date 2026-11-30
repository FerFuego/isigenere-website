<?php
/**
 * Preguntas frecuentes (Home, franja 12: acordeón de <details>, la primera abierta) — widget de sección. Markup =
 * pattern "faq-home" de la referencia (tema: assets/css/sections/faq-home.css; motion.js anima details.wp-block-details
 * y deja una abierta por lista).
 *
 * Enlazado dinámicamente con la página de FAQs del idioma activo (ES: 206 / EN: 2602) mediante inc/faqs.php:
 * los textos de pregunta y respuesta se obtienen automáticamente de la página de FAQs para no duplicar traducciones
 * ni ediciones. En cada fila se puede elegir qué pregunta de la página de FAQs mostrar (por defecto, las 5 primeras:
 * fc60001..fc60005).
 */

defined( 'ABSPATH' ) || exit;

class FS_Widget_Faq_Home extends FS_Widget_Base {

	/** IDs por defecto en la página de FAQs para la Home (las 5 primeras preguntas). */
	const DEFAULT_FAQ_IDS = array( 'fc60001', 'fc60002', 'fc60003', 'fc60004', 'fc60005' );

	public function get_name() {
		return 'fs-faq-home';
	}

	public function get_title() {
		return 'Preguntas frecuentes (Home)';
	}

	public function get_icon() {
		return 'eicon-accordion';
	}

	public static function editable(): array {
		return array(
			'titulo',
			'preguntas' => array( 'campos' => array( 'faq_id', 'pregunta', 'respuesta' ), 'filas' => 'libres' ),
			'boton_texto',
			'boton_enlace',
		);
	}

	protected function register_controls() {
		$opciones_faq = function_exists( 'fs_faqs_opciones_select' ) ? fs_faqs_opciones_select() : array( '' => '— Automático —' );
		$this->campos(
			array(
				'titulo'       => array( 'text', 'Título' ),
				'preguntas'    => array(
					'lista',
					'Preguntas (enlazadas con la página de FAQs; la primera se muestra abierta)',
					array(
						'faq_id'    => array( 'select', 'Pregunta de la página de FAQs', $opciones_faq ),
						'pregunta'  => array( 'text', 'Pregunta (opcional: solo si no está en FAQs)' ),
						'respuesta' => array( 'textarea', 'Respuesta (opcional: solo si no está en FAQs)' ),
					),
					'{{{ faq_id || pregunta }}}',
				),
				'boton_texto'  => array( 'text', 'Botón: texto' ),
				'boton_enlace' => array( 'enlace', 'Botón: enlace' ),
			)
		);
	}

	protected function render() {
		$s         = $this->get_settings_for_display();
		$raw_items = is_array( $s['preguntas'] ?? null ) ? array_values( $s['preguntas'] ) : array();
		$preguntas = function_exists( 'fs_faqs_resolver_items' )
			? fs_faqs_resolver_items( $raw_items, self::DEFAULT_FAQ_IDS )
			: $raw_items;

		$btn_link = $s['boton_enlace'] ?? array();
		$raw_url  = is_array( $btn_link ) ? (string) ( $btn_link['url'] ?? '' ) : (string) $btn_link;
		if ( in_array( trim( $raw_url ), array( '', '/faqs/', '/preguntas-frecuentes/', '/en/frequently-asked-questions/' ), true ) && function_exists( 'fs_pagina_url' ) ) {
			$is_en   = function_exists( 'fs_idioma_actual' ) && 'en' === fs_idioma_actual();
			$faq_url = fs_pagina_url( 'preguntas-frecuentes', $is_en ? '/en/frequently-asked-questions/' : '/preguntas-frecuentes/' );
			if ( is_array( $btn_link ) ) {
				$btn_link['url'] = $faq_url;
			} else {
				$btn_link = array( 'url' => $faq_url );
			}
		}
		?>
<section class="wp-block-group alignfull fs-section fs-faq is-layout-flow wp-block-group-is-layout-flow">
<h2 class="wp-block-heading fs-faq__title"><?php echo self::txt( $s['titulo'] ); ?></h2>
<div class="wp-block-group fs-faq__lista is-layout-flow wp-block-group-is-layout-flow">
<?php foreach ( $preguntas as $i => $q ) : ?>
<details class="wp-block-details fs-faq__item is-layout-flow wp-block-details-is-layout-flow"<?php echo 0 === $i ? ' open' : ''; ?>><summary><?php echo self::txt( $q['pregunta'] ?? '' ); ?></summary>
<?php echo self::parrafos( $q['respuesta'] ?? '', 'fs-faq__answer' ); ?>
</details>
<?php endforeach; ?>
</div>
<?php echo self::boton( 'fs-faq', $s['boton_texto'], $btn_link ); ?>
</section>
		<?php
	}
}
