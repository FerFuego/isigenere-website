<?php
/**
 * Title: Noticia — Firma del autor
 * Slug: copilot-web-isigenere/not-firma
 * Categories: copilot-web-isigenere
 * Post Types: post
 * Description: Figma Noticia 1131:31610 / mobile 1131:44942: foto redonda + nombre (negrita) y cargo. Se inserta al final del cuerpo de una noticia (Insertar → Patrones → Isigenere) y se cambian foto, nombre y cargo.
 */
?>
<!-- wp:group {"className":"fs-not-firma","layout":{"type":"default"}} -->
<div class="wp-block-group fs-not-firma"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"fs-not-firma__foto"} -->
<figure class="wp-block-image size-full fs-not-firma__foto"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/noticias/autor.jpg' ) ); ?>" alt="Emilio Pons"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"fs-not-firma__texto"} -->
<p class="fs-not-firma__texto"><strong>Emilio Pons</strong><br>Director de Ingeniería y Desarrollo · Isigenere</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
