<?php
/**
 * Opciones de Header y Footer en Apariencia > Header y Footer (ES / EN por separado).
 * Accesible para Administradores y Editores (capacidad edit_pages).
 */

defined( 'ABSPATH' ) || exit;

/**
 * Devuelve una opción de Header/Footer para el idioma dado, con fallback al valor por defecto.
 *
 * @param string $key     Clave del campo.
 * @param string $default Valor por defecto si no está guardado o está vacío.
 * @param string $lang    Código de idioma ('es' o 'en'). Si se omite, usa fs_idioma_actual().
 */
function fs_hf_opt( string $key, string $default = '', string $lang = '' ): string {
	if ( '' === $lang ) {
		$lang = function_exists( 'fs_idioma_actual' ) ? fs_idioma_actual() : 'es';
	}
	$lang = ( 'en' === $lang ) ? 'en' : 'es';

	static $cache = array();
	if ( ! isset( $cache[ $lang ] ) ) {
		$raw            = get_option( 'fs_hf_options_' . $lang, array() );
		$cache[ $lang ] = is_array( $raw ) ? $raw : array();
	}

	if ( isset( $cache[ $lang ][ $key ] ) && '' !== (string) $cache[ $lang ][ $key ] ) {
		return (string) $cache[ $lang ][ $key ];
	}

	return $default;
}

/**
 * Devuelve la URL de una imagen guardada (ID de adjunto o URL) o el fallback del tema.
 */
function fs_hf_img_url( string $key, string $fallback_theme_rel, string $lang = '' ): string {
	$val = fs_hf_opt( $key, '', $lang );
	if ( '' !== $val ) {
		if ( is_numeric( $val ) ) {
			$url = wp_get_attachment_image_url( (int) $val, 'full' );
			if ( $url ) {
				return esc_url( $url );
			}
		}
		return esc_url( $val );
	}
	return function_exists( 'fs_tema_uri' ) ? fs_tema_uri( $fallback_theme_rel ) : esc_url( get_stylesheet_directory_uri() . '/' . ltrim( $fallback_theme_rel, '/' ) );
}

/**
 * Registra la página bajo Apariencia y habilita el acceso a Editores (edit_pages).
 */
add_action(
	'admin_menu',
	static function () {
		add_theme_page(
			'Header y Footer',
			'Header y Footer',
			'edit_pages',
			'fs-header-footer',
			'fs_hf_render_admin_page'
		);

		// Permitir que Editores vean "Apariencia" en el menú lateral únicamente para entrar a esta página.
		if ( ! current_user_can( 'switch_themes' ) && current_user_can( 'edit_pages' ) ) {
			global $menu;
			if ( is_array( $menu ) ) {
				foreach ( $menu as $idx => $item ) {
					if ( isset( $item[2] ) && 'themes.php' === $item[2] ) {
						$menu[ $idx ][1] = 'edit_pages';
						break;
					}
				}
			}
		}
	},
	999
);

/**
 * Encola el Media Uploader de WordPress solo en la página de Header y Footer.
 */
add_action(
	'admin_enqueue_scripts',
	static function ( string $hook ) {
		if ( 'appearance_page_fs-header-footer' !== $hook ) {
			return;
		}
		wp_enqueue_media();
	}
);

/**
 * Definición de campos de Header y Footer para la interfaz de administración.
 *
 * @return array<string, array{title: string, fields: array<int, array<string, mixed>>}>
 */
