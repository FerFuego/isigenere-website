<?php
/**
 * Formulario "Estudio de Viabilidad Inicial" (componente único de Figma 908:2958; en la Home, instancia 1131:32509) —
 * widget de sección. Markup = bloque "form-estudio" de la referencia (tema: assets/css/sections/form-estudio-bloque.css +
 * form-estudio.css). Es igual en todas las páginas y se edita en el código: nada editable por el Editor.
 * Variante "pagina" = pattern form-estudio-pagina de la referencia (wrapper .fs-ev-pagina), para las páginas interiores.
 * Opciones de «Relación con el cuerpo de agua», país en desplegable, formatos de correo/teléfono (formularios.js) y
 * bloque legal: ISE-043, pedidos del cliente. GAP: el destino de los datos no está definido (TODO).
 */

defined( 'ABSPATH' ) || exit;

class FS_Widget_Form_Estudio extends FS_Widget_Base {

	public function get_name() {
		return 'fs-form-estudio';
	}

	public function get_title() {
		return 'Formulario Estudio de Viabilidad';
	}

	public function get_icon() {
		return 'eicon-form-horizontal';
	}

	public static function editable(): array {
		return array();
	}

	protected function register_controls() {
		$this->campos( array( 'variante' => array( 'select', 'Variante (diseño)', array( '' => 'Home', 'pagina' => 'Página interior' ) ) ), 'Diseño' );
	}

