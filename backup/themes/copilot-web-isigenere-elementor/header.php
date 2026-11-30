<?php
/**
 * Cabecera del sitio: reemplaza la de Hello Elementor. Mismo <head>/<body> que Hello + el header global del diseño
 * (template-parts/fs-header.php: barra de contacto, nav fija que se achica y menú mobile), igual que el pattern "header"
 * del sitio de referencia. El header es código del tema, no contenido: el cliente no lo edita (DECISIONS: Globales).
 * <header class="fs-site-header"> es lo que motion.js/motion.css hacen sticky (en la referencia, header.wp-block-template-part).
 */

defined( 'ABSPATH' ) || exit;
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php
	/*
	 * Tablet / ventanas de 750 a 1279 (ISE-048): el diseño es desktop (1280+) o mobile (< 750); en el medio se cortaba.
	 * - Tablets (pantalla táctil): en vertical (750-959) el diseño mobile a 640 de ancho, escalado a la pantalla; apaisadas
	 *   (960-1279) el desktop a 1280, escalado. Se hace con el ancho del viewport (lo respetan Safari iOS y Chrome Android).
	 * - Ventanas de escritorio de 750 a 1279: el desktop entero reducido con zoom (ancho / 1280).
	 * Va antes de los estilos para que no haya un primer pintado sin escalar. No corre dentro del editor de Elementor.
	 */
	$fs_editor = isset( $_GET['elementor-preview'] ) || ( class_exists( '\\Elementor\\Plugin' ) && \Elementor\Plugin::$instance->preview && \Elementor\Plugin::$instance->preview->is_preview_mode() ); // phpcs:ignore WordPress.Security.NonceVerification
	?>
	<?php if ( ! $fs_editor ) : ?>
	<script>
	( function () {
		var html = document.documentElement, meta = document.querySelector( 'meta[name="viewport"]' );
		var tactil = navigator.maxTouchPoints > 0 && matchMedia( '(pointer: coarse)' ).matches;
		var ajustar = function () {
			if ( tactil && meta ) {
				var a = Math.min( screen.width, screen.height ), b = Math.max( screen.width, screen.height );
				var w = matchMedia( '(orientation: landscape)' ).matches ? b : a;
				var ancho = w >= 750 && w < 960 ? 640 : ( w >= 960 && w < 1280 ? 1280 : 0 );
				var c = ancho ? 'width=' + ancho : 'width=device-width, initial-scale=1';
				if ( meta.getAttribute( 'content' ) !== c ) meta.setAttribute( 'content', c );
			}
			var iw = window.innerWidth;
			html.style.zoom = iw >= 750 && iw < 1280 ? String( iw / 1280 ) : '';
		};
		ajustar();
		window.addEventListener( 'resize', ajustar );
		window.addEventListener( 'orientationchange', function () { setTimeout( ajustar, 50 ); } );
	} )();
	</script>
	<?php endif; ?>
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#content"><?php echo esc_html( function_exists( 'fs_idioma_actual' ) && 'en' === fs_idioma_actual() ? 'Skip to content' : 'Saltar al contenido' ); ?></a>
<header class="fs-site-header">
<?php get_template_part( 'template-parts/fs-header' ); ?>
</header>
