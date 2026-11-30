<?php
/**
 * Apoyo Institucional — "Proyectos financiados" (Figma 1131:31344 / mobile 1131:45244; título 1131:31514, bajada
 * 1131:31513, proyectos 1131:31515) — widget de sección. Markup = pattern "apo-proyectos" + bloque "apo-proyectos" de la
 * referencia (tema: assets/css/sections/apo-proyectos-bloque.css + apo-proyectos.css; animación: assets/js/apo/anim.js).
 * Editable: título, bajada y cada proyecto (organismo, logo y texto legal); el cliente agrega, quita y ordena proyectos.
 * Los logos y su caja por organismo vienen del tema (inc/apo.php: fs_apo_logos()).
 */

defined( 'ABSPATH' ) || exit;

class FS_Widget_Apo_Proyectos extends FS_Widget_Base {

	public function get_name() {
		return 'fs-apo-proyectos';
	}

	public function get_title() {
		return 'Apoyo Institucional: proyectos financiados';
	}

	public function get_icon() {
		return 'eicon-gallery-grid';
	}

	public static function editable(): array {
		return array(
			'titulo',
			'texto',
			'proyectos' => array( 'campos' => array( 'organismo', 'logo', 'texto' ), 'filas' => 'libres' ),
		);
	}

	/** Organismos del desplegable (clave => etiqueta). */
	private static function organismos(): array {
		$out = array();
		foreach ( function_exists( 'fs_apo_logos' ) ? fs_apo_logos() : array() as $key => $logo ) {
			$out[ $key ] = $logo['label'];
		}
		return $out;
	}

	protected function register_controls() {
		$this->campos(
			array(
				'titulo'    => array( 'html', 'Título' ),
				'texto'     => array( 'html', 'Bajada' ),
				'proyectos' => array(
					'lista',
					'Proyectos financiados',
					array(
						'organismo' => array( 'select', 'Organismo (logo)', self::organismos() ),
						'logo'      => array( 'imagen', 'Logo (vacío = el del organismo)' ),
						'texto'     => array( 'html', 'Texto legal' ),
					),
					'{{{ organismo }}}',
				),
			)
		);
	}

	protected function render() {
		$s     = $this->get_settings_for_display();
		$logos = function_exists( 'fs_apo_logos' ) ? fs_apo_logos() : array();
		?>
<section class="wp-block-group alignfull fs-section fs-apo-proyectos is-layout-flow wp-block-group-is-layout-flow">
<h1 class="wp-block-heading fs-apo-proyectos__title"><?php echo self::html( $s['titulo'] ); ?></h1>
<p class="fs-apo-proyectos__text"><?php echo self::html( $s['texto'] ); ?></p>
<div class="fs-apo-proy wp-block-copilot-web-isigenere-apo-proyectos">
		<?php
		foreach ( (array) $s['proyectos'] as $p ) :
			$key = (string) ( $p['organismo'] ?? 'gva-ivace-ue' );
			if ( ! isset( $logos[ $key ] ) ) {
				$key = 'gva-ivace-ue';
			}
			$alt   = $logos[ $key ]['alt'] ?? '';
			$clase = 'fs-apo-proy__logo fs-apo-proy__logo--' . $key;
			$src   = ! empty( $p['logo']['url'] ) ? $p['logo']['url'] : ( function_exists( 'fs_apo_logo_uri' ) ? fs_apo_logo_uri( $key ) : '' );
			?>
	<div class="fs-apo-proy__item">
		<img decoding="async" class="<?php echo esc_attr( $clase ); ?>" src="<?php echo esc_url( $src ); ?>" alt="<?php echo esc_attr( $alt ); ?>" loading="lazy">
		<p class="fs-apo-proy__text"><?php echo wp_kses_post( $p['texto'] ?? '' ); ?></p>
	</div>
		<?php endforeach; ?>
</div>
</section>
		<?php
	}
}
