<?php
/**
 * FAQs / Preguntas frecuentes (widget fs-faqs-preguntas del plugin): filtros por categoría + buscador
 * (assets/js/faqs/faqs.js) y anim.js (ajustes de la capa común de animación), copiados de la referencia. Tienen que
 * correr en este orden y ANTES de assets/js/motion.js: se encolan con la prioridad por defecto (10), antes que los
 * scripts comunes de functions.php (20); todos son defer y se ejecutan en orden. Sin .fs-faqs-preguntas no hacen nada.
 *
 * Además, centraliza el banco de preguntas frecuentes por idioma activo (Polylang ES/EN) para que la página de FAQs
 * (ID 206 en ES / ID 2602 en EN) actúe como única fuente de verdad (Single Source of Truth) para la Home, Aplicaciones
 * y cualquier otra sección que consuma FAQs.
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'wp_enqueue_scripts',
	static function () {
		foreach ( array( 'faqs' => 'fs-faqs', 'anim' => 'fs-faqs-anim' ) as $name => $handle ) {
			$rel = 'assets/js/faqs/' . $name . '.js';
			if ( file_exists( get_theme_file_path( $rel ) ) ) {
				wp_enqueue_script( $handle, get_theme_file_uri( $rel ), array(), (string) filemtime( get_theme_file_path( $rel ) ), array( 'strategy' => 'defer', 'in_footer' => true ) );
			}
		}
	}
);

/**
 * Devuelve el ID de la página maestra de Preguntas Frecuentes en el idioma indicado (o el idioma actual).
 */
function fs_faqs_pagina_id( string $lang = '' ): int {
	if ( '' === $lang ) {
		$lang = function_exists( 'fs_idioma_actual' ) ? fs_idioma_actual() : 'es';
	}
	$base_id = 206; // Página "Preguntas frecuentes" (ES)
	$page    = get_page_by_path( 'preguntas-frecuentes' );
	if ( $page instanceof WP_Post ) {
		$base_id = (int) $page->ID;
	}
	if ( function_exists( 'pll_get_post' ) ) {
		$tr_id = (int) pll_get_post( $base_id, $lang );
		if ( $tr_id > 0 ) {
			return $tr_id;
		}
	}
	if ( 'en' === $lang ) {
		$en_page = get_page_by_path( 'frequently-asked-questions' );
		if ( $en_page instanceof WP_Post ) {
			return (int) $en_page->ID;
		}
		return 2602;
	}
	return $base_id;
}

/**
 * Extrae recursivamente la lista de preguntas del widget `fs-faqs-preguntas` dentro del árbol de Elementor.
 *
 * @param array<int, mixed> $elements Nodos de Elementor.
 * @return array<int, array<string, mixed>>
 */
function fs_faqs_extraer_de_arbol( array $elements ): array {
	foreach ( $elements as $el ) {
		if ( ! is_array( $el ) ) {
			continue;
		}
		if ( 'widget' === ( $el['elType'] ?? '' ) && 'fs-faqs-preguntas' === ( $el['widgetType'] ?? '' ) ) {
			$preguntas = $el['settings']['preguntas'] ?? array();
			if ( is_array( $preguntas ) && ! empty( $preguntas ) ) {
				return array_values( $preguntas );
			}
		}
		if ( ! empty( $el['elements'] ) && is_array( $el['elements'] ) ) {
			$found = fs_faqs_extraer_de_arbol( $el['elements'] );
			if ( ! empty( $found ) ) {
				return $found;
			}
		}
	}
	return array();
}

/**
 * Obtiene todas las preguntas de la página de FAQs del idioma indicado, indexadas también por `_id` y orden.
 *
 * @param string $lang Código de idioma ('es', 'en'). Vacío = idioma actual.
 * @return array{lista: array<int, array{id: string, pregunta: string, respuesta: string, categorias: string}>, por_id: array<string, array{id: string, pregunta: string, respuesta: string, categorias: string}>}
 */
function fs_faqs_banco( string $lang = '' ): array {
	static $cache = array();
	if ( '' === $lang ) {
		$lang = function_exists( 'fs_idioma_actual' ) ? fs_idioma_actual() : 'es';
	}
	if ( isset( $cache[ $lang ] ) ) {
		return $cache[ $lang ];
	}

	$page_id = fs_faqs_pagina_id( $lang );
	$raw     = $page_id > 0 ? get_post_meta( $page_id, '_elementor_data', true ) : '';
	$tree    = is_array( $raw ) ? $raw : ( json_decode( (string) $raw, true ) ?: array() );
	$items   = is_array( $tree ) ? fs_faqs_extraer_de_arbol( $tree ) : array();

	$lista  = array();
	$por_id = array();
	foreach ( $items as $idx => $item ) {
		if ( ! is_array( $item ) ) {
			continue;
		}
		$id   = isset( $item['_id'] ) && '' !== (string) $item['_id'] ? (string) $item['_id'] : 'faq_' . $idx;
		$norm = array(
			'_id'        => $id,
			'pregunta'   => (string) ( $item['pregunta'] ?? '' ),
			'respuesta'  => (string) ( $item['respuesta'] ?? '' ),
			'categorias' => (string) ( $item['categorias'] ?? '' ),
		);
		if ( '' === trim( $norm['pregunta'] ) ) {
			continue;
		}
		$lista[]         = $norm;
		$por_id[ $id ]   = $norm;
	}

	$cache[ $lang ] = array(
		'lista'  => $lista,
		'por_id' => $por_id,
	);
	return $cache[ $lang ];
}

/**
 * Opciones para controles SELECT de Elementor: permite elegir qué pregunta de la página de FAQs mostrar en cada posición.
 * Usa los `_id` estables (`fc60001`..`fc6002e`) compartidos entre Español e Inglés.
 *
 * @return array<string, string>
 */
