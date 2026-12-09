<?php
/**
 * Proyectos — Todos los proyectos (Figma 1131:37219, franja 03: filtros 1131:37222 + grilla de cards; mobile 1131:42637;
 * estados de los filtros: desktop 1131:33852, mobile 1131:46332) — widget de sección. Markup = pattern "proy-listado" +
 * bloque "proy-listado" de la referencia (tema: assets/css/sections/proy-listado-bloque.css + proy-listado.css; filtros:
 * assets/js/proy/listado.js, del lado del cliente).
 * Editable: el título. Lista todos los proyectos publicados del tipo de contenido Proyecto (orden: "Orden"); las opciones
 * de los filtros (país, tipo, potencia, año, uso) salen de los proyectos cargados (tema, inc/proy.php).
 */

defined( 'ABSPATH' ) || exit;

class FS_Widget_Proy_Listado extends FS_Widget_Base {

	public function get_name() {
		return 'fs-proy-listado';
	}

	public function get_title() {
		return 'Proyectos: todos (listado con filtros)';
	}

	public function get_icon() {
		return 'eicon-posts-grid';
	}

	public static function editable(): array {
		return array( 'aviso_fichas', 'titulo' );
	}

	protected function register_controls() {
		$this->campos(
			array(
				'aviso_fichas' => array( 'aviso', self::aviso_fichas( true ) ),
				'titulo'       => array( 'html', 'Título' ),
			)
		);
	}

