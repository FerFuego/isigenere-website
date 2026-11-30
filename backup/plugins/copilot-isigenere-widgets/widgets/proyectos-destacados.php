<?php
/**
 * Proyectos destacados (Home, franja 09: título + carrusel de cards con flechas + botón) — widget de sección. Markup =
 * pattern "proyectos-destacados" + bloque "proyectos-carrusel" de la referencia (tema: assets/css/sections/
 * proyectos-destacados.css + proyectos-carrusel.css; flechas: assets/js/carousel-arrows.js por [data-fs-carousel]).
 * Editable: título, intro, botón y los proyectos del carrusel (el cliente puede agregar, quitar y ordenar).
 * Cuando exista el tipo de contenido "proyecto" (Páginas B) el carrusel puede pasar a leerlos de ahí.
 */

defined( 'ABSPATH' ) || exit;

class FS_Widget_Proyectos_Destacados extends FS_Widget_Base {

	const BANDERAS = array(
		''             => '(sin bandera)',
		'alemania'     => 'Alemania',
		'chile'        => 'Chile',
		'colombia'     => 'Colombia',
		'ecuador'      => 'Ecuador',
		'espana'       => 'España',
		'francia'      => 'Francia',
		'israel'       => 'Israel',
		'kenia'        => 'Kenia',
		'paises-bajos' => 'Países Bajos',
		'portugal'     => 'Portugal',
		'seychelles'   => 'Seychelles',
		'usa'          => 'Estados Unidos',
	);

	public function get_name() {
		return 'fs-proyectos-destacados';
	}

	public function get_title() {
		return 'Proyectos destacados (carrusel)';
	}

	public function get_icon() {
		return 'eicon-slider-push';
	}

	public static function editable(): array {
		return array(
			'titulo',
			'intro',
			'proyectos' => array( 'campos' => array( 'foto', 'bandera', 'etiqueta', 'titulo', 'anio', 'tipo', 'uso', 'potencia', 'unidad', 'enlace' ), 'filas' => 'libres' ),
			'boton_texto',
			'boton_enlace',
		);
	}

	protected function register_controls() {
		$this->campos(
			array(
				'titulo'       => array( 'html', 'Título' ),
				'intro'        => array( 'html', 'Introducción' ),
				'proyectos'    => array(
					'lista',
					'Proyectos',
					array(
						'foto'     => array( 'imagen', 'Foto' ),
						'bandera'  => array( 'select', 'Bandera', self::BANDERAS ),
						'etiqueta' => array( 'text', 'Etiqueta' ),
						'titulo'   => array( 'text', 'Título' ),
						'anio'     => array( 'text', 'Año' ),
						'tipo'     => array( 'text', 'Tipo de cuerpo de agua' ),
						'uso'      => array( 'text', 'Uso' ),
						'potencia' => array( 'text', 'Potencia (número; se anima)' ),
						'unidad'   => array( 'text', 'Unidad' ),
						'enlace'   => array( 'enlace', 'Enlace "Ver caso"' ),
					),
					'{{{ titulo }}}',
				),
				'boton_texto'  => array( 'text', 'Botón: texto' ),
				'boton_enlace' => array( 'enlace', 'Botón: enlace' ),
			)
		);
	}

	protected function render() {
		$s     = $this->get_settings_for_display();
		$lang  = function_exists( 'fs_idioma_actual' ) ? fs_idioma_actual() : 'es';
		$is_en = ( 'en' === $lang );
		$tr    = static fn( $v ) => function_exists( 'fs_proy_traducir_meta' ) ? fs_proy_traducir_meta( (string) $v, $lang ) : (string) $v;
		?>
<section class="wp-block-group alignfull fs-section fs-proyectos is-layout-flow wp-block-group-is-layout-flow">
<h2 class="wp-block-heading fs-proyectos__title"><?php echo self::html( $s['titulo'] ); ?></h2>
<p class="fs-proyectos__intro"><?php echo self::html( $s['intro'] ); ?></p>
<div class="fs-pcar wp-block-copilot-web-isigenere-proyectos-carrusel" data-fs-carousel="">
	<button type="button" class="fs-pcar__prev" data-prev aria-label="<?php echo esc_attr( $is_en ? 'Previous projects' : 'Proyectos anteriores' ); ?>"><img decoding="async" src="<?php echo self::tema( 'assets/icons/flecha-izq.svg' ); ?>" width="40" height="38" alt=""></button>
	<div class="fs-pcar__track" data-track>
		<?php foreach ( (array) $s['proyectos'] as $p ) : ?>
			<article class="fs-pcar__card">
				<div class="fs-pcar__foto">
					<img src="<?php echo self::src( $p['foto'] ?? array() ); ?>" alt="" loading="lazy">
				</div>
				<div class="fs-pcar__chips">
					<?php if ( ! empty( $p['bandera'] ) && isset( self::BANDERAS[ $p['bandera'] ] ) ) : ?>
						<img class="fs-pcar__flag" src="<?php echo self::tema( 'assets/icons/banderas/' . $p['bandera'] . '.svg' ); ?>" width="29" height="29" alt="">
					<?php endif; ?>
					<?php if ( ! empty( $p['etiqueta'] ) ) : ?>
						<span class="fs-pcar__tag"><?php echo self::txt( $tr( $p['etiqueta'] ) ); ?></span>
					<?php endif; ?>
				</div>
				<h3 class="fs-pcar__title"><?php echo str_replace( '-', '&#45;', self::txt( $p['titulo'] ?? '' ) ); ?></h3>
				<p class="fs-pcar__meta"><?php echo self::txt( $p['anio'] ?? '' ); ?><br><?php echo self::txt( $tr( $p['tipo'] ?? '' ) ); ?><br><?php echo self::txt( $tr( $p['uso'] ?? '' ) ); ?></p>
				<?php if ( ! empty( $p['potencia'] ) ) : ?>
					<p class="fs-pcar__power"><span><?php echo self::txt( $p['potencia'] ); ?></span> <?php echo self::txt( $p['unidad'] ?? '' ); ?></p>
				<?php endif; ?>
				<a class="fs-pcar__link" href="<?php echo self::href( $p['enlace'] ?? '' ); ?>" aria-label="<?php echo esc_attr( ( $is_en ? 'See project: ' : 'Ver caso: ' ) . ( $p['titulo'] ?? '' ) ); ?>"><img decoding="async" src="<?php echo self::tema( 'assets/icons/ver-caso.svg' ); ?>" width="112" height="14" alt=""><span class="fs-pcar__link-txt" aria-hidden="true"><?php echo esc_html( $is_en ? 'See project →' : 'Ver caso →' ); ?></span></a>
			</article>
		<?php endforeach; ?>
	</div>
	<button type="button" class="fs-pcar__next" data-next aria-label="<?php echo esc_attr( $is_en ? 'More projects' : 'Más proyectos' ); ?>"><img decoding="async" src="<?php echo self::tema( 'assets/icons/flecha-der.svg' ); ?>" width="40" height="38" alt=""></button>
</div>
<?php echo self::boton( 'fs-proyectos', $s['boton_texto'], $s['boton_enlace'] ); ?>
</section>
		<?php
	}
}
