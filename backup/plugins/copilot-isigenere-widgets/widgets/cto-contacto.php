<?php
/**
 * Contacto — "Formulario por perfil" (Figma 1131:35556 + datos 1131:35666; estados Proveedores 1131:35686 y Candidatos
 * 1131:35751; mobile 1131:44233) — widget de sección. Markup = pattern "cto-contacto" + bloque "cto-contacto" de la
 * referencia (tema: assets/css/sections/cto-contacto.css; pestañas y CV: assets/js/cto/contacto.js; animación:
 * assets/js/cto/anim.js).
 * Editable: título y párrafos de cada perfil (los tres perfiles son fijos: cada uno tiene su pestaña y su formulario),
 * teléfono, correo y links de redes. Las pestañas y los formularios son código (como el bloque de la referencia).
 * GAP heredado: el destino de los datos no está definido (action="#"; el JS valida y no envía).
 */

defined( 'ABSPATH' ) || exit;

class FS_Widget_Cto_Contacto extends FS_Widget_Base {

	const PERFILES = array(
		'clientes'    => 'Clientes',
		'proveedores' => 'Proveedores',
		'candidatos'  => 'Candidatos',
	);

	private static function perfiles( bool $is_en = false ): array {
		return $is_en
			? array(
				'clientes'    => 'Clients',
				'proveedores' => 'Suppliers',
				'candidatos'  => 'Candidates',
			)
			: self::PERFILES;
	}

	public function get_name() {
		return 'fs-cto-contacto';
	}

	public function get_title() {
		return 'Contacto: formulario por perfil';
	}

	public function get_icon() {
		return 'eicon-form-horizontal';
	}

	public static function editable(): array {
		$out = array();
		foreach ( array_keys( self::PERFILES ) as $k ) {
			$out[] = $k . '_titulo';
			$out[] = $k . '_texto';
		}
		return array_merge( $out, array( 'telefono', 'telefono_enlace', 'email', 'email_enlace', 'linkedin', 'youtube' ) );
	}

	protected function register_controls() {
		$campos = array();
		foreach ( self::PERFILES as $k => $nombre ) {
			$campos[ $k . '_titulo' ] = array( 'html', "$nombre: título" );
			$campos[ $k . '_texto' ]  = array( 'textarea', "$nombre: texto" );
		}
		$campos += array(
			'telefono'        => array( 'text', 'Teléfono (texto)' ),
			'telefono_enlace' => array( 'enlace', 'Teléfono (enlace tel:)' ),
			'email'           => array( 'text', 'Correo (texto)' ),
			'email_enlace'    => array( 'enlace', 'Correo (enlace mailto:)' ),
			'linkedin'        => array( 'enlace', 'LinkedIn' ),
			'youtube'         => array( 'enlace', 'YouTube' ),
		);
		$this->campos( $campos );
	}