	protected function render() {
		$fs_variante = $this->get_settings_for_display( 'variante' );
		$fs_lang     = function_exists( 'fs_idioma_actual' ) ? fs_idioma_actual() : 'es';
		$fs_is_en    = ( 'en' === $fs_lang );
		$fs_uri = static fn( $path ) => esc_url( get_stylesheet_directory_uri() . '/' . $path );
		$fs_id  = static fn( $name ) => 'fs-ev-' . $name;
		// autocomplete e inputmode por tipo: el navegador ofrece los datos guardados y, en el móvil, el teclado adecuado
		$fs_extra = array(
			'email' => ' autocomplete="email" inputmode="email"',
			'tel'   => ' autocomplete="tel" inputmode="tel"',
		);
		$fs_field = static function ( $name, $label, $type = 'text', $required = true ) use ( $fs_id, $fs_extra ) {
			printf(
				'<label class="fs-ev__field" for="%1$s"><span class="screen-reader-text">%2$s</span><input id="%1$s" name="%3$s" type="%4$s" placeholder="%2$s"%5$s%6$s></label>',
				esc_attr( $fs_id( $name ) ),
				esc_attr( $label ),
				esc_attr( $name ),
				esc_attr( $type ),
				$fs_extra[ $type ] ?? '',
				$required ? ' required' : ''
			);
		};
		$fs_chevron = "background-image:url('" . $fs_uri( 'assets/icons/chevron.svg' ) . "')"; // la flecha del menú (Conocimiento), ISE-043
		$fs_relaciones = $fs_is_en
			? array( 'Manager', 'Owner', 'Supplier', 'User', 'Other' )
			: array( 'Gestor', 'Propietario', 'Proveedor', 'Usuario', 'Otra' );
		?>
<div class="wp-block-group alignfull fs-ev-wrap<?php echo 'pagina' === $fs_variante ? ' fs-ev-pagina' : ''; ?> is-layout-flow wp-block-group-is-layout-flow">
<div class="fs-section fs-ev wp-block-copilot-web-isigenere-form-estudio" id="estudio-viabilidad">
	<div class="fs-ev__copy">
		<h2 class="fs-ev__title"><?php echo esc_html( $fs_is_en ? 'Do you have a floating solar project in mind?' : '¿Tienes un proyecto solar flotante en mente?' ); ?></h2>
		<p class="fs-ev__text"><?php echo $fs_is_en ? 'Get a personalized <strong>Initial Feasibility Study </strong><strong>signed by an expert engineer</strong> from our team with the <strong>ideal solution</strong> for the water body you want to turn into a valuable <strong>energy asset.</strong>' : 'Accede a un <strong>Estudio de Viabilidad Inicial </strong>personalizado<strong> firmado por un ingeniero</strong> experto de nuestro equipo con la <strong>solución idónea,</strong> para el cuerpo de agua que quieras convertir en un <strong>activo energético </strong>de valor.'; ?></p>
		<p class="fs-ev__incluye-title"><?php echo esc_html( $fs_is_en ? 'What does it include?' : '¿Qué incluye?' ); ?></p>
		<ol class="fs-ev__incluye">
			<li><span class="fs-ev__num">1</span><span><?php echo $fs_is_en ? 'The recommended energy <strong>capacity</strong>' : 'La <strong>potencia</strong> energética recomendada'; ?></span></li>
			<li><span class="fs-ev__num">2</span><span><?php echo $fs_is_en ? 'The initial <strong>layout</strong> of the floating solar system' : 'El <strong>plano</strong> inicial del sistema solar flotante'; ?></span></li>
			<li><span class="fs-ev__num">3</span><span><?php echo $fs_is_en ? 'The estimated <strong>budget</strong>' : 'El <strong>presupuesto</strong> aproximado'; ?></span></li>
		</ol>
		<hr class="fs-ev__divider">
		<p class="fs-ev__promesa"><?php echo $fs_is_en ? 'We reply within 48 hours.<br>No commitment, no cost, no sales pitch.' : 'Te respondemos en menos de 48 horas.<br>Sin compromiso, sin coste, sin discurso comercial.'; ?></p>
		<div class="fs-ev__tip">
			<button type="button" class="fs-ev__porque" aria-describedby="fs-ev-pop-porque"><?php echo esc_html( $fs_is_en ? 'Why do we ask for this information?' : '¿Por qué solicitamos esta información?' ); ?></button>
			<span class="fs-ev__pop" id="fs-ev-pop-porque" role="tooltip">
				<span class="fs-ev__pop-title"><?php echo esc_html( $fs_is_en ? 'Why do we ask for this information?' : '¿Por qué solicitamos esta información?' ); ?></span>
				<span class="fs-ev__pop-text"><?php echo esc_html( $fs_is_en ? 'We only collect the information needed to fulfill your request for a personalized Initial Feasibility Study prepared by Isigenere\'s floating solar engineering experts, as well as to verify the relationship between the applicant and the water body in order to prevent fraudulent requests.' : 'Recogemos únicamente la información que nos permite cumplir con tu petición de un Estudio de Viabilidad Inicial personalizado realizado por ingenieros expertos en Solar flotante de Isigenere. Además de establecer la relación entre el solicitante y el cuerpo de agua, evitando con ello solicitudes fraudulentas.' ); ?></span>
			</span>
		</div>
	</div>

	<form class="fs-ev__form" action="#" method="post">
		<p class="fs-ev__label"><?php echo esc_html( $fs_is_en ? 'Let\'s start by getting to know you' : 'Empecemos por conocerte' ); ?></p>
		<div class="fs-ev__row"><?php $fs_field( 'nombre', $fs_is_en ? 'First name*' : 'Nombre*' ); $fs_field( 'apellidos', $fs_is_en ? 'Last name*' : 'Apellidos*' ); ?></div>
		<div class="fs-ev__row"><?php $fs_field( 'email', $fs_is_en ? 'Email*' : 'Correo electrónico*', 'email' ); $fs_field( 'telefono', $fs_is_en ? 'Mobile phone*' : 'Teléfono móvil*', 'tel' ); ?></div>
		<div class="fs-ev__row"><?php $fs_field( 'cargo', $fs_is_en ? 'Job title*' : 'Cargo*' ); $fs_field( 'compania', $fs_is_en ? 'Company*' : 'Compañía*' ); ?></div>
		<label class="fs-ev__field fs-ev__select" for="<?php echo esc_attr( $fs_id( 'relacion' ) ); ?>">
			<span class="screen-reader-text"><?php echo esc_html( $fs_is_en ? 'Relationship with the water body' : 'Relación con el cuerpo de agua' ); ?></span>
			<select id="<?php echo esc_attr( $fs_id( 'relacion' ) ); ?>" name="relacion" style="<?php echo esc_attr( $fs_chevron ); ?>">
				<option value=""><?php echo esc_html( $fs_is_en ? 'Relationship with the water body' : 'Relación con el cuerpo de agua' ); ?></option>
				<?php foreach ( $fs_relaciones as $fs_rel ) : // orden alfabético, «Otra» al final ?>
					<option><?php echo esc_html( $fs_rel ); ?></option>
				<?php endforeach; ?>
			</select>
		</label>
		<span class="fs-ev__spacer" aria-hidden="true"></span>
		<p class="fs-ev__label"><?php echo esc_html( $fs_is_en ? 'Tell us about the project' : 'Cuéntanos sobre el proyecto' ); ?></p>
		<div class="fs-ev__row">
			<label class="fs-ev__field fs-ev__select" for="<?php echo esc_attr( $fs_id( 'pais' ) ); ?>">
				<span class="screen-reader-text"><?php echo esc_html( $fs_is_en ? 'Country' : 'País' ); ?></span>
				<select id="<?php echo esc_attr( $fs_id( 'pais' ) ); ?>" name="pais" autocomplete="country-name" required style="<?php echo esc_attr( $fs_chevron ); ?>"><?php echo fs_paises_opciones( $fs_is_en ? 'Country*' : 'País*' ); // phpcs:ignore WordPress.Security.EscapeOutput -- escapado en fs_paises_opciones ?></select>
			</label>
			<?php $fs_field( 'cuerpo_de_agua', $fs_is_en ? 'Name of the water body' : 'Nombre del cuerpo de agua', 'text', false ); ?>
		</div>
		<p class="fs-ev__gps fs-ev__tip"><?php echo esc_html( $fs_is_en ? 'Water body GPS coordinates*' : 'Coordenadas GPS del cuerpo de agua*' ); ?> <button type="button" class="fs-ev__info" aria-label="<?php echo esc_attr( $fs_is_en ? 'How to find the GPS coordinates of the water body?' : '¿Cómo saber las coordenadas GPS del cuerpo de agua?' ); ?>" aria-describedby="fs-ev-pop-gps">i</button>
			<span class="fs-ev__pop" id="fs-ev-pop-gps" role="tooltip">
				<span class="fs-ev__pop-title"><?php echo esc_html( $fs_is_en ? 'How to find the GPS coordinates of the water body?' : '¿Cómo saber las coordenadas GPS del cuerpo de agua?' ); ?></span>
				<span class="fs-ev__pop-text"><?php echo $fs_is_en ? 'To find the Latitude and Longitude of the location according to the World Geodetic System 84 (WGS 84), you can visit <a href="https://gps-coordinates.net/" target="_blank" rel="noopener">gps-coordinates.net</a>. Search for the water body on the map and click on it to see the Latitude and Longitude in the DD (decimal degrees) fields.' : 'Para conocer la Latitud y Longitud de la ubicación según World Geodetic System 84 (WGS 84), el sistema geodésico de coordenadas geográficas mundial, puedes acceder a <a href="https://gps-coordinates.net/" target="_blank" rel="noopener">gps-coordinates.net</a>. Buscando en el mapa el cuerpo de agua y haciendo clic sobre él, te mostrará la Latitud y Longitud en los campos DD (decimal degrees).'; ?></span>
			</span>
		</p>
		<div class="fs-ev__row"><?php $fs_field( 'latitud', $fs_is_en ? 'Latitude*' : 'Latitud*' ); $fs_field( 'longitud', $fs_is_en ? 'Longitude*' : 'Longitud*' ); ?></div>
		<span class="fs-ev__spacer" aria-hidden="true"></span>
		<p class="fs-ev__label"><?php echo esc_html( $fs_is_en ? 'Would you like to add any details?' : '¿Quieres añadir algún detalle?' ); ?></p>
		<label class="fs-ev__textarea" for="<?php echo esc_attr( $fs_id( 'mensaje' ) ); ?>">
			<span class="screen-reader-text"><?php echo esc_html( $fs_is_en ? 'Message' : 'Mensaje' ); ?></span>
			<textarea id="<?php echo esc_attr( $fs_id( 'mensaje' ) ); ?>" name="mensaje" rows="5"><?php echo esc_textarea( $fs_is_en ? 'I would like to receive a personalized Initial Feasibility Study prepared by floating solar engineering experts for the indicated water body, including the installable capacity, an initial layout, and an estimated budget. No commitment and completely free of charge. I request that the information provided be kept confidential. Thank you very much.' : 'Me gustaría recibir un Estudio de Viabilidad Inicial personalizado realizado por ingenieros expertos en Solar flotante para el cuerpo de agua que indico, que incluya la potencia que se podría instalar, un diseño inicial y un presupuesto aproximado. Sin compromiso y totalmente gratuito. Solicito que la información facilitada sea confidencial. Muchas gracias.' ); ?></textarea>
		</label>
		<p class="fs-ev__obligatorios"><?php echo esc_html( $fs_is_en ? '*Required fields' : '*Campos obligatorios' ); ?></p><?php // ISE-045: vuelve (pedido de la clienta) ?>
		<?php echo fs_info_legal( $fs_is_en ? 'process your request and contact you to send the study' : 'atender tu solicitud y contactar para enviarte el estudio', 'fs-ev__info-legal' ); // phpcs:ignore WordPress.Security.EscapeOutput -- escapado en fs_info_legal() ?>
		<label class="fs-ev__legal" for="<?php echo esc_attr( $fs_id( 'privacidad' ) ); ?>">
			<input id="<?php echo esc_attr( $fs_id( 'privacidad' ) ); ?>" name="privacidad" type="checkbox" required>
			<span><?php echo fs_legal_privacidad(); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
		</label>
		<label class="fs-ev__legal" for="<?php echo esc_attr( $fs_id( 'comunicaciones' ) ); ?>">
			<input id="<?php echo esc_attr( $fs_id( 'comunicaciones' ) ); ?>" name="comunicaciones" type="checkbox">
			<span><?php echo esc_html( $fs_is_en ? 'I want to receive informative and commercial communications.' : 'Quiero recibir comunicaciones informativas y comerciales.' ); ?></span>
		</label>
		<button type="submit" class="fs-ev__submit"><?php echo esc_html( $fs_is_en ? 'Request Feasibility Study' : 'Solicitar Estudio de Viabilidad' ); ?></button>
	</form>
</div></div>
		<?php
	}
}
