<?php
/**
 * Contacto — "Nuestras oficinas" (Figma 1131:35541; estado Madrid 1131:35844; mobile 1131:44298) — widget de sección.
 * Markup = pattern "cto-oficinas" de la referencia (tema: assets/css/sections/cto-oficinas.css; pestañas:
 * assets/js/cto/oficinas.js — el nombre de cada oficina es su pestaña).
 * Editable: título y cada oficina (nombre, mapa, rótulo, dirección y texto del enlace); el cliente agrega, quita y ordena oficinas.
 * Mapa: Google Maps embebido con la dirección de la oficina + link "Cómo llegar" / "Get directions" (ISE-042; Figma no tiene el mapa real).
 * La imagen del mapa solo se usa si la oficina no tiene dirección.
 */

defined( 'ABSPATH' ) || exit;

class FS_Widget_Cto_Oficinas extends FS_Widget_Base {

	public function get_name() {
		return 'fs-cto-oficinas';
	}

	public function get_title() {
		return 'Contacto: nuestras oficinas';
	}

	public function get_icon() {
		return 'eicon-tabs';
	}

	public static function editable(): array {
		return array(
			'titulo',
			'como_llegar_texto',
			'oficinas' => array( 'campos' => array( 'nombre', 'mapa', 'mapa_alt', 'etiqueta', 'direccion', 'mapa_busqueda' ), 'filas' => 'libres' ),
		);
	}

	protected function register_controls() {
		$this->campos(
			array(
				'titulo'            => array( 'html', 'Título' ),
				'como_llegar_texto' => array( 'text', 'Enlace del mapa (ej. Cómo llegar → / Get directions →)' ),
				'oficinas'          => array(
					'lista',
					'Oficinas',
					array(
						'nombre'        => array( 'text', 'Nombre (pestaña)' ),
						'mapa'          => array( 'imagen', 'Mapa (imagen: solo si no hay dirección; con dirección va Google Maps)' ),
						'mapa_alt'      => array( 'text', 'Mapa: texto alternativo' ),
						'etiqueta'      => array( 'text', 'Rótulo' ),
						'direccion'     => array( 'html', 'Dirección' ),
						'mapa_busqueda' => array( 'text', 'Dirección para Google Maps (opcional: si Google muestra otra empresa, poner solo calle, número, CP y ciudad)' ),
					),
					'{{{ nombre }}}',
				),
			)
		);
	}

	/** Dirección en una línea para buscarla en Google Maps (los <br> pasan a comas). */
	private static function consulta_mapa( $direccion ): string {
		$txt = wp_strip_all_tags( preg_replace( '/<br\s*\/?>/i', ', ', (string) $direccion ) );
		return trim( preg_replace( '/\s+/', ' ', html_entity_decode( $txt, ENT_QUOTES, 'UTF-8' ) ) );
	}

	protected function render() {
		$s       = $this->get_settings_for_display();
		$is_en   = ( 'en' === ( function_exists( 'fs_idioma_actual' ) ? fs_idioma_actual() : 'es' ) );
		$txt_map = trim( (string) ( $s['como_llegar_texto'] ?? '' ) );
		if ( '' === $txt_map ) {
			$txt_map = $is_en ? 'Get directions →' : 'Cómo llegar →';
		} elseif ( false === strpos( $txt_map, '→' ) ) {
			$txt_map .= ' →';
		}
		?>
<section class="wp-block-group alignfull fs-section fs-cto-oficinas is-layout-flow wp-block-group-is-layout-flow">
<div class="wp-block-group fs-cto-oficinas__caja is-layout-flow wp-block-group-is-layout-flow">
<h2 class="wp-block-heading fs-cto-oficinas__title"><?php echo self::html( $s['titulo'] ); ?></h2>
		<?php foreach ( (array) $s['oficinas'] as $o ) : ?>
<div class="wp-block-group fs-cto-oficinas__oficina is-layout-flow wp-block-group-is-layout-flow">
<p class="fs-cto-oficinas__nombre"><?php echo self::txt( $o['nombre'] ?? '' ); ?></p>
<?php $fs_q = trim( (string) ( $o['mapa_busqueda'] ?? '' ) ) ?: self::consulta_mapa( $o['direccion'] ?? '' ); // ISE-043: la búsqueda propia gana ?>
<?php if ( $fs_q ) : ?>
<?php $fs_ofi_nombre = wp_strip_all_tags( (string) ( $o['nombre'] ?? '' ) ); $fs_map_title = $is_en ? 'Map: ' . $fs_ofi_nombre . ' office' : 'Mapa: oficina de ' . $fs_ofi_nombre; ?>
<figure class="wp-block-image fs-cto-oficinas__mapa fs-cto-oficinas__mapa--gmaps"><iframe src="<?php echo esc_url( 'https://maps.google.com/maps?q=' . rawurlencode( $fs_q ) . '&z=15&output=embed' ); ?>" title="<?php echo esc_attr( $fs_map_title ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></figure>
<?php else : ?>
<?php echo self::figura( 'fs-cto-oficinas__mapa', $o['mapa'] ?? '', $o['mapa_alt'] ?? '' ); ?>
<?php endif; ?>
<p class="fs-cto-oficinas__etiqueta"><?php echo self::txt( $o['etiqueta'] ?? '' ); ?></p>
<p class="fs-cto-oficinas__direccion"><?php echo self::html( $o['direccion'] ?? '' ); ?></p>
<?php if ( $fs_q ) : ?>
<p class="fs-cto-oficinas__como"><a href="<?php echo esc_url( 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( $fs_q ) ); ?>" target="_blank" rel="noopener"><?php echo self::txt( $txt_map ); ?></a></p>
<?php endif; ?>
</div>
		<?php endforeach; ?>
</div>
</section>
		<?php
	}
}
