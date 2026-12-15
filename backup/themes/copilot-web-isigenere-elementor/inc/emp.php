<?php
/**
 * Compañía (Figma 1131:33994 / m 1131:43675): anim.js (ajustes de la capa común de animación; ANTES de motion.js, que
 * functions.php encola con prioridad 20), la línea de tiempo (historia.js = view.js del bloque emp-historia de la
 * referencia) y las pestañas Misión / Visión / Valores (mvv.js = view.js del bloque emp-mvv). Copiados sin cambios.
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'wp_enqueue_scripts',
	static function () {
		// nativo: Compañía con widgets nativos de Elementor (piloto opción B, assets/css/sections/emp-nativo.css). Va ANTES
		// de historia.js: le arma al carrusel nativo los atributos y botones que historia.js busca.
		foreach ( array( 'anim', 'nativo', 'historia', 'mvv' ) as $name ) {
			if ( 'anim' === $name && function_exists( 'fs_es_vista_previa_elementor' ) && fs_es_vista_previa_elementor() ) {
				continue; // en la vista previa del editor motion.js no corre (inc/apo.php)
			}
			$rel = 'assets/js/emp/' . $name . '.js';
			if ( file_exists( get_theme_file_path( $rel ) ) ) {
				wp_enqueue_script( 'fs-emp-' . $name, get_theme_file_uri( $rel ), array(), (string) filemtime( get_theme_file_path( $rel ) ), array( 'strategy' => 'defer', 'in_footer' => true ) );
			}
		}
	}
);
