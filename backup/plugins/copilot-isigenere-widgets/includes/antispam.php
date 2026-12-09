<?php
/**
 * Capa antispam de los formularios de Isigenere (Capa 1 + Capa 2).
 *
 * Capa 1 (bloqueo de bots):
 *  - Honeypot real inyectado por formularios.js (campo fs_website_hp).
 *  - Token firmado (HMAC) emitido en la página: prueba que el envío viene de una página del sitio.
 *  - Tiempo mínimo de llenado (fs_t, ms desde la carga del formulario).
 *  - Verificación de Origin / Referer contra el host del sitio.
 *  - Rate limit por IP + formulario (3 / 10 min) y por IP global (10 / hora).
 *
 * Capa 2 (análisis de contenido, puntuación):
 *  - Nombres / compañía sin sentido (pares de consonantes improbables, sin vocales, mayúsculas caóticas).
 *  - Gmail con puntos masivos (truco de alias: ma.r.tin.n.el.d.a@gmail.com).
 *  - Dominios de correo desechable.
 *  - URLs en mensaje o en campos de nombre / compañía.
 *  - Nodos de salida de Tor (lista oficial actualizada a diario por WP-Cron).
 *  - Mismo email repetido muchas veces en 30 días.
 *
 * Política: un envío con puntuación >= FS_AS_THRESHOLD NO se descarta: se guarda en la bandeja con estado
 * "Spam" (fs_spam), sin enviar email, webhook ni sincronización. Así un falso positivo nunca se pierde.
 */

defined( 'ABSPATH' ) || exit;

const FS_AS_MIN_MS     = 3000; // Tiempo mínimo humano de llenado.
const FS_AS_THRESHOLD  = 4;    // Puntuación a partir de la cual el lead va a cuarentena.
const FS_AS_TOR_OPT    = 'fs_as_tor_exits';
const FS_AS_TOR_HOOK   = 'fs_as_refresh_tor_list';
const FS_AS_TOR_SOURCE = 'https://check.torproject.org/torbulkexitlist';

// ============================================================================
// TOKEN FIRMADO (sin caducidad: compatible con caché de página)
// ============================================================================

function fs_as_token(): string {
	$t = (string) time();
	return $t . '.' . substr( hash_hmac( 'sha256', 'fs_form|' . $t, wp_salt( 'nonce' ) ), 0, 24 );
}

function fs_as_token_valid( string $tk ): bool {
	if ( ! preg_match( '/^(\d{10})\.([a-f0-9]{24})$/', $tk, $m ) ) {
		return false;
	}
	if ( (int) $m[1] > time() + 300 ) {
		return false;
	}
	$esperado = substr( hash_hmac( 'sha256', 'fs_form|' . $m[1], wp_salt( 'nonce' ) ), 0, 24 );
	return hash_equals( $esperado, $m[2] );
}

// ============================================================================
// ORIGEN DE LA PETICION
// ============================================================================

function fs_as_host_norm( $host ): string {
	return preg_replace( '/^www\./i', '', strtolower( (string) $host ) );
}

/**
 * @return string 'ok' | 'missing' | 'foreign'
 */
function fs_as_origin_status(): string {
	$site = fs_as_host_norm( wp_parse_url( home_url(), PHP_URL_HOST ) );
	foreach ( array( 'HTTP_ORIGIN', 'HTTP_REFERER' ) as $k ) {
		if ( ! empty( $_SERVER[ $k ] ) ) {
			$host = fs_as_host_norm( wp_parse_url( wp_unslash( (string) $_SERVER[ $k ] ), PHP_URL_HOST ) );
			return ( '' !== $host && $host === $site ) ? 'ok' : 'foreign';
		}
	}
	return 'missing';
}

// ============================================================================
// RATE LIMIT (IP + formulario y IP global)
// ============================================================================

function fs_as_rate_limited( string $ip, string $form_type ): bool {
	$buckets = array(
		array( 'fs_rl_' . md5( $ip . '|' . $form_type ), 3, 10 * MINUTE_IN_SECONDS ),
		array( 'fs_rlh_' . md5( $ip ), 10, HOUR_IN_SECONDS ),
	);
	foreach ( $buckets as $b ) {
		if ( (int) get_transient( $b[0] ) >= $b[1] ) {
			return true;
		}
	}
	foreach ( $buckets as $b ) {
		set_transient( $b[0], (int) get_transient( $b[0] ) + 1, $b[2] );
	}
	return false;
}

