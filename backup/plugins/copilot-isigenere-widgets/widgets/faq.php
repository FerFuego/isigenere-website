<?php
/**
 * Preguntas frecuentes (acordeón) — widget propio compartido (Home, Aplicaciones…). Imprime el mismo markup que los
 * bloques core/details de la referencia: <details class="wp-block-details fs-faq__item"><summary>…</summary>
 * <p class="fs-faq__answer">…</p></details>, directamente dentro del wrapper del widget (sin contenedor interno), así:
 * - el CSS de la sección (faq-home.css, apl-faq.css…) funciona sin cambios: en el JSON el widget lleva
 *   _css_classes "fs-faq__lista" (la lista de la referencia);
 * - motion.js anima la altura al abrir/cerrar y deja una sola abierta por lista (details.wp-block-details hermanos).
 * Enlazado con la página de FAQs del idioma activo (inc/faqs.php) si se selecciona `faq_id` o si la pregunta coincide.
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;
use Elementor\Repeater;

class FS_Widget_Faq extends FS_Widget_Base {

	public function get_name() {
		return 'fs-faq';
	}

	public function get_title() {
		return 'Preguntas frecuentes';
	}

	public function get_icon() {
		return 'eicon-accordion';
	}

	public function get_keywords() {
		return array( 'faq', 'preguntas', 'acordeon', 'isigenere' );
	}

	public static function editable(): array {
		return array(
			'items' => array( 'campos' => array( 'faq_id', 'pregunta', 'respuesta' ), 'filas' => 'libres' ),
		);
	}

	protected function register_controls() {
		$this->start_controls_section( 'contenido', array( 'label' => 'Contenido' ) );

		$opciones_faq = function_exists( 'fs_faqs_opciones_select' ) ? fs_faqs_opciones_select() : array( '' => '— Manual —' );

		$repeater = new Repeater();
		$repeater->add_control(
			'faq_id',
			array(
				'label'   => 'Pregunta de la página de FAQs',
				'type'    => Controls_Manager::SELECT,
				'options' => $opciones_faq,
				'default' => '',
			)
		);
		$repeater->add_control(
			'pregunta',
			array(
				'label'       => 'Pregunta (opcional si se enlaza a FAQs)',
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
			)
		);
		$repeater->add_control(
			'respuesta',
			array(
				'label'       => 'Respuesta (opcional si se enlaza a FAQs)',
				'type'        => Controls_Manager::TEXTAREA,
				'rows'        => 8,
				'description' => 'Una línea en blanco separa párrafos.',
			)
		);
		$this->add_control(
			'items',
			array(
				'label'       => 'Preguntas',
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ faq_id || pregunta }}}',
				'default'     => array(
					array( 'pregunta' => 'Pregunta', 'respuesta' => 'Respuesta.' ),
				),
			)
		);
		// Diseño (no editable por el cliente): la primera abierta al cargar, como en la Home de la referencia
		$this->add_control(
			'primera_abierta',
			array(
				'label'        => 'Primera pregunta abierta',
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$s         = $this->get_settings_for_display();
		$raw_items = array_values( (array) ( $s['items'] ?? array() ) );
		$items     = function_exists( 'fs_faqs_resolver_items' )
			? fs_faqs_resolver_items( $raw_items )
			: $raw_items;

		foreach ( $items as $i => $item ) {
			printf(
				'<details class="wp-block-details fs-faq__item"%s><summary>%s</summary>%s</details>',
				( 0 === $i && 'yes' === ( $s['primera_abierta'] ?? '' ) ) ? ' open' : '',
				esc_html( $item['pregunta'] ?? '' ),
				self::parrafos( $item['respuesta'] ?? '', 'fs-faq__answer' )
			);
		}
	}
}
