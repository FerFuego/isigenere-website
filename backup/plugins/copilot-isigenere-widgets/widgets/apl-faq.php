<?php
/**
 * Aplicaciones · sección "apl-faq" — widget de sección enlazado dinámicamente con la página de FAQs.
 * Markup = HTML renderizado de la referencia (http://localhost:8080/aplicaciones/); CSS: assets/css/sections/apl-faq.css
 * + faq-home.css del tema.
 *
 * Enlazado con la página de FAQs del idioma activo (ES: 206 / EN: 2602) mediante inc/faqs.php:
 * obtiene automáticamente las preguntas y respuestas de la página de FAQs (por defecto fc60006..fc6000b) para que
 * cualquier cambio o traducción en la página de FAQs se refleje automáticamente aquí sin duplicar esfuerzos.
 */

defined( 'ABSPATH' ) || exit;

require_once FS_WIDGETS_DIR . '/includes/widget-plantilla.php';

class FS_Widget_Apl_Faq extends FS_Widget_Plantilla {

	/** IDs por defecto en la página de FAQs para Aplicaciones (preguntas 6 a 11: fc60006..fc6000b). */
	const DEFAULT_FAQ_IDS = array( 'fc60006', 'fc60007', 'fc60008', 'fc60009', 'fc6000a', 'fc6000b' );

	public function get_name() {
		return 'fs-apl-faq';
	}

	public function get_title() {
		return 'Aplicaciones · apl-faq';
	}

	public static function editable(): array {
		$ed = parent::editable();
		$ed['preguntas'] = array(
			'campos' => array( 'faq_id', 'pregunta', 'respuesta' ),
			'filas'  => 'libres',
		);
		return $ed;
	}

	protected static function definicion(): array {
		$opciones_faq = function_exists( 'fs_faqs_opciones_select' ) ? fs_faqs_opciones_select() : array( '' => '— Automático —' );
		return array(
			'faq_title'      => array( 'text', 'Faq título' ),
			'preguntas'      => array(
				'lista',
				'Preguntas (enlazadas con la página de FAQs; la primera se muestra abierta)',
				array(
					'faq_id'    => array( 'select', 'Pregunta de la página de FAQs', $opciones_faq ),
					'pregunta'  => array( 'text', 'Pregunta (opcional: solo si no está en FAQs)' ),
					'respuesta' => array( 'textarea', 'Respuesta (opcional: solo si no está en FAQs)' ),
				),
				'{{{ faq_id || pregunta }}}',
			),
			'faq_cta_enlace' => array( 'enlace', 'Faq botón enlace' ),
			'faq_cta'        => array( 'text', 'Faq botón' ),
		);
	}

	protected static function plantilla(): string {
		return '';
	}

	protected function render() {
		$s     = $this->get_settings_for_display();
		$is_en = function_exists( 'fs_idioma_actual' ) && 'en' === fs_idioma_actual();

		// Construir filas de entrada desde el nuevo repeater 'preguntas' o, si aún tiene formato legacy en BD, desde los campos antiguos.
		$raw_items = array();
		if ( ! empty( $s['preguntas'] ) && is_array( $s['preguntas'] ) ) {
			$raw_items = array_values( $s['preguntas'] );
		} else {
			// Soporte transparente para formato legacy de apl-faq (3 preguntas fijas + faq_item_filas)
			if ( ! empty( $s['faq_item_summary'] ) ) {
				$ans1 = array();
				foreach ( (array) ( $s['faq_answer_filas'] ?? array() ) as $r ) {
					if ( ! empty( $r['faq_answer'] ) ) {
						$ans1[] = (string) $r['faq_answer'];
					}
				}
				$raw_items[] = array(
					'pregunta'  => (string) $s['faq_item_summary'],
					'respuesta' => implode( "\n", $ans1 ),
				);
			}
			if ( ! empty( $s['faq_item_summary_2'] ) ) {
				$raw_items[] = array(
					'pregunta'  => (string) $s['faq_item_summary_2'],
					'respuesta' => (string) ( $s['faq_answer'] ?? '' ),
				);
			}
			if ( ! empty( $s['faq_item_summary_3'] ) ) {
				$ans3 = array();
				foreach ( (array) ( $s['faq_answer_filas_2'] ?? array() ) as $r ) {
					if ( ! empty( $r['faq_answer'] ) ) {
						$ans3[] = (string) $r['faq_answer'];
					}
				}
				$raw_items[] = array(
					'pregunta'  => (string) $s['faq_item_summary_3'],
					'respuesta' => implode( "\n", $ans3 ),
				);
			}
			foreach ( (array) ( $s['faq_item_filas'] ?? array() ) as $r ) {
				if ( ! empty( $r['faq_item_summary'] ) ) {
					$raw_items[] = array(
						'pregunta'  => (string) $r['faq_item_summary'],
						'respuesta' => (string) ( $r['faq_answer'] ?? '' ),
					);
				}
			}
		}

		$preguntas = function_exists( 'fs_faqs_resolver_items' )
			? fs_faqs_resolver_items( $raw_items, self::DEFAULT_FAQ_IDS )
			: $raw_items;

		$title = (string) ( $s['faq_title'] ?? '' );
		if ( $is_en && 'Lo que más nos preguntan' === trim( $title ) ) {
			$title = 'Most frequently asked questions';
		}

		$cta_text = (string) ( $s['faq_cta'] ?? '' );
		if ( $is_en && 'RESOLVER OTRAS DUDAS' === trim( $cta_text ) ) {
			$cta_text = 'MORE QUESTIONS ANSWERED';
		}

		$btn_link = $s['faq_cta_enlace'] ?? array();
		$raw_url  = is_array( $btn_link ) ? (string) ( $btn_link['url'] ?? '' ) : (string) $btn_link;
		if ( in_array( trim( $raw_url ), array( '', '/faqs/', '/preguntas-frecuentes/', '/en/frequently-asked-questions/' ), true ) && function_exists( 'fs_pagina_url' ) ) {
			$faq_url = fs_pagina_url( 'preguntas-frecuentes', $is_en ? '/en/frequently-asked-questions/' : '/preguntas-frecuentes/' );
			if ( is_array( $btn_link ) ) {
				$btn_link['url'] = $faq_url;
			} else {
				$btn_link = array( 'url' => $faq_url );
			}
		}
		?>
<section class="wp-block-group alignfull fs-section fs-faq fs-apl-faq is-layout-flow wp-block-group-is-layout-flow">
<h2 class="wp-block-heading fs-faq__title"><?php echo self::txt( $title ); ?></h2>
<div class="wp-block-group fs-faq__lista is-layout-flow wp-block-group-is-layout-flow">
<?php foreach ( $preguntas as $i => $q ) : ?>
<details class="wp-block-details fs-faq__item is-layout-flow wp-block-details-is-layout-flow"<?php echo 0 === $i ? ' open' : ''; ?>><summary><?php echo self::txt( $q['pregunta'] ?? '' ); ?></summary>
<?php echo self::parrafos( $q['respuesta'] ?? '', 'fs-faq__answer' ); ?>
</details>
<?php endforeach; ?>
</div>
<?php echo self::boton( 'fs-faq', $cta_text, $btn_link ); ?>
</section>
		<?php
	}
}
