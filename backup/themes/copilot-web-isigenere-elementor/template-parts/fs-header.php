<?php
/**
 * Header global: barra de contacto + nav + menú mobile (wp_nav_menu con soporte Polylang ES/EN
 * y opciones editables en Apariencia > Header y Footer).
 */

defined( 'ABSPATH' ) || exit;

$fs_lang     = fs_idioma_actual();
$fs_is_en    = ( 'en' === $fs_lang );
$fs_idiomas  = fs_idiomas_selector();
$fs_home_url = function_exists( 'pll_home_url' ) ? (string) pll_home_url( $fs_lang ) : home_url( $fs_is_en ? '/en/' : '/' );

$fs_cta_raw = fs_hf_opt( 'header_cta_url', '#estudio-viabilidad', $fs_lang );
if ( 0 === strpos( $fs_cta_raw, '#' ) ) {
	$fs_estudio = trailingslashit( $fs_home_url ) . $fs_cta_raw;
} elseif ( 0 === strpos( $fs_cta_raw, '/' ) ) {
	$fs_estudio = home_url( $fs_cta_raw );
} else {
	$fs_estudio = $fs_cta_raw;
}

$fs_cta_txt      = fs_hf_opt( 'header_cta_text', $fs_is_en ? 'Get a free study' : 'Obtener un estudio gratis', $fs_lang );
$fs_tb_txt       = fs_hf_opt( 'topbar_text', $fs_is_en ? 'Contact one of our floating solar experts' : 'Contacta con uno de nuestros expertos en solar flotante', $fs_lang );
$fs_tb_tel       = fs_hf_opt( 'topbar_phone', '+34 865 612 910', $fs_lang );
$fs_tb_tel_href  = preg_replace( '/[^+\d]/', '', $fs_tb_tel );
$fs_tb_mail      = fs_hf_opt( 'topbar_email', 'isifloating@isigenere.com', $fs_lang );
$fs_topbar       = esc_html( $fs_tb_txt ) . ' <span class="fs-topbar__datos"><a href="tel:' . esc_attr( $fs_tb_tel_href ) . '">' . esc_html( $fs_tb_tel ) . '</a> | <a href="mailto:' . esc_attr( $fs_tb_mail ) . '">' . esc_html( $fs_tb_mail ) . '</a></span>';

$fs_logo_desktop = fs_hf_img_url( 'header_logo_desktop', 'assets/images/logo-isigenere.png', $fs_lang );
$fs_logo_mobile  = fs_hf_img_url( 'header_logo_mobile', 'assets/images/logo-isigenere-mobile.png', $fs_lang );
$fs_linkedin     = fs_hf_opt( 'header_linkedin_url', 'https://www.linkedin.com/company/isigenere/?originalSubdomain=es', $fs_lang );
$fs_youtube      = fs_hf_opt( 'header_youtube_url', 'https://www.youtube.com/user/ISIGENERE', $fs_lang );
?>
<div class="fs-topbar">
	<p class="fs-topbar__text"><?php echo $fs_topbar; // phpcs:ignore WordPress.Security.EscapeOutput -- escapado arriba ?></p>
