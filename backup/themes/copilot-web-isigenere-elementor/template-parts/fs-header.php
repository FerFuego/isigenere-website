<?php
/**
 * Header global: barra de contacto + nav + menú mobile (wp_nav_menu con soporte Polylang ES/EN).
 */

defined( 'ABSPATH' ) || exit;

$fs_lang     = fs_idioma_actual();
$fs_is_en    = ( 'en' === $fs_lang );
$fs_idiomas  = fs_idiomas_selector();
$fs_home_url = function_exists( 'pll_home_url' ) ? (string) pll_home_url( $fs_lang ) : home_url( $fs_is_en ? '/en/' : '/' );
// "Obtener un estudio gratis" / "Get a free study" va al formulario de estudio: el de la página si lo tiene (cta-estudio.js cambia el href), si no el de la Home.
$fs_estudio  = trailingslashit( $fs_home_url ) . '#estudio-viabilidad';
$fs_cta_txt  = $fs_is_en ? 'Get a free study' : 'Obtener un estudio gratis';
$fs_topbar   = $fs_is_en
	? 'Contact one of our floating solar experts <span class="fs-topbar__datos"><a href="tel:+34865612910">+34 865 612 910</a> | <a href="mailto:isifloating@isigenere.com">isifloating@isigenere.com</a></span>'
	: 'Contacta con uno de nuestros expertos en solar flotante <span class="fs-topbar__datos"><a href="tel:+34865612910">+34 865 612 910</a> | <a href="mailto:isifloating@isigenere.com">isifloating@isigenere.com</a></span>';
?>
<div class="fs-topbar">
	<p class="fs-topbar__text"><?php echo $fs_topbar; // phpcs:ignore WordPress.Security.EscapeOutput -- texto fijo del tema ?></p>
</div>
<div class="fs-nav">
	<a class="fs-nav__logo" href="<?php echo esc_url( $fs_home_url ); ?>"><picture><source media="(max-width: 1199px)" srcset="<?php echo fs_tema_uri( 'assets/images/logo-isigenere-mobile.png' ); ?>" width="116" height="44"><img src="<?php echo fs_tema_uri( 'assets/images/logo-isigenere.png' ); ?>" width="169" height="64" alt="Isigenere"></picture></a>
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
		<a class="fs-nav__social" href="https://www.linkedin.com/company/isigenere/?originalSubdomain=es" target="_blank" rel="noopener" aria-label="LinkedIn"><img src="<?php echo fs_tema_uri( 'assets/icons/linkedin.svg' ); ?>" width="28" height="28" alt=""></a>
		<a class="fs-nav__social" href="https://www.youtube.com/user/ISIGENERE" target="_blank" rel="noopener" aria-label="YouTube"><img src="<?php echo fs_tema_uri( 'assets/icons/youtube.svg' ); ?>" width="28" height="28" alt=""></a>
		<a class="fs-nav__cta" href="<?php echo esc_url( $fs_estudio ); ?>" data-estudio><?php echo esc_html( $fs_cta_txt ); ?></a>
	</div>
	<button type="button" class="fs-nav__burger" aria-label="<?php echo esc_attr( $fs_is_en ? 'Open menu' : 'Abrir menú' ); ?>" aria-expanded="false" aria-controls="fs-mnav" data-mnav-open><span></span><span></span><span></span></button>
</div>
<div class="fs-mnav" id="fs-mnav" hidden>
	<div class="fs-topbar">
		<p class="fs-topbar__text"><?php echo $fs_topbar; // phpcs:ignore WordPress.Security.EscapeOutput -- texto fijo del tema ?></p>
	</div>
	<div class="fs-mnav__head">
		<a class="fs-mnav__logo" href="<?php echo esc_url( $fs_home_url ); ?>"><img src="<?php echo fs_tema_uri( 'assets/images/logo-isigenere-mobile.png' ); ?>" width="116" height="44" alt="Isigenere"></a>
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
				<a href="https://www.linkedin.com/company/isigenere/?originalSubdomain=es" target="_blank" rel="noopener" aria-label="LinkedIn"><img src="<?php echo fs_tema_uri( 'assets/icons/linkedin-34.svg' ); ?>" width="34" height="34" alt=""></a>
				<a href="https://www.youtube.com/user/ISIGENERE" target="_blank" rel="noopener" aria-label="YouTube"><img src="<?php echo fs_tema_uri( 'assets/icons/youtube-34.svg' ); ?>" width="34" height="34" alt=""></a>
			</span>
		</div>
		<a class="fs-mnav__cta" href="<?php echo esc_url( $fs_estudio ); ?>" data-estudio data-mnav-close><?php echo esc_html( $fs_cta_txt ); ?></a>
	</div>
</div>
