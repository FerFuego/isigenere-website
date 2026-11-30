<?php
/**
 * Páginas legales (aviso legal, condiciones de descarga y de uso, cookies, privacidad): widget fs-leg del plugin.
 * assets/js/leg/anim.js (copiado de la referencia): título como hero, cuerpo escalonado por tanda, viñetas. Tiene que
 * correr ANTES de assets/js/motion.js: prioridad por defecto (10), antes que los scripts comunes (20). Sin .fs-leg no
 * hace nada.
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'wp_enqueue_scripts',
	static function () {
		$rel = 'assets/js/leg/anim.js';
		if ( file_exists( get_theme_file_path( $rel ) ) ) {
			wp_enqueue_script( 'fs-leg-anim', get_theme_file_uri( $rel ), array(), (string) filemtime( get_theme_file_path( $rel ) ), array( 'strategy' => 'defer', 'in_footer' => true ) );
		}
	}
);
