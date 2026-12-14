<?php
/**
 * Hero de la Home (Figma 1131:31801 franja 03 / mobile 1131:29583) — widget de sección. Markup = pattern "hero" del sitio
 * de referencia (tema: assets/css/sections/hero.css; motion.js lo toma como hero: entrada escalonada y foto con zoom).
 * Editable: foto, video, título, bajada, botón, "Confían…" y los logos (lista libre: imagen y nombre; los 4 originales
 * conservan su tamaño de Figma por su variante; un logo nuevo, sin variante, sale con alto fijo y ancho proporcional).
 * Video de fondo (ISE-044): solo en escritorio y sin "reducir movimiento" (hero-video.js lo carga); en mobile y mientras
 * carga se ve la foto, que es su portada.
 */

defined( 'ABSPATH' ) || exit;

class FS_Widget_Hero extends FS_Widget_Base {

	public function get_name() {
		return 'fs-hero';
	}

	public function get_title() {
		return 'Hero (Home)';
	}

	public function get_icon() {
		return 'eicon-banner';
	}

	public static function editable(): array {
		return array(
			'foto',
			'foto_alt',
			'video',
			'titulo',
			'texto',
			'boton_texto',
			'boton_enlace',
			'clientes',
			'logos' => array( 'campos' => array( 'logo', 'nombre' ), 'filas' => 'libres' ),
		);
	}

	protected function register_controls() {
		$this->campos(
			array(
				'foto'         => array( 'imagen', 'Foto de fondo' ),
				'foto_alt'     => array( 'text', 'Foto: texto alternativo' ),
				'video'        => array( 'text', 'Video de fondo, solo escritorio (URL .mp4; vacío = solo la foto)' ),
				'titulo'       => array( 'html', 'Título' ),
				'texto'        => array( 'html', 'Bajada' ),
				'boton_texto'  => array( 'text', 'Botón: texto' ),
				'boton_enlace' => array( 'enlace', 'Botón: enlace' ),
				'clientes'     => array( 'text', 'Texto sobre los logos' ),
				'logos'        => array(
					'lista',
					'Logos',
					array(
						'logo'   => array( 'imagen', 'Logo' ),
						'nombre' => array( 'text', 'Nombre (texto alternativo)' ),
						'clase'  => array( 'diseno', 'Variante de diseño (no tocar)' ),
					),
					'{{{ nombre }}}',
				),
			)
		);
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		?>
<section class="wp-block-group alignfull fs-section fs-hero is-layout-flow wp-block-group-is-layout-flow">
<?php echo self::figura( 'fs-hero__bg', $s['foto'], $s['foto_alt'] ); ?>
<?php
$fs_video = trim( (string) ( $s['video'] ?? '' ) );
if ( $fs_video ) :
	$fs_video = str_starts_with( $fs_video, 'tema:' ) ? self::tema( substr( $fs_video, 5 ) ) : esc_url( $fs_video );
	?>
<video class="fs-hero__video" data-src="<?php echo $fs_video; // phpcs:ignore WordPress.Security.EscapeOutput -- escapado arriba ?>" muted loop playsinline preload="none" aria-hidden="true"></video>
<?php endif; ?>
<div class="wp-block-group fs-hero__content is-layout-flow wp-block-group-is-layout-flow">
<h1 class="wp-block-heading fs-hero__title"><?php echo self::html( $s['titulo'] ); ?></h1>
<p class="fs-hero__text"><?php echo self::html( $s['texto'] ); ?></p>
<?php echo self::boton( 'fs-hero', $s['boton_texto'], $s['boton_enlace'] ); ?>
<p class="fs-hero__clients"><?php echo self::txt( $s['clientes'] ); ?></p>
<div class="wp-block-group fs-hero__logos is-layout-flow wp-block-group-is-layout-flow">
<?php foreach ( (array) $s['logos'] as $l ) : ?>
<?php echo self::figura( 'fs-hero__logo fs-hero__logo--' . sanitize_html_class( trim( (string) ( $l['clase'] ?? '' ) ) ?: 'auto' ), $l['logo'] ?? array(), $l['nombre'] ?? '' ); ?>
<?php endforeach; ?>
</div>
</div>
</section>
		<?php
	}
}
