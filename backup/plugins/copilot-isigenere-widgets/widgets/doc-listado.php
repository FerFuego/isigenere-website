<?php
/**
 * Documentación técnica — Listado (migas, título, bajada + pestañas por tipo y cards de documentos) — widget de sección.
 * Markup = pattern "doc-listado" + bloque "doc-listado" (render.php) de la referencia (tema: sections/doc-listado.css y
 * doc-listado-bloque.css; pestañas: assets/js/doc/listado.js). Pestañas y cards salen del tipo de contenido Documento
 * (tema: inc/doc.php; admin → Documentos): el cliente los carga ahí, no en Elementor. Editable acá: migas, título y bajada.
 */

defined( 'ABSPATH' ) || exit;

class FS_Widget_Doc_Listado extends FS_Widget_Base {

	public function get_name() {
		return 'fs-doc-listado';
	}

	public function get_title() {
		return 'Documentación técnica — Listado';
	}

	public function get_icon() {
		return 'eicon-document-file';
	}

	public static function editable(): array {
		return array( 'migas', 'titulo', 'texto' );
	}

	protected function register_controls() {
		$this->campos(
			array(
				'migas'  => array( 'html', 'Migas (links y negrita)' ),
				'titulo' => array( 'text', 'Título' ),
				'texto'  => array( 'text', 'Bajada' ),
			)
		);
		$this->start_controls_section( 'documentos', array( 'label' => 'Documentos' ) );
		$this->add_control(
			'documentos_aviso',
			array(
				'type' => \Elementor\Controls_Manager::RAW_HTML,
				'raw'  => 'Las pestañas y las tarjetas salen de <strong>Documentos</strong> en el menú del administrador (título, extracto, imagen destacada, tipo de documento, orden y archivo).',
			)
		);
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		?>
<section class="wp-block-group alignfull fs-section fs-doc-listado is-layout-flow wp-block-group-is-layout-flow">
<p class="fs-doc-listado__crumbs"><?php echo self::html( $s['migas'] ); ?></p>
<h1 class="wp-block-heading fs-doc-listado__title"><?php echo self::txt( $s['titulo'] ); ?></h1>
<p class="fs-doc-listado__text"><?php echo self::txt( $s['texto'] ); ?></p>
<?php $this->listado(); ?>
</section>
		<?php
	}

