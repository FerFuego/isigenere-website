<?php
/**
 * Compañía · sección "emp-mvv" — widget de sección por plantilla (FS_Widget_Plantilla, DECISIONS ISE-030).
 * Markup = HTML renderizado de la referencia (http://localhost:8080/compania/), generado con
 * SKILL-WORDPRESS-ELEMENTOR/figma-to-elementor/scripts/seccion-a-widget.mjs; CSS: assets/css/sections/emp-mvv.css y
 * emp-bloque-mvv.css del tema. El contenido vive en elementor/paginas/compania.json (y después en la base).
 *
 * Listas libres (pedido de la clienta, 2026-12-14): las tarjetas de cada pestaña (Misión 4, Visión 4, Valores 6) son una
 * lista por pestaña con ícono (a elegir de un juego fijo), título y texto; se pueden añadir, quitar y reordenar. Las 3
 * pestañas siguen fijas (cada una está enlazada con su panel por id y aria). Antes las tarjetas eran 28 campos sueltos
 * (tabs_card_title…_14 / tabs_card_text…_14): fs_emp_mvv_migrar() los pasa a las listas una vez, y render() los sigue
 * leyendo si una página (o una revisión restaurada) todavía no tiene las listas.
 */

defined( 'ABSPATH' ) || exit;

require_once FS_WIDGETS_DIR . '/includes/widget-plantilla.php';

class FS_Widget_Emp_Mvv extends FS_Widget_Plantilla {

	/** Lista de tarjetas de cada pestaña (1 Misión, 2 Visión, 3 Valores). */
	const PANELES = array( 1 => 'mision_cards', 2 => 'vision_cards', 3 => 'valores_cards' );

	/** Formato anterior: números de campo tabs_card_*_N de cada panel y el ícono que tenía cada tarjeta. */
	const LEGADO = array(
		1 => array( 1 => 'lapiz', 2 => 'escudo', 3 => 'documento', 4 => 'personas' ),
		2 => array( 5 => 'globo', 6 => 'medalla', 7 => 'enlace', 8 => 'bombilla' ),
		3 => array( 9 => 'bombilla', 10 => 'escudo', 11 => 'check', 12 => 'enlace', 13 => 'personas', 14 => 'hoja' ),
	);

