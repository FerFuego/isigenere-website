<?php
/**
 * Footer global: newsletter, links (wp_nav_menu con Polylang ES/EN), contacto, logos de ayudas y copyright.
 * El formulario de newsletter no envía todavía (destino de los datos: pendiente, TODO).
 */

defined( 'ABSPATH' ) || exit;

$fs_lang       = fs_idioma_actual();
$fs_is_en      = ( 'en' === $fs_lang );
$fs_uri        = static fn( $path ) => fs_tema_uri( $path );
$fs_home_url   = function_exists( 'pll_home_url' ) ? (string) pll_home_url( $fs_lang ) : home_url( $fs_is_en ? '/en/' : '/' );
$fs_ayudas_url = fs_pagina_url( 'apoyo-institucional', $fs_is_en ? '/en/institutional-support/' : '/apoyo-institucional/' );
$fs_lbl_nombre = $fs_is_en ? 'First name' : 'Nombre';
$fs_lbl_apell  = $fs_is_en ? 'Last name' : 'Apellidos';
$fs_lbl_email  = $fs_is_en ? 'Corporate email' : 'Correo electrónico corporativo';
?>
<div class="fs-footer">
	<div class="fs-footer__stage">
		<p class="fs-footer__kicker fs-footer__kicker--news"><?php echo esc_html( $fs_is_en ? 'Knowledge ecosystem' : 'Ecosistema de conocimiento' ); ?></p>
		<p class="fs-footer__news-text"><?php echo esc_html( $fs_is_en ? 'We share the Floating Solar expertise we have gained since 2008. We only send relevant information about floating solar energy. No spam.' : 'Compartimos el conocimiento en Solar Flotante que hemos adquirido desde 2008. Sólo enviamos información relevante sobre la energía solar flotante. Sin spam.' ); ?></p>

		<form class="fs-footer__form" action="#" method="post">
			<label class="fs-footer__field" for="fs-nl-nombre"><span class="screen-reader-text"><?php echo esc_html( $fs_lbl_nombre ); ?></span><input id="fs-nl-nombre" name="nombre" type="text" placeholder="<?php echo esc_attr( $fs_lbl_nombre ); ?>"></label>
			<label class="fs-footer__field" for="fs-nl-apellidos"><span class="screen-reader-text"><?php echo esc_html( $fs_lbl_apell ); ?></span><input id="fs-nl-apellidos" name="apellidos" type="text" placeholder="<?php echo esc_attr( $fs_lbl_apell ); ?>"></label>
			<label class="fs-footer__field" for="fs-nl-email"><span class="screen-reader-text"><?php echo esc_html( $fs_lbl_email ); ?></span><input id="fs-nl-email" name="email" type="email" placeholder="<?php echo esc_attr( $fs_lbl_email ); ?>" autocomplete="email" inputmode="email" required></label>
			<?php echo fs_info_legal( $fs_is_en ? 'send you informative communications and industry news about floating solar energy' : 'enviarte comunicaciones informativas y noticias del sector sobre energía solar flotante', 'fs-footer__info-legal' ); // phpcs:ignore WordPress.Security.EscapeOutput -- escapado en fs_info_legal() ?>
			<label class="fs-footer__legal" for="fs-nl-privacidad">
				<input id="fs-nl-privacidad" name="privacidad" type="checkbox" required>
				<span><?php echo fs_legal_privacidad(); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
			</label>
			<label class="fs-footer__legal" for="fs-nl-comunicaciones">
				<input id="fs-nl-comunicaciones" name="comunicaciones" type="checkbox" required>
				<span><?php echo esc_html( $fs_is_en ? 'I want to receive informative and commercial communications.' : 'Quiero recibir comunicaciones informativas y comerciales.' ); ?></span>
			</label>
			<button type="submit" class="fs-footer__submit"><?php echo esc_html( $fs_is_en ? 'Keep me informed' : 'Mantenerme informado' ); ?></button>
		</form>

		<hr class="fs-footer__divider">

		<a class="fs-footer__logo" href="<?php echo esc_url( $fs_home_url ); ?>"><img src="<?php echo $fs_uri( 'assets/images/footer/logo-isigenere-blanco.png' ); ?>" width="220" height="68" alt="Isigenere"></a>
		<p class="fs-footer__claim"><?php echo esc_html( $fs_is_en ? 'Floating Solar experts with patented technology since 2008' : 'Expertos en Solar Flotante con tecnología patentada desde 2008' ); ?></p>
		<p class="fs-footer__address"><?php echo $fs_is_en ? 'C/ Chapaprieta Nave 5, P.I. La Casilla,<br>03460 Beneixama, Alicante, Spain' : 'C/ Chapaprieta Nave 5, P.I. La Casilla,<br>03460 Beneixama, Alicante, España'; ?></p>

		<p class="fs-footer__kicker fs-footer__kicker--sitio"><?php echo esc_html( $fs_is_en ? 'Site' : 'Sitio' ); ?></p>
		<?php fs_render_footer_menu( 'footer-sitio', 'sitio' ); ?>

		<p class="fs-footer__kicker fs-footer__kicker--politicas"><?php echo esc_html( $fs_is_en ? 'Policies' : 'Políticas' ); ?></p>
		<?php fs_render_footer_menu( 'footer-politicas', 'politicas' ); ?>

		<p class="fs-footer__kicker fs-footer__kicker--contacto"><?php echo esc_html( $fs_is_en ? 'Contact' : 'Contacto' ); ?></p>
		<img class="fs-footer__icon fs-footer__icon--tel" src="<?php echo $fs_uri( 'assets/icons/telefono.svg' ); ?>" width="9" height="8" alt="">
		<img class="fs-footer__icon fs-footer__icon--mail" src="<?php echo $fs_uri( 'assets/icons/mail.svg' ); ?>" width="14" height="10" alt="">
		<ul class="fs-footer__links fs-footer__links--contacto">
			<li><a href="tel:+34865612910">+34 865 612 910</a></li>
			<li><a href="mailto:isifloating@isigenere.com">isifloating@isigenere.com</a></li>
		</ul>
		<a class="fs-footer__social fs-footer__social--linkedin" href="https://www.linkedin.com/company/isigenere/?originalSubdomain=es" target="_blank" rel="noopener" aria-label="LinkedIn"><img src="<?php echo $fs_uri( 'assets/icons/linkedin-blanco.svg' ); ?>" width="34" height="34" alt=""></a>
		<a class="fs-footer__social fs-footer__social--youtube" href="https://www.youtube.com/user/ISIGENERE" target="_blank" rel="noopener" aria-label="YouTube"><img src="<?php echo $fs_uri( 'assets/icons/youtube-blanco.svg' ); ?>" width="34" height="34" alt=""></a>

		<a class="fs-footer__ayudas" href="<?php echo esc_url( $fs_ayudas_url ); ?>" aria-label="<?php echo esc_attr( $fs_is_en ? 'Institutional support: Generalitat Valenciana, IVACE, European Union, Ministry of Science, Innovation and Universities, NextGenerationEU, Recovery Plan and State Research Agency' : 'Apoyo institucional: Generalitat Valenciana, IVACE, Unión Europea, Ministerio de Ciencia, Innovación y Universidades, NextGenerationEU, Plan de Recuperación y Agencia Estatal de Investigación' ); ?>">
			<picture>
				<source media="(max-width: 749px)" srcset="<?php echo $fs_uri( 'assets/images/footer/ayudas-mobile.webp' ); ?>" width="1150" height="399">
				<img src="<?php echo $fs_uri( 'assets/images/footer/ayudas-desktop.webp' ); ?>" width="2000" height="231" alt="" loading="lazy">
			</picture>
		</a>

		<p class="fs-footer__copy">©2026 Isigenere SL</p>
	</div>
</div>