	/** Pestañas + cards: render.php del bloque doc-listado de la referencia (funciones del tema: inc/doc.php). */
	private function listado(): void {
		if ( ! function_exists( 'fs_doc_card' ) ) {
			return;
		}
		$fs_lang  = function_exists( 'fs_idioma_actual' ) ? fs_idioma_actual() : 'es';
		$fs_is_en = ( 'en' === $fs_lang );
		$fs_docs  = array_map( 'fs_doc_card', fs_doc_query() );
		$fs_tipos = fs_doc_tipos();
		$fs_count = static function ( $slug ) use ( $fs_docs ) {
			return count( array_filter( $fs_docs, static fn( $d ) => in_array( $slug, $d['tipos'], true ) ) );
		};
		$fs_cond_url = function_exists( 'fs_pagina_url' )
			? fs_pagina_url( 'condiciones-de-descarga-de-documentos', $fs_is_en ? '/en/document-download-terms-and-conditions/' : '/condiciones-de-descarga-de-documentos/' )
			: home_url( $fs_is_en ? '/en/document-download-terms-and-conditions/' : '/condiciones-de-descarga-de-documentos/' );
		// Íconos de Figma inline (currentColor): ojo y descarga (assets/icons/doc-ver.svg y doc-descarga.svg del tema)
		$fs_ojo      = str_replace( array( "\n", "\r" ), '', (string) file_get_contents( get_theme_file_path( 'assets/icons/doc-ver.svg' ) ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		$fs_descarga = str_replace( array( "\n", "\r" ), '', (string) file_get_contents( get_theme_file_path( 'assets/icons/doc-descarga.svg' ) ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		?>
<div class="fs-doc-lis wp-block-copilot-web-isigenere-doc-listado" data-fs-doc-lis>
	<div class="fs-doc-lis__tabs fs-reveal" role="group" aria-label="<?php echo esc_attr( $fs_is_en ? 'Filter documents by type' : 'Filtrar documentos por tipo' ); ?>">
		<button type="button" class="fs-doc-lis__tab" data-tipo="" aria-pressed="true"><?php echo esc_html( $fs_is_en ? 'All' : 'Todas' ); ?> (<?php echo (int) count( $fs_docs ); ?>)</button>
		<?php foreach ( $fs_tipos as $fs_t ) : ?>
			<button type="button" class="fs-doc-lis__tab" data-tipo="<?php echo esc_attr( $fs_t->slug ); ?>" aria-pressed="false"><?php echo fs_doc_txt( $fs_t->name ); // phpcs:ignore WordPress.Security.EscapeOutput ?> (<?php echo (int) $fs_count( $fs_t->slug ); ?>)</button>
		<?php endforeach; ?>
	</div>

	<?php // Aviso informativo (ISE-043, pedido del cliente): sin casilla, antes de las tarjetas para leerlo antes de descargar ?>
	<p class="fs-doc-lis__aviso"><?php if ( $fs_is_en ) : ?>By downloading any document you accept the <a href="<?php echo esc_url( $fs_cond_url ); ?>">Download Terms and Conditions</a>.<?php else : ?>Al descargar cualquier documento aceptas las <a href="<?php echo esc_url( $fs_cond_url ); ?>">Condiciones de descarga</a>.<?php endif; ?></p>

	<div class="fs-doc-lis__grid">
		<?php foreach ( $fs_docs as $fs_d ) : ?>
			<article class="fs-doc-lis__card fs-reveal fs-reveal--zoom" data-tipos="<?php echo esc_attr( implode( ' ', $fs_d['tipos'] ) ); ?>">
				<div class="fs-doc-lis__foto"><?php echo fs_doc_foto( $fs_d ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
				<?php if ( $fs_d['tipo'] ) : ?>
					<span class="fs-doc-lis__tag"><?php echo fs_doc_txt( $fs_d['tipo'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
				<?php endif; ?>
				<h2 class="fs-doc-lis__title"><span><?php echo fs_doc_txt( $fs_d['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span></h2>
				<?php if ( '' !== trim( $fs_d['text'] ) ) : ?>
					<p class="fs-doc-lis__text"><?php echo fs_doc_txt( $fs_d['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
				<?php endif; ?>
				<?php if ( $fs_d['url'] ) : ?>
					<div class="fs-doc-lis__actions">
						<a class="fs-doc-lis__ver fs-btn-fx" href="<?php echo esc_url( $fs_d['url'] ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( ( $fs_is_en ? 'View ' : 'Ver ' ) . $fs_d['title'] . ( $fs_is_en ? ' (opens in a new tab)' : ' (se abre en otra pestaña)' ) ); ?>"><?php echo $fs_ojo; // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( $fs_is_en ? 'View' : 'Ver' ); ?></span></a>
						<a class="fs-doc-lis__descargar fs-btn-fx" href="<?php echo esc_url( $fs_d['url'] ); ?>" download="<?php echo esc_attr( $fs_d['filename'] ); ?>" aria-label="<?php echo esc_attr( ( $fs_is_en ? 'Download ' : 'Descargar ' ) . $fs_d['title'] ); ?>"><span><?php echo esc_html( $fs_is_en ? 'Download' : 'Descargar' ); ?></span><?php echo $fs_descarga; // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
					</div>
				<?php endif; ?>
			</article>
		<?php endforeach; ?>
	</div>
	<p class="fs-doc-lis__empty" hidden><?php echo esc_html( $fs_is_en ? 'There are no documents of this type yet.' : 'No hay documentos de este tipo todavía.' ); ?></p>
</div>
		<?php
	}
}