	/** Íconos (26×26, trazo verde): los trazados de Figma de las 14 tarjetas originales. */
	const ICONOS = array(
		'lapiz' => array(
			'M4.33301 21.6665H21.6663',
			'M7.58301 17.3335L17.333 7.5835L20.583 10.8335L10.833 20.5835H7.58301V17.3335Z',
		),
		'escudo' => array(
			'M13.0003 3.25L20.5837 6.5V13C20.5837 17.3333 17.3337 20.5833 13.0003 21.6667C8.66699 20.5833 5.41699 17.3333 5.41699 13V6.5L13.0003 3.25Z',
			'M9.75 13.0002L11.9167 15.1668L16.25 10.8335',
		),
		'documento' => array(
			'M15.167 3.25H7.58366C7.00902 3.25 6.45792 3.47827 6.05159 3.8846C5.64527 4.29093 5.41699 4.84203 5.41699 5.41667V20.5833C5.41699 21.158 5.64527 21.7091 6.05159 22.1154C6.45792 22.5217 7.00902 22.75 7.58366 22.75H18.417C18.9916 22.75 19.5427 22.5217 19.9491 22.1154C20.3554 21.7091 20.5837 21.158 20.5837 20.5833V8.66667L15.167 3.25Z',
			'M15.167 3.25V8.66667H20.5837',
			'M9.75 14.0835H16.25M9.75 18.4168H14.0833',
		),
		'personas' => array(
			'M9.75 11.9165C11.5449 11.9165 13 10.4614 13 8.6665C13 6.87158 11.5449 5.4165 9.75 5.4165C7.95507 5.4165 6.5 6.87158 6.5 8.6665C6.5 10.4614 7.95507 11.9165 9.75 11.9165Z',
			'M3.25 21.6665C3.25 19.9426 3.93482 18.2893 5.15381 17.0703C6.37279 15.8513 8.02609 15.1665 9.75 15.1665C11.4739 15.1665 13.1272 15.8513 14.3462 17.0703C15.5652 18.2893 16.25 19.9426 16.25 21.6665',
			'M17.333 6.5C18.195 6.5 19.0216 6.84241 19.6311 7.4519C20.2406 8.0614 20.583 8.88805 20.583 9.75C20.583 10.612 20.2406 11.4386 19.6311 12.0481C19.0216 12.6576 18.195 13 17.333 13',
			'M19.4997 21.6668C19.3629 19.9971 18.5867 18.4448 17.333 17.3335',
		),
		'globo' => array(
			'M13 22.75C18.3848 22.75 22.75 18.3848 22.75 13C22.75 7.61522 18.3848 3.25 13 3.25C7.61522 3.25 3.25 7.61522 3.25 13C3.25 18.3848 7.61522 22.75 13 22.75Z',
			'M3.25 13H22.75',
			'M16.25 13C16.25 9.48398 15.1096 6.06281 13 3.25C10.8904 6.06281 9.75 9.48398 9.75 13C9.75 16.516 10.8904 19.9372 13 22.75C15.1096 19.9372 16.25 16.516 16.25 13Z',
		),
		'medalla' => array(
			'M13 16.25C16.5899 16.25 19.5 13.3399 19.5 9.75C19.5 6.16015 16.5899 3.25 13 3.25C9.41015 3.25 6.5 6.16015 6.5 9.75C6.5 13.3399 9.41015 16.25 13 16.25Z',
			'M9.74967 15.167L7.58301 22.7503L12.9997 19.5003L18.4163 22.7503L16.2497 15.167',
		),
		'enlace' => array(
			'M10.833 14.0833C11.8455 15.0758 13.2068 15.6317 14.6247 15.6317C16.0425 15.6317 17.4038 15.0758 18.4163 14.0833L20.583 11.9167C21.3653 10.8736 21.7451 9.58329 21.6527 8.28269C21.5603 6.9821 21.0018 5.75849 20.0798 4.83651C19.1579 3.91453 17.9343 3.35606 16.6337 3.26363C15.3331 3.1712 14.0428 3.55102 12.9997 4.33334L11.9163 5.41667',
			'M15.1663 11.9166C14.1538 10.9241 12.7925 10.3682 11.3747 10.3682C9.95685 10.3682 8.59555 10.9241 7.58302 11.9166L5.41635 14.0832C4.63402 15.1263 4.25421 16.4166 4.34664 17.7172C4.43907 19.0178 4.99754 20.2414 5.91952 21.1634C6.8415 22.0854 8.06511 22.6438 9.3657 22.7363C10.6663 22.8287 11.9566 22.4489 12.9997 21.6666L14.083 20.5832',
		),
		'bombilla' => array(
			'M9.75 19.5H16.25',
			'M10.833 22.75H15.1663',
			'M12.9998 3.25C11.6321 3.31959 10.3214 3.81934 9.2546 4.67796C8.1878 5.53657 7.41943 6.71018 7.05911 8.03134C6.6988 9.35249 6.76495 10.7537 7.24813 12.035C7.7313 13.3164 8.60682 14.4124 9.74976 15.1667V18.4167H16.2498V15.1667C17.3927 14.4124 18.2682 13.3164 18.7514 12.035C19.2346 10.7537 19.3007 9.35249 18.9404 8.03134C18.5801 6.71018 17.8117 5.53657 16.7449 4.67796C15.6781 3.81934 14.3674 3.31959 12.9998 3.25Z',
		),
		'check' => array(
			'M13 22.75C18.3848 22.75 22.75 18.3848 22.75 13C22.75 7.61522 18.3848 3.25 13 3.25C7.61522 3.25 3.25 7.61522 3.25 13C3.25 18.3848 7.61522 22.75 13 22.75Z',
			'M8.66699 13L11.917 16.25L17.3337 9.75',
		),
		'hoja' => array(
			'M4.33301 21.6663C4.33301 11.9163 11.9163 4.33301 21.6663 4.33301C21.6663 14.083 14.083 21.6663 4.33301 21.6663Z',
			'M4.33301 21.6663C8.66634 17.333 12.9997 15.1663 17.333 14.083',
		),
	);

	public function get_name() {
		return 'fs-emp-mvv';
	}

	public function get_title() {
		return 'Compañía · emp-mvv';
	}

	protected static function listas_libres(): array {
		return array_values( self::PANELES );
	}

	protected static function opciones_iconos(): array {
		return array(
				'lapiz' => 'Lápiz',
				'escudo' => 'Escudo con check',
				'documento' => 'Documento',
				'personas' => 'Personas',
				'globo' => 'Globo',
				'medalla' => 'Medalla',
				'enlace' => 'Enlace',
				'bombilla' => 'Bombilla',
				'check' => 'Círculo con check',
				'hoja' => 'Hoja',
		);
	}

