<?php
/**
 * Pie del sitio: newsletter, links (wp_nav_menu con Polylang ES/EN), contacto, logos de ayudas y copyright.
 * Editable por idioma desde Apariencia > Header y Footer.
 */

defined( 'ABSPATH' ) || exit;

$fs_lang       = fs_idioma_actual();
$fs_is_en      = ( 'en' === $fs_lang );
$fs_uri        = static fn( $path ) => fs_tema_uri( $path );
$fs_home_url   = function_exists( 'pll_home_url' ) ? (string) pll_home_url( $fs_lang ) : home_url( $fs_is_en ? '/en/' : '/' );

$fs_ayudas_def = fs_pagina_url( 'apoyo-institucional', $fs_is_en ? '/en/institutional-support/' : '/apoyo-institucional/' );
$fs_ayudas_raw = fs_hf_opt( 'footer_image_link', $fs_ayudas_def, $fs_lang );
$fs_ayudas_url = ( 0 === strpos( $fs_ayudas_raw, '/' ) ) ? home_url( $fs_ayudas_raw ) : $fs_ayudas_raw;

$fs_lbl_nombre = $fs_is_en ? 'First name' : 'Nombre';
$fs_lbl_apell  = $fs_is_en ? 'Last name' : 'Apellidos';
$fs_lbl_email  = $fs_is_en ? 'Corporate email' : 'Correo electrónico corporativo';

$fs_form_title      = fs_hf_opt( 'footer_form_title', $fs_is_en ? 'Knowledge ecosystem' : 'Ecosistema de conocimiento', $fs_lang );
$fs_form_text       = fs_hf_opt(
	'footer_form_text',
	$fs_is_en
		? 'We share the Floating Solar expertise we have gained since 2008. We only send relevant information about floating solar energy. No spam.'
		: 'Compartimos el conocimiento en Solar Flotante que hemos adquirido desde 2008. Sólo enviamos información relevante sobre la energía solar flotante. Sin spam.',
	$fs_lang
);
$fs_form_disclaimer = fs_hf_opt( 'footer_form_disclaimer', '', $fs_lang );
$fs_form_comms_lbl  = fs_hf_opt(
	'footer_form_comms_label',
	$fs_is_en ? 'I want to receive informative and commercial communications.' : 'Quiero recibir comunicaciones informativas y comerciales.',
	$fs_lang
);
$fs_form_submit     = fs_hf_opt( 'footer_form_submit_text', $fs_is_en ? 'Keep me informed' : 'Mantenerme informado', $fs_lang );

$fs_footer_logo     = fs_hf_img_url( 'footer_logo', 'assets/images/footer/logo-isigenere-blanco.png', $fs_lang );
$fs_footer_claim    = fs_hf_opt(
	'footer_claim',
	$fs_is_en ? 'Floating Solar experts with patented technology since 2008' : 'Expertos en Solar Flotante con tecnología patentada desde 2008',
	$fs_lang
);
$fs_footer_address  = fs_hf_opt(
	'footer_address',
	$fs_is_en ? 'C/ Chapaprieta Nave 5, P.I. La Casilla,<br>03460 Beneixama, Alicante, Spain' : 'C/ Chapaprieta Nave 5, P.I. La Casilla,<br>03460 Beneixama, Alicante, España',
	$fs_lang
);

$fs_contact_title   = fs_hf_opt( 'footer_contact_title', $fs_is_en ? 'Contact' : 'Contacto', $fs_lang );
$fs_contact_phone   = fs_hf_opt( 'footer_contact_phone', '+34 865 612 910', $fs_lang );
$fs_contact_tel_hr  = preg_replace( '/[^+\d]/', '', $fs_contact_phone );
$fs_contact_email   = fs_hf_opt( 'footer_contact_email', 'isifloating@isigenere.com', $fs_lang );
$fs_footer_linkedin = fs_hf_opt( 'footer_linkedin_url', 'https://www.linkedin.com/company/isigenere/?originalSubdomain=es', $fs_lang );
$fs_footer_youtube  = fs_hf_opt( 'footer_youtube_url', 'https://www.youtube.com/user/ISIGENERE', $fs_lang );

