<?php
/**
 * Noticia (single-post.php) — copiado de blocks/not-relacionadas/render.php de la referencia (mismo markup).
 * "También te puede interesar" — Figma 1131:31614 (título + 3 cards como las del listado) / mobile 1131:44945 (carrusel
 * que se desliza, cards de 280). Tres noticias de la misma categoría (tipo de contenido); si no alcanzan, las más recientes.
 */

if ( ! function_exists( 'fs_not_card_html' ) ) {
	return;
}

$fs_id = get_the_ID();
$fs_p  = get_post( $fs_id );
if ( ! $fs_p || 'post' !== $fs_p->post_type ) {
	return;
}

$fs_tipo  = fs_not_tipo( $fs_p );
$fs_lang  = function_exists( 'fs_idioma_actual' ) ? fs_idioma_actual() : 'es';
$fs_is_en = ( 'en' === $fs_lang );
$fs_rel   = $fs_tipo ? get_posts(
	array(
		'numberposts'         => 3,
		'post__not_in'        => array( $fs_p->ID ),
		'category__in'        => array( $fs_tipo->term_id ),
		'ignore_sticky_posts' => true,
		'lang'                => $fs_lang,
		'suppress_filters'    => false,
	)
) : array();
if ( count( $fs_rel ) < 3 ) {
	$fs_rel = array_merge(
		$fs_rel,
		get_posts(
			array(
				'numberposts'         => 3 - count( $fs_rel ),
				'post__not_in'        => array_merge( array( $fs_p->ID ), wp_list_pluck( $fs_rel, 'ID' ) ),
				'ignore_sticky_posts' => true,
				'lang'                => $fs_lang,
				'suppress_filters'    => false,
			)
		)
	);
}
if ( ! $fs_rel ) {
	return;
}
?>
<section class="fs-section fs-not-rel wp-block-copilot-web-isigenere-not-relacionadas">
	<h2 class="fs-not-rel__title"><?php echo esc_html( $fs_is_en ? 'You may also be interested in' : 'También te puede interesar' ); ?></h2>
	<div class="fs-not-rel__track fs-mcarousel"><?php // fs-mcarousel: flechas debajo en mobile (ISE-044, Figma mobile) ?>
		<?php foreach ( $fs_rel as $fs_r ) : ?>
			<?php echo fs_not_card_html( $fs_r, 'card', 'h3' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<?php endforeach; ?>
	</div>
</section>