// ============================================================================
// HEURISTICAS DE CONTENIDO (funciones puras, testeables)
// ============================================================================

/**
 * Detecta una palabra generada al azar ("Vkedoyrzg", "Wxlrwdan", "qDpgUWKlXSagMy").
 * Conservador: nombres con caracteres no ASCII (acentos, ñ, ö, alfabetos no latinos) se ignoran.
 */
function fs_as_word_is_gibberish( string $w ): bool {
	if ( preg_match( '/[^\x00-\x7F]/', $w ) ) {
		return false;
	}
	$letters = preg_replace( '/[^A-Za-z]/', '', $w );
	$len     = strlen( $letters );
	if ( $len < 4 ) {
		return false;
	}
	// Mayúsculas caóticas dentro de la palabra (ej. qDpgUWKlXSag). "McDonald" tiene solo 1 transición.
	if ( $len >= 8 && preg_match_all( '/[a-z][A-Z]/', $letters ) >= 2 ) {
		return true;
	}
	$l = strtolower( $letters );
	if ( ! preg_match( '/[aeiouy]/', $l ) ) {
		return true;
	}
	// Dígrafos habituales en nombres reales (Schmidt, Hartley, Wright...) se reducen a 'h'.
	$l      = str_replace( array( 'sch', 'ch', 'sh', 'th', 'ph', 'ck', 'gh', 'wh' ), 'h', $l );
	$set    = 'bcdfgjkmpqvwxz';
	$ok     = array( 'mp', 'mb', 'dw', 'cq' );
	$rare   = 0;
	$n      = strlen( $l );
	for ( $i = 0; $i < $n - 1; $i++ ) {
		$a = $l[ $i ];
		$b = $l[ $i + 1 ];
		if ( $a !== $b && false !== strpos( $set, $a ) && false !== strpos( $set, $b ) && ! in_array( $a . $b, $ok, true ) ) {
			$rare++;
		}
	}
	$ratio = preg_match_all( '/[aeiouy]/', $l ) / max( 1, $n );
	// Conservador: 3+ pares improbables, o 2+ con muy pocas vocales. McDonald / Gazprom / Kvashnin pasan.
	return $rare >= 3 || ( $rare >= 2 && $ratio < 0.35 );
}

function fs_as_field_is_gibberish( string $value ): bool {
	$value = preg_replace( '/\b(LLC|Ltd|Inc|SL|SA|SAS|GmbH|Corp)\b\.?/i', ' ', $value );
	foreach ( preg_split( '/[\s\-\(\)\/,&.]+/', (string) $value ) as $word ) {
		if ( '' !== $word && fs_as_word_is_gibberish( $word ) ) {
			return true;
		}
	}
	return false;
}

function fs_as_count_urls( string $text ): int {
	return (int) preg_match_all( '~(https?://|www\.)\S+~i', $text );
}

function fs_as_email_flags( string $email ): array {
	$flags = array();
	$email = strtolower( trim( $email ) );
	$at    = strrpos( $email, '@' );
	if ( false === $at ) {
		return $flags;
	}
	$local  = substr( $email, 0, $at );
	$domain = substr( $email, $at + 1 );

	if ( in_array( $domain, array( 'gmail.com', 'googlemail.com' ), true ) && substr_count( $local, '.' ) >= 3 ) {
		$flags[] = 'gmail_dots';
	}
	$desechables = apply_filters(
		'fs_antispam_disposable_domains',
		array(
			'mailinator.com', 'guerrillamail.com', 'guerrillamail.info', 'guerrillamail.net', 'sharklasers.com', 'grr.la',
			'10minutemail.com', '10minutemail.net', 'temp-mail.org', 'temp-mail.io', 'tempmail.com', 'tempmail.net',
			'tempmailo.com', 'yopmail.com', 'yopmail.fr', 'yopmail.net', 'trashmail.com', 'trashmail.de', 'getnada.com',
			'nada.email', 'dispostable.com', 'maildrop.cc', 'throwawaymail.com', 'fakeinbox.com', 'mintemail.com',
			'mohmal.com', 'emailondeck.com', 'moakt.com', 'tempr.email', 'discard.email', 'mailnesia.com', 'mytemp.email',
			'burnermail.io', 'spamgourmet.com', 'mailcatch.com', 'inboxkitten.com', '1secmail.com', '1secmail.org',
			'1secmail.net', 'tmail.ws', 'emailfake.com', 'tempinbox.com', 'spambox.us', 'mail.tm', 'tmpmail.org',
		)
	);
	if ( in_array( $domain, $desechables, true ) ) {
		$flags[] = 'disposable';
	}
	return $flags;
}

