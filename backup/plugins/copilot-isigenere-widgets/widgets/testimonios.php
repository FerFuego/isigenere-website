<?php
/**
 * Testimonios y certificaciones (Home, franja 10) — widget de sección. Markup = pattern "testimonios" + bloque
 * "testimonios-carrusel" de la referencia (tema: assets/css/sections/testimonios.css + testimonios-carrusel.css;
 * flechas: carousel-arrows.js). Editable: título, intro, testimonios (agregar/quitar/ordenar), título y logos de
 * certificaciones (el tamaño de cada logo es diseño).
 */

defined( 'ABSPATH' ) || exit;

class FS_Widget_Testimonios extends FS_Widget_Base {

	public function get_name() {
		return 'fs-testimonios';
	}

	public function get_title() {
		return 'Testimonios y certificaciones';
	}

	public function get_icon() {
		return 'eicon-testimonial-carousel';
	}

	public static function editable(): array {
		return array(
			'titulo',
			'intro',
			'testimonios'    => array( 'campos' => array( 'cita', 'nombre', 'cargo', 'empresa', 'enlace' ), 'filas' => 'libres' ),
			'cert_titulo',
			'certificaciones' => array( 'campos' => array( 'logo', 'nombre' ), 'filas' => 'libres' ),
		);
	}

	protected function register_controls() {
		$this->campos(
			array(
				'titulo'          => array( 'html', 'Título' ),
				'intro'           => array( 'html', 'Introducción' ),
				'testimonios'     => array(
					'lista',
					'Testimonios',
					array(
						'cita'    => array( 'html', 'Cita (con comillas)' ),
						'nombre'  => array( 'text', 'Nombre' ),
						'cargo'   => array( 'text', 'Cargo' ),
						'empresa' => array( 'text', 'Empresa' ),
						'enlace'  => array( 'enlace', 'Web de la empresa (opcional)' ),
					),
					'{{{ nombre }}}',
				),
				'cert_titulo'     => array( 'text', 'Certificaciones: título' ),
				'certificaciones' => array(
					'lista',
					'Certificaciones',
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
<section class="wp-block-group alignfull fs-section fs-testimonios is-layout-flow wp-block-group-is-layout-flow">
<h2 class="wp-block-heading fs-testimonios__title"><?php echo self::html( $s['titulo'] ); ?></h2>
<p class="fs-testimonios__intro"><?php echo self::html( $s['intro'] ); ?></p>
<div class="fs-tcar wp-block-copilot-web-isigenere-testimonios-carrusel" data-fs-carousel="">
	<button type="button" class="fs-tcar__prev" data-prev aria-label="Testimonios anteriores"><img decoding="async" src="<?php echo self::tema( 'assets/icons/flecha-izq.svg' ); ?>" width="40" height="38" alt=""></button>
	<div class="fs-tcar__track" data-track>
		<?php foreach ( (array) $s['testimonios'] as $t ) : ?>
			<figure class="fs-tcar__card">
				<blockquote class="fs-tcar__quote"><?php echo self::html( $t['cita'] ?? '' ); ?></blockquote>
				<figcaption class="fs-tcar__autor">
					<span><?php echo self::txt( $t['nombre'] ?? '' ); ?></span>
					<?php if ( ! empty( $t['cargo'] ) ) : ?>
						<span><?php echo self::txt( $t['cargo'] ); ?></span>
					<?php endif; ?>
					<?php if ( ! empty( $t['empresa'] ) ) : ?>
						<?php if ( self::href( $t['enlace'] ?? '' ) ) : ?>
							<a class="fs-tcar__empresa" href="<?php echo self::href( $t['enlace'] ); ?>" target="_blank" rel="noopener"><?php echo self::txt( $t['empresa'] ); ?></a>
						<?php else : ?>
							<span class="fs-tcar__empresa"><?php echo self::txt( $t['empresa'] ); ?></span>
						<?php endif; ?>
					<?php endif; ?>
				</figcaption>
			</figure>
		<?php endforeach; ?>
	</div>
	<button type="button" class="fs-tcar__next" data-next aria-label="Más testimonios"><img decoding="async" src="<?php echo self::tema( 'assets/icons/flecha-der.svg' ); ?>" width="40" height="38" alt=""></button>
</div>
<div class="wp-block-group fs-certificaciones is-layout-flow wp-block-group-is-layout-flow">
<h3 class="wp-block-heading fs-certificaciones__title"><?php echo self::txt( $s['cert_titulo'] ); ?></h3>
<?php // Logos en movimiento continuo, como los de clientes de Compañía (ISE-043): misma cinta (.fs-emp-marquee), dos mitades iguales ?>
<div class="fs-emp-marquee fs-cert-marquee fs-no-reveal" style="--d:30s">
	<div class="fs-emp-marquee__track">
		<?php foreach ( array( false, true ) as $fs_copia ) : ?>
			<div class="fs-emp-marquee__half"<?php echo $fs_copia ? ' aria-hidden="true"' : ''; ?>>
				<?php foreach ( (array) $s['certificaciones'] as $c ) : ?>
					<?php echo self::figura( 'fs-certificaciones__logo fs-certificaciones__logo--' . ( ! empty( $c['clase'] ) ? $c['clase'] : 'auto' ), $c['logo'] ?? array(), $fs_copia ? '' : ( $c['nombre'] ?? '' ) ); ?>
				<?php endforeach; ?>
			</div>
		<?php endforeach; ?>
	</div>
</div>
</div>
</section>
		<?php
	}
}