function fs_hf_fields_schema( string $lang ): array {
	$is_en = ( 'en' === $lang );

	$menus_choices = array( '' => 'Por defecto (ubicación Cabecera principal)' );
	$nav_menus     = wp_get_nav_menus();
	if ( is_array( $nav_menus ) ) {
		foreach ( $nav_menus as $m ) {
			$menus_choices[ (string) $m->term_id ] = $m->name . ' (ID ' . $m->term_id . ')';
		}
	}

	return array(
		'header' => array(
			'title'  => 'Header',
			'fields' => array(
				array(
					'key'     => 'header_menu_id',
					'label'   => 'Menú a usar en el Header',
					'type'    => 'select',
					'options' => $menus_choices,
					'help'    => 'Selecciona uno de los menús existentes en Apariencia > Menús para este idioma.',
				),
				array(
					'key'         => 'topbar_text',
					'label'       => 'Topbar — Texto',
					'type'        => 'text',
					'placeholder' => $is_en ? 'Contact one of our floating solar experts' : 'Contacta con uno de nuestros expertos en solar flotante',
				),
				array(
					'key'         => 'topbar_phone',
					'label'       => 'Topbar — Teléfono',
					'type'        => 'text',
					'placeholder' => '+34 865 612 910',
				),
				array(
					'key'         => 'topbar_email',
					'label'       => 'Topbar — Email',
					'type'        => 'email',
					'placeholder' => 'isifloating@isigenere.com',
				),
				array(
					'key'   => 'header_logo_desktop',
					'label' => 'Logo Header (Desktop)',
					'type'  => 'image',
					'help'  => 'Si se deja vacío, se usa el logo por defecto del tema.',
				),
				array(
					'key'   => 'header_logo_mobile',
					'label' => 'Logo Header (Mobile)',
					'type'  => 'image',
					'help'  => 'Si se deja vacío, se usa el logo mobile por defecto del tema.',
				),
				array(
					'key'         => 'header_linkedin_url',
					'label'       => 'Link LinkedIn',
					'type'        => 'url',
					'placeholder' => 'https://www.linkedin.com/company/isigenere/?originalSubdomain=es',
				),
				array(
					'key'         => 'header_youtube_url',
					'label'       => 'Link YouTube',
					'type'        => 'url',
					'placeholder' => 'https://www.youtube.com/user/ISIGENERE',
				),
				array(
					'key'         => 'header_cta_text',
					'label'       => 'Botón CTA — Texto',
					'type'        => 'text',
					'placeholder' => $is_en ? 'Get a free study' : 'Obtener un estudio gratis',
				),
				array(
					'key'         => 'header_cta_url',
					'label'       => 'Botón CTA — URL / Ancla',
					'type'        => 'text',
					'placeholder' => '#estudio-viabilidad',
					'help'        => 'Puedes usar un ancla (#estudio-viabilidad), una ruta (/contacto/) o una URL completa.',
				),
			),
		),
		'footer' => array(
			'title'  => 'Footer',
			'fields' => array(
				array(
					'key'         => 'footer_form_title',
					'label'       => 'Formulario — Título',
					'type'        => 'text',
					'placeholder' => $is_en ? 'Knowledge ecosystem' : 'Ecosistema de conocimiento',
				),
				array(
					'key'         => 'footer_form_text',
					'label'       => 'Formulario — Texto',
					'type'        => 'textarea',
					'placeholder' => $is_en
						? 'We share the Floating Solar expertise we have gained since 2008. We only send relevant information about floating solar energy. No spam.'
						: 'Compartimos el conocimiento en Solar Flotante que hemos adquirido desde 2008. Sólo enviamos información relevante sobre la energía solar flotante. Sin spam.',
				),
				array(
					'key'         => 'footer_form_disclaimer',
					'label'       => 'Formulario — Disclaimer / Info legal',
					'type'        => 'textarea',
					'help'        => 'Admite HTML básico (ej. &lt;strong&gt;, &lt;a href="..."&gt;, &lt;br&gt;). Si se deja vacío, se usa el texto legal automático del tema.',
				),
				array(
					'key'         => 'footer_form_comms_label',
					'label'       => 'Formulario — Texto checkbox comunicaciones',
					'type'        => 'text',
					'placeholder' => $is_en ? 'I want to receive informative and commercial communications.' : 'Quiero recibir comunicaciones informativas y comerciales.',
				),
				array(
					'key'         => 'footer_form_submit_text',
					'label'       => 'Formulario — Texto botón enviar',
					'type'        => 'text',
					'placeholder' => $is_en ? 'Keep me informed' : 'Mantenerme informado',
				),
				array(
					'key'   => 'footer_logo',
					'label' => 'Logo Footer',
					'type'  => 'image',
					'help'  => 'Si se deja vacío, se usa el logo blanco por defecto del tema.',
				),
				array(
					'key'         => 'footer_claim',
					'label'       => 'Texto bajo logo',
					'type'        => 'text',
					'placeholder' => $is_en ? 'Floating Solar experts with patented technology since 2008' : 'Expertos en Solar Flotante con tecnología patentada desde 2008',
				),
				array(
					'key'         => 'footer_address',
					'label'       => 'Dirección',
					'type'        => 'textarea',
					'placeholder' => $is_en ? "C/ Chapaprieta Nave 5, P.I. La Casilla,<br>03460 Beneixama, Alicante, Spain" : "C/ Chapaprieta Nave 5, P.I. La Casilla,<br>03460 Beneixama, Alicante, España",
					'help'        => 'Admite &lt;br&gt; para saltos de línea.',
				),
				array(
					'key'         => 'footer_contact_title',
					'label'       => 'Contacto — Título',
					'type'        => 'text',
					'placeholder' => $is_en ? 'Contact' : 'Contacto',
				),
				array(
					'key'         => 'footer_contact_phone',
					'label'       => 'Contacto — Teléfono',
					'type'        => 'text',
					'placeholder' => '+34 865 612 910',
				),
				array(
					'key'         => 'footer_contact_email',
					'label'       => 'Contacto — Email',
					'type'        => 'email',
					'placeholder' => 'isifloating@isigenere.com',
				),
				array(
					'key'         => 'footer_linkedin_url',
					'label'       => 'Contacto — Link LinkedIn',
					'type'        => 'url',
					'placeholder' => 'https://www.linkedin.com/company/isigenere/?originalSubdomain=es',
				),
				array(
					'key'         => 'footer_youtube_url',
					'label'       => 'Contacto — Link YouTube',
					'type'        => 'url',
					'placeholder' => 'https://www.youtube.com/user/ISIGENERE',
				),
				array(
					'key'   => 'footer_image_desktop',
					'label' => 'Imagen del footer (Desktop)',
					'type'  => 'image',
					'help'  => 'Si se deja vacío, se usa la imagen ayudas-desktop.webp del tema.',
				),
				array(
					'key'   => 'footer_image_mobile',
					'label' => 'Imagen del footer (Mobile)',
					'type'  => 'image',
					'help'  => 'Si se deja vacío, se usa la imagen ayudas-mobile.webp del tema.',
				),
				array(
					'key'         => 'footer_image_link',
					'label'       => 'Imagen del footer — Link destino',
					'type'        => 'text',
					'placeholder' => $is_en ? '/en/institutional-support/' : '/apoyo-institucional/',
				),
				array(
					'key'         => 'footer_image_aria',
					'label'       => 'Imagen del footer — Descripción accesible (aria-label)',
					'type'        => 'textarea',
					'placeholder' => $is_en
						? 'Institutional support: Generalitat Valenciana, IVACE, European Union, Ministry of Science, Innovation and Universities, NextGenerationEU, Recovery Plan and State Research Agency'
						: 'Apoyo institucional: Generalitat Valenciana, IVACE, Unión Europea, Ministerio de Ciencia, Innovación y Universidades, NextGenerationEU, Plan de Recuperación y Agencia Estatal de Investigación',
				),
				array(
					'key'         => 'footer_copyright',
					'label'       => 'Copyright',
					'type'        => 'text',
					'placeholder' => '©2026 Isigenere SL',
				),
			),
		),
		'proyectos' => array(
			'title'  => 'Proyectos',
			'fields' => array(
				array(
					'key'         => 'proy_enlace_texto',
					'label'       => 'Fichas de proyecto — Texto del enlace',
					'type'        => 'text',
					'placeholder' => $is_en ? 'See project →' : 'Ver caso →',
					'help'        => 'Se aplica a todas las fichas de proyecto del idioma: carrusel de Inicio, Proyectos destacados, listado de Proyectos y "Otros proyectos" de cada ficha. Incluye la flecha (→) si la quieres.',
				),
			),
		),
	);
}

