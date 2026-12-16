<?php
/**
 * Carrusel de proyectos (Home nativa, "Proyectos que ya generan energía limpia y renovable"): solo las fichas con sus
 * flechas (div .fs-pcar). El título, la introducción y el botón de la sección son widgets nativos de Elementor (Título,
 * Editor de texto, Botón) dentro del contenedor .fs-proyectos; este widget queda propio porque cada ficha se arma desde
 * el proyecto (CPT "proyecto": foto, bandera, sector, año, cuerpo de agua, uso, potencia, enlace) y así la Home sigue
 * vinculada a las fichas. Mismo markup y lógica que fs-proyectos-destacados (carrusel_html(), heredado): traducción por
 * idioma con Polylang, sin repetidos ni borradores y, sin selección, los destacados del idioma.
 * CSS: tema assets/css/sections/proyectos-carrusel.css + proyectos-destacados.css; flechas: assets/js/carousel-arrows.js.
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/proyectos-destacados.php';

class FS_Widget_Proyectos_Carrusel extends FS_Widget_Proyectos_Destacados {

	public function get_name() {
		return 'fs-proyectos-carrusel';
	}

	public function get_title() {
		return 'Carrusel de proyectos (fichas)';
	}

	public function get_icon() {
		return 'eicon-slider-push';
	}

	public static function editable(): array {
		return array(
			'aviso_fichas',
			'proyectos' => array( 'campos' => array( 'proyecto_id' ), 'filas' => 'libres' ),
		);
	}

	protected function register_controls() {
		$this->campos(
			array(
				'aviso_fichas' => array( 'aviso', self::aviso_fichas( true ) ),
				'proyectos'    => array(
					'lista',
					'Proyectos',
					array(
						'proyecto_id' => array( 'select2', 'Proyecto', self::opciones_proyectos() ),
					),
					'Proyecto #{{{ proyecto_id }}}',
					self::default_repeater_items(),
				),
			)
		);
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		echo static::carrusel_html( (array) ( $s['proyectos'] ?? array() ) ); // phpcs:ignore WordPress.Security.EscapeOutput
	}
}
