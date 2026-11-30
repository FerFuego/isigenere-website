<?php
/**
 * Copiado de blocks/pdet-ficha/render.php de la referencia (lo imprime single-proyecto.php del tema hijo: Elementor gratis no
 * tiene plantillas de entrada). Mismo markup, así assets/css/sections/pdet-*.css y la animación andan sin cambios.
 *
 * Ficha técnica — Figma Proyecto 1131:39044 (caja 413 con borde verde, etiqueta + 8 filas 16/20) / mobile 1131:43152.
 * Filas: inc/pdet.php fs_pdet_ficha() (las vacías no se muestran).
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'fs_pdet_ficha' ) ) {
	return;
}

$fs_id = fs_pdet_post_id( null );
if ( ! $fs_id || 'proyecto' !== get_post_type( $fs_id ) ) {
	return;
}
$fs_rows  = fs_pdet_ficha( $fs_id );
$fs_is_en = ( 'en' === ( function_exists( 'fs_idioma_actual' ) ? fs_idioma_actual() : 'es' ) );
?>
<aside class="fs-pdet-ficha wp-block-copilot-web-isigenere-pdet-ficha" aria-label="<?php echo esc_attr( $fs_is_en ? 'Technical data sheet' : 'Ficha técnica' ); ?>">
	<p class="fs-pdet-etiqueta"><?php echo esc_html( $fs_is_en ? 'Technical data sheet' : 'Ficha técnica' ); ?></p>
	<dl class="fs-pdet-ficha__rows">
		<?php foreach ( $fs_rows as $fs_r ) : ?>
			<div class="fs-pdet-ficha__row"><dt><?php echo esc_html( $fs_r[0] ); ?></dt><dd><?php echo fs_pdet_txt( $fs_r[1] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></dd></div>
		<?php endforeach; ?>
	</dl>
</aside>
