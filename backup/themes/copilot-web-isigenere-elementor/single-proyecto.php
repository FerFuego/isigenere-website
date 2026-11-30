<?php
/**
 * Ficha de un proyecto (tipo de contenido "proyecto") — Figma 1131:38907 / mobile 1131:43121.
 * Elementor gratis no tiene plantillas de entrada (Theme Builder es Pro): la ficha es esta plantilla del tema hijo, con el
 * mismo markup que templates/single-proyecto.html de la referencia (los bloques pdet-* son template-parts/pdet-*.php):
 * cabecera + galería, ficha técnica, el cuerpo del proyecto (the_content: bloques nativos que el cliente edita en el editor
 * de bloques), "¿Quieres desarrollar un proyecto similar?", "Otros proyectos" y el formulario Estudio de Viabilidad (el
 * widget fs-form-estudio del plugin, variante Home como en la referencia). Datos y funciones: inc/proy.php, inc/pdet.php.
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	?>
<main id="content" <?php post_class( 'site-main' ); ?>>
<article class="wp-block-group fs-section fs-pdet is-layout-flow wp-block-group-is-layout-flow"><?php get_template_part( 'template-parts/pdet-cabecera' ); ?>
<div class="wp-block-group fs-pdet-cuerpo is-layout-flow wp-block-group-is-layout-flow">
<div class="fs-pdet-lado"><?php // columna derecha fija al bajar (ISE-042; pdet/lado.js) ?><?php get_template_part( 'template-parts/pdet-ficha' ); ?>
	<?php get_template_part( 'template-parts/pdet-contacto' ); ?>
</div>
<div class="entry-content fs-pdet-texto wp-block-post-content is-layout-flow wp-block-post-content-is-layout-flow"><?php the_content(); ?></div>
</div>
</article>
	<?php
	get_template_part( 'template-parts/pdet-otros' );
	if ( class_exists( '\Elementor\Plugin' ) ) {
		$fs_ev = \Elementor\Plugin::$instance->elements_manager->create_element_instance(
			array(
				'id'         => 'f5ev001',
				'elType'     => 'widget',
				'widgetType' => 'fs-form-estudio',
				'settings'   => array(),
			)
		);
		if ( $fs_ev ) {
			$fs_ev->render_content();
		}
	}
	?>
</main>
	<?php
endwhile;

get_footer();