	/** Perfiles del formulario (bloque cto-contacto de la referencia: campos y textos legales son código). */
	private static function formularios( bool $is_en = false ): array {
		// Pie legal (ISE-043): finalidad de cada perfil (la de su texto anterior) + casillas: [texto, name, obligatoria]
		$privacidad     = array( fs_legal_privacidad(), 'privacidad', true );
		$comunicaciones = array(
			$is_en ? 'I want to receive informative and commercial communications.' : 'Quiero recibir comunicaciones informativas y comerciales.',
			'comunicaciones',
			false,
		);
		return array(
			'clientes'    => array(
				'campos'    => array(
					array( 'nombre', $is_en ? 'First name*' : 'Nombre*', 'text', 'given-name' ),
					array( 'apellidos', $is_en ? 'Last name*' : 'Apellidos*', 'text', 'family-name' ),
					array( 'email', $is_en ? 'Email*' : 'Correo electrónico*', 'email', 'email' ),
					array( 'telefono', $is_en ? 'Mobile phone*' : 'Teléfono móvil*', 'tel', 'tel' ),
					array( 'cargo', $is_en ? 'Job title*' : 'Cargo*', 'text', 'organization-title' ),
					array( 'compania', $is_en ? 'Company*' : 'Compañía*', 'text', 'organization' ),
					array( 'pais', $is_en ? 'Country*' : 'País*', 'pais', 'country-name' ),
					array( 'mensaje', $is_en ? 'Message*' : 'Mensaje*', 'textarea', '' ),
				),
				'finalidad' => $is_en ? 'manage your contact request and reply to you' : 'gestionar tu solicitud de contacto y responderte',
				'legal'     => array( $privacidad, $comunicaciones ),
			),
			'proveedores' => array(
				'campos'    => array(
					array( 'nombre_apellido', $is_en ? 'Full name*' : 'Nombre y apellido*', 'text', 'name' ),
					array( 'email', $is_en ? 'Email*' : 'Correo electrónico*', 'email', 'email' ),
					array( 'telefono', $is_en ? 'Mobile phone*' : 'Teléfono móvil*', 'tel', 'tel' ),
					array( 'cargo', $is_en ? 'Job title*' : 'Cargo*', 'text', 'organization-title' ),
					array( 'compania', $is_en ? 'Company*' : 'Compañía*', 'text', 'organization' ),
					array( 'mensaje', $is_en ? 'Message*' : 'Mensaje*', 'textarea', '' ),
				),
				'finalidad' => $is_en ? 'manage your contact request and reply to you' : 'gestionar tu solicitud de contacto y responderte',
				'legal'     => array( $privacidad, $comunicaciones ),
			),
			'candidatos'  => array(
				'campos'    => array(
					array( 'nombre', $is_en ? 'First name*' : 'Nombre*', 'text', 'given-name' ),
					array( 'apellidos', $is_en ? 'Last name*' : 'Apellidos*', 'text', 'family-name' ),
					array( 'email', $is_en ? 'Email*' : 'Correo electrónico*', 'email', 'email' ),
					array( 'telefono', $is_en ? 'Mobile phone*' : 'Teléfono móvil*', 'tel', 'tel' ),
					array( 'area', $is_en ? 'Area of interest' : 'Área de interés', 'select', '' ),
					array( 'pais', $is_en ? 'Country*' : 'País*', 'pais', 'country-name' ),
					array( 'linkedin', $is_en ? 'LinkedIn profile' : 'Perfil de LinkedIn', 'url', 'url' ),
					array( 'cv', $is_en ? 'Upload CV (PDF | Max. 5 MB)' : 'Subir CV (PDF | Máx. 5 MB)', 'file', '' ),
					array( 'mensaje', $is_en ? 'Message' : 'Mensaje', 'textarea', '' ),
				),
				'finalidad' => $is_en ? 'manage your application and participation in recruitment processes' : 'gestionar tu candidatura y tu participación en procesos de selección',
				'legal'     => array(
					$privacidad,
					array(
						$is_en ? 'I agree that my data and CV may be retained for future recruitment processes.' : 'Acepto que mis datos y mi CV se conserven para futuros procesos de selección.',
						'conservar_cv',
						false,
					),
				),
			),
		);
	}

