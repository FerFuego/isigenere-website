<?php
/**
 * Pie del sitio: reemplaza el de Hello Elementor. Footer global del diseño (template-parts/fs-footer.php: newsletter,
 * links, contacto, logos de ayudas, copyright), igual que el pattern "footer" del sitio de referencia.
 */

defined( 'ABSPATH' ) || exit;
?>
<footer class="fs-site-footer">
<?php get_template_part( 'template-parts/fs-footer' ); ?>
</footer>
<?php wp_footer(); ?>
</body>
</html>