function fs_faqs_opciones_select(): array {
	$banco = fs_faqs_banco( 'es' );
	if ( empty( $banco['lista'] ) ) {
		$banco = fs_faqs_banco();
	}
	$opciones = array(
		'' => '— Automático (según orden por defecto) —',
	);
	foreach ( $banco['lista'] as $idx => $item ) {
		$num = str_pad( (string) ( $idx + 1 ), 2, '0', STR_PAD_LEFT );
		$opciones[ $item['_id'] ] = $num . '. ' . wp_html_excerpt( wp_strip_all_tags( $item['pregunta'] ), 75, '…' );
	}
	return $opciones;
}

/**
 * Resuelve la lista de preguntas a renderizar en una sección (ej. Home o Aplicaciones) enlazada con la página de FAQs.
 *
 * Prioridad de enlace para cada fila:
 * 1. `faq_id` explícito seleccionado en el control del widget (ej. `fc60001`).
 * 2. Coincidencia por `_id` de repeater si ya usa el ID de FAQs (`fc600...`).
 * 3. Coincidencia exacta/normalizada del texto de la pregunta con el banco de FAQs (ES o EN, traduciendo automáticamente al idioma actual).
 * 4. Ítem por defecto según `$default_ids` en esa posición (ej. las 5 primeras `fc60001..fc60005` en Home, o `fc60006..fc6000b` en Aplicaciones).
 * 5. Fallback al texto manual guardado en la fila si no existe en el banco.
 *
 * @param array<int, array<string, mixed>> $filas       Filas configuradas en el widget (puede estar vacío).
 * @param array<int, string>               $default_ids IDs por defecto de la página de FAQs para esa sección.
 * @param string                           $lang        Idioma ('es' o 'en'). Vacío = idioma actual.
 * @return array<int, array{pregunta: string, respuesta: string, categorias?: string}>
 */
function fs_faqs_resolver_items( array $filas, array $default_ids = array(), string $lang = '' ): array {
	if ( '' === $lang ) {
		$lang = function_exists( 'fs_idioma_actual' ) ? fs_idioma_actual() : 'es';
	}
	$banco_actual = fs_faqs_banco( $lang );
	if ( empty( $banco_actual['lista'] ) ) {
		return $filas;
	}

	// Mapa inverso de texto normalizado (en ES y EN) -> _id de pregunta, para enlazar preguntas preexistentes sin perder su selección.
	$banco_es  = fs_faqs_banco( 'es' );
	$banco_en  = fs_faqs_banco( 'en' );
	$norm_fn   = static function ( string $s ): string {
		$s = remove_accents( $s );
		return trim( preg_replace( '/\s+/', ' ', mb_strtolower( $s ) ) );
	};
	$texto_a_id = array();
	foreach ( array( $banco_es['lista'], $banco_en['lista'] ) as $lista_idioma ) {
		foreach ( $lista_idioma as $it ) {
			$k = $norm_fn( $it['pregunta'] );
			if ( '' !== $k ) {
				$texto_a_id[ $k ] = $it['_id'];
			}
		}
	}

	$resueltas = array();
	$filas     = array_values( $filas );

	// Si no hay filas cargadas en el widget, usamos directamente los IDs por defecto de la sección.
	if ( empty( $filas ) && ! empty( $default_ids ) ) {
		foreach ( $default_ids as $def_id ) {
			if ( isset( $banco_actual['por_id'][ $def_id ] ) ) {
				$resueltas[] = $banco_actual['por_id'][ $def_id ];
			}
		}
		return $resueltas;
	}

	foreach ( $filas as $idx => $fila ) {
		if ( ! is_array( $fila ) ) {
			continue;
		}
		$target_id = '';

		// 1. Selector explícito faq_id
		if ( ! empty( $fila['faq_id'] ) && is_string( $fila['faq_id'] ) && isset( $banco_actual['por_id'][ $fila['faq_id'] ] ) ) {
			$target_id = $fila['faq_id'];
		}

		// 2. El propio _id de la fila coincide con un _id del banco (fc60001...)
		if ( '' === $target_id && ! empty( $fila['_id'] ) && isset( $banco_actual['por_id'][ (string) $fila['_id'] ] ) ) {
			$target_id = (string) $fila['_id'];
		}

		// 3. Coincidencia por título de pregunta (tanto si estaba en ES como en EN)
		$preg_fila = (string) ( $fila['pregunta'] ?? ( $fila['faq_item_summary'] ?? '' ) );
		if ( '' === $target_id && '' !== trim( $preg_fila ) ) {
			$k = $norm_fn( $preg_fila );
			if ( isset( $texto_a_id[ $k ] ) && isset( $banco_actual['por_id'][ $texto_a_id[ $k ] ] ) ) {
				$target_id = $texto_a_id[ $k ];
			}
		}

		// 4. Posición por defecto en default_ids
		if ( '' === $target_id && isset( $default_ids[ $idx ] ) && isset( $banco_actual['por_id'][ $default_ids[ $idx ] ] ) ) {
			$target_id = $default_ids[ $idx ];
		}

		if ( '' !== $target_id && isset( $banco_actual['por_id'][ $target_id ] ) ) {
			$resueltas[] = $banco_actual['por_id'][ $target_id ];
		} elseif ( '' !== trim( $preg_fila ) ) {
			$resueltas[] = array(
				'pregunta'  => $preg_fila,
				'respuesta' => (string) ( $fila['respuesta'] ?? ( $fila['faq_answer'] ?? '' ) ),
			);
		}
	}

	return $resueltas;
}
