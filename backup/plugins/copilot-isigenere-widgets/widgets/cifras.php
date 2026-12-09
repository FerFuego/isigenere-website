<?php
/**
 * Cifras (Home, franja 04) — widget propio. Prueba de concepto de ISE-001: mismo markup que el pattern "cifras" del
 * sitio de referencia, así su CSS (tema: assets/css/sections/cifras.css) y el contador de motion.js (.fs-cifras__num)
 * funcionan sin cambios. Editable por el cliente: las dos líneas del título y número + etiqueta de las 4 cifras.
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;
use Elementor\Repeater;

class FS_Widget_Cifras extends FS_Widget_Base {

	public function get_name() {
		return 'fs-cifras';
	}

	public function get_title() {
		return 'Cifras';
	}

	public function get_icon() {
		return 'eicon-counter';
	}

	public function get_keywords() {
		return array( 'cifras', 'contador', 'isigenere' );
	}

	public static function editable(): array {
		return array(
			'titulo',
			'titulo_destacado',
			'items' => array( 'campos' => array( 'numero', 'etiqueta' ), 'filas' => 'libres' ),
		);
	}

	protected function register_controls() {
		$this->start_controls_section( 'contenido', array( 'label' => 'Contenido' ) );

		$this->add_control(
			'titulo',
			array(
				'label'   => 'Título (primera línea)',
				'type'    => Controls_Manager::TEXT,
				'default' => 'Proyectos reales.',
			)
		);
		$this->add_control(
			'titulo_destacado',
			array(
				'label'   => 'Título (segunda línea, en negrita)',
				'type'    => Controls_Manager::TEXT,
				'default' => 'Datos que lo demuestran.',
			)
		);

		$repeater = new Repeater();
		$repeater->add_control(
			'numero',
			array(
				'label'       => 'Número',
				'type'        => Controls_Manager::TEXT,
				'description' => 'Se anima contando hasta este número (acepta + delante).',
			)
		);
		$repeater->add_control(
			'etiqueta',
			array(
				'label' => 'Etiqueta',
				'type'  => Controls_Manager::TEXT,
			)
		);
		$this->add_control(
			'items',
			array(
				'label'       => 'Cifras',
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ numero }}} {{{ etiqueta }}}',
				'default'     => array(
					array( 'numero' => '+100', 'etiqueta' => 'Proyectos desarrollados' ),
					array( 'numero' => '16', 'etiqueta' => 'Países' ),
					array( 'numero' => '5', 'etiqueta' => 'Continentes' ),
					array( 'numero' => '+18', 'etiqueta' => 'Años operando' ),
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		?>
<section class="fs-section fs-cifras">
	<h2 class="fs-cifras__title"><?php echo self::txt( $s['titulo'] ); ?><br><strong><?php echo self::txt( $s['titulo_destacado'] ); ?></strong></h2>
	<div class="fs-cifras__items">
		<?php foreach ( (array) $s['items'] as $item ) : ?>
		<div class="fs-cifras__item">
			<p class="fs-cifras__num"><?php echo self::txt( $item['numero'] ?? '' ); ?></p>
			<p class="fs-cifras__label"><?php echo self::txt( $item['etiqueta'] ?? '' ); ?></p>
		</div>
		<?php endforeach; ?>
	</div>
</section>
		<?php
	}
}
