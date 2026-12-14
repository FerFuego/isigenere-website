<?php
/**
 * Plugin Name: Isigenere — widgets de Elementor
 * Description: Widgets propios para lo que Elementor gratis no trae (carruseles, pestañas, listados filtrables, formularios…) y la edición "solo contenido" del rol Editor.
 * Version: 0.1.0
 * Requires at least: 6.8
 * Requires PHP: 8.1
 * Requires Plugins: elementor
 * Text Domain: copilot-isigenere-widgets
 */

defined( 'ABSPATH' ) || exit;

define( 'FS_WIDGETS_DIR', __DIR__ );
define( 'FS_WIDGETS_URL', plugin_dir_url( __FILE__ ) );
define( 'FS_WIDGETS_VERSION', '0.1.0' );

require_once __DIR__ . '/includes/editable.php';
require_once __DIR__ . '/includes/solo-contenido.php';
require_once __DIR__ . '/includes/editor-html.php';
require_once __DIR__ . '/includes/paises.php';
require_once __DIR__ . '/includes/legal.php';
require_once __DIR__ . '/includes/antispam.php';
require_once __DIR__ . '/includes/formularios.php';
require_once __DIR__ . '/includes/botones-inactivos.php';

/**
 * Widgets: cada archivo de widgets/ define una clase FS_Widget_<Nombre> (extiende \Elementor\Widget_Base) y se registra
 * solo. Categoría propia "Isigenere" en el panel.
 */
add_action(
	'elementor/elements/categories_registered',
	static function ( $elements_manager ) {
		$elements_manager->add_category( 'isigenere', array( 'title' => 'Isigenere', 'icon' => 'eicon-folder' ) );
	}
);

add_action(
	'elementor/widgets/register',
	static function ( $widgets_manager ) {
		require_once __DIR__ . '/includes/widget-base.php';
		foreach ( glob( __DIR__ . '/widgets/*.php' ) ?: array() as $fs_file ) {
			$fs_before = get_declared_classes();
			require_once $fs_file;
			foreach ( array_diff( get_declared_classes(), $fs_before ) as $fs_class ) {
				if ( is_subclass_of( $fs_class, '\Elementor\Widget_Base' ) && ! ( new \ReflectionClass( $fs_class ) )->isAbstract() ) {
					$widgets_manager->register( new $fs_class() );
				}
			}
		}
	}
);