	protected function render() {
		$s     = $this->get_settings_for_display();
		$lang  = function_exists( 'fs_idioma_actual' ) ? fs_idioma_actual() : 'es';
		$is_en = ( 'en' === $lang );
		$cards = function_exists( 'fs_proy_card' ) ? array_map( 'fs_proy_card', fs_proy_query() ) : array();

		// Opciones de cada filtro: valor => etiqueta, solo las que tienen proyectos.
		$opts = array(
			'pais'     => array(),
			'tipo'     => array(),
			'potencia' => array(),
			'anio'     => array(),
			'uso'      => array(),
		);
		foreach ( $cards as $p ) {
			if ( $p['pais_slug'] ) {
				$opts['pais'][ $p['pais_slug'] ] = $p['pais'];
			}
			if ( $p['sector_slug'] ) {
				$opts['tipo'][ $p['sector_slug'] ] = $p['sector'];
			}
			if ( '' !== $p['potencia'] ) {
				$opts['potencia'][ fs_proy_rango( $p['kw'] ) ] = true;
			}
			if ( '' !== $p['anio'] ) {
				$opts['anio'][ $p['anio'] ] = $p['anio'];
			}
			if ( '' !== $p['uso'] ) {
				$opts['uso'][ sanitize_title( $p['uso'] ) ] = $p['uso'];
			}
		}
		asort( $opts['pais'], SORT_LOCALE_STRING );
		asort( $opts['tipo'], SORT_LOCALE_STRING );
		krsort( $opts['anio'] );
		asort( $opts['uso'] );
		// Potencia: los 3 rangos del diseño, en su orden
		$opts['potencia'] = array_intersect_key(
			$is_en ? array(
				'menos-1' => 'Under 1 MW',
				'1-5'     => 'Between 1 and 5 MW',
				'mas-5'   => 'Over 5 MW',
			) : array(
				'menos-1' => 'Menos de 1 MW',
				'1-5'     => 'Entre 1 y 5 MW',
				'mas-5'   => 'Más de 5 MW',
			),
			$opts['potencia']
		);
		$labels = $is_en ? array(
			'pais'     => 'Country',
			'tipo'     => 'Type',
			'potencia' => 'Power',
			'anio'     => 'Year',
			'uso'      => 'Use',
		) : array(
			'pais'     => 'País',
			'tipo'     => 'Tipo',
			'potencia' => 'Potencia',
			'anio'     => 'Año',
			'uso'      => 'Uso',
		);
		$uid = wp_unique_id( 'fs-proy-lis-' );
		?>
<section class="wp-block-group alignfull fs-section fs-proy-listado is-layout-flow wp-block-group-is-layout-flow">
<h2 class="wp-block-heading fs-proy-listado__title"><?php echo self::html( $s['titulo'] ); ?></h2>
<div class="fs-proy-lis wp-block-copilot-web-isigenere-proy-listado" data-fs-proy-lis>
	<div class="fs-proy-lis__filters fs-no-reveal">
		<div class="fs-proy-lis__bar">
			<span class="fs-proy-lis__label"><?php echo esc_html( $is_en ? 'Filter by:' : 'Filtrar por:' ); ?></span>
			<?php foreach ( $labels as $key => $label ) : ?>
			<div class="fs-proy-lis__dd fs-proy-lis__dd--<?php echo esc_attr( $key ); ?>" data-key="<?php echo esc_attr( $key ); ?>">
				<button type="button" class="fs-proy-lis__pill" aria-expanded="false" aria-controls="<?php echo esc_attr( "$uid-$key" ); ?>"><?php echo esc_html( $label ); ?></button>
				<div class="fs-proy-lis__panel" id="<?php echo esc_attr( "$uid-$key" ); ?>" hidden>
					<button type="button" class="fs-proy-lis__head" data-close aria-label="<?php echo esc_attr( ( $is_en ? 'Close ' : 'Cerrar ' ) . $label ); ?>"><?php echo esc_html( $label ); ?></button>
					<ul class="fs-proy-lis__opts">
						<?php foreach ( $opts[ $key ] as $val => $txt ) : ?>
						<li><button type="button" class="fs-proy-lis__opt" data-value="<?php echo esc_attr( (string) $val ); ?>" aria-pressed="false"><?php echo esc_html( $txt ); ?></button></li>
						<?php endforeach; ?>
					</ul>
				</div>
			</div>
			<?php endforeach; ?>
			<button type="button" class="fs-proy-lis__clear fs-proy-lis__clear--bar" data-clear hidden><?php echo esc_html( $is_en ? 'Clear filters' : 'Limpiar filtros' ); ?> <span aria-hidden="true">×</span></button>
		</div>
		<div class="fs-proy-lis__applied" hidden>
			<div class="fs-proy-lis__chips" data-chips></div>
			<button type="button" class="fs-proy-lis__clear fs-proy-lis__clear--chips" data-clear><?php echo esc_html( $is_en ? 'Clear filters' : 'Limpiar filtros' ); ?> <span aria-hidden="true">×</span></button>
		</div>
	</div>
	<div class="fs-proy-lis__grid">
		<?php foreach ( $cards as $p ) : ?>
		<article class="fs-proy-lis__card fs-reveal fs-reveal--zoom" data-pais="<?php echo esc_attr( $p['pais_slug'] ); ?>" data-tipo="<?php echo esc_attr( $p['sector_slug'] ); ?>" data-potencia="<?php echo esc_attr( '' !== $p['potencia'] ? fs_proy_rango( $p['kw'] ) : '' ); ?>" data-anio="<?php echo esc_attr( $p['anio'] ); ?>" data-uso="<?php echo esc_attr( sanitize_title( $p['uso'] ) ); ?>">
			<div class="fs-proy-lis__foto"><?php echo fs_proy_foto( $p, 'medium_large' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			<div class="fs-proy-lis__tags">
				<?php if ( $p['flag'] ) : ?>
				<img class="fs-proy-lis__flag" src="<?php echo esc_url( $p['flag'] ); ?>" width="22" height="22" alt="<?php echo esc_attr( $p['pais'] ); ?>">
				<?php endif; ?>
				<?php if ( $p['sector'] ) : ?>
				<span class="fs-proy-lis__tag"><?php echo esc_html( $p['sector'] ); ?></span>
				<?php endif; ?>
			</div>
			<h3 class="fs-proy-lis__title"><?php echo fs_proy_txt( $p['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h3>
			<p class="fs-proy-lis__meta"><?php echo esc_html( $p['anio'] ); ?><br><?php echo esc_html( $p['cuerpo'] ); ?><br><?php echo esc_html( $p['uso'] ); ?></p>
			<?php if ( '' !== $p['potencia'] ) : ?>
			<p class="fs-proy-lis__power"><span class="fs-count"><?php echo esc_html( $p['potencia'] ); ?></span> <?php echo esc_html( $p['unidad'] ); ?></p>
			<?php endif; ?>
			<a class="fs-proy-lis__link" href="<?php echo esc_url( $p['url'] ); ?>" aria-label="<?php echo esc_attr( self::enlace_fichas_label( $is_en, $p['title'] ) ); ?>"><?php echo esc_html( self::enlace_fichas_txt( $is_en ) ); ?></a>
		</article>
		<?php endforeach; ?>
	</div>
	<p class="fs-proy-lis__empty" hidden><?php echo esc_html( $is_en ? 'No projects match these filters.' : 'No hay proyectos con estos filtros.' ); ?></p>
</div>
</section>
		<?php
	}
}