$fs_img_desktop     = fs_hf_img_url( 'footer_image_desktop', 'assets/images/footer/ayudas-desktop.webp', $fs_lang );
$fs_img_mobile      = fs_hf_img_url( 'footer_image_mobile', 'assets/images/footer/ayudas-mobile.webp', $fs_lang );
$fs_img_aria        = fs_hf_opt(
	'footer_image_aria',
	$fs_is_en
		? 'Institutional support: Generalitat Valenciana, IVACE, European Union, Ministry of Science, Innovation and Universities, NextGenerationEU, Recovery Plan and State Research Agency'
		: 'Apoyo institucional: Generalitat Valenciana, IVACE, Unión Europea, Ministerio de Ciencia, Innovación y Universidades, NextGenerationEU, Plan de Recuperación y Agencia Estatal de Investigación',
	$fs_lang
);
$fs_copyright       = fs_hf_opt( 'footer_copyright', '©2026 Isigenere SL', $fs_lang );
?>
<div class="fs-footer">
	<div class="fs-footer__stage">
		<p class="fs-footer__kicker fs-footer__kicker--news"><?php echo esc_html( $fs_form_title ); ?></p>
		<p class="fs-footer__news-text"><?php echo esc_html( $fs_form_text ); ?></p>

		<form class="fs-footer__form" action="#" method="post">
			<label class="fs-footer__field" for="fs-nl-nombre"><span class="screen-reader-text"><?php echo esc_html( $fs_lbl_nombre ); ?></span><input id="fs-nl-nombre" name="nombre" type="text" placeholder="<?php echo esc_attr( $fs_lbl_nombre ); ?>"></label>
			<label class="fs-footer__field" for="fs-nl-apellidos"><span class="screen-reader-text"><?php echo esc_html( $fs_lbl_apell ); ?></span><input id="fs-nl-apellidos" name="apellidos" type="text" placeholder="<?php echo esc_attr( $fs_lbl_apell ); ?>"></label>
			<label class="fs-footer__field" for="fs-nl-email"><span class="screen-reader-text"><?php echo esc_html( $fs_lbl_email ); ?></span><input id="fs-nl-email" name="email" type="email" placeholder="<?php echo esc_attr( $fs_lbl_email ); ?>" autocomplete="email" inputmode="email" required></label>
			<?php
			if ( '' !== $fs_form_disclaimer ) {
				echo '<p class="fs-footer__info-legal">' . wp_kses_post( $fs_form_disclaimer ) . '</p>';
			} else {
				echo fs_info_legal( $fs_is_en ? 'send you informative communications and industry news about floating solar energy' : 'enviarte comunicaciones informativas y noticias del sector sobre energía solar flotante', 'fs-footer__info-legal' ); // phpcs:ignore WordPress.Security.EscapeOutput -- escapado en fs_info_legal()
			}
			?>
			<label class="fs-footer__legal" for="fs-nl-privacidad">
				<input id="fs-nl-privacidad" name="privacidad" type="checkbox" required>
				<span><?php echo fs_legal_privacidad(); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
			</label>
			<label class="fs-footer__legal" for="fs-nl-comunicaciones">
				<input id="fs-nl-comunicaciones" name="comunicaciones" type="checkbox" required>
				<span><?php echo esc_html( $fs_form_comms_lbl ); ?></span>
			</label>
			<button type="submit" class="fs-footer__submit"><?php echo esc_html( $fs_form_submit ); ?></button>
		</form>

		<hr class="fs-footer__divider">

		<a class="fs-footer__logo" href="<?php echo esc_url( $fs_home_url ); ?>"><img src="<?php echo $fs_footer_logo; ?>" width="220" height="68" alt="Isigenere"></a>
		<p class="fs-footer__claim"><?php echo esc_html( $fs_footer_claim ); ?></p>
		<p class="fs-footer__address"><?php echo wp_kses_post( $fs_footer_address ); ?></p>

		<p class="fs-footer__kicker fs-footer__kicker--sitio"><?php echo esc_html( $fs_is_en ? 'Site' : 'Sitio' ); ?></p>
		<?php fs_render_footer_menu( 'footer-sitio', 'sitio' ); ?>

		<p class="fs-footer__kicker fs-footer__kicker--politicas"><?php echo esc_html( $fs_is_en ? 'Policies' : 'Políticas' ); ?></p>
		<?php fs_render_footer_menu( 'footer-politicas', 'politicas' ); ?>

		<p class="fs-footer__kicker fs-footer__kicker--contacto"><?php echo esc_html( $fs_contact_title ); ?></p>
		<img class="fs-footer__icon fs-footer__icon--tel" src="<?php echo $fs_uri( 'assets/icons/telefono.svg' ); ?>" width="9" height="8" alt="">
		<img class="fs-footer__icon fs-footer__icon--mail" src="<?php echo $fs_uri( 'assets/icons/mail.svg' ); ?>" width="14" height="10" alt="">
		<ul class="fs-footer__links fs-footer__links--contacto">
			<li><a href="tel:<?php echo esc_attr( $fs_contact_tel_hr ); ?>"><?php echo esc_html( $fs_contact_phone ); ?></a></li>
			<li><a href="mailto:<?php echo esc_attr( $fs_contact_email ); ?>"><?php echo esc_html( $fs_contact_email ); ?></a></li>
		</ul>
		<?php if ( '' !== $fs_footer_linkedin ) : ?>
			<a class="fs-footer__social fs-footer__social--linkedin" href="<?php echo esc_url( $fs_footer_linkedin ); ?>" target="_blank" rel="noopener" aria-label="LinkedIn"><img src="<?php echo $fs_uri( 'assets/icons/linkedin-blanco.svg' ); ?>" width="34" height="34" alt=""></a>
		<?php endif; ?>
		<?php if ( '' !== $fs_footer_youtube ) : ?>
			<a class="fs-footer__social fs-footer__social--youtube" href="<?php echo esc_url( $fs_footer_youtube ); ?>" target="_blank" rel="noopener" aria-label="YouTube"><img src="<?php echo $fs_uri( 'assets/icons/youtube-blanco.svg' ); ?>" width="34" height="34" alt=""></a>
		<?php endif; ?>

		<a class="fs-footer__ayudas" href="<?php echo esc_url( $fs_ayudas_url ); ?>" aria-label="<?php echo esc_attr( $fs_img_aria ); ?>">
			<picture>
				<source media="(max-width: 749px)" srcset="<?php echo $fs_img_mobile; ?>" width="1150" height="399">
				<img src="<?php echo $fs_img_desktop; ?>" width="2000" height="231" alt="" loading="lazy">
			</picture>
		</a>

		<p class="fs-footer__copy"><?php echo esc_html( $fs_copyright ); ?></p>
	</div>
</div>
