<?php
/**
 * Tecnología (Figma 1131:35941 / m 1131:41564): subnav de sistemas (fijo debajo del header + pestaña activa) y anim.js
 * (ajustes de la capa común de animación), copiados de la referencia. anim.js tiene que correr ANTES de motion.js: se
 * encola acá (prioridad 10) y los scripts comunes en functions.php (prioridad 20); los dos son defer y van en orden.
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'wp_enqueue_scripts',
	static function () {
		foreach ( array( 'subnav', 'anim' ) as $name ) {
			if ( 'anim' === $name && function_exists( 'fs_es_vista_previa_elementor' ) && fs_es_vista_previa_elementor() ) {
				continue; // en la vista previa del editor motion.js no corre (inc/apo.php)
			}
			$rel = 'assets/js/tec/' . $name . '.js';
			if ( file_exists( get_theme_file_path( $rel ) ) ) {
				wp_enqueue_script( 'fs-tec-' . $name, get_theme_file_uri( $rel ), array(), (string) filemtime( get_theme_file_path( $rel ) ), array( 'strategy' => 'defer', 'in_footer' => true ) );
			}
		}
	}
);
