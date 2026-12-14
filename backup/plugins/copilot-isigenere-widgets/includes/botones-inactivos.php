<?php
/**
 * Botones inactivos (punto 22 de la tabla de Ana): un botón cuyo enlace está vacío o es "#" no lleva a ningún lado, así
 * que se muestra inactivo en lugar de verde. Regla única para todos los widgets del plugin (fs-*): el cliente pone un
 * botón inactivo desde Elementor dejando su campo de enlace vacío o con "#" (por ejemplo, "PRÓXIMAMENTE" en Conocimiento)
 * y lo reactiva cargando la URL. El <a> pasa a <span aria-disabled="true" class="… is-inactivo">: no es foco de teclado
 * ni clic. Estilo: tema, assets/css/base.css (variables --fs-btn-inactivo-*).
 */

defined( 'ABSPATH' ) || exit;

/** Convierte en inactivos los botones (.wp-block-button__link) sin destino de un HTML ya renderizado. */
function fs_botones_inactivos( string $html ): string {
	if ( false === strpos( $html, 'wp-block-button__link' ) ) {
		return $html;
	}
	return (string) preg_replace_callback(
		'/<a\b([^>]*\bclass="([^"]*\bwp-block-button__link\b[^"]*)"[^>]*)>(.*?)<\/a>/s',
		static function ( $m ) {
			$attrs = $m[1];
			// Sin href, href="" o href="#" (esc_url deja "#" tal cual y "" vacío).
			if ( preg_match( '/\bhref="([^"]*)"/', $attrs, $h ) && '' !== trim( $h[1] ) && '#' !== trim( $h[1] ) ) {
				return $m[0];
			}
			return '<span class="' . esc_attr( $m[2] . ' is-inactivo' ) . '" aria-disabled="true">' . $m[3] . '</span>';
		},
		$html
	);
}

add_filter(
	'elementor/widget/render_content',
	static function ( $content, $widget ) {
		if ( ! is_string( $content ) || 0 !== strpos( (string) $widget->get_name(), 'fs-' ) ) {
			return $content;
		}
		return fs_botones_inactivos( $content );
	},
	10,
	2
);
