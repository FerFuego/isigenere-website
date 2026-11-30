<?php
/**
 * FAQs · Preguntas frecuentes (título, bajada, buscador, filtros por categoría, lista de preguntas y mensaje sin
 * resultados) — widget de sección. Markup = pattern "faqs-preguntas" de la referencia renderizado (tema:
 * sections/faq-home.css + faqs-preguntas.css; filtros y buscador: assets/js/faqs/faqs.js; animación: assets/js/faqs/anim.js
 * + motion.js). Cada pregunta lleva sus categorías (texto separado por comas = nombre de un filtro sin el número): el
 * párrafo .fs-faqs-preguntas__cats no se ve en el sitio, lo leen los filtros. El número de cada filtro se calcula solo.
 * Editable: todo el texto; preguntas y filtros se agregan, quitan y ordenan (el primer filtro muestra todas).
 */

defined( 'ABSPATH' ) || exit;

class FS_Widget_Faqs_Preguntas extends FS_Widget_Base {

	public function get_name() {
		return 'fs-faqs-preguntas';
	}

	public function get_title() {
		return 'FAQs — Preguntas frecuentes';
	}

	public function get_icon() {
		return 'eicon-accordion';
	}

	public static function editable(): array {
		return array(
			'titulo',
			'intro',
			'buscar_etiqueta',
			'buscar_placeholder',
			'filtros'   => array( 'campos' => array( 'nombre' ), 'filas' => 'libres' ),
			'preguntas' => array( 'campos' => array( 'pregunta', 'categorias', 'respuesta' ), 'filas' => 'libres' ),
			'vacio',
		);
	}

	protected function register_controls() {
		$this->campos(
			array(
				'titulo'             => array( 'text', 'Título' ),
				'intro'              => array( 'text', 'Bajada' ),
				'buscar_etiqueta'    => array( 'text', 'Buscador: etiqueta (para lectores de pantalla)' ),
				'buscar_placeholder' => array( 'text', 'Buscador: texto de ayuda' ),
				'filtros'            => array( 'lista', 'Filtros (el primero muestra todas)', array( 'nombre' => array( 'text', 'Nombre (sin el número)' ) ), '{{{ nombre }}}' ),
				'preguntas'          => array(
					'lista',
					'Preguntas',
					array(
						'pregunta'   => array( 'text', 'Pregunta' ),
						'categorias' => array( 'text', 'Categorías (nombres de filtros separados por coma)' ),
						'respuesta'  => array( 'textarea', 'Respuesta' ),
					),
					'{{{ pregunta }}}',
				),
				'vacio'              => array( 'text', 'Mensaje sin resultados' ),
			)
		);
	}

	/** Igual que norm() de faqs.js: sin acentos ni mayúsculas, espacios simples. */
	public static function norm( string $s ): string {
		$s = remove_accents( $s );
		return trim( preg_replace( '/\s+/', ' ', mb_strtolower( $s ) ) );
	}

	protected function render() {
		$s         = $this->get_settings_for_display();
		$preguntas = array_values( (array) $s['preguntas'] );
		$cats      = array_map( static fn( $q ) => array_filter( array_map( array( self::class, 'norm' ), explode( ',', (string) ( $q['categorias'] ?? '' ) ) ) ), $preguntas );
		$uid       = wp_unique_id( 'wp-block-search__input-' );
		?>
<section class="wp-block-group alignfull fs-section fs-faq fs-faqs-preguntas is-layout-flow wp-block-group-is-layout-flow">
<h1 class="wp-block-heading fs-faqs-preguntas__title"><?php echo self::txt( $s['titulo'] ); ?></h1>
<p class="fs-faqs-preguntas__intro"><?php echo self::txt( $s['intro'] ); ?></p>
<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="wp-block-search__no-button fs-faqs-preguntas__buscar wp-block-search"><label class="wp-block-search__label screen-reader-text" for="<?php echo esc_attr( $uid ); ?>"><?php echo self::txt( $s['buscar_etiqueta'] ); ?></label><div class="wp-block-search__inside-wrapper "><input class="wp-block-search__input" id="<?php echo esc_attr( $uid ); ?>" placeholder="<?php echo esc_attr( (string) $s['buscar_placeholder'] ); ?>" value="" type="search" name="s" required /></div></form>
<div class="wp-block-group fs-faqs-preguntas__filtros is-layout-flow wp-block-group-is-layout-flow">
<?php
foreach ( array_values( (array) $s['filtros'] ) as $i => $f ) :
	$nombre = trim( (string) ( $f['nombre'] ?? '' ) );
	$n      = 0 === $i ? count( $preguntas ) : count( array_filter( $cats, static fn( $c ) => in_array( self::norm( $nombre ), $c, true ) ) );
	?>
<p class="fs-faqs-preguntas__filtro"><?php echo self::txt( $nombre . ' (' . $n . ')' ); ?></p>
<?php endforeach; ?>
</div>
<div class="wp-block-group fs-faq__lista fs-faqs-preguntas__lista is-layout-flow wp-block-group-is-layout-flow">
<?php foreach ( $preguntas as $q ) : ?>
<details class="wp-block-details fs-faq__item is-layout-flow wp-block-details-is-layout-flow"><summary><?php echo self::txt( $q['pregunta'] ?? '' ); ?></summary>
<p class="fs-faqs-preguntas__cats"><?php echo self::txt( $q['categorias'] ?? '' ); ?></p>
<?php echo self::parrafos( $q['respuesta'] ?? '', 'fs-faq__answer' ); ?>
</details>
<?php endforeach; ?>
</div>
<p class="fs-faqs-preguntas__vacio"><?php echo self::txt( $s['vacio'] ); ?></p>
</section>
		<?php
	}
}