	/** Un campo del formulario (mismo markup que el bloque de la referencia). */
	private static function campo( string $perfil, array $campo, bool $is_en = false ): string {
		// Figma 1131:35813: opciones del desplegable «Área de interés» (orden alfabético).
		$areas = $is_en
			? array( 'Administration', 'Business Development', 'Finance', 'HR', 'Logistics', 'Marketing', 'Purchasing', 'R&D&I' )
			: array( 'Administración', 'Compras', 'Desarrollo de Negocio', 'Finanzas', 'I+D+i', 'Logística', 'Marketing', 'RR.HH.' );
		list( $name, $label, $type, $auto ) = $campo;
		$id       = 'fs-cto-' . $perfil . '-' . $name;
		$required = '*' === substr( $label, -1 ) ? ' required' : '';
		$sr       = '<span class="screen-reader-text">' . esc_html( rtrim( $label, '*' ) ) . '</span>';
		$auto     = $auto ? ' autocomplete="' . esc_attr( $auto ) . '"' : '';
		if ( 'textarea' === $type ) {
			return sprintf( '<label class="fs-cto-contacto__campo fs-field-fx fs-cto-contacto__campo--mensaje" for="%1$s">%2$s<textarea id="%1$s" name="%3$s" placeholder="%4$s"%5$s></textarea></label>', esc_attr( $id ), $sr, esc_attr( $name ), esc_attr( $label ), $required );
		}
		if ( 'select' === $type || 'pais' === $type ) {
			// País: desplegable con la lista de fs_paises() (ISE-043; antes texto libre)
			$opts = 'pais' === $type ? fs_paises_opciones( $label ) : '<option value="">' . esc_html( $label ) . '</option>';
			foreach ( 'pais' === $type ? array() : $areas as $area ) {
				$opts .= '<option>' . esc_html( $area ) . '</option>';
			}
			return sprintf( '<label class="fs-cto-contacto__campo fs-field-fx fs-cto-contacto__campo--select" for="%1$s">%2$s<select id="%1$s" name="%3$s"%4$s>%5$s</select></label>', esc_attr( $id ), $sr, esc_attr( $name ), $required, $opts );
		}
		if ( 'file' === $type ) {
			$btn_txt = $is_en ? 'ATTACH FILE' : 'ADJUNTAR ARCHIVO';
			return sprintf(
				'<label class="fs-cto-contacto__campo fs-field-fx fs-cto-contacto__campo--archivo" for="%1$s"><span class="fs-cto-contacto__archivo-texto" data-vacio="%2$s">%2$s</span><span class="fs-cto-contacto__archivo-boton" aria-hidden="true">%5$s</span><input id="%1$s" name="%3$s" type="file" accept="application/pdf,.pdf" data-max-mb="5"%4$s></label>',
				esc_attr( $id ),
				esc_html( $label ),
				esc_attr( $name ),
				$required,
				esc_html( $btn_txt )
			);
		}
		$auto .= array( 'email' => ' inputmode="email"', 'tel' => ' inputmode="tel"' )[ $type ] ?? ''; // teclado adecuado en el móvil
		return sprintf( '<label class="fs-cto-contacto__campo fs-field-fx" for="%1$s">%2$s<input id="%1$s" name="%3$s" type="%4$s" placeholder="%5$s"%6$s%7$s></label>', esc_attr( $id ), $sr, esc_attr( $name ), esc_attr( $type ), esc_attr( $label ), $auto, $required );
	}

