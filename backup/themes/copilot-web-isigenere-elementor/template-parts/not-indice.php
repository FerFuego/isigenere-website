<?php
/**
 * Noticia (single-post.php) — copiado de blocks/not-indice/render.php de la referencia (mismo markup).
 * "En este artículo" — Figma 1131:31533 (lista numerada) / mobile 1131:44923 (caja con borde, sin números).
 * Se arma solo con los títulos H2 del cuerpo (cada H2 recibe su ancla en inc/not.php). Sin H2, no se muestra.
 */

if ( ! function_exists( 'fs_not_titulos' ) ) {
	return;
}

$fs_id   = get_the_ID();
$fs_p    = get_post( $fs_id );
$fs_tits = ( $fs_p && 'post' === $fs_p->post_type ) ? fs_not_titulos( $fs_p ) : array();
if ( ! $fs_tits ) {
	return;
}
$fs_uid   = wp_unique_id( 'fs-not-indice-' );
$fs_is_en = ( 'en' === ( function_exists( 'fs_idioma_actual' ) ? fs_idioma_actual() : 'es' ) );
?>
<nav class="fs-not-indice wp-block-copilot-web-isigenere-not-indice" aria-labelledby="<?php echo esc_attr( $fs_uid ); ?>">
	<p class="fs-not-indice__title" id="<?php echo esc_attr( $fs_uid ); ?>"><?php echo esc_html( $fs_is_en ? 'In this article' : 'En este artículo' ); ?></p>
	<ol class="fs-not-indice__list">
		<?php foreach ( $fs_tits as $fs_t ) : ?>
			<li><a href="#<?php echo esc_attr( $fs_t['id'] ); ?>"><?php echo fs_not_txt( $fs_t['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a></li>
		<?php endforeach; ?>
	</ol>
</nav>