	protected static function definicion(): array {
		return array(
			'mvv_title' => array( 'html', 'Mvv título' ),
			'tabs_tab_filas' => array( 'lista', 'Pestañas pestaña (lista)', array(
				'tabs_tab_atributos' => array( 'diseno', 'Pestañas pestaña atributos (diseño)' ),
				'tabs_tab' => array( 'text', 'Pestañas pestaña' ),
			), '{{{ tabs_tab }}}' ),
			'tabs_lead' => array( 'text', 'Misión: bajada' ),
			'mision_cards' => array( 'lista', 'Misión: tarjetas', array(
				'icono'  => array( 'select', 'Ícono', self::opciones_iconos() ),
				'titulo' => array( 'text', 'Título' ),
				'texto'  => array( 'text', 'Texto' ),
			), '{{{ titulo }}}' ),
			'tabs_lead_2' => array( 'text', 'Visión: bajada' ),
			'vision_cards' => array( 'lista', 'Visión: tarjetas', array(
				'icono'  => array( 'select', 'Ícono', self::opciones_iconos() ),
				'titulo' => array( 'text', 'Título' ),
				'texto'  => array( 'text', 'Texto' ),
			), '{{{ titulo }}}' ),
			'tabs_lead_3' => array( 'text', 'Valores: bajada' ),
			'valores_cards' => array( 'lista', 'Valores: tarjetas', array(
				'icono'  => array( 'select', 'Ícono', self::opciones_iconos() ),
				'titulo' => array( 'text', 'Título' ),
				'texto'  => array( 'text', 'Texto' ),
			), '{{{ titulo }}}' ),
		);
	}

	/** Tarjetas del formato anterior (campos sueltos) como filas de la lista del panel $n. */
	public static function filas_legado( array $s, int $n ): array {
		$filas = array();
		foreach ( self::LEGADO[ $n ] as $i => $icono ) {
			$suf = 1 === $i ? '' : '_' . $i;
			if ( ! isset( $s[ 'tabs_card_title' . $suf ] ) && ! isset( $s[ 'tabs_card_text' . $suf ] ) ) {
				continue;
			}
			$filas[] = array(
				'_id'    => substr( md5( 'fs-emp-mvv-' . $i ), 0, 7 ),
				'icono'  => $icono,
				'titulo' => (string) ( $s[ 'tabs_card_title' . $suf ] ?? '' ),
				'texto'  => (string) ( $s[ 'tabs_card_text' . $suf ] ?? '' ),
			);
		}
		return $filas;
	}

	/** SVG del ícono; sin elegir (fila nueva) = círculo con check. Misión dibuja con trazo 1.5, Visión y Valores 1.73. */
	protected static function svg( $icono, int $n ): string {
		$icono = isset( self::ICONOS[ $icono ] ) ? $icono : 'check';
		$trazo = 1 === $n ? '1.5' : '1.73333';
		$out   = '<svg aria-hidden="true" focusable="false" width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">';
		foreach ( self::ICONOS[ $icono ] as $d ) {
			$out .= '<path d="' . esc_attr( $d ) . '" stroke="#57A232" stroke-width="' . $trazo . '" stroke-linecap="round" stroke-linejoin="round"/>';
		}
		return $out . '</svg>';
	}

	protected function render() {
		$s   = $this->get_settings_for_display();
		$raw = (array) $this->get_data( 'settings' );
		foreach ( self::PANELES as $n => $key ) {
			$filas = array_key_exists( $key, $raw ) ? (array) ( $s[ $key ] ?? array() ) : self::filas_legado( $raw, $n );
			foreach ( $filas as $j => $f ) {
				$f              = (array) $f;
				$f['icono_svg'] = self::svg( $f['icono'] ?? '', $n );
				$filas[ $j ]    = $f;
			}
			$s[ $key ] = $filas;
		}
		$tpl = preg_replace_callback(
			'/\{\{#(\w+)\}\}(.*?)\{\{,\}\}(.*?)\{\{\/\1\}\}/s',
			static function ( $m ) use ( $s ) {
				$filas = array();
				foreach ( (array) ( $s[ $m[1] ] ?? array() ) as $fila ) {
					$filas[] = self::llenar( $m[2], (array) $fila );
				}
				return implode( $m[3], $filas );
			},
			static::plantilla()
		);
		echo self::llenar( $tpl, $s ); // phpcs:ignore WordPress.Security.EscapeOutput -- la plantilla escapa cada valor
	}

