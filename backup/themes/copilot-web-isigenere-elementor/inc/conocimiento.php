<?php
/**
 * Conocimiento (hub): assets/js/conocimiento/anim.js (copiado de la referencia) ajusta la capa común de animación para
 * las tarjetas. Tiene que correr ANTES de assets/js/motion.js: se encola acá con la prioridad por defecto (10), antes que
 * los scripts comunes de functions.php (20); los dos son defer y se ejecutan en orden. Sin .fs-con-hub__cards no hace nada.
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'wp_enqueue_scripts',
	static function () {
		$rel = 'assets/js/conocimiento/anim.js';
		if ( file_exists( get_theme_file_path( $rel ) ) ) {
			wp_enqueue_script( 'fs-conocimiento-anim', get_theme_file_uri( $rel ), array(), (string) filemtime( get_theme_file_path( $rel ) ), array( 'strategy' => 'defer', 'in_footer' => true ) );
		}
	}
);
