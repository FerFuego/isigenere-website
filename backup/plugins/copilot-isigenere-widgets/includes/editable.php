<?php
/**
 * Qué puede cambiar el rol Editor en cada tipo de elemento (lista blanca). Todo lo que no está acá es diseño o estructura:
 * el candado del servidor lo conserva tal como estaba y el panel del editor no lo muestra.
 *
 * Formato: tipo => [ clave, clave, repeater => [ 'campos' => [ ... ], 'filas' => 'fijas'|'libres' ] ].
 * El tipo es el widgetType (widgets) o el elType (container: nada editable, es estructura).
 * Los widgets propios declaran lo suyo en FS_Widget_Base::editable(). Un widget de Elementor que no está en la lista
 * no tiene nada editable (seguro por defecto): si una página nueva usa otro widget nativo, se agrega acá.
 */

defined( 'ABSPATH' ) || exit;

function fs_editable_map(): array {
	static $map = null;
	if ( null !== $map ) {
		return $map;
	}
	$map = array(
		// Widgets nativos de Elementor (gratis) que usa el sitio
		'heading'     => array( 'title', 'link' ),
		'text-editor' => array( 'editor' ),
		'image'       => array( 'image', 'caption', 'link' ),
		'button'      => array( 'text', 'link' ),
		'icon-list'   => array(
			'icon_list' => array( 'campos' => array( 'text', 'link' ), 'filas' => 'fijas' ),
		),
		'video'       => array( 'youtube_url', 'vimeo_url', 'hosted_url', 'image_overlay' ),
	);
	if ( class_exists( '\Elementor\Plugin' ) ) {
		foreach ( \Elementor\Plugin::$instance->widgets_manager->get_widget_types() as $fs_name => $fs_widget ) {
			if ( $fs_widget instanceof FS_Widget_Base ) {
				$map[ $fs_name ] = $fs_widget::editable();
			}
		}
	}
	$map = apply_filters( 'fs_editable_map', $map );
	return $map;
}

/** Las claves editables de un elemento del árbol de Elementor ([] = nada). */
function fs_editable_for( array $element ): array {
	$type = 'widget' === ( $element['elType'] ?? '' ) ? ( $element['widgetType'] ?? '' ) : ( $element['elType'] ?? '' );
	return fs_editable_map()[ $type ] ?? array();
}
