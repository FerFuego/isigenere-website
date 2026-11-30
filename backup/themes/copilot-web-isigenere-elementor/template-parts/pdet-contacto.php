<?php
/**
 * Copiado de blocks/pdet-contacto/render.php de la referencia (lo imprime single-proyecto.php del tema hijo: Elementor gratis no
 * tiene plantillas de entrada). Mismo markup, así assets/css/sections/pdet-*.css y la animación andan sin cambios.
 *
 * "¿Quieres desarrollar un proyecto similar?" — Figma Proyecto 1131:39709 (caja verde 413×672) / mobile 1131:43219.
 * Igual en todas las fichas (FICHAS 779:934). GAP: destino de los datos pendiente (action="#", validación nativa).
 * Lleva el proyecto en un campo oculto para saber desde qué ficha escribieron.
 */

defined( 'ABSPATH' ) || exit;

$fs_id    = function_exists( 'fs_pdet_post_id' ) ? fs_pdet_post_id( null ) : get_the_ID();
$fs_is_en = ( 'en' === ( function_exists( 'fs_idioma_actual' ) ? fs_idioma_actual() : 'es' ) );
$fs_pre   = 'fs-pdet-ct-';
$fs_field = static function ( $name, $label, $type = 'text' ) use ( $fs_pre ) {
	printf(
		'<label class="fs-pdet-ct__field fs-field-fx" for="%1$s"><span class="screen-reader-text">%2$s</span><input id="%1$s" name="%3$s" type="%4$s" placeholder="%2$s"%5$s required></label>',
		esc_attr( $fs_pre . $name ),
		esc_attr( $label ),
		esc_attr( $name ),
		esc_attr( $type ),
		array( 'email' => ' autocomplete="email" inputmode="email"', 'tel' => ' autocomplete="tel" inputmode="tel"' )[ $type ] ?? '' // formato: formularios.js
	);
};
?>
<div class="fs-pdet-ct wp-block-copilot-web-isigenere-pdet-contacto">
	<p class="fs-pdet-ct__title"><?php echo $fs_is_en ? 'Want to develop a similar project?<br>We can help you.' : '¿Quieres desarrollar un proyecto similar?<br>Te ayudamos.'; ?></p>
	<p class="fs-pdet-ct__text"><?php echo esc_html( $fs_is_en ? 'We will contact you within 48 hours.' : 'Contactaremos contigo antes de 48 horas.' ); ?></p>
	<form class="fs-pdet-ct__form" action="#" method="post">
		<input type="hidden" name="proyecto" value="<?php echo esc_attr( get_the_title( $fs_id ) ); ?>">
		<?php
		$fs_field( 'nombre', $fs_is_en ? 'First name*' : 'Nombre*' );
		$fs_field( 'apellidos', $fs_is_en ? 'Last name*' : 'Apellidos*' );
		$fs_field( 'email', $fs_is_en ? 'Email*' : 'Correo electrónico*', 'email' );
		$fs_field( 'telefono', $fs_is_en ? 'Mobile phone*' : 'Teléfono móvil*', 'tel' );
		$fs_field( 'compania', $fs_is_en ? 'Company*' : 'Compañía*' );
		?>
		<label class="fs-pdet-ct__field fs-field-fx fs-pdet-ct__mensaje" for="<?php echo esc_attr( $fs_pre . 'mensaje' ); ?>"><span class="screen-reader-text"><?php echo esc_html( $fs_is_en ? 'Message*' : 'Mensaje*' ); ?></span><textarea id="<?php echo esc_attr( $fs_pre . 'mensaje' ); ?>" name="mensaje" placeholder="<?php echo esc_attr( $fs_is_en ? 'Message*' : 'Mensaje*' ); ?>" rows="4" required></textarea></label>
		<?php // Pie legal común (ISE-043; fs_info_legal y fs_legal_privacidad: plugin, includes/legal.php) ?>
		<p class="fs-pdet-ct__obligatorios"><?php echo esc_html( $fs_is_en ? '* Required fields' : '* Campos obligatorios' ); ?></p><?php // ISE-045: vuelve (pedido de la clienta) ?>
		<?php echo fs_info_legal( $fs_is_en ? 'manage your contact request and reply to you' : 'gestionar tu solicitud de contacto y responderte', 'fs-pdet-ct__info-legal' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<label class="fs-pdet-ct__legal" for="<?php echo esc_attr( $fs_pre . 'privacidad' ); ?>">
			<input id="<?php echo esc_attr( $fs_pre . 'privacidad' ); ?>" name="privacidad" type="checkbox" required>
			<span><?php echo fs_legal_privacidad(); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
		</label>
		<label class="fs-pdet-ct__legal" for="<?php echo esc_attr( $fs_pre . 'comunicaciones' ); ?>">
			<input id="<?php echo esc_attr( $fs_pre . 'comunicaciones' ); ?>" name="comunicaciones" type="checkbox">
			<span><?php echo esc_html( $fs_is_en ? 'I want to receive informative and commercial communications.' : 'Quiero recibir comunicaciones informativas y comerciales.' ); ?></span>
		</label>
		<button type="submit" class="fs-pdet-ct__submit fs-btn-fx"><?php echo esc_html( $fs_is_en ? 'Contact' : 'Contactar' ); ?></button>
	</form>
</div>
