<?php
/**
 * Noticia (entrada) — igual que templates/single.html de la referencia: <article class="fs-section fs-not-articulo"> con
 * la cabecera (migas, tipo, fecha, título, foto y pie), "En este artículo" (los H2 del cuerpo) y el cuerpo, y después
 * "También te puede interesar". Las piezas están en template-parts/not-*.php (copiadas de los bloques not-* de allá) y las
 * funciones en inc/not.php. El cuerpo es el contenido de la entrada (editor de bloques de WordPress): las noticias son
 * contenido del cliente; Elementor solo edita páginas (DECISIONS: Noticias).
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	?>
<main id="content" class="wp-block-group is-layout-flow wp-block-group-is-layout-flow">
<article class="wp-block-group fs-section fs-not-articulo is-layout-flow wp-block-group-is-layout-flow"><?php get_template_part( 'template-parts/not-cabecera' ); ?>

<?php get_template_part( 'template-parts/not-indice' ); ?>

<div class="entry-content fs-not-cuerpo wp-block-post-content is-layout-flow wp-block-post-content-is-layout-flow"><?php the_content(); ?></div></article>

<?php get_template_part( 'template-parts/not-relacionadas' ); ?>
</main>
	<?php
endwhile;

get_footer();
