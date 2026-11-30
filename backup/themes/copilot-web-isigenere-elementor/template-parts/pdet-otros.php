<?php
/**
 * Copiado de blocks/pdet-otros/render.php de la referencia (lo imprime single-proyecto.php del tema hijo: Elementor gratis no
 * tiene plantillas de entrada). Mismo markup, así assets/css/sections/pdet-*.css y la animación andan sin cambios.
 *
 * Otros proyectos — Figma Proyecto 1131:39093 (título 38/40, 3 cards 337×405, "Ver todos" 340×54) / mobile 1131:43246
 * (fila deslizable de cards 300, botón 350). Proyectos: inc/pdet.php fs_pdet_otros() (destacados sin el actual).
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'fs_pdet_otros' ) ) {
	return;
}

$fs_id    = fs_pdet_post_id( null );
$fs_posts = fs_pdet_otros( $fs_id );
if ( ! $fs_posts ) {
	return;
}
$fs_lang  = function_exists( 'fs_idioma_actual' ) ? fs_idioma_actual() : 'es';
$fs_is_en = ( 'en' === $fs_lang );
$fs_list  = function_exists( 'fs_pagina_url' ) ? fs_pagina_url( 'proyectos', $fs_is_en ? '/en/projects/' : '/proyectos/' ) : home_url( $fs_is_en ? '/en/projects/' : '/proyectos/' );
$fs_uri   = static fn( $path ) => esc_url( get_theme_file_uri( $path ) );
?>
<section class="fs-section fs-pdet-otros wp-block-copilot-web-isigenere-pdet-otros">
	<h2 class="fs-pdet-otros__title"><?php echo esc_html( $fs_is_en ? 'Other projects' : 'Otros proyectos' ); ?></h2>
	<div class="fs-pdet-otros__track">
		<?php foreach ( $fs_posts as $fs_post ) : $fs_p = fs_proy_card( $fs_post ); ?>
			<article class="fs-pdet-card fs-reveal fs-reveal--zoom">
				<div class="fs-pdet-card__foto"><?php echo fs_proy_foto( $fs_p, 'medium_large' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
				<div class="fs-pdet-card__chips">
					<?php if ( $fs_p['flag'] ) : ?>
						<img class="fs-pdet-card__flag" src="<?php echo esc_url( $fs_p['flag'] ); ?>" width="29" height="29" alt="<?php echo esc_attr( $fs_p['pais'] ); ?>">
					<?php endif; ?>
					<?php if ( $fs_p['sector'] ) : ?>
						<span class="fs-pdet-card__tag"><?php echo esc_html( $fs_p['sector'] ); ?></span>
					<?php endif; ?>
				</div>
				<h3 class="fs-pdet-card__title"><?php echo fs_pdet_txt( $fs_p['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h3>
				<p class="fs-pdet-card__meta"><?php echo esc_html( $fs_p['anio'] ); ?><br><?php echo esc_html( $fs_p['cuerpo'] ); ?><br><?php echo esc_html( $fs_p['uso'] ); ?></p>
				<?php if ( '' !== $fs_p['potencia'] ) : ?>
					<p class="fs-pdet-card__power"><span class="fs-count"><?php echo esc_html( $fs_p['potencia'] ); ?></span> <?php echo esc_html( $fs_p['unidad'] ); ?></p>
				<?php endif; ?>
				<a class="fs-pdet-card__link" href="<?php echo esc_url( $fs_p['url'] ); ?>" aria-label="<?php echo esc_attr( ( $fs_is_en ? 'See project: ' : 'Ver caso: ' ) . $fs_p['title'] ); ?>"><img src="<?php echo $fs_uri( 'assets/icons/ver-caso.svg' ); ?>" width="112" height="14" alt=""><span class="fs-pdet-card__link-txt" aria-hidden="true"><?php echo esc_html( $fs_is_en ? 'See project →' : 'Ver caso →' ); ?></span></a>
			</article>
		<?php endforeach; ?>
	</div>
	<div class="fs-pdet-otros__actions fs-reveal"><a class="fs-pdet-otros__btn fs-btn-fx" href="<?php echo esc_url( $fs_list ); ?>"><?php echo esc_html( $fs_is_en ? 'View all' : 'Ver todos' ); ?></a></div>
</section>