</div>
<div class="fs-nav">
	<a class="fs-nav__logo" href="<?php echo esc_url( $fs_home_url ); ?>"><picture><source media="(max-width: 1199px)" srcset="<?php echo $fs_logo_mobile; ?>" width="116" height="44"><img src="<?php echo $fs_logo_desktop; ?>" width="169" height="64" alt="Isigenere"></picture></a>
	<nav class="fs-nav__menu" aria-label="<?php echo esc_attr( $fs_is_en ? 'Main' : 'Principal' ); ?>">
		<?php fs_render_header_menu( false ); ?>
	</nav>
	<div class="fs-nav__actions">
		<div class="fs-nav__lang">
			<button type="button" aria-label="<?php echo esc_attr( ( $fs_is_en ? 'Language: ' : 'Idioma: ' ) . $fs_idiomas['actual']['name'] ); ?>" aria-haspopup="true"><span><?php echo esc_html( $fs_idiomas['actual']['label'] ); ?></span><img src="<?php echo fs_tema_uri( 'assets/icons/chevron.svg' ); ?>" width="7" height="4" alt=""></button>
			<?php if ( ! empty( $fs_idiomas['otros'] ) ) : ?>
				<ul class="fs-nav__lang-sub" aria-label="<?php echo esc_attr( $fs_is_en ? 'Language' : 'Idioma' ); ?>">
					<?php foreach ( $fs_idiomas['otros'] as $fs_idioma ) : ?>
						<li><a href="<?php echo esc_url( $fs_idioma['url'] ); ?>" hreflang="<?php echo esc_attr( $fs_idioma['slug'] ); ?>" lang="<?php echo esc_attr( $fs_idioma['slug'] ); ?>"><?php echo esc_html( $fs_idioma['label'] ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
		<?php if ( '' !== $fs_linkedin ) : ?>
			<a class="fs-nav__social" href="<?php echo esc_url( $fs_linkedin ); ?>" target="_blank" rel="noopener" aria-label="LinkedIn"><img src="<?php echo fs_tema_uri( 'assets/icons/linkedin.svg' ); ?>" width="28" height="28" alt=""></a>
		<?php endif; ?>
		<?php if ( '' !== $fs_youtube ) : ?>
			<a class="fs-nav__social" href="<?php echo esc_url( $fs_youtube ); ?>" target="_blank" rel="noopener" aria-label="YouTube"><img src="<?php echo fs_tema_uri( 'assets/icons/youtube.svg' ); ?>" width="28" height="28" alt=""></a>
		<?php endif; ?>
		<a class="fs-nav__cta" href="<?php echo esc_url( $fs_estudio ); ?>" data-estudio><?php echo esc_html( $fs_cta_txt ); ?></a>
	</div>
	<button type="button" class="fs-nav__burger" aria-label="<?php echo esc_attr( $fs_is_en ? 'Open menu' : 'Abrir menú' ); ?>" aria-expanded="false" aria-controls="fs-mnav" data-mnav-open><span></span><span></span><span></span></button>
</div>
<div class="fs-mnav" id="fs-mnav" hidden>
	<div class="fs-topbar">
		<p class="fs-topbar__text"><?php echo $fs_topbar; // phpcs:ignore WordPress.Security.EscapeOutput -- escapado arriba ?></p>
	</div>
	<div class="fs-mnav__head">
		<a class="fs-mnav__logo" href="<?php echo esc_url( $fs_home_url ); ?>"><img src="<?php echo $fs_logo_mobile; ?>" width="116" height="44" alt="Isigenere"></a>
		<button type="button" class="fs-mnav__close" aria-label="<?php echo esc_attr( $fs_is_en ? 'Close menu' : 'Cerrar menú' ); ?>" data-mnav-close><img src="<?php echo fs_tema_uri( 'assets/icons/cerrar.svg' ); ?>" width="28" height="28" alt=""></button>
	</div>
	<nav class="fs-mnav__menu" aria-label="<?php echo esc_attr( $fs_is_en ? 'Main (mobile)' : 'Principal (móvil)' ); ?>">
		<?php fs_render_header_menu( true ); ?>
	</nav>
	<div class="fs-mnav__pie">
		<div class="fs-mnav__row">
			<div class="fs-mnav__idioma">
				<button type="button" class="fs-mnav__lang" aria-label="<?php echo esc_attr( ( $fs_is_en ? 'Language: ' : 'Idioma: ' ) . $fs_idiomas['actual']['name'] ); ?>" aria-expanded="false" aria-controls="fs-mnav-lang-sub"><?php echo esc_html( $fs_idiomas['actual']['label'] ); ?><img src="<?php echo fs_tema_uri( 'assets/icons/chevron.svg' ); ?>" width="7" height="4" alt=""></button>
				<?php if ( ! empty( $fs_idiomas['otros'] ) ) : ?>
					<ul class="fs-mnav__lang-sub" id="fs-mnav-lang-sub" hidden>
						<?php foreach ( $fs_idiomas['otros'] as $fs_idioma ) : ?>
							<li><a href="<?php echo esc_url( $fs_idioma['url'] ); ?>" hreflang="<?php echo esc_attr( $fs_idioma['slug'] ); ?>" lang="<?php echo esc_attr( $fs_idioma['slug'] ); ?>"><?php echo esc_html( $fs_idioma['label'] ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
			<span class="fs-mnav__redes">
				<?php if ( '' !== $fs_linkedin ) : ?>
					<a href="<?php echo esc_url( $fs_linkedin ); ?>" target="_blank" rel="noopener" aria-label="LinkedIn"><img src="<?php echo fs_tema_uri( 'assets/icons/linkedin-34.svg' ); ?>" width="34" height="34" alt=""></a>
				<?php endif; ?>
				<?php if ( '' !== $fs_youtube ) : ?>
					<a href="<?php echo esc_url( $fs_youtube ); ?>" target="_blank" rel="noopener" aria-label="YouTube"><img src="<?php echo fs_tema_uri( 'assets/icons/youtube-34.svg' ); ?>" width="34" height="34" alt=""></a>
				<?php endif; ?>
			</span>
		</div>
		<a class="fs-mnav__cta" href="<?php echo esc_url( $fs_estudio ); ?>" data-estudio data-mnav-close><?php echo esc_html( $fs_cta_txt ); ?></a>
	</div>
</div>
