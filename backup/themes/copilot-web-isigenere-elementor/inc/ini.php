<?php
/**
 * Inicio (Home) con widgets nativos de Elementor (opción B, assets/css/sections/ini-nativo.css): ini/nativo.js arma el
 * carrusel de testimonios nativo (atributos y flechas que busca carousel-arrows.js). Se encola con prioridad 10 para que
 * corra antes que los scripts comunes de functions.php (prioridad 20); los dos son defer y van en orden. Solo actúa
 * dentro de .fs-nat: en las demás páginas no hace nada.
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'wp_enqueue_scripts',
	static function () {
		$rel = 'assets/js/ini/nativo.js';
		if ( file_exists( get_theme_file_path( $rel ) ) ) {
			wp_enqueue_script( 'fs-ini-nativo', get_theme_file_uri( $rel ), array(), (string) filemtime( get_theme_file_path( $rel ) ), array( 'strategy' => 'defer', 'in_footer' => true ) );
		}
	}
);