// ============================================================================
// LISTA DE NODOS DE SALIDA TOR (WP-Cron diario, nunca bloquea la petición)
// ============================================================================

add_action(
	'init',
	static function () {
		if ( ! wp_next_scheduled( FS_AS_TOR_HOOK ) ) {
			wp_schedule_event( time() + 60, 'daily', FS_AS_TOR_HOOK );
		}
	}
);

add_action(
	FS_AS_TOR_HOOK,
	static function () {
		$res = wp_remote_get( FS_AS_TOR_SOURCE, array( 'timeout' => 15 ) );
		if ( is_wp_error( $res ) || 200 !== (int) wp_remote_retrieve_response_code( $res ) ) {
			return;
		}
		$ips = array_filter(
			array_map( 'trim', explode( "\n", (string) wp_remote_retrieve_body( $res ) ) ),
			static fn( $ip ) => (bool) filter_var( $ip, FILTER_VALIDATE_IP )
		);
		if ( count( $ips ) > 100 ) {
			update_option( FS_AS_TOR_OPT, "\n" . implode( "\n", $ips ) . "\n", false );
		}
	}
);

function fs_as_is_tor( string $ip ): bool {
	$list = (string) get_option( FS_AS_TOR_OPT, '' );
	return '' !== $list && false !== strpos( $list, "\n" . $ip . "\n" );
}

// ============================================================================
// EVALUACION COMPLETA
// ============================================================================

/**
 * @param array  $nombres Campos de identidad (nombre, apellidos, nombre_apellido, compania, cargo).
 * @return array{spam:bool,score:int,reasons:string[]}
 */
function fs_as_evaluate( \WP_REST_Request $request, array $nombres, string $mensaje, string $email, string $ip ): array {
	$score   = 0;
	$reasons = array();
	$add     = static function ( int $pts, string $why ) use ( &$score, &$reasons ) {
		$score    += $pts;
		$reasons[] = $why . ' (+' . $pts . ')';
	};

	// Capa 1: prueba de que el envío salió de una página real del sitio, con tiempo humano.
	if ( ! fs_as_token_valid( (string) $request->get_param( 'fs_tk' ) ) ) {
		$add( 4, 'token ausente o inválido' );
	}
	$ms = $request->get_param( 'fs_t' );
	if ( null === $ms || ! is_numeric( $ms ) ) {
		$add( 4, 'sin tiempo de llenado' );
	} elseif ( (int) $ms < FS_AS_MIN_MS ) {
		$add( 4, 'llenado en ' . (int) $ms . ' ms' );
	}
	if ( 'missing' === fs_as_origin_status() ) {
		$add( 3, 'sin Origin/Referer' );
	}

	// Capa 2: contenido.
	$gib = 0;
	foreach ( $nombres as $campo => $valor ) {
		$valor = (string) $valor;
		if ( '' === trim( $valor ) ) {
			continue;
		}
		if ( fs_as_count_urls( $valor ) > 0 ) {
			$add( 4, 'URL en campo ' . $campo );
		}
		if ( $gib < 3 && fs_as_field_is_gibberish( $valor ) ) {
			$gib++;
			$add( 2, 'texto aleatorio en ' . $campo );
		}
	}

	$urls = fs_as_count_urls( $mensaje );
	if ( $urls >= 2 ) {
		$add( 3, $urls . ' URLs en mensaje' );
	} elseif ( 1 === $urls ) {
		$add( 1, '1 URL en mensaje' );
	}

	foreach ( fs_as_email_flags( $email ) as $flag ) {
		'gmail_dots' === $flag ? $add( 3, 'Gmail con puntos de alias' ) : $add( 4, 'correo desechable' );
	}

	if ( fs_as_is_tor( $ip ) ) {
		$add( 2, 'IP de salida Tor' );
	}

	global $wpdb;
	$previos = (int) $wpdb->get_var(
		$wpdb->prepare(
			"SELECT COUNT(*) FROM {$wpdb->posts} p INNER JOIN {$wpdb->postmeta} m ON m.post_id = p.ID AND m.meta_key = '_fs_email'
			 WHERE p.post_type = 'fs_lead' AND m.meta_value = %s AND p.post_date > %s",
			$email,
			gmdate( 'Y-m-d H:i:s', time() - 30 * DAY_IN_SECONDS )
		)
	);
	if ( $previos >= 3 ) {
		$add( 2, 'email repetido ' . $previos . ' veces en 30 días' );
	}

	$score = (int) apply_filters( 'fs_antispam_score', $score, $request, $reasons );

	return array(
		'spam'    => $score >= FS_AS_THRESHOLD,
		'score'   => $score,
		'reasons' => $reasons,
	);
}