/**
 * Procesa el guardado del formulario de Header y Footer.
 */
add_action(
	'admin_post_fs_save_header_footer',
	static function () {
		if ( ! current_user_can( 'edit_pages' ) ) {
			wp_die( 'Sin permisos suficientes.', 403 );
		}

		$lang = isset( $_POST['fs_hf_lang'] ) && 'en' === $_POST['fs_hf_lang'] ? 'en' : 'es';
		check_admin_referer( 'fs_hf_save_' . $lang );

		$schema = fs_hf_fields_schema( $lang );
		$input  = isset( $_POST['fs_hf'] ) && is_array( $_POST['fs_hf'] ) ? wp_unslash( $_POST['fs_hf'] ) : array();
		$clean  = array();

		foreach ( $schema as $section ) {
			foreach ( $section['fields'] as $field ) {
				$key  = (string) $field['key'];
				$type = (string) $field['type'];
				$val  = isset( $input[ $key ] ) ? trim( (string) $input[ $key ] ) : '';

				if ( '' === $val ) {
					$clean[ $key ] = '';
					continue;
				}

				switch ( $type ) {
					case 'url':
						$clean[ $key ] = esc_url_raw( $val );
						break;
					case 'email':
						$clean[ $key ] = sanitize_email( $val );
						break;
					case 'textarea':
						$clean[ $key ] = wp_kses_post( $val );
						break;
					case 'select':
						$clean[ $key ] = sanitize_text_field( $val );
						break;
					case 'image':
						$clean[ $key ] = is_numeric( $val ) ? (string) absint( $val ) : esc_url_raw( $val );
						break;
					default:
						$clean[ $key ] = sanitize_text_field( $val );
						break;
				}
			}
		}

		update_option( 'fs_hf_options_' . $lang, $clean, true );

		wp_safe_redirect(
			add_query_arg(
				array(
					'page'    => 'fs-header-footer',
					'lang'    => $lang,
					'updated' => '1',
				),
				admin_url( 'themes.php' )
			)
		);
		exit;
	}
);

