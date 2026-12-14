<?php
/**
 * Base de los widgets propios. Reglas (SKILL-WORDPRESS-ELEMENTOR):
 * - Solo controles de CONTENIDO (textos, imágenes, links, listas). El diseño es el CSS del tema (.fs-<slug>): sin pestaña
 *   Estilo ni controles de diseño, así el cliente no puede romper nada y el JSON de la página queda chico.
 * - Cada widget declara qué de lo suyo es editable por el rol Editor en editable(): lo usa el candado del servidor
 *   (includes/solo-contenido.php) y el panel recortado del editor.
 * - El markup es el mismo que el del sitio de referencia, para reusar su CSS y motion.js sin cambios.
 */

defined( 'ABSPATH' ) || exit;

abstract class FS_Widget_Base extends \Elementor\Widget_Base {

	public function get_categories() {
		return array( 'isigenere' );
	}

	public function get_icon() {
		return 'eicon-code';
	}

	/** Sin el div .elementor-widget-container (markup optimizado de Elementor): el widget imprime solo su markup. */
	public function has_widget_inner_wrapper(): bool {
		return false;
	}

	/**
	 * Clase extra en el wrapper. Elementor anula el margen de todo <figure> dentro de un widget con
	 * `.elementor .elementor-widget:not(.elementor-widget-text-editor):not(.elementor-widget-theme-post-content) figure`
	 * (especificidad 0,4,1; frontend.min.css de 4.3.5), y el CSS de la referencia da márgenes a las figuras (logos del
	 * hero, foto de "Por qué"…). Los widgets propios imprimen contenido "de post" y se excluyen como el de contenido del
	 * tema. Es la única regla de Elementor que usa esa clase (LESSONS 2026-10-16, Home).
	 */
	protected function get_html_wrapper_class() {
		return parent::get_html_wrapper_class() . ' elementor-widget-theme-post-content';
	}

	/**
	 * Lo editable por el rol Editor: lista de claves, o clave => [ 'campos' => [...], 'filas' => 'fijas'|'libres' ] para
	 * los repeaters ('libres' = puede agregar, quitar y reordenar filas).
	 */
	abstract public static function editable(): array;

	// ---------- Ayudas para los widgets de sección (receta de páginas: DECISIONS "Receta por página", ISE-003) ----------
	// Un widget de sección declara sus campos con campos() y en render() imprime el markup de la referencia usando
	// txt() / html() / parrafos() / src() / href() / figura(). Así cada widget queda en: editable() + campos() + render().

	/** Etiquetas permitidas en los campos 'html' (títulos con negrita, saltos de línea, algún link). */
	public static function kses_inline(): array {
		return array(
			'strong' => array(),
			'b'      => array(),
			'em'     => array(),
			'i'      => array(),
			'u'      => array(),
			'sub'    => array(),
			'sup'    => array(),
			'br'     => array(),
			'span'   => array( 'class' => true ),
			'a'      => array( 'href' => true, 'target' => true, 'rel' => true, 'class' => true ),
		);
	}

