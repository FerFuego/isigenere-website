<?php
/**
 * Servicios · sección "serv-porque" — widget de sección por plantilla (FS_Widget_Plantilla, DECISIONS ISE-030).
 * Markup = HTML renderizado de la referencia (http://localhost:8080/servicios/), generado con
 * SKILL-WORDPRESS-ELEMENTOR/figma-to-elementor/scripts/seccion-a-widget.mjs; CSS: assets/css/sections/serv-porque.css del tema.
 * El contenido vive en elementor/paginas/servicios.json (y después en la base); lo editable lo dice definicion().
 * Todas las cajas de motivos están unificadas en un único repeater 'motivo_filas' (como lista), manteniendo el render
 * de 3 cajas en la primera fila y el resto en la segunda fila (con fallback para datos antiguos).
 */

defined( 'ABSPATH' ) || exit;

require_once FS_WIDGETS_DIR . '/includes/widget-plantilla.php';

class FS_Widget_Serv_Porque extends FS_Widget_Plantilla {

	public function get_name() {
		return 'fs-serv-porque';
	}

	public function get_title() {
		return 'Servicios · serv-porque';
	}

	protected static function definicion(): array {
		return array(
			'porque_title' => array( 'html', 'Porque título' ),
			'motivo_filas' => array(
				'lista',
				'Motivo (lista)',
				array(
					'motivo_text' => array( 'html', 'Motivo texto' ),
				),
				'{{{ motivo_text }}}',
			),
		);
	}

	protected static function plantilla(): string {
		return '';
	}

	protected function render() {
		$s     = $this->get_settings_for_display();
		$filas = is_array( $s['motivo_filas'] ?? null ) ? array_values( $s['motivo_filas'] ) : array();

		// Compatibilidad con estructura previa donde las 5 primeras cajas estaban en campos sueltos
		if ( count( $filas ) <= 2 && ! empty( $s['motivo_text'] ) ) {
			$previas = array();
			foreach ( array( 'motivo_text', 'motivo_text_2', 'motivo_text_3', 'motivo_text_4', 'motivo_text_5' ) as $k ) {
				if ( '' !== trim( (string) ( $s[ $k ] ?? '' ) ) ) {
					$previas[] = array( 'motivo_text' => $s[ $k ] );
				}
			}
			$filas = array_merge( $previas, $filas );
		}

		$fila_1 = array_slice( $filas, 0, 3 );
		$fila_2 = array_slice( $filas, 3 );
		?>
<section class="wp-block-group alignfull fs-section fs-serv-porque is-layout-flow wp-block-group-is-layout-flow">
<h2 class="wp-block-heading fs-serv-porque__title"><?php echo self::html( $s['porque_title'] ?? '' ); ?></h2>



<div class="wp-block-group fs-serv-porque__grid is-layout-flow wp-block-group-is-layout-flow">
<div class="wp-block-group fs-serv-porque__row is-layout-flow wp-block-group-is-layout-flow">
		<?php foreach ( $fila_1 as $item ) : ?>
<div class="wp-block-group fs-serv-motivo fs-reveal fs-reveal--zoom is-layout-flow wp-block-group-is-layout-flow">
<p class="fs-serv-motivo__text"><?php echo self::html( $item['motivo_text'] ?? '' ); ?></p>
</div>
		<?php endforeach; ?>
</div>



<div class="wp-block-group fs-serv-porque__row is-layout-flow wp-block-group-is-layout-flow">
		<?php foreach ( $fila_2 as $item ) : ?>
<div class="wp-block-group fs-serv-motivo fs-reveal fs-reveal--zoom is-layout-flow wp-block-group-is-layout-flow">
<p class="fs-serv-motivo__text"><?php echo self::html( $item['motivo_text'] ?? '' ); ?></p>
</div>
		<?php endforeach; ?>
</div>
</div>
</section>
		<?php
	}
}
