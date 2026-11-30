<?php
/**
 * Información legal básica de los formularios (ISE-043, texto del cliente para el formulario de estudio, aplicado a
 * todos): Responsable, Finalidad (la de cada formulario), Destinatarios y Derechos, con link a la Política de Privacidad.
 * Debajo, cada formulario lleva la casilla obligatoria «Acepto la Política de Privacidad.» (fs_legal_privacidad()).
 */

defined( 'ABSPATH' ) || exit;

function fs_legal_link(): string {
	$is_en = ( 'en' === ( function_exists( 'fs_idioma_actual' ) ? fs_idioma_actual() : 'es' ) );
	$url   = function_exists( 'fs_pagina_url' )
		? fs_pagina_url( 'politica-de-privacidad', $is_en ? '/en/privacy-policy/' : '/politica-de-privacidad/' )
		: home_url( $is_en ? '/en/privacy-policy/' : '/politica-de-privacidad/' );
	$label = $is_en ? 'Privacy Policy' : 'Política de Privacidad';
	return '<a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a>';
}

/** Párrafo de información legal; $clase = la del formulario (más la común .fs-info-legal). */
function fs_info_legal( string $finalidad, string $clase = '' ): string {
	$is_en = ( 'en' === ( function_exists( 'fs_idioma_actual' ) ? fs_idioma_actual() : 'es' ) );
	$attr  = $clase ? ' ' . esc_attr( $clase ) : '';
	if ( $is_en ) {
		return '<p class="fs-info-legal' . $attr . '"><strong>Controller:</strong> Isigenere S.L. <strong>Purpose:</strong> '
			. esc_html( $finalidad ) . '. <strong>Recipients:</strong> we do not share your data with third parties, except under legal obligation. <strong>Rights:</strong> access, rectification, portability, erasure, restriction, objection and other rights detailed in our '
			. fs_legal_link() . '.</p>';
	}
	return '<p class="fs-info-legal' . $attr . '"><strong>Responsable:</strong> Isigenere S.L. <strong>Finalidad:</strong> '
		. esc_html( $finalidad ) . '. <strong>Destinatarios:</strong> no cedemos tus datos a terceros, salvo obligación legal. <strong>Derechos:</strong> acceso, rectificación, portabilidad, supresión, limitación, oposición y otros derechos detallados en '
		. fs_legal_link() . '.</p>';
}

/** Texto de la casilla obligatoria. */
function fs_legal_privacidad(): string {
	$is_en = ( 'en' === ( function_exists( 'fs_idioma_actual' ) ? fs_idioma_actual() : 'es' ) );
	return ( $is_en ? 'I accept the ' : 'Acepto la ' ) . fs_legal_link() . '.';
}