	/**
	 * Definición de un control de contenido. Tipos: 'text' (una línea), 'html' (textarea con <strong>/<br>/<a>),
	 * 'textarea' (párrafos: uno por línea, ver parrafos()), 'imagen' (Medios), 'enlace' (URL), 'select' ($opciones),
	 * 'diseno' (texto que es diseño: clase/variante; no editable por el Editor, el panel recortado no lo muestra).
	 */
	protected function control_de( string $tipo, string $label, array $opciones = array() ): array {
		switch ( $tipo ) {
			case 'html':
				return array( 'label' => $label, 'type' => \Elementor\Controls_Manager::TEXTAREA, 'rows' => 3, 'description' => 'Admite &lt;strong&gt;negrita&lt;/strong&gt; y &lt;br&gt; (salto de línea).' );
			case 'textarea':
				return array( 'label' => $label, 'type' => \Elementor\Controls_Manager::TEXTAREA, 'rows' => 5, 'description' => 'Un párrafo por línea.' );
			case 'imagen':
				return array( 'label' => $label, 'type' => \Elementor\Controls_Manager::MEDIA );
			case 'enlace':
				return array( 'label' => $label, 'type' => \Elementor\Controls_Manager::URL, 'options' => false, 'label_block' => true, 'description' => 'En un botón: vacío o con # se muestra inactivo (gris, sin clic), por ejemplo para "Próximamente".' );
			case 'select':
				return array( 'label' => $label, 'type' => \Elementor\Controls_Manager::SELECT, 'options' => $opciones );
			case 'select2':
				return array( 'label' => $label, 'type' => \Elementor\Controls_Manager::SELECT2, 'options' => $opciones, 'label_block' => true );
			case 'aviso': // texto de ayuda en el panel (sin valor); $label es el HTML del aviso
				return array( 'type' => \Elementor\Controls_Manager::RAW_HTML, 'raw' => $label, 'content_classes' => 'elementor-panel-alert elementor-panel-alert-info' );
			case 'text':
				$c = array( 'label' => $label, 'type' => \Elementor\Controls_Manager::TEXT, 'label_block' => true );
				// Sin la ayuda en los campos que no son texto visible: textos alternativos, URLs, búsqueda de Google Maps,
				// texto de ayuda de un buscador (van en atributos o en una URL) y listas separadas por coma (filtros).
				if ( ! preg_match( '/alternativo|URL|Google Maps|texto de ayuda|separados por coma/i', $label ) ) {
					$c['description'] = 'Admite &lt;strong&gt;negrita&lt;/strong&gt; y &lt;br&gt; (salto de línea).';
				}
				return $c;
			default: // 'diseno'
				return array( 'label' => $label, 'type' => \Elementor\Controls_Manager::TEXT, 'label_block' => true );
		}
	}

	/**
	 * Registra la sección "Contenido" del panel. $campos: id => [ tipo, etiqueta, (opciones del select) ] o, para una
	 * lista (repeater), id => [ 'lista', etiqueta, [ id => [ tipo, etiqueta, … ] ], title_field opcional ].
	 */
	protected function campos( array $campos, string $titulo = 'Contenido' ): void {
		$this->start_controls_section( 'contenido', array( 'label' => $titulo ) );
		foreach ( $campos as $id => $def ) {
			if ( 'lista' === $def[0] ) {
				$rep = new \Elementor\Repeater();
				foreach ( $def[2] as $sub => $subdef ) {
					$rep->add_control( $sub, $this->control_de( $subdef[0], $subdef[1], $subdef[2] ?? array() ) );
				}
				$rep_args = array(
					'label'       => $def[1],
					'type'        => \Elementor\Controls_Manager::REPEATER,
					'fields'      => $rep->get_controls(),
					'title_field' => $def[3] ?? '{{{ ' . array_key_first( $def[2] ) . ' }}}',
				);
				if ( ! empty( $def[4] ) && is_array( $def[4] ) ) {
					$rep_args['default'] = $def[4];
				}
				$this->add_control( $id, $rep_args );
			} else {
				$this->add_control( $id, $this->control_de( $def[0], $def[1], $def[2] ?? array() ) );
			}
		}
		$this->end_controls_section();
	}

	/**
	 * Etiquetas permitidas en los campos de texto simple ('text'): negrita y salto de línea, para que el cliente pueda usar
	 * <strong> y <br> en cualquier texto de los widgets, no solo en los campos 'html'. Sin links ni atributos: esos siguen
	 * siendo solo de los campos 'html'.
	 */
	public static function kses_texto(): array {
		return array(
			'strong' => array(),
			'b'      => array(),
			'em'     => array(),
			'i'      => array(),
			'br'     => array(),
		);
	}

	/**
	 * Texto de un campo simple: escapado salvo <strong>, <b>, <em>, <i> y <br> (kses_texto). wp_kses convierte < y >
	 * sueltos en entidades y normaliza los &, así que un texto sin etiquetas sale igual que con esc_html.
	 * Solo para contenido de elementos: en atributos se usa esc_attr ({{a:}}).
	 */
	protected static function txt( $v ): string {
		return wp_kses( (string) $v, self::kses_texto() );
	}

