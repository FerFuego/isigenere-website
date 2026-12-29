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
 * Textos alternativos en inglés de las fotos de las páginas nativas: el widget Imagen usa el de la biblioteca, que está
 * en español y es común a los dos idiomas. Son los que ya imprimen las páginas EN con widgets propios (Home 2549, Company
 * 2594, Applications 2595, Technology 2596, Services 2597); 162, 164 y 3004 estaban en español también ahí. Los logos y
 * los retratos no están: su texto es igual en los dos idiomas.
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
			124 => 'Isifloating floating solar plant',
			145 => 'Isifloating floating solar plant on an irrigation pond',
			146 => 'Floating solar plant: Ponds',
			147 => 'Floating solar plant: Reservoirs and lakes',
			148 => 'Floating solar plant: Quarries and mines',
			149 => 'Floating solar plant: Special sites',
			151 => 'Reservoirs and lakes',
			152 => 'Quarries and mines',
			153 => 'Special sites',
			159 => 'Floating structure system',
			160 => 'Anchoring and mooring system',
			161 => 'Electrical equipment support system',
			162 => 'Isifloating floating solar plant on a pond',
			163 => 'Isifloating technicians on a floating solar plant',
			164 => 'Main float',
			165 => 'Secondary float',
			166 => 'Float connection system',
			167 => 'Breakwaters',
			168 => 'Isifloating floating platform seen from above',
			171 => 'Cable trays and integrated cable routing',
			172 => 'Inverter and combiner box supports',
			173 => 'Transformer supports',
			174 => 'From platform to shore: the electrical transition',
			178 => 'Isifloating floating solar plant',
			179 => 'Isifloating floating solar plant',
			180 => 'Isifloating floating solar plant',
			182 => 'Isifloating floating solar plant',
			3004 => 'Isifloating floating solar plant on a reservoir',
			3313 => 'Ponds',
			3345 => 'Isifloating floating solar plant',
		);
		if ( isset( $en[ $adjunto->ID ] ) ) {
			$attr['alt'] = $en[ $adjunto->ID ];
		}
		return $attr;
	},
	10,
	2
);

/**
 * Páginas con la clase .fs-ctl (nativas donde mandan los controles de Elementor; assets/css/sections/<página>-controles.css,
 * generadas por elementor/nativo/controles.py): no se cargan las hojas originales de esa página ni su -nativo.css.
 * Declaran padding, márgenes, etc. directamente y taparían las variables que cambia el editor. En las demás páginas se
 * quitan las -controles.css, que ahí no hacen nada. La página se reconoce por la clase que sigue a fs-ctl en cada sección
 * (fs-ctl fs-emp-hero → emp); si no es ninguna de esas, es Inicio. Prioridad 30: después de que functions.php las encole (20).
 */
add_action(
	'wp_enqueue_scripts',
	static function () {
		$datos  = is_singular() ? (string) get_post_meta( get_queried_object_id(), '_elementor_data', true ) : '';
		$pagina = '';
		if ( preg_match( '/\bfs-ctl\b/', $datos ) ) {
			$pagina = preg_match( '/\bfs-ctl fs-(emp|serv|tec|apl)-/', $datos, $m ) ? $m[1] : 'ini';
		}
		$quitar = array_diff( array( 'ini-controles', 'emp-controles', 'serv-controles', 'tec-controles', 'apl-controles' ), array( $pagina . '-controles' ) );
		if ( 'ini' === $pagina ) {
			$quitar = array_merge( $quitar, array( 'hero', 'cifras', 'proceso', 'tecnologia', 'cuerpos-de-agua', 'servicios', 'proyectos-destacados', 'testimonios', 'testimonios-carrusel', 'porque-sistema-flotante', 'ini-nativo' ) );
		} elseif ( $pagina ) {
			// Aplicaciones usa además las pestañas de Servicios; apl-faq.css es de un widget propio y se queda
			foreach ( 'apl' === $pagina ? array( 'apl', 'serv' ) : array( $pagina ) as $pre ) {
				foreach ( glob( get_stylesheet_directory() . "/assets/css/sections/$pre-*.css" ) ?: array() as $hoja ) {
					$quitar[] = basename( $hoja, '.css' );
				}
			}
			$quitar = array_diff( $quitar, array( $pagina . '-controles', 'apl-faq' ) );
		}
		foreach ( $quitar as $hoja ) {
			wp_dequeue_style( 'fs-' . sanitize_title( "assets/css/sections/$hoja.css" ) );
		}
	},
	30
);
