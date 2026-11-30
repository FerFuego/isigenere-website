<?php
/**
 * Página Apoyo Institucional (Figma 1131:31344 desktop / 1131:45244 mobile) — copiado de inc/apo.php de la referencia.
 * - Logos de los organismos (variantes con su caja en el CSS: fs-apo-proy__logo--<clave>). Los usa el widget
 *   fs-apo-proyectos (plugin) para el desplegable "Organismo" y la imagen por defecto de cada proyecto.
 * - assets/js/apo/anim.js: ajustes de la capa común de animación; tiene que correr ANTES de motion.js (el tema encola
 *   los scripts comunes con prioridad 20; este, con 10). Fuera de la vista previa del editor (ahí motion.js no corre).
 */

defined( 'ABSPATH' ) || exit;

/** Logos disponibles (clave => archivo, etiqueta del desplegable, texto alternativo). */
function fs_apo_logos() {
	return array(
		'gva-ivace-ue'         => array(
			'file'  => 'logo-gva-ivace-ue.png',
			'label' => 'GVA · IVACE · Financiado por la Unión Europea',
			'alt'   => 'Generalitat Valenciana, IVACE y Financiado por la Unión Europea',
		),
		'gva-conselleria'      => array(
			'file'  => 'logo-gva-conselleria.png',
			'label' => 'Generalitat Valenciana (Conselleria)',
			'alt'   => 'Generalitat Valenciana',
		),
		'ministerio-nextgeneu' => array(
			'file'  => 'logo-ministerio-nextgeneu.png',
			'label' => 'Ministerio · NextGenerationEU · PRTR · AEI',
			'alt'   => 'Ministerio de Ciencia e Innovación, Financiado por la Unión Europea NextGenerationEU, Plan de Recuperación, Transformación y Resiliencia y Agencia Estatal de Investigación',
		),
	);
}

/** URL del logo de una variante. */
function fs_apo_logo_uri( $key ) {
	$logos = fs_apo_logos();
	$file  = isset( $logos[ $key ] ) ? $logos[ $key ]['file'] : $logos['gva-ivace-ue']['file'];
	return get_theme_file_uri( 'assets/images/apoyo/' . $file );
}

if ( ! function_exists( 'fs_es_vista_previa_elementor' ) ) {
	/** ¿Vista previa del editor de Elementor? (ahí no corre la capa de animación). */
	function fs_es_vista_previa_elementor() {
		return class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->preview ) && \Elementor\Plugin::$instance->preview->is_preview_mode();
	}
}

add_action(
	'wp_enqueue_scripts',
	static function () {
		$rel = 'assets/js/apo/anim.js';
		if ( fs_es_vista_previa_elementor() || ! file_exists( get_theme_file_path( $rel ) ) ) {
			return;
		}
		wp_enqueue_script( 'fs-apo-anim', get_theme_file_uri( $rel ), array(), (string) filemtime( get_theme_file_path( $rel ) ), array( 'strategy' => 'defer', 'in_footer' => true ) );
	},
	10
);