// ============================================================================
// ESTADO "SPAM" EN LA BANDEJA DE ENTRADA + ACCIONES DE MODERACION
// ============================================================================

add_action(
	'init',
	static function () {
		register_post_status(
			'fs_spam',
			array(
				'label'                     => 'Spam',
				'public'                    => false,
				'internal'                  => false,
				'exclude_from_search'       => true,
				'show_in_admin_all_list'    => false,
				'show_in_admin_status_list' => true,
				/* translators: %s: número de leads en spam */
				'label_count'               => _n_noop( 'Spam <span class="count">(%s)</span>', 'Spam <span class="count">(%s)</span>' ),
			)
		);
	},
	11
);

add_filter(
	'manage_fs_lead_posts_columns',
	static function ( $cols ) {
		$nuevo = array();
		foreach ( $cols as $k => $v ) {
			if ( 'date' === $k ) {
				$nuevo['fs_spam'] = 'Antispam';
			}
			$nuevo[ $k ] = $v;
		}
		return $nuevo;
	},
	20
);

add_action(
	'manage_fs_lead_posts_custom_column',
	static function ( $col, $post_id ) {
		if ( 'fs_spam' !== $col ) {
			return;
		}
		$score   = get_post_meta( $post_id, '_fs_spam_score', true );
		$reasons = (array) get_post_meta( $post_id, '_fs_spam_reasons', true );
		if ( 'fs_spam' === get_post_status( $post_id ) ) {
			echo '<span style="color:#c62828;font-weight:600;">Spam (' . esc_html( (string) $score ) . ')</span>';
		} elseif ( '' !== $score ) {
			echo '<span style="color:#2e7d32;">Limpio (' . esc_html( (string) $score ) . ')</span>';
		} else {
			echo '<span style="color:#888;">—</span>';
		}
		$reasons = array_filter( $reasons );
		if ( $reasons ) {
			echo '<br><small style="color:#555;">' . esc_html( implode( ' · ', $reasons ) ) . '</small>';
		}
	},
	20,
	2
);

add_filter(
	'post_row_actions',
	static function ( $actions, $post ) {
		if ( 'fs_lead' !== $post->post_type || ! current_user_can( 'edit_others_posts' ) ) {
			return $actions;
		}
		$es_spam = 'fs_spam' === $post->post_status;
		$url     = wp_nonce_url(
			add_query_arg(
				array(
					'action'  => 'fs_lead_toggle_spam',
					'lead'    => $post->ID,
					'to'      => $es_spam ? 'publish' : 'fs_spam',
				),
				admin_url( 'admin-post.php' )
			),
			'fs_lead_toggle_spam_' . $post->ID
		);
		$actions['fs_spam'] = '<a href="' . esc_url( $url ) . '">' . ( $es_spam ? 'No es spam' : 'Marcar como spam' ) . '</a>';
		return $actions;
	},
	10,
	2
);

add_action(
	'admin_post_fs_lead_toggle_spam',
	static function () {
		$id = isset( $_GET['lead'] ) ? absint( $_GET['lead'] ) : 0;
		if ( ! $id || ! current_user_can( 'edit_others_posts' ) || 'fs_lead' !== get_post_type( $id ) ) {
			wp_die( 'No autorizado.' );
		}
		check_admin_referer( 'fs_lead_toggle_spam_' . $id );
		$to = ( isset( $_GET['to'] ) && 'fs_spam' === $_GET['to'] ) ? 'fs_spam' : 'publish';
		wp_update_post(
			array(
				'ID'          => $id,
				'post_status' => $to,
			)
		);
		wp_safe_redirect( wp_get_referer() ?: admin_url( 'edit.php?post_type=fs_lead' ) );
		exit;
	}
);
