<?php
/**
 * Texto enriquecido del rol Editor (DECISIONS ISE-001, riesgo 2 → resuelto en Globales, ISE-002).
 * Para todo usuario sin edit_theme_options (el cliente):
 * 1. Sin unfiltered_html: lo que guarda pasa por kses (sin <script>, <style>, <iframe>, atributos style/on*…). En un
 *    WordPress simple el rol Editor lo trae de fábrica.
 * 2. Barra de TinyMCE reducida a negrita, cursiva y links (el text-editor de Elementor y cualquier wp_editor): sin
 *    colores, alineación, tamaños, títulos ni listas, que son diseño.
 * El administrador no cambia.
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'map_meta_cap',
	static function ( $caps, $cap, $user_id ) {
		if ( 'unfiltered_html' === $cap && $user_id && ! user_can( $user_id, 'edit_theme_options' ) ) {
			return array( 'do_not_allow' );
		}
		return $caps;
	},
	10,
	3
);

add_filter(
	'mce_buttons',
	static fn( $buttons ) => current_user_can( 'edit_theme_options' ) ? $buttons : array( 'bold', 'italic', 'link', 'unlink', 'undo', 'redo' )
);
foreach ( array( 'mce_buttons_2', 'mce_buttons_3', 'mce_buttons_4' ) as $fs_filter ) {
	add_filter( $fs_filter, static fn( $buttons ) => current_user_can( 'edit_theme_options' ) ? $buttons : array() );
}