	/** Texto con formato en línea (kses_inline). */
	protected static function html( $v ): string {
		return wp_kses( (string) $v, self::kses_inline() );
	}

	/** Un <p> por línea no vacía de un campo 'textarea' ($clase opcional en cada <p>). */
	protected static function parrafos( $v, string $clase = '' ): string {
		$out = '';
		foreach ( preg_split( '/\R+/', trim( (string) $v ) ) ?: array() as $linea ) {
			if ( '' !== trim( $linea ) ) {
				$out .= '<p' . ( $clase ? ' class="' . esc_attr( $clase ) . '"' : '' ) . '>' . self::html( trim( $linea ) ) . "</p>\n";
			}
		}
		return $out;
	}

	/** URL de un control de imagen (MEDIA), escapada. */
	protected static function src( $media ): string {
		return esc_url( is_array( $media ) ? (string) ( $media['url'] ?? '' ) : (string) $media );
	}

	/** href de un control de enlace (URL), escapado. */
	protected static function href( $link ): string {
		return esc_url( is_array( $link ) ? (string) ( $link['url'] ?? '' ) : (string) $link );
	}

	/** Markup del bloque Imagen de la referencia: <figure class="wp-block-image size-full …"><img …></figure>. */
	protected static function figura( string $clase, $media, $alt = '' ): string {
		return '<figure class="wp-block-image size-full ' . esc_attr( $clase ) . '"><img decoding="async" src="' . self::src( $media ) . '" alt="' . esc_attr( (string) $alt ) . '"/></figure>';
	}

	/** Markup del bloque Botones de la referencia (motion.js le da el efecto por .wp-block-button__link). */
	protected static function boton( string $base, $texto, $link ): string {
		return '<div class="wp-block-buttons ' . esc_attr( $base ) . '__actions is-layout-flex wp-block-buttons-is-layout-flex">' . "\n"
			. '<div class="wp-block-button ' . esc_attr( $base ) . '__cta"><a class="wp-block-button__link wp-element-button" href="' . self::href( $link ) . '">' . self::txt( $texto ) . "</a></div>\n</div>";
	}

	// ---------- Fichas de proyecto: texto del enlace "Ver caso →" (tema: fs_proy_enlace_txt(), inc/proy.php) ----------

	/** Aviso del panel de los widgets con fichas de proyecto: dónde se edita lo que no está en el widget. */
	protected static function aviso_fichas( bool $con_seleccion = false ): string {
		$admin = esc_url( admin_url( 'themes.php?page=fs-header-footer' ) );
		$proys = esc_url( admin_url( 'edit.php?post_type=proyecto' ) );
		return ( $con_seleccion ? '' : 'Las fichas salen de <a href="' . $proys . '" target="_blank">Proyectos</a> (campo "Posición en Proyectos destacados" de cada proyecto). ' )
			. 'Los datos de cada ficha (foto, país, año, potencia…) se editan en <a href="' . $proys . '" target="_blank">Proyectos</a>. '
			. 'El texto del enlace ("Ver caso →" / "See project →") se cambia para todo el sitio en <a href="' . $admin . '" target="_blank">Apariencia &gt; Header y Footer &gt; Proyectos</a>.';
	}

	/** Texto visible del enlace de las fichas (con flecha). */
	protected static function enlace_fichas_txt( bool $is_en ): string {
		return function_exists( 'fs_proy_enlace_txt' ) ? fs_proy_enlace_txt( $is_en ? 'en' : 'es' ) : ( $is_en ? 'See project →' : 'Ver caso →' );
	}

	/** aria-label del enlace de una ficha: "<texto sin flecha>: <proyecto>". */
	protected static function enlace_fichas_label( bool $is_en, string $titulo ): string {
		$txt = function_exists( 'fs_proy_enlace_label' ) ? fs_proy_enlace_label( $is_en ? 'en' : 'es' ) : ( $is_en ? 'See project' : 'Ver caso' );
		return $txt . ': ' . $titulo;
	}

	/** URL de un archivo del tema activo (íconos fijos del diseño). */
	protected static function tema( string $rel ): string {
		return esc_url( get_stylesheet_directory_uri() . '/' . ltrim( $rel, '/' ) );
	}
}
