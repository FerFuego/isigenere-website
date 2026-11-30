<?php
/**
 * Servicios (Figma 1131:33268 / m 1131:43407): pestañas de los servicios (fijas debajo del header al recorrerlos +
 * pestaña activa), copiado de la referencia (assets/js/serv/tabs.js). Las secciones son widgets fs-serv-* (plugin).
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'wp_enqueue_scripts',
	static function () {
		$rel = 'assets/js/serv/tabs.js';
		if ( file_exists( get_theme_file_path( $rel ) ) ) {
			wp_enqueue_script( 'fs-serv-tabs', get_theme_file_uri( $rel ), array(), (string) filemtime( get_theme_file_path( $rel ) ), array( 'strategy' => 'defer', 'in_footer' => true ) );
		}
	}
);
