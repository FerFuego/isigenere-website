<?php
/**
 * Widget de sección "por plantilla" (Páginas A: Servicios, Tecnología, Aplicaciones, Compañía — DECISIONS ISE-030).
 *
 * Es la misma receta que los widgets de sección de la Home (ISE-003: el widget imprime el HTML renderizado de la
 * referencia y el CSS de la sección se copia tal cual), pero el markup no se escribe a mano: lo genera
 * `SKILL-WORDPRESS-ELEMENTOR/figma-to-elementor/scripts/seccion-a-widget.mjs` a partir del HTML de la referencia y queda
 * en cada widget como una plantilla con marcadores. Cada widget hijo define dos cosas:
 *   - definicion(): los campos (mismo formato que FS_Widget_Base::campos()); los de tipo 'diseno' (atributos que cambian
 *     de fila en fila: clases de estado, ids de ancla, variables CSS) no los edita el rol Editor.
 *   - plantilla(): el HTML de la sección con marcadores:
 *       {{t:clave}} texto (admite <strong>/<br>) · {{h:clave}} texto con negrita/br/links · {{a:clave}} atributo (alt) · {{src:clave}} imagen
 *       · {{href:clave}} enlace · {{d:clave}} atributos de diseño (crudos, no editables) · {{tema:ruta}} archivo del tema
 *       · {{#lista}} fila {{,}} separador {{/lista}} repeater (las claves de adentro son de la fila).
 * Las listas son de filas fijas (el diseño depende de la cantidad) salvo las que el widget nombre en listas_libres(),
 * cuando su CSS ya no depende de cuántas filas haya; lo editable sale solo de definicion().
 */

defined( 'ABSPATH' ) || exit;

abstract class FS_Widget_Plantilla extends FS_Widget_Base {

	/** Campos: id => [ tipo, etiqueta ] o [ 'lista', etiqueta, [ id => [ tipo, etiqueta ] ], title_field ]. */
	abstract protected static function definicion(): array;

	/** HTML de la sección con marcadores (ver arriba). */
	abstract protected static function plantilla(): string;

	/**
	 * Listas (ids de definicion()) que admiten añadir, quitar y reordenar filas. Una lista entra acá recién cuando el CSS
	 * de la sección funciona con cualquier cantidad de filas y sus campos 'diseno' tienen un valor por defecto.
	 */
	protected static function listas_libres(): array {
		return array();
	}

	public function get_icon() {
		return 'eicon-section';
	}

	public static function editable(): array {
		$out = array();
		foreach ( static::definicion() as $id => $def ) {
			if ( 'lista' === $def[0] ) {
				$campos = array_keys( array_filter( $def[2], static fn( $d ) => 'diseno' !== $d[0] ) );
				if ( $campos ) {
					$out[ $id ] = array( 'campos' => $campos, 'filas' => in_array( $id, static::listas_libres(), true ) ? 'libres' : 'fijas' );
				}
			} elseif ( 'diseno' !== $def[0] ) {
				$out[] = $id;
			}
		}
		return $out;
	}

	protected function register_controls() {
		$this->campos( static::definicion() );
	}

	protected function render() {
		$s   = $this->get_settings_for_display();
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
		$html = self::llenar( $tpl, $s );
		echo preg_replace_callback( '/\{\{tema:([^}]+)\}\}/', static fn( $m ) => self::tema( $m[1] ), $html ); // phpcs:ignore WordPress.Security.EscapeOutput
	}

	/** Reemplaza los marcadores de valores; lo que viene del contenido no puede abrir marcadores nuevos. */
	protected static function llenar( string $tpl, array $v ): string {
		return preg_replace_callback(
			'/\{\{(t|h|a|src|href|d):(\w+)\}\}/',
			static function ( $m ) use ( $v ) {
				$x = $v[ $m[2] ] ?? '';
				switch ( $m[1] ) {
					case 't':
						$out = self::txt( $x );
						break;
					case 'h':
						$out = self::html( $x );
						break;
					case 'a':
						$out = esc_attr( wp_strip_all_tags( (string) $x ) ); // un <br>/<strong> del texto no llega al atributo
						break;
					case 'src':
						$out = self::src( $x );
						break;
					case 'href':
						$out = self::href( $x );
						break;
					default: // 'd': atributos de diseño (solo administradores, nunca el Editor)
						$out = is_string( $x ) ? $x : '';
				}
				return 'd' === $m[1] ? $out : str_replace( '{{', '&#123;&#123;', $out ); // los de diseño pueden traer {{tema:…}}
			},
			$tpl
		);
	}
}
