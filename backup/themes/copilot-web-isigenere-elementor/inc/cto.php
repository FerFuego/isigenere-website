<?php
/**
 * Página Contacto (Figma 1131:35445 desktop / 1131:44224 mobile) — scripts de la página, copiados de la referencia:
 * - assets/js/cto/contacto.js: pestañas de perfil, CV adjunto y envío del formulario (view.js del bloque cto-contacto).
 * - assets/js/cto/oficinas.js: pestañas de oficinas.
 * - assets/js/cto/anim.js: ajustes de la capa común de animación; tiene que correr ANTES de motion.js (el tema encola
 *   los scripts comunes con prioridad 20; estos, con 10). Sin secciones cto no hacen nada.
 * Los widgets (fs-cto-contacto, fs-cto-oficinas) están en el plugin. La animación no corre en la vista previa del editor.
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'wp_enqueue_scripts',
	static function () {
		$vista_previa = function_exists( 'fs_es_vista_previa_elementor' ) && fs_es_vista_previa_elementor();
		foreach ( array( 'contacto', 'oficinas', 'anim' ) as $name ) {
			$rel = 'assets/js/cto/' . $name . '.js';
			if ( ( 'anim' === $name && $vista_previa ) || ! file_exists( get_theme_file_path( $rel ) ) ) {
				continue;
			}
			wp_enqueue_script( 'fs-cto-' . $name, get_theme_file_uri( $rel ), array(), (string) filemtime( get_theme_file_path( $rel ) ), array( 'strategy' => 'defer', 'in_footer' => true ) );
		}
	},
	10
);
