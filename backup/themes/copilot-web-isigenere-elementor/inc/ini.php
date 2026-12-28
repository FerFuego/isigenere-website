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

/**
 * Textos alternativos en inglés de las fotos de la Home nativa: el widget Imagen usa el de la biblioteca, que está en
 * español y es común a los dos idiomas. Son los que ya imprimía la Home EN con widgets propios (página 2549;
 * elementor/nativo/inicio-fuente-en.json, clave _alt). Los logos no están: su texto es igual en los dos idiomas.
 */
add_filter(
	'wp_get_attachment_image_attributes',
	static function ( $attr, $adjunto ) {
		if ( is_admin() || ! function_exists( 'pll_current_language' ) || 'en' !== pll_current_language() ) {
			return $attr;
		}
		$en = array(
			157 => 'Isifloating floating solar plant',
			229 => 'Isifloating floating solar plant on a lake',
			230 => 'Isifloating technology',
			231 => 'Ponds',
			232 => 'Reservoirs and lakes',
			233 => 'Quarries and mines',
			234 => 'Special sites',
			248 => 'Isifloating floating solar plant on an irrigation pond.',
		);
		if ( isset( $en[ $adjunto->ID ] ) ) {
			$attr['alt'] = $en[ $adjunto->ID ];
		}
		return $attr;
	},
	10,
	2
);