	protected function render() {
		$s        = $this->get_settings_for_display();
		$is_en    = ( 'en' === ( function_exists( 'fs_idioma_actual' ) ? fs_idioma_actual() : 'es' ) );
		$perfiles = self::perfiles( $is_en );
		$forms    = self::formularios( $is_en );
		$first    = array_key_first( self::PERFILES );
		?>
<section class="wp-block-group alignfull fs-section fs-cto-contacto is-layout-flow wp-block-group-is-layout-flow">
<div class="wp-block-group fs-cto-contacto__izq is-layout-flow wp-block-group-is-layout-flow">
		<?php foreach ( array_keys( self::PERFILES ) as $k ) : ?>
<div class="wp-block-group fs-cto-contacto__perfil fs-cto-contacto__perfil--<?php echo esc_attr( $k ); ?> is-layout-flow wp-block-group-is-layout-flow">
<h1 class="wp-block-heading fs-cto-contacto__title"><?php echo self::html( $s[ $k . '_titulo' ] ); ?></h1>
<?php echo self::parrafos( $s[ $k . '_texto' ], 'fs-cto-contacto__text' ); ?>
</div>
		<?php endforeach; ?>
<div class="wp-block-group fs-cto-contacto__datos is-layout-flow wp-block-group-is-layout-flow">
<p class="fs-cto-contacto__dato fs-cto-contacto__dato--telefono"><a href="<?php echo self::href( $s['telefono_enlace'] ); ?>"><?php echo self::txt( $s['telefono'] ); ?></a></p>
<p class="fs-cto-contacto__dato fs-cto-contacto__dato--email"><a href="<?php echo self::href( $s['email_enlace'] ); ?>"><?php echo self::txt( $s['email'] ); ?></a></p>
<p class="fs-cto-contacto__redes"><a href="<?php echo self::href( $s['linkedin'] ); ?>">LinkedIn</a><a href="<?php echo self::href( $s['youtube'] ); ?>">YouTube</a></p>
</div>
</div>
<div class="fs-cto-contacto__bloque wp-block-copilot-web-isigenere-cto-contacto">
	<div class="fs-cto-contacto__caja" aria-hidden="true"></div>
	<div class="fs-cto-contacto__tabs" role="tablist" aria-label="<?php echo esc_attr( $is_en ? 'Contact profile' : 'Perfil de contacto' ); ?>">
		<?php foreach ( $perfiles as $k => $tab ) : ?>
		<button type="button" role="tab" class="fs-cto-contacto__tab<?php echo $k === $first ? ' is-active' : ''; ?>" id="fs-cto-tab-<?php echo esc_attr( $k ); ?>" aria-controls="fs-cto-form-<?php echo esc_attr( $k ); ?>" aria-selected="<?php echo $k === $first ? 'true' : 'false'; ?>"<?php echo $k === $first ? '' : ' tabindex="-1"'; ?> data-perfil="<?php echo esc_attr( $k ); ?>"><span><?php echo esc_html( $tab ); ?></span></button>
		<?php endforeach; ?>
	</div>
	<div class="fs-cto-contacto__forms">
		<?php foreach ( $forms as $k => $f ) : ?>
		<form class="fs-cto-contacto__form" id="fs-cto-form-<?php echo esc_attr( $k ); ?>" role="tabpanel" aria-labelledby="fs-cto-tab-<?php echo esc_attr( $k ); ?>" data-perfil="<?php echo esc_attr( $k ); ?>" action="#" method="post" enctype="multipart/form-data"<?php echo $k === $first ? '' : ' hidden'; ?>>
			<input type="hidden" name="perfil" value="<?php echo esc_attr( $k ); ?>">
			<div class="fs-cto-contacto__campos">
				<?php
				foreach ( $f['campos'] as $c ) {
					echo self::campo( $k, $c, $is_en ); // phpcs:ignore WordPress.Security.EscapeOutput -- escapado en campo().
				}
				?>
			</div>
			<div class="fs-cto-contacto__pie">
				<p class="fs-cto-contacto__obligatorios"><?php echo esc_html( $is_en ? '* Required fields' : '* Campos obligatorios' ); ?></p><?php // ISE-045: vuelve (pedido de la clienta) ?>
				<?php echo fs_info_legal( $f['finalidad'], 'fs-cto-contacto__info-legal' ); // phpcs:ignore WordPress.Security.EscapeOutput -- escapado en fs_info_legal() ?>
				<?php foreach ( $f['legal'] as $i => list( $texto, $fs_name, $fs_req ) ) : ?>
				<label class="fs-cto-contacto__legal" for="fs-cto-<?php echo esc_attr( $k . '-legal-' . $i ); ?>">
					<input id="fs-cto-<?php echo esc_attr( $k . '-legal-' . $i ); ?>" name="<?php echo esc_attr( $fs_name ); ?>" type="checkbox"<?php echo $fs_req ? ' required' : ''; ?>>
					<span><?php echo wp_kses( $texto, array( 'a' => array( 'href' => array() ) ) ); ?></span>
				</label>
				<?php endforeach; ?>
				<button type="submit" class="fs-cto-contacto__submit fs-btn-fx"><?php echo esc_html( $is_en ? 'Contact' : 'Contactar' ); ?></button>
			</div>
		</form>
		<?php endforeach; ?>
	</div>
</div>
</section>
		<?php
	}
}