/**
 * Renderiza la página de administración en Apariencia > Header y Footer.
 */
function fs_hf_render_admin_page(): void {
	if ( ! current_user_can( 'edit_pages' ) ) {
		wp_die( 'Sin permisos suficientes.', 403 );
	}

	$lang    = ( isset( $_GET['lang'] ) && 'en' === $_GET['lang'] ) ? 'en' : 'es'; // phpcs:ignore WordPress.Security.NonceVerification
	$updated = isset( $_GET['updated'] ) && '1' === $_GET['updated']; // phpcs:ignore WordPress.Security.NonceVerification
	$schema  = fs_hf_fields_schema( $lang );
	$values  = get_option( 'fs_hf_options_' . $lang, array() );
	if ( ! is_array( $values ) ) {
		$values = array();
	}
	?>
	<div class="wrap">
		<h1>Header y Footer</h1>
		<p>Edita los textos, enlaces, menú e imágenes de la cabecera y el pie de página, y los textos comunes de las fichas de proyecto, para cada idioma. Los campos vacíos conservan el valor por defecto del tema.</p>

		<?php if ( $updated ) : ?>
			<div class="notice notice-success is-dismissible"><p>Configuración guardada para <?php echo 'en' === $lang ? 'Inglés (EN)' : 'Español (ES)'; ?>.</p></div>
		<?php endif; ?>

		<h2 class="nav-tab-wrapper">
			<a href="<?php echo esc_url( admin_url( 'themes.php?page=fs-header-footer&lang=es' ) ); ?>" class="nav-tab <?php echo 'es' === $lang ? 'nav-tab-active' : ''; ?>">Español (ES)</a>
			<a href="<?php echo esc_url( admin_url( 'themes.php?page=fs-header-footer&lang=en' ) ); ?>" class="nav-tab <?php echo 'en' === $lang ? 'nav-tab-active' : ''; ?>">English (EN)</a>
		</h2>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="fs_save_header_footer">
			<input type="hidden" name="fs_hf_lang" value="<?php echo esc_attr( $lang ); ?>">
			<?php wp_nonce_field( 'fs_hf_save_' . $lang ); ?>

			<?php foreach ( $schema as $section ) : ?>
				<h2 class="title" style="margin-top:24px;padding-bottom:6px;border-bottom:1px solid #c3c4c7;"><?php echo esc_html( $section['title'] ); ?></h2>
				<table class="form-table" role="presentation">
					<tbody>
						<?php foreach ( $section['fields'] as $field ) : ?>
							<?php
							$key         = (string) $field['key'];
							$type        = (string) $field['type'];
							$val         = isset( $values[ $key ] ) ? (string) $values[ $key ] : '';
							$placeholder = isset( $field['placeholder'] ) ? (string) $field['placeholder'] : '';
							$help        = isset( $field['help'] ) ? (string) $field['help'] : '';
							$input_id    = 'fs-hf-' . $key;
							$input_name  = 'fs_hf[' . $key . ']';
							?>
							<tr>
								<th scope="row"><label for="<?php echo esc_attr( $input_id ); ?>"><?php echo esc_html( $field['label'] ); ?></label></th>
								<td>
									<?php if ( 'select' === $type ) : ?>
										<select id="<?php echo esc_attr( $input_id ); ?>" name="<?php echo esc_attr( $input_name ); ?>" class="regular-text">
											<?php foreach ( (array) $field['options'] as $opt_val => $opt_lbl ) : ?>
												<option value="<?php echo esc_attr( (string) $opt_val ); ?>" <?php selected( $val, (string) $opt_val ); ?>><?php echo esc_html( (string) $opt_lbl ); ?></option>
											<?php endforeach; ?>
										</select>
									<?php elseif ( 'textarea' === $type ) : ?>
										<textarea id="<?php echo esc_attr( $input_id ); ?>" name="<?php echo esc_attr( $input_name ); ?>" rows="3" class="large-text" placeholder="<?php echo esc_attr( $placeholder ); ?>"><?php echo esc_textarea( $val ); ?></textarea>
									<?php elseif ( 'image' === $type ) : ?>
										<?php
										$preview_url = '';
										if ( '' !== $val ) {
											$preview_url = is_numeric( $val ) ? (string) wp_get_attachment_image_url( (int) $val, 'medium' ) : $val;
										}
										?>
										<div class="fs-hf-media-field" data-target="<?php echo esc_attr( $input_id ); ?>">
											<input type="hidden" id="<?php echo esc_attr( $input_id ); ?>" name="<?php echo esc_attr( $input_name ); ?>" value="<?php echo esc_attr( $val ); ?>">
											<div class="fs-hf-media-preview" style="margin-bottom:8px;">
												<?php if ( '' !== $preview_url ) : ?>
													<img src="<?php echo esc_url( $preview_url ); ?>" alt="" style="max-width:240px;max-height:80px;background:#1d2327;padding:6px;border-radius:4px;">
												<?php endif; ?>
											</div>
											<button type="button" class="button fs-hf-media-select">Seleccionar imagen</button>
											<button type="button" class="button fs-hf-media-clear" <?php echo '' === $val ? 'style="display:none;"' : ''; ?>>Usar por defecto</button>
										</div>
									<?php else : ?>
										<input type="<?php echo esc_attr( $type ); ?>" id="<?php echo esc_attr( $input_id ); ?>" name="<?php echo esc_attr( $input_name ); ?>" value="<?php echo esc_attr( $val ); ?>" class="regular-text" placeholder="<?php echo esc_attr( $placeholder ); ?>">
									<?php endif; ?>

									<?php if ( '' !== $help ) : ?>
										<p class="description"><?php echo wp_kses_post( $help ); ?></p>
									<?php endif; ?>
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			<?php endforeach; ?>

			<?php submit_button( 'Guardar cambios (' . strtoupper( $lang ) . ')' ); ?>
		</form>
	</div>
	<script>
	( function ( $ ) {
		$( document ).on( 'click', '.fs-hf-media-select', function ( e ) {
			e.preventDefault();
			var wrap = $( this ).closest( '.fs-hf-media-field' );
			var input = wrap.find( 'input[type="hidden"]' );
			var preview = wrap.find( '.fs-hf-media-preview' );
			var clearBtn = wrap.find( '.fs-hf-media-clear' );

			var frame = wp.media( {
				title: 'Seleccionar imagen',
				button: { text: 'Usar esta imagen' },
				multiple: false
			} );

			frame.on( 'select', function () {
				var att = frame.state().get( 'selection' ).first().toJSON();
				input.val( att.id );
				var src = ( att.sizes && att.sizes.medium ) ? att.sizes.medium.url : att.url;
				preview.html( '<img src="' + src + '" alt="" style="max-width:240px;max-height:80px;background:#1d2327;padding:6px;border-radius:4px;">' );
				clearBtn.show();
			} );

			frame.open();
		} );

		$( document ).on( 'click', '.fs-hf-media-clear', function ( e ) {
			e.preventDefault();
			var wrap = $( this ).closest( '.fs-hf-media-field' );
			wrap.find( 'input[type="hidden"]' ).val( '' );
			wrap.find( '.fs-hf-media-preview' ).empty();
			$( this ).hide();
		} );
	} )( jQuery );
	</script>
	<?php
}