	protected static function plantilla(): string {
		return <<<'FS_PLANTILLA'
<section class="wp-block-group alignfull fs-section fs-emp-mvv is-layout-flow wp-block-group-is-layout-flow">
<h2 class="wp-block-heading fs-emp-mvv__title">{{h:mvv_title}}</h2>


<div class="fs-emp-tabs wp-block-copilot-web-isigenere-emp-mvv" data-fs-emp-tabs>
	<div class="fs-emp-tabs__list" role="tablist">
					{{#tabs_tab_filas}}<button{{d:tabs_tab_atributos}}>{{t:tabs_tab}}</button>{{,}}
					{{/tabs_tab_filas}}
			</div>
			<div class="fs-emp-tabs__panel fs-emp-tabs__panel--1" role="tabpanel" id="fs-emp-mvv-1-panel-0" aria-labelledby="fs-emp-mvv-1-tab-0">
			<p class="fs-emp-tabs__lead">{{t:tabs_lead}}</p>
			<div class="fs-emp-tabs__cards">
					{{#mision_cards}}<div class="fs-emp-tabs__card">
						<span class="fs-emp-tabs__icon">{{d:icono_svg}}</span>
						<h3 class="fs-emp-tabs__card-title">{{t:titulo}}</h3>
						<p class="fs-emp-tabs__card-text">{{t:texto}}</p>
					</div>{{,}}
					{{/mision_cards}}
			</div>
		</div>
			<div class="fs-emp-tabs__panel fs-emp-tabs__panel--2" role="tabpanel" id="fs-emp-mvv-1-panel-1" aria-labelledby="fs-emp-mvv-1-tab-1" hidden>
			<p class="fs-emp-tabs__lead">{{t:tabs_lead_2}}</p>
			<div class="fs-emp-tabs__cards">
					{{#vision_cards}}<div class="fs-emp-tabs__card">
						<span class="fs-emp-tabs__icon">{{d:icono_svg}}</span>
						<h3 class="fs-emp-tabs__card-title">{{t:titulo}}</h3>
						<p class="fs-emp-tabs__card-text">{{t:texto}}</p>
					</div>{{,}}
					{{/vision_cards}}
			</div>
		</div>
			<div class="fs-emp-tabs__panel fs-emp-tabs__panel--3" role="tabpanel" id="fs-emp-mvv-1-panel-2" aria-labelledby="fs-emp-mvv-1-tab-2" hidden>
			<p class="fs-emp-tabs__lead">{{t:tabs_lead_3}}</p>
			<div class="fs-emp-tabs__cards">
					{{#valores_cards}}<div class="fs-emp-tabs__card">
						<span class="fs-emp-tabs__icon">{{d:icono_svg}}</span>
						<h3 class="fs-emp-tabs__card-title">{{t:titulo}}</h3>
						<p class="fs-emp-tabs__card-text">{{t:texto}}</p>
					</div>{{,}}
					{{/valores_cards}}
			</div>
		</div>
	</div>
</section>
FS_PLANTILLA;
	}
}

/**
 * Migración única (2026-12-14): en las páginas publicadas con este widget (Compañía ES y EN), pasa los 28 campos sueltos
 * de tarjetas a las 3 listas. No toca las revisiones (render() las sigue entendiendo) ni borra los campos viejos.
 */
function fs_emp_mvv_migrar() {
	if ( get_option( 'fs_emp_mvv_listas_v1' ) ) {
		return;
	}
	global $wpdb;
	$ids = $wpdb->get_col(
		"SELECT p.ID FROM {$wpdb->posts} p JOIN {$wpdb->postmeta} m ON m.post_id = p.ID AND m.meta_key = '_elementor_data'
		WHERE p.post_type <> 'revision' AND m.meta_value LIKE '%fs-emp-mvv%'"
	);
	$walk = static function ( array &$els ) use ( &$walk ) {
		$cambio = false;
		foreach ( $els as &$el ) {
			if ( 'fs-emp-mvv' === ( $el['widgetType'] ?? '' ) ) {
				foreach ( FS_Widget_Emp_Mvv::PANELES as $n => $key ) {
					if ( ! array_key_exists( $key, (array) ( $el['settings'] ?? array() ) ) ) {
						$el['settings'][ $key ] = FS_Widget_Emp_Mvv::filas_legado( (array) ( $el['settings'] ?? array() ), $n );
						$cambio                 = true;
					}
				}
			}
			if ( ! empty( $el['elements'] ) && is_array( $el['elements'] ) ) {
				$cambio = $walk( $el['elements'] ) || $cambio;
			}
		}
		return $cambio;
	};
	foreach ( $ids as $id ) {
		$data = json_decode( (string) get_post_meta( $id, '_elementor_data', true ), true );
		if ( is_array( $data ) && $walk( $data ) ) {
			update_post_meta( $id, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
			delete_post_meta( $id, '_elementor_element_cache' );
		}
	}
	update_option( 'fs_emp_mvv_listas_v1', gmdate( 'c' ), false );
}
// Este archivo se carga en elementor/widgets/register (después de init): la migración corre ahí, una sola vez.
fs_emp_mvv_migrar();
