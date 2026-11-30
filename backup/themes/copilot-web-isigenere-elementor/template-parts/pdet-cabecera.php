<?php
/**
 * Copiado de blocks/pdet-cabecera/render.php de la referencia (lo imprime single-proyecto.php del tema hijo: Elementor gratis no
 * tiene plantillas de entrada). Mismo markup, así assets/css/sections/pdet-*.css y la animación andan sin cambios.
 *
 * Cabecera del proyecto — Figma Proyecto 1131:38907: migas 1131:38936, título + potencia 1131:38932, galería 1131:38978
 * (foto 1061×483 con bandera + sector y flechas, 6 miniaturas 166.8×103.9) / mobile 1131:43130 (hasta las miniaturas).
 * Todo sale del proyecto: título, potencia + unidad, País (bandera), Sector y el campo "Galería" (inc/pdet.php).
 * La galería cambia de foto con las flechas y las miniaturas (view.js); con una sola foto no hay flechas ni miniaturas.
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'fs_pdet_galeria' ) || ! function_exists( 'fs_proy_card' ) ) {
	return;
}

$fs_id = fs_pdet_post_id( null );
if ( ! $fs_id || 'proyecto' !== get_post_type( $fs_id ) ) {
	return;
}

$fs_p     = fs_proy_card( $fs_id );
$fs_fotos = fs_pdet_galeria( $fs_id );
$fs_varias = count( $fs_fotos ) > 1;
$fs_lang  = function_exists( 'fs_idioma_actual' ) ? fs_idioma_actual() : 'es';
$fs_is_en = ( 'en' === $fs_lang );
$fs_home  = function_exists( 'pll_home_url' ) ? (string) pll_home_url( $fs_lang ) : home_url( $fs_is_en ? '/en/' : '/' );
$fs_list  = function_exists( 'fs_pagina_url' ) ? fs_pagina_url( 'proyectos', $fs_is_en ? '/en/projects/' : '/proyectos/' ) : home_url( $fs_is_en ? '/en/projects/' : '/proyectos/' );
$fs_uri   = static fn( $path ) => esc_url( get_theme_file_uri( $path ) );
$fs_power = trim( $fs_p['potencia'] . ' ' . $fs_p['unidad'] );
?>
<div class="fs-pdet-cab wp-block-copilot-web-isigenere-pdet-cabecera">
	<nav class="fs-pdet-cab__migas" aria-label="<?php echo esc_attr( $fs_is_en ? 'Breadcrumbs' : 'Migas de pan' ); ?>">
		<a href="<?php echo esc_url( $fs_home ); ?>"><?php echo esc_html( $fs_is_en ? 'Home' : 'Inicio' ); ?></a><span class="fs-pdet-cab__sep" aria-hidden="true"></span><a href="<?php echo esc_url( $fs_list ); ?>"><?php echo esc_html( $fs_is_en ? 'Projects' : 'Proyectos' ); ?></a><span class="fs-pdet-cab__sep" aria-hidden="true"></span><strong aria-current="page"><?php echo fs_pdet_txt( $fs_p['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></strong>
	</nav>
	<div class="fs-pdet-cab__head">
		<h1 class="fs-pdet-cab__title"><?php echo fs_pdet_txt( $fs_p['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h1>
		<?php if ( '' !== $fs_power ) : ?>
			<p class="fs-pdet-cab__power fs-count"><?php echo esc_html( $fs_power ); ?></p>
		<?php endif; ?>
	</div>
	<div class="fs-pdet-gal" data-fs-pdet-gal>
		<div class="fs-pdet-gal__main">
			<img class="fs-pdet-gal__img" src="<?php echo esc_url( $fs_fotos[0]['src'] ); ?>" alt="<?php echo esc_attr( $fs_fotos[0]['alt'] ); ?>" data-fs-pdet-img>
			<?php if ( $fs_p['flag'] || $fs_p['sector'] ) : ?>
				<div class="fs-pdet-gal__chips">
					<?php if ( $fs_p['flag'] ) : ?>
						<img class="fs-pdet-gal__flag" src="<?php echo esc_url( $fs_p['flag'] ); ?>" width="29" height="29" alt="<?php echo esc_attr( $fs_p['pais'] ); ?>">
					<?php endif; ?>
					<?php if ( $fs_p['sector'] ) : ?>
						<span class="fs-pdet-gal__tag"><?php echo esc_html( $fs_p['sector'] ); ?></span>
					<?php endif; ?>
				</div>
			<?php endif; ?>
			<?php if ( $fs_varias ) : ?>
				<button type="button" class="fs-pdet-gal__arrow fs-pdet-gal__prev" data-fs-pdet-prev aria-label="<?php echo esc_attr( $fs_is_en ? 'Previous photo' : 'Foto anterior' ); ?>">
					<img class="fs-pdet-gal__on" src="<?php echo $fs_uri( 'assets/icons/flecha-izq.svg' ); ?>" width="40" height="38" alt="">
					<img class="fs-pdet-gal__off" src="<?php echo $fs_uri( 'assets/icons/pdet-flecha-off-izq.svg' ); ?>" width="40" height="38" alt="">
				</button>
				<button type="button" class="fs-pdet-gal__arrow fs-pdet-gal__next" data-fs-pdet-next aria-label="<?php echo esc_attr( $fs_is_en ? 'Next photo' : 'Foto siguiente' ); ?>">
					<img class="fs-pdet-gal__on" src="<?php echo $fs_uri( 'assets/icons/flecha-der.svg' ); ?>" width="40" height="38" alt="">
					<img class="fs-pdet-gal__off" src="<?php echo $fs_uri( 'assets/icons/pdet-flecha-off-der.svg' ); ?>" width="40" height="38" alt="">
				</button>
			<?php endif; ?>
		</div>
		<?php if ( $fs_varias ) : ?>
			<div class="fs-pdet-gal__thumbs">
				<?php foreach ( $fs_fotos as $fs_i => $fs_f ) : ?>
					<button type="button" class="fs-pdet-gal__thumb" data-fs-pdet-thumb data-src="<?php echo esc_url( $fs_f['src'] ); ?>" data-alt="<?php echo esc_attr( $fs_f['alt'] ); ?>" aria-label="<?php echo esc_attr( sprintf( $fs_is_en ? 'View photo %d of %d' : 'Ver foto %d de %d', $fs_i + 1, count( $fs_fotos ) ) ); ?>"<?php echo 0 === $fs_i ? ' aria-current="true"' : ''; ?>>
						<img src="<?php echo esc_url( $fs_f['thumb'] ); ?>" alt="" loading="lazy">
					</button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</div>
