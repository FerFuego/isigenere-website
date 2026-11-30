<?php
/**
 * Noticia (single-post.php) — copiado de blocks/not-cabecera/render.php de la referencia (mismo markup).
 * Cabecera de la noticia — Figma 1131:31532: migas 1131:31590 + 1131:31589, tipo + fecha 1131:31578, título 1131:31588,
 * imagen destacada + pie 1131:31585 / mobile 1131:44915–44922.
 * Todo sale de la noticia: título, categoría (tipo de contenido), fecha, imagen destacada y su leyenda (biblioteca de medios).
 * .fs-not-cab__marco recorta la foto (mismo alto y radio): el zoom de entrada (assets/js/not/anim.js) no se sale del borde.
 */

if ( ! function_exists( 'fs_not_fecha' ) ) {
	return;
}

$fs_id = get_the_ID();
$fs_p  = get_post( $fs_id );
if ( ! $fs_p || 'post' !== $fs_p->post_type ) {
	return;
}

$fs_title = get_the_title( $fs_p );
$fs_tipo  = fs_not_tipo( $fs_p );
$fs_lang  = function_exists( 'fs_idioma_actual' ) ? fs_idioma_actual() : 'es';
$fs_is_en = ( 'en' === $fs_lang );
$fs_home  = function_exists( 'pll_home_url' ) ? (string) pll_home_url( $fs_lang ) : home_url( $fs_is_en ? '/en/' : '/' );
$fs_list  = fs_not_listado_url();
$fs_con   = function_exists( 'fs_pagina_url' ) ? fs_pagina_url( 'conocimiento', $fs_is_en ? '/en/knowledge/' : '/conocimiento/' ) : home_url( $fs_is_en ? '/en/knowledge/' : '/conocimiento/' );
// Migas: el título acortado a 5 palabras + "..." (Figma: "¿Por qué la solar flotante...")
$fs_words = preg_split( '/\s+/', wp_strip_all_tags( $fs_title ) );
$fs_corto = count( $fs_words ) > 5 ? implode( ' ', array_slice( $fs_words, 0, 5 ) ) . '...' : implode( ' ', $fs_words );
$fs_thumb = (int) get_post_thumbnail_id( $fs_p );
$fs_cap   = $fs_thumb ? wp_get_attachment_caption( $fs_thumb ) : '';
?>
<div class="fs-not-cab wp-block-copilot-web-isigenere-not-cabecera">
	<p class="fs-not-cab__crumbs"><a href="<?php echo esc_url( $fs_home ); ?>"><?php echo esc_html( $fs_is_en ? 'Home' : 'Inicio' ); ?></a> › <a href="<?php echo esc_url( $fs_con ); ?>"><?php echo esc_html( $fs_is_en ? 'Knowledge' : 'Conocimiento' ); ?></a> › <a href="<?php echo esc_url( $fs_list ); ?>"><?php echo esc_html( $fs_is_en ? 'News' : 'Noticias' ); ?></a> › <strong title="<?php echo esc_attr( wp_strip_all_tags( $fs_title ) ); ?>"><?php echo fs_not_txt( $fs_corto ); // phpcs:ignore WordPress.Security.EscapeOutput ?></strong></p>
	<div class="fs-not-cab__meta">
		<?php if ( $fs_tipo ) : ?>
			<a class="fs-not-tag fs-not-cab__tag" href="<?php echo esc_url( add_query_arg( 'tipo', $fs_tipo->slug, $fs_list ) ); ?>"><?php echo fs_not_txt( $fs_tipo->name ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
		<?php endif; ?>
		<time class="fs-not-cab__fecha" datetime="<?php echo esc_attr( get_post_time( 'Y-m-d', false, $fs_p ) ); ?>"><?php echo esc_html( fs_not_fecha( $fs_p ) ); ?></time>
	</div>
	<h1 class="fs-not-cab__title"><?php echo fs_not_txt( $fs_title ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h1>
	<figure class="fs-not-cab__foto">
		<div class="fs-not-cab__marco"><?php echo fs_not_foto( $fs_p, 'large', false ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
		<?php if ( $fs_cap ) : ?>
			<figcaption class="fs-not-cab__pie"><?php echo esc_html( $fs_cap ); ?></figcaption>
		<?php endif; ?>
	</figure>
</div>
