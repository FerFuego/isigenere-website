<?php
/**
 * Isigenere (Elementor) — tema hijo de Hello Elementor.
 *
 * El tema pone el diseño que no es contenido: tipografía, CSS por sección (copiado del sitio de referencia y colgado de
 * las clases .fs-<slug> que llevan los contenedores/widgets en el JSON de Elementor), motion.js y la estructura de página.
 * La estructura de cada página es un JSON de Elementor en elementor/paginas/ (lo carga docker/seed-content.php) y el kit
 * global es elementor/kit.json (docker/elementor-setup.php). Los widgets propios y la edición "solo contenido" del rol
 * Editor están en el plugin copilot-isigenere-widgets.
 */

defined( 'ABSPATH' ) || exit;

// Funcionalidad por página (tipos de contenido, consultas, etc.): un archivo por tema en inc/.
foreach ( glob( get_stylesheet_directory() . '/inc/*.php' ) ?: array() as $fs_inc ) {
	require_once $fs_inc;
}

// Hello Elementor: sin su reset ni su theme.css (el punto de partida es el del sitio de referencia: base.css), sin su
// header/footer (los globales son nuestros, ver TODO: Globales) y sin el título de página automático.
add_filter( 'hello_elementor_enqueue_style', '__return_false' );
add_filter( 'hello_elementor_enqueue_theme_style', '__return_false' );
add_filter( 'hello_elementor_header_footer', '__return_false' );
add_filter( 'hello_elementor_page_title', '__return_false' );
add_filter( 'hello_elementor_description_meta_tag', '__return_false' );
add_filter( 'hello_elementor_register_menus', '__return_false' );

add_action(
	'after_setup_theme',
	static function () {
		register_nav_menus(
			array(
				'header-principal' => 'Cabecera principal',
				'footer-sitio'     => 'Pie de página — Sitio',
				'footer-politicas' => 'Pie de página — Políticas',
			)
		);
	},
	5
);

// Elementor: Montserrat es una fuente del sistema (la sirve el tema), no de Google
add_filter(
	'elementor/fonts/additional_fonts',
	static function ( $fonts ) {
		$fonts['Montserrat'] = 'system';
		return $fonts;
	}
);

/** CSS del tema, relativo a la carpeta del tema: fuentes + bloques de WordPress (antes que base, como en la referencia) + base + motion + una hoja por sección. */
function fs_css_files() {
	$dir   = get_stylesheet_directory();
	$files = array_merge(
		array( $dir . '/assets/css/fonts.css', $dir . '/assets/css/bloques-wp.css', $dir . '/assets/css/base.css' ),
		array_diff( glob( $dir . '/assets/css/*.css' ) ?: array(), array( $dir . '/assets/css/fonts.css', $dir . '/assets/css/bloques-wp.css', $dir . '/assets/css/base.css' ) ),
		glob( $dir . '/assets/css/sections/*.css' ) ?: array()
	);
	return array_map( static fn( $file ) => str_replace( trailingslashit( $dir ), '', $file ), $files );
}

add_action(
	'wp_enqueue_scripts',
	static function () {
		$dir = get_stylesheet_directory();
		$uri = get_stylesheet_directory_uri();
		// Después del CSS de Elementor (elementor-frontend), para que el del diseño gane a igual especificidad
		$deps = wp_style_is( 'elementor-frontend', 'registered' ) ? array( 'elementor-frontend' ) : array();
		foreach ( fs_css_files() as $rel ) {
			wp_enqueue_style( 'fs-' . sanitize_title( $rel ), "$uri/$rel", $deps, (string) filemtime( "$dir/$rel" ) );
		}
		foreach ( glob( $dir . '/assets/js/*.js' ) ?: array() as $file ) {
			$rel = 'assets/js/' . basename( $file );
			wp_enqueue_script( 'fs-' . sanitize_title( $rel ), "$uri/$rel", array(), (string) filemtime( $file ), array( 'strategy' => 'defer', 'in_footer' => true ) );
		}
	},
	20
);

// Dentro del editor de Elementor (vista previa) el contenido se ve igual que en el sitio: el CSS de arriba ya se carga
// en el iframe porque es el front-end. motion.js no corre en la vista previa (animaciones fuera mientras se edita).
add_action(
	'wp_enqueue_scripts',
	static function () {
		if ( class_exists( '\Elementor\Plugin' ) && \Elementor\Plugin::$instance->preview->is_preview_mode() ) {
			wp_dequeue_script( 'fs-assets-js-motion-js' );
		}
	},
	99
);
