<?php
/**
 * Motor integral de formularios, bandeja de Leads / Consultas (CPT fs_lead) y conexiones SMTP / Webhooks para Isigenere.
 *
 * Formularios cubiertos (sin alterar su HTML/CSS original):
 * 1. estudio_viabilidad (.fs-ev__form)
 * 2. contacto_clientes  (.fs-cto-contacto__form[data-perfil="clientes"])
 * 3. contacto_proveedores (.fs-cto-contacto__form[data-perfil="proveedores"])
 * 4. contacto_candidatos (.fs-cto-contacto__form[data-perfil="candidatos"] — incluye CV en PDF adjunto)
 * 5. ficha_proyecto     (.fs-pdet-ct__form)
 * 6. newsletter         (.fs-footer__form)
 */

defined( 'ABSPATH' ) || exit;

const FS_FORMS_OPT = 'fs_isigenere_forms_settings';

/**
 * Definición de los 6 formularios del sitio.
 */
function fs_forms_tipos(): array {
	return array(
		'estudio_viabilidad'   => 'Estudio de Viabilidad Inicial',
		'contacto_clientes'    => 'Contacto — Clientes',
		'contacto_proveedores' => 'Contacto — Proveedores',
		'contacto_candidatos'  => 'Contacto — Candidatos (RR.HH. / CV)',
		'ficha_proyecto'       => 'Contacto — Ficha de Proyecto',
		'newsletter'           => 'Newsletter (Footer)',
	);
}

/**
 * Ajustes con valores por defecto seguros.
 */
function fs_forms_settings(): array {
	$saved    = get_option( FS_FORMS_OPT, array() );
	$saved    = is_array( $saved ) ? $saved : array();
	$host     = wp_parse_url( home_url(), PHP_URL_HOST ) ?: 'isigenere.com';
	$defaults = array(
		// Modo de envío: 'default' (MTA servidor) | 'smtp' (SMTP autenticado) | 'brevo_api' | 'resend_api'
		'mailer_mode'                  => 'default',
		'from_name'                    => 'Isigenere Solar Flotante',
		'from_email'                   => 'no-reply@' . preg_replace( '/^www\./i', '', $host ),
		'force_from'                   => '1',
		// SMTP
		'smtp_host'                    => '',
		'smtp_port'                    => '587',
		'smtp_encryption'              => 'tls',
		'smtp_auth'                    => '1',
		'smtp_user'                    => '',
		'smtp_pass'                    => '',
		// API transaccional (Brevo / Resend)
		'api_key'                      => '',
		// Destinatarios por formulario
		'to_default'                   => 'isifloating@isigenere.com',
		'bcc_default'                  => '',
		'to_estudio_viabilidad'        => 'isifloating@isigenere.com',
		'to_contacto_clientes'         => 'isifloating@isigenere.com',
		'to_contacto_proveedores'      => 'isifloating@isigenere.com',
		'to_contacto_candidatos'       => 'isifloating@isigenere.com',
		'to_ficha_proyecto'            => 'isifloating@isigenere.com',
		'to_newsletter'                => 'isifloating@isigenere.com',
		'autoresponder_enabled'        => '0',
		// Webhooks / CRM / Herramientas externas (n8n, Make, Zapier, HubSpot, etc.)
		'webhook_enabled'              => '0',
		'webhook_url'                  => '',
		'webhook_secret'               => '',
		'webhook_newsletter_url'       => '',
		// Integración nativa Hostinger Reach
		'hostinger_reach_sync'         => '1',
	);
	return array_merge( $defaults, $saved );
}

// ============================================================================
// 1. REGISTRO DE CPT `fs_lead` (BANDEJA DE ENTRADA EN WP ADMIN)
// ============================================================================

add_action(
	'init',
	static function () {
		register_post_type(
			'fs_lead',
			array(
				'labels'              => array(
					'name'               => 'Formularios y Leads',
					'singular_name'      => 'Consulta',
					'menu_name'          => 'Formularios / SMTP',
					'all_items'          => 'Bandeja de Entrada',
					'edit_item'          => 'Detalle de Consulta',
					'view_item'          => 'Ver Consulta',
					'search_items'       => 'Buscar consultas',
					'not_found'          => 'No se han recibido consultas todavía.',
					'not_found_in_trash' => 'No hay consultas en la papelera.',
				),
				'public'              => false,
				'show_ui'             => true,
				'show_in_menu'        => true,
				'menu_position'       => 25,
				'menu_icon'           => 'dashicons-email-alt2',
				'capability_type'     => 'post',
				'capabilities'        => array(
					'create_posts' => 'do_not_allow',
				),
				'map_meta_cap'        => true,
				'supports'            => array( 'title' ),
				'exclude_from_search' => true,
				'publicly_queryable'  => false,
			)
		);
	}
);

// Columnas personalizadas en el listado de Bandeja de Entrada
add_filter(
	'manage_fs_lead_posts_columns',
	static function () {
		return array(
			'cb'          => '<input type="checkbox" />',
			'title'       => 'Remitente / Asunto',
			'fs_tipo'     => 'Formulario',
			'fs_email'    => 'Correo',
			'fs_telefono' => 'Teléfono',
			'fs_compania' => 'Compañía / Detalle',
			'fs_mail_ok'  => 'Estado Envío',
			'date'        => 'Fecha',
		);
	}
);

add_action(
	'manage_fs_lead_posts_custom_column',
	static function ( $col, $post_id ) {
		$tipos = fs_forms_tipos();
		switch ( $col ) {
			case 'fs_tipo':
				$t = (string) get_post_meta( $post_id, '_fs_form_type', true );
				echo '<span style="display:inline-block;padding:3px 8px;border-radius:12px;background:#eef6ea;color:#3b7320;font-weight:600;font-size:12px;">' . esc_html( $tipos[ $t ] ?? $t ) . '</span>';
				$cv = (string) get_post_meta( $post_id, '_fs_cv_url', true );
				if ( $cv ) {
					echo ' <a href="' . esc_url( $cv ) . '" target="_blank" rel="noopener" style="margin-left:4px;font-size:11px;font-weight:600;color:#57a232;">[PDF CV]</a>';
				}
				break;
			case 'fs_email':
				$em = (string) get_post_meta( $post_id, '_fs_email', true );
				echo $em ? '<a href="mailto:' . esc_attr( $em ) . '">' . esc_html( $em ) . '</a>' : '—';
				break;
			case 'fs_telefono':
				$tel = (string) get_post_meta( $post_id, '_fs_telefono', true );
				echo $tel ? esc_html( $tel ) : '—';
				break;
			case 'fs_compania':
				$comp = (string) get_post_meta( $post_id, '_fs_compania', true );
				$proy = (string) get_post_meta( $post_id, '_fs_proyecto', true );
				echo esc_html( $comp ?: ( $proy ?: '—' ) );
				break;
			case 'fs_mail_ok':
				$st  = (string) get_post_meta( $post_id, '_fs_mail_status', true );
				$wh  = (string) get_post_meta( $post_id, '_fs_webhook_status', true );
				$err = (string) get_post_meta( $post_id, '_fs_mail_error', true );
				if ( 'sent' === $st ) {
					echo '<span style="color:#2e7d32;font-weight:600;">Email OK</span>';
				} elseif ( 'failed' === $st ) {
					echo '<span style="color:#c62828;font-weight:600;" title="' . esc_attr( $err ) . '">Error Email</span>';
				} else {
					echo '<span style="color:#666;">Guardado en BD</span>';
				}
				if ( $wh ) {
					echo '<br><small style="color:#555;">Webhook: ' . esc_html( $wh ) . '</small>';
				}
				break;
		}
	},
	10,
	2
);

// Filtro desplegable por tipo de formulario en el listado del admin
add_action(
	'restrict_manage_posts',
	static function ( $post_type ) {
		if ( 'fs_lead' !== $post_type ) {
			return;
		}
		$actual = isset( $_GET['fs_form_type'] ) ? sanitize_key( wp_unslash( $_GET['fs_form_type'] ) ) : '';
		echo '<select name="fs_form_type"><option value="">Todos los formularios</option>';
		foreach ( fs_forms_tipos() as $k => $label ) {
			printf(
				'<option value="%s"%s>%s</option>',
				esc_attr( $k ),
				selected( $actual, $k, false ),
				esc_html( $label )
			);
		}
		echo '</select>';
		$export_url = wp_nonce_url(
			add_query_arg(
				array(
					'action'       => 'fs_export_leads_csv',
					'fs_form_type' => $actual,
				),
				admin_url( 'admin-post.php' )
			),
			'fs_export_leads_csv'
		);
		echo ' <a href="' . esc_url( $export_url ) . '" class="button" style="margin-left:6px;">Exportar CSV</a>';
	}
);

add_action(
	'pre_get_posts',
	static function ( $query ) {
		if ( ! is_admin() || ! $query->is_main_query() || 'fs_lead' !== $query->get( 'post_type' ) ) {
			return;
		}
		if ( ! empty( $_GET['fs_form_type'] ) ) {
			$query->set(
				'meta_query',
				array(
					array(
						'key'   => '_fs_form_type',
						'value' => sanitize_key( wp_unslash( $_GET['fs_form_type'] ) ),
					),
				)
			);
		}
	}
);

// Metabox de detalle de la consulta
add_action(
	'add_meta_boxes_fs_lead',
	static function () {
		add_meta_box(
			'fs_lead_datos',
			'Datos completos enviados en el formulario',
			static function ( $post ) {
				$tipos  = fs_forms_tipos();
				$t      = (string) get_post_meta( $post->ID, '_fs_form_type', true );
				$campos = get_post_meta( $post->ID, '_fs_fields', true );
				$campos = is_array( $campos ) ? $campos : array();
				$cv_url = (string) get_post_meta( $post->ID, '_fs_cv_url', true );
				$origen = (string) get_post_meta( $post->ID, '_fs_page_url', true );
				$ip     = (string) get_post_meta( $post->ID, '_fs_ip', true );
				$st     = (string) get_post_meta( $post->ID, '_fs_mail_status', true );
				$err    = (string) get_post_meta( $post->ID, '_fs_mail_error', true );

				echo '<table class="widefat striped" style="margin-top:8px;"><tbody>';
				echo '<tr><th style="width:220px;">Formulario</th><td><strong>' . esc_html( $tipos[ $t ] ?? $t ) . '</strong></td></tr>';
				echo '<tr><th>Fecha y Hora</th><td>' . esc_html( get_the_date( 'Y-m-d H:i:s', $post ) ) . '</td></tr>';
				if ( $origen ) {
					echo '<tr><th>Página de origen</th><td><a href="' . esc_url( $origen ) . '" target="_blank" rel="noopener">' . esc_html( $origen ) . '</a></td></tr>';
				}
				foreach ( $campos as $label => $val ) {
					echo '<tr><th>' . esc_html( $label ) . '</th><td>' . nl2br( esc_html( (string) $val ) ) . '</td></tr>';
				}
				if ( $cv_url ) {
					echo '<tr><th>CV Adjunto (PDF)</th><td><a class="button button-primary" href="' . esc_url( $cv_url ) . '" target="_blank" rel="noopener">Ver / Descargar CV (PDF)</a></td></tr>';
				}
				echo '<tr><th>Estado de Notificación</th><td>' . esc_html( strtoupper( $st ?: 'guardado' ) );
				if ( $err ) {
					echo ' — <code style="color:#c62828;">' . esc_html( $err ) . '</code>';
				}
				echo '</td></tr>';
				if ( $ip ) {
					echo '<tr><th>IP Remitente</th><td><code>' . esc_html( $ip ) . '</code></td></tr>';
				}
				echo '</tbody></table>';
			},
			'fs_lead',
			'normal',
			'high'
		);
	}
);

// Exportación CSV de leads
add_action(
	'admin_post_fs_export_leads_csv',
	static function () {
		if ( ! current_user_can( 'edit_others_posts' ) ) {
			wp_die( 'No autorizado.' );
		}
		check_admin_referer( 'fs_export_leads_csv' );
		$tipo = isset( $_GET['fs_form_type'] ) ? sanitize_key( wp_unslash( $_GET['fs_form_type'] ) ) : '';
		$args = array(
			'post_type'      => 'fs_lead',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'orderby'        => 'date',
			'order'          => 'DESC',
		);
		if ( $tipo ) {
			$args['meta_query'] = array(
				array(
					'key'   => '_fs_form_type',
					'value' => $tipo,
				),
			);
		}
		$posts = get_posts( $args );

		nocache_headers();
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename="isigenere-leads-' . gmdate( 'Y-m-d' ) . '.csv"' );

		$out = fopen( 'php://output', 'w' );
		fwrite( $out, "\xEF\xBB\xBF" ); // BOM UTF-8 para Excel
		fputcsv( $out, array( 'ID', 'Fecha', 'Formulario', 'Nombre', 'Email', 'Telefono', 'Compania', 'Pais', 'Proyecto / Area', 'Datos Completos (JSON)', 'CV PDF', 'Pagina Origen' ), ';' );

		$tipos = fs_forms_tipos();
		foreach ( $posts as $p ) {
			$t      = (string) get_post_meta( $p->ID, '_fs_form_type', true );
			$fields = get_post_meta( $p->ID, '_fs_fields', true );
			fputcsv(
				$out,
				array(
					$p->ID,
					$p->post_date,
					$tipos[ $t ] ?? $t,
					get_post_meta( $p->ID, '_fs_nombre', true ),
					get_post_meta( $p->ID, '_fs_email', true ),
					get_post_meta( $p->ID, '_fs_telefono', true ),
					get_post_meta( $p->ID, '_fs_compania', true ),
					get_post_meta( $p->ID, '_fs_pais', true ),
					get_post_meta( $p->ID, '_fs_proyecto', true ),
					wp_json_encode( $fields, JSON_UNESCAPED_UNICODE ),
					get_post_meta( $p->ID, '_fs_cv_url', true ),
					get_post_meta( $p->ID, '_fs_page_url', true ),
				),
				';'
			);
		}
		fclose( $out );
		exit;
	}
);

// ============================================================================
// 2. MOTOR DE CORREO (SMTP / PHPMAILER / APIS TRANSACCIONALES)
// ============================================================================

add_action(
	'phpmailer_init',
	static function ( $phpmailer ) {
		$cfg = fs_forms_settings();

		if ( ! empty( $cfg['force_from'] ) && ! empty( $cfg['from_email'] ) && is_email( $cfg['from_email'] ) ) {
			$phpmailer->From     = $cfg['from_email'];
			$phpmailer->FromName = $cfg['from_name'] ?: 'Isigenere';
			$phpmailer->Sender   = $cfg['from_email'];
		}

		if ( 'smtp' === $cfg['mailer_mode'] && ! empty( $cfg['smtp_host'] ) ) {
			$phpmailer->isSMTP();
			$phpmailer->Host       = $cfg['smtp_host'];
			$phpmailer->Port       = (int) ( $cfg['smtp_port'] ?: 587 );
			$phpmailer->SMTPSecure = 'none' === $cfg['smtp_encryption'] ? '' : $cfg['smtp_encryption'];
			$phpmailer->SMTPAutoTLS = 'none' !== $cfg['smtp_encryption'];
			$phpmailer->SMTPAuth   = ! empty( $cfg['smtp_auth'] );
			if ( $phpmailer->SMTPAuth ) {
				$phpmailer->Username = $cfg['smtp_user'];
				$phpmailer->Password = $cfg['smtp_pass'];
			}
		}
	},
	99
);

add_filter(
	'wp_mail_from',
	static function ( $from ) {
		$cfg = fs_forms_settings();
		if ( ! empty( $cfg['force_from'] ) && ! empty( $cfg['from_email'] ) && is_email( $cfg['from_email'] ) ) {
			return $cfg['from_email'];
		}
		return $from;
	}
);

add_filter(
	'wp_mail_from_name',
	static function ( $name ) {
		$cfg = fs_forms_settings();
		if ( ! empty( $cfg['force_from'] ) && ! empty( $cfg['from_name'] ) ) {
			return $cfg['from_name'];
		}
		return $name;
	}
);

/**
 * Envía un correo utilizando el proveedor configurado (MTA/SMTP vía wp_mail, o Brevo API / Resend API por HTTPS).
 *
 * @return array{ok:bool, error:string}
 */
function fs_forms_send_email( array $to_list, string $subject, string $html_body, string $reply_to = '', string $attachment_path = '', string $bcc = '' ): array {
	$cfg     = fs_forms_settings();
	$to_list = array_values( array_filter( array_map( 'trim', $to_list ), 'is_email' ) );
	if ( empty( $to_list ) ) {
		return array( 'ok' => false, 'error' => 'Sin destinatarios válidos configurados.' );
	}

	// Proveedor HTTPS: Brevo API (Sendinblue)
	if ( 'brevo_api' === $cfg['mailer_mode'] && ! empty( $cfg['api_key'] ) ) {
		$payload = array(
			'sender'      => array(
				'name'  => $cfg['from_name'] ?: 'Isigenere',
				'email' => $cfg['from_email'],
			),
			'to'          => array_map( static fn( $e ) => array( 'email' => $e ), $to_list ),
			'subject'     => $subject,
			'htmlContent' => $html_body,
		);
		if ( $reply_to && is_email( $reply_to ) ) {
			$payload['replyTo'] = array( 'email' => $reply_to );
		}
		if ( $bcc && is_email( $bcc ) ) {
			$payload['bcc'] = array( array( 'email' => $bcc ) );
		}
		if ( $attachment_path && file_exists( $attachment_path ) ) {
			$payload['attachment'] = array(
				array(
					'name'    => basename( $attachment_path ),
					'content' => base64_encode( (string) file_get_contents( $attachment_path ) ),
				),
			);
		}
		$res = wp_remote_post(
			'https://api.brevo.com/v3/smtp/email',
			array(
				'timeout' => 15,
				'headers' => array(
					'accept'       => 'application/json',
					'content-type' => 'application/json',
					'api-key'      => $cfg['api_key'],
				),
				'body'    => wp_json_encode( $payload ),
			)
		);
		if ( is_wp_error( $res ) ) {
			return array( 'ok' => false, 'error' => $res->get_error_message() );
		}
		$code = (int) wp_remote_retrieve_response_code( $res );
		return $code >= 200 && $code < 300
			? array( 'ok' => true, 'error' => '' )
			: array( 'ok' => false, 'error' => 'Brevo HTTP ' . $code . ': ' . wp_remote_retrieve_body( $res ) );
	}

	// Proveedor HTTPS: Resend API
	if ( 'resend_api' === $cfg['mailer_mode'] && ! empty( $cfg['api_key'] ) ) {
		$payload = array(
			'from'    => sprintf( '%s <%s>', $cfg['from_name'] ?: 'Isigenere', $cfg['from_email'] ),
			'to'      => $to_list,
			'subject' => $subject,
			'html'    => $html_body,
		);
		if ( $reply_to && is_email( $reply_to ) ) {
			$payload['reply_to'] = $reply_to;
		}
		if ( $bcc && is_email( $bcc ) ) {
			$payload['bcc'] = array( $bcc );
		}
		if ( $attachment_path && file_exists( $attachment_path ) ) {
			$payload['attachments'] = array(
				array(
					'filename' => basename( $attachment_path ),
					'content'  => base64_encode( (string) file_get_contents( $attachment_path ) ),
				),
			);
		}
		$res = wp_remote_post(
			'https://api.resend.com/emails',
			array(
				'timeout' => 15,
				'headers' => array(
					'Authorization' => 'Bearer ' . $cfg['api_key'],
					'Content-Type'  => 'application/json',
				),
				'body'    => wp_json_encode( $payload ),
			)
		);
		if ( is_wp_error( $res ) ) {
			return array( 'ok' => false, 'error' => $res->get_error_message() );
		}
		$code = (int) wp_remote_retrieve_response_code( $res );
		return $code >= 200 && $code < 300
			? array( 'ok' => true, 'error' => '' )
			: array( 'ok' => false, 'error' => 'Resend HTTP ' . $code . ': ' . wp_remote_retrieve_body( $res ) );
	}

	// Modo estándar: wp_mail() (usa SMTP o MTA del servidor según phpmailer_init)
	$last_err = '';
	$hook_err = static function ( $wp_error ) use ( &$last_err ) {
		if ( is_wp_error( $wp_error ) ) {
			$last_err = $wp_error->get_error_message();
		}
	};
	add_action( 'wp_mail_failed', $hook_err );

	$headers = array( 'Content-Type: text/html; charset=UTF-8' );
	if ( $reply_to && is_email( $reply_to ) ) {
		$headers[] = 'Reply-To: ' . $reply_to;
	}
	if ( $bcc && is_email( $bcc ) ) {
		$headers[] = 'Bcc: ' . $bcc;
	}
	$attachments = ( $attachment_path && file_exists( $attachment_path ) ) ? array( $attachment_path ) : array();
	$sent        = wp_mail( $to_list, $subject, $html_body, $headers, $attachments );

	remove_action( 'wp_mail_failed', $hook_err );

	return array(
		'ok'    => (bool) $sent,
		'error' => $sent ? '' : ( $last_err ?: 'wp_mail() devolvió false.' ),
	);
}

// ============================================================================
// 3. PAGINA DE ADMINISTRACION: SMTP, DESTINATARIOS Y HERRAMIENTAS EXTERNAS
// ============================================================================

add_action(
	'admin_menu',
	static function () {
		add_submenu_page(
			'edit.php?post_type=fs_lead',
			'Configuración SMTP, Destinatarios y Herramientas',
			'Ajustes SMTP y Conexiones',
			'manage_options',
			'fs-forms-settings',
			'fs_forms_render_settings_page'
		);
	}
);

function fs_forms_render_settings_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$notice = '';
	$ntype  = 'success';

	// Guardar configuración
	if ( isset( $_POST['fs_forms_save'] ) && check_admin_referer( 'fs_forms_save_settings' ) ) {
		$old = fs_forms_settings();
		$in  = isset( $_POST['cfg'] ) && is_array( $_POST['cfg'] ) ? wp_unslash( $_POST['cfg'] ) : array();

		$clean = array(
			'mailer_mode'             => in_array( $in['mailer_mode'] ?? '', array( 'default', 'smtp', 'brevo_api', 'resend_api' ), true ) ? $in['mailer_mode'] : 'default',
			'from_name'               => sanitize_text_field( $in['from_name'] ?? '' ),
			'from_email'              => sanitize_email( $in['from_email'] ?? '' ),
			'force_from'              => ! empty( $in['force_from'] ) ? '1' : '0',
			'smtp_host'               => sanitize_text_field( $in['smtp_host'] ?? '' ),
			'smtp_port'               => (string) max( 1, (int) ( $in['smtp_port'] ?? 587 ) ),
			'smtp_encryption'         => in_array( $in['smtp_encryption'] ?? '', array( 'tls', 'ssl', 'none' ), true ) ? $in['smtp_encryption'] : 'tls',
			'smtp_auth'               => ! empty( $in['smtp_auth'] ) ? '1' : '0',
			'smtp_user'               => sanitize_text_field( $in['smtp_user'] ?? '' ),
			'smtp_pass'               => '' !== ( $in['smtp_pass'] ?? '' ) ? (string) $in['smtp_pass'] : $old['smtp_pass'],
			'api_key'                 => '' !== ( $in['api_key'] ?? '' ) ? sanitize_text_field( $in['api_key'] ) : $old['api_key'],
			'to_default'              => sanitize_text_field( $in['to_default'] ?? '' ),
			'bcc_default'             => sanitize_email( $in['bcc_default'] ?? '' ),
			'to_estudio_viabilidad'   => sanitize_text_field( $in['to_estudio_viabilidad'] ?? '' ),
			'to_contacto_clientes'    => sanitize_text_field( $in['to_contacto_clientes'] ?? '' ),
			'to_contacto_proveedores' => sanitize_text_field( $in['to_contacto_proveedores'] ?? '' ),
			'to_contacto_candidatos'  => sanitize_text_field( $in['to_contacto_candidatos'] ?? '' ),
			'to_ficha_proyecto'       => sanitize_text_field( $in['to_ficha_proyecto'] ?? '' ),
			'to_newsletter'           => sanitize_text_field( $in['to_newsletter'] ?? '' ),
			'autoresponder_enabled'   => ! empty( $in['autoresponder_enabled'] ) ? '1' : '0',
			'webhook_enabled'         => ! empty( $in['webhook_enabled'] ) ? '1' : '0',
			'webhook_url'             => esc_url_raw( trim( $in['webhook_url'] ?? '' ) ),
			'webhook_secret'          => sanitize_text_field( $in['webhook_secret'] ?? '' ),
			'webhook_newsletter_url'  => esc_url_raw( trim( $in['webhook_newsletter_url'] ?? '' ) ),
			'hostinger_reach_sync'    => ! empty( $in['hostinger_reach_sync'] ) ? '1' : '0',
		);

		if ( ! empty( $_POST['clear_smtp_pass'] ) ) {
			$clean['smtp_pass'] = '';
		}
		if ( ! empty( $_POST['clear_api_key'] ) ) {
			$clean['api_key'] = '';
		}

		update_option( FS_FORMS_OPT, $clean );
		$notice = 'Ajustes guardados correctamente.';
	}

	// Enviar email de prueba
	if ( isset( $_POST['fs_forms_test_email'] ) && check_admin_referer( 'fs_forms_test_action' ) ) {
		$test_to = sanitize_email( wp_unslash( $_POST['test_email_to'] ?? '' ) );
		if ( ! is_email( $test_to ) ) {
			$notice = 'Introduce una dirección de correo válida para la prueba.';
			$ntype  = 'error';
		} else {
			$html = fs_forms_email_html(
				'Prueba de Conexión SMTP / Correo',
				array(
					'Sitio'           => home_url(),
					'Modo de Transporte' => fs_forms_settings()['mailer_mode'],
					'Fecha del Servidor' => current_time( 'Y-m-d H:i:s' ),
					'Resultado'       => 'El motor de correo de Isigenere está operativo.',
				),
				home_url()
			);
			$res  = fs_forms_send_email( array( $test_to ), '[Isigenere] Prueba de conexión de correo', $html );
			if ( $res['ok'] ) {
				$notice = 'Correo de prueba enviado con éxito a ' . $test_to . '.';
			} else {
				$notice = 'Fallo al enviar correo de prueba: ' . $res['error'];
				$ntype  = 'error';
			}
		}
	}

	// Probar Webhook externo
	if ( isset( $_POST['fs_forms_test_webhook'] ) && check_admin_referer( 'fs_forms_test_action' ) ) {
		$cfg = fs_forms_settings();
		$url = $cfg['webhook_url'];
		if ( ! $url ) {
			$notice = 'Primero guarda una URL de Webhook general válida.';
			$ntype  = 'error';
		} else {
			$payload = array(
				'event'      => 'isigenere.webhook.test',
				'site_url'   => home_url(),
				'timestamp'  => gmdate( 'c' ),
				'form_type'  => 'estudio_viabilidad',
				'form_title' => 'Prueba de Webhook (Isigenere)',
				'data'       => array(
					'nombre'    => 'Test',
					'apellidos' => 'Isigenere',
					'email'     => 'test@isigenere.com',
					'compania'  => 'Isigenere SL',
				),
			);
			$body    = wp_json_encode( $payload );
			$headers = array( 'Content-Type' => 'application/json' );
			if ( ! empty( $cfg['webhook_secret'] ) ) {
				$headers['X-Isigenere-Signature'] = hash_hmac( 'sha256', (string) $body, $cfg['webhook_secret'] );
			}
			$res = wp_remote_post(
				$url,
				array(
					'timeout' => 12,
					'headers' => $headers,
					'body'    => $body,
				)
			);
			if ( is_wp_error( $res ) ) {
				$notice = 'Error de conexión al Webhook: ' . $res->get_error_message();
				$ntype  = 'error';
			} else {
				$code   = (int) wp_remote_retrieve_response_code( $res );
				$notice = 'Webhook disparado. Respuesta HTTP del servidor remoto: ' . $code;
				$ntype  = ( $code >= 200 && $code < 300 ) ? 'success' : 'warning';
			}
		}
	}

	$cfg   = fs_forms_settings();
	$tipos = fs_forms_tipos();
	?>
	<div class="wrap">
		<h1 style="display:flex;align-items:center;gap:10px;">
			<span class="dashicons dashicons-email-alt2" style="font-size:28px;width:28px;height:28px;color:#57a232;"></span>
			Isigenere — Administración de Formularios, SMTP y Conexiones Externas
		</h1>
		<p>Configura el servidor de salida de correos (SMTP o API), los destinatarios de los 6 formularios del sitio y los Webhooks hacia herramientas externas (CRM, Make, n8n, Zapier, Brevo, Hostinger Reach) sin alterar el diseño ni los estilos de la web.</p>

		<?php if ( $notice ) : ?>
			<div class="notice notice-<?php echo esc_attr( $ntype ); ?> is-dismissible"><p><strong><?php echo esc_html( $notice ); ?></strong></p></div>
		<?php endif; ?>

		<form method="post" action="">
			<?php wp_nonce_field( 'fs_forms_save_settings' ); ?>

			<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(460px,1fr));gap:20px;margin-top:16px;">

				<!-- BLOQUE 1: MOTOR DE SALIDA DE CORREO / SMTP -->
				<div class="card" style="max-width:none;margin:0;padding:20px;">
					<h2 style="margin-top:0;border-bottom:1px solid #eee;padding-bottom:10px;">1. Conexión de Correo Saliente (SMTP / Servidor / API)</h2>
					<table class="form-table" role="presentation">
						<tr>
							<th scope="row"><label for="cfg-mailer-mode">Transporte de Correo</label></th>
							<td>
								<select id="cfg-mailer-mode" name="cfg[mailer_mode]" class="regular-text">
									<option value="default" <?php selected( $cfg['mailer_mode'], 'default' ); ?>>Servidor por defecto (PHP Mail / MTA local de Hostinger)</option>
									<option value="smtp" <?php selected( $cfg['mailer_mode'], 'smtp' ); ?>>Servidor SMTP externo o corporativo (Hostinger, Microsoft 365, Google, etc.)</option>
									<option value="brevo_api" <?php selected( $cfg['mailer_mode'], 'brevo_api' ); ?>>Brevo (Sendinblue) — API Transaccional HTTP v3</option>
									<option value="resend_api" <?php selected( $cfg['mailer_mode'], 'resend_api' ); ?>>Resend — API Transaccional HTTP</option>
								</select>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="cfg-from-name">Nombre del Remitente</label></th>
							<td><input type="text" id="cfg-from-name" name="cfg[from_name]" value="<?php echo esc_attr( $cfg['from_name'] ); ?>" class="regular-text"></td>
						</tr>
						<tr>
							<th scope="row"><label for="cfg-from-email">Correo del Remitente (From)</label></th>
							<td>
								<input type="email" id="cfg-from-email" name="cfg[from_email]" value="<?php echo esc_attr( $cfg['from_email'] ); ?>" class="regular-text">
								<p class="description">Para evitar bloqueos SPF/DMARC en el servidor por defecto, usa un correo del mismo dominio activo o de tu cuenta SMTP autenticada.</p>
								<label style="display:block;margin-top:6px;">
									<input type="checkbox" name="cfg[force_from]" value="1" <?php checked( $cfg['force_from'], '1' ); ?>>
									Forzar este remitente en todos los correos de WordPress
								</label>
							</td>
						</tr>
						<tr class="fs-row-smtp">
							<th scope="row"><label for="cfg-smtp-host">Host SMTP</label></th>
							<td>
								<input type="text" id="cfg-smtp-host" name="cfg[smtp_host]" value="<?php echo esc_attr( $cfg['smtp_host'] ); ?>" class="regular-text" placeholder="smtp.hostinger.com / smtp.office365.com">
							</td>
						</tr>
						<tr class="fs-row-smtp">
							<th scope="row"><label for="cfg-smtp-port">Puerto y Cifrado</label></th>
							<td>
								<input type="number" id="cfg-smtp-port" name="cfg[smtp_port]" value="<?php echo esc_attr( $cfg['smtp_port'] ); ?>" style="width:90px;">
								<select name="cfg[smtp_encryption]" style="margin-left:8px;">
									<option value="tls" <?php selected( $cfg['smtp_encryption'], 'tls' ); ?>>STARTTLS (Puerto 587 recomendado)</option>
									<option value="ssl" <?php selected( $cfg['smtp_encryption'], 'ssl' ); ?>>SSL / TLS implícito (Puerto 465)</option>
									<option value="none" <?php selected( $cfg['smtp_encryption'], 'none' ); ?>>Sin cifrado (Puerto 25)</option>
								</select>
							</td>
						</tr>
						<tr class="fs-row-smtp">
							<th scope="row"><label for="cfg-smtp-user">Usuario SMTP</label></th>
							<td>
								<input type="text" id="cfg-smtp-user" name="cfg[smtp_user]" value="<?php echo esc_attr( $cfg['smtp_user'] ); ?>" class="regular-text" autocomplete="off">
								<label style="display:block;margin-top:6px;">
									<input type="checkbox" name="cfg[smtp_auth]" value="1" <?php checked( $cfg['smtp_auth'], '1' ); ?>>
									Requiere autenticación SMTP
								</label>
							</td>
						</tr>
						<tr class="fs-row-smtp">
							<th scope="row"><label for="cfg-smtp-pass">Contraseña SMTP</label></th>
							<td>
								<input type="password" id="cfg-smtp-pass" name="cfg[smtp_pass]" value="" class="regular-text" autocomplete="new-password" placeholder="<?php echo $cfg['smtp_pass'] ? '•••••••• (guardada — dejar vacío para mantener)' : 'Introduce la contraseña SMTP'; ?>">
								<?php if ( $cfg['smtp_pass'] ) : ?>
									<label style="display:block;margin-top:4px;"><input type="checkbox" name="clear_smtp_pass" value="1"> Borrar contraseña guardada</label>
								<?php endif; ?>
							</td>
						</tr>
						<tr class="fs-row-api">
							<th scope="row"><label for="cfg-api-key">API Key (Brevo / Resend)</label></th>
							<td>
								<input type="password" id="cfg-api-key" name="cfg[api_key]" value="" class="regular-text" autocomplete="new-password" placeholder="<?php echo $cfg['api_key'] ? '•••••••• (guardada — dejar vacío para mantener)' : 'xkeysib-... o re_...'; ?>">
								<?php if ( $cfg['api_key'] ) : ?>
									<label style="display:block;margin-top:4px;"><input type="checkbox" name="clear_api_key" value="1"> Borrar API Key guardada</label>
								<?php endif; ?>
							</td>
						</tr>
					</table>
				</div>

				<!-- BLOQUE 2: DESTINATARIOS POR FORMULARIO -->
				<div class="card" style="max-width:none;margin:0;padding:20px;">
					<h2 style="margin-top:0;border-bottom:1px solid #eee;padding-bottom:10px;">2. Destinatarios por Formulario (6 Formularios Activos)</h2>
					<p class="description">Puedes separar varios correos con comas (ej. <code>comercial@isigenere.com, direccion@isigenere.com</code>).</p>
					<table class="form-table" role="presentation">
						<tr>
							<th scope="row"><label for="cfg-to-default">Destinatario General</label></th>
							<td><input type="text" id="cfg-to-default" name="cfg[to_default]" value="<?php echo esc_attr( $cfg['to_default'] ); ?>" class="regular-text"></td>
						</tr>
						<tr>
							<th scope="row"><label for="cfg-bcc-default">Copia Oculta Global (BCC)</label></th>
							<td><input type="email" id="cfg-bcc-default" name="cfg[bcc_default]" value="<?php echo esc_attr( $cfg['bcc_default'] ); ?>" class="regular-text" placeholder="Opcional"></td>
						</tr>
						<?php foreach ( $tipos as $slug => $label ) : ?>
							<tr>
								<th scope="row"><label for="cfg-to-<?php echo esc_attr( $slug ); ?>"><?php echo esc_html( $label ); ?></label></th>
								<td>
									<input type="text" id="cfg-to-<?php echo esc_attr( $slug ); ?>" name="cfg[to_<?php echo esc_attr( $slug ); ?>]" value="<?php echo esc_attr( $cfg[ 'to_' . $slug ] ?? $cfg['to_default'] ); ?>" class="regular-text">
								</td>
							</tr>
						<?php endforeach; ?>
						<tr>
							<th scope="row">Confirmación al Usuario</th>
							<td>
								<label>
									<input type="checkbox" name="cfg[autoresponder_enabled]" value="1" <?php checked( $cfg['autoresponder_enabled'], '1' ); ?>>
									Enviar acuse de recibo automático al correo del solicitante
								</label>
							</td>
						</tr>
					</table>
				</div>

				<!-- BLOQUE 3: CONEXIONES CON OTRAS HERRAMIENTAS (WEBHOOKS / CRM / REACH) -->
				<div class="card" style="max-width:none;margin:0;padding:20px;grid-column:1 / -1;">
					<h2 style="margin-top:0;border-bottom:1px solid #eee;padding-bottom:10px;">3. Conexiones con Herramientas Externas (Webhooks, Make, n8n, Zapier, CRM, Hostinger Reach)</h2>
					<table class="form-table" role="presentation">
						<tr>
							<th scope="row">Activar Webhook saliente</th>
							<td>
								<label>
									<input type="checkbox" name="cfg[webhook_enabled]" value="1" <?php checked( $cfg['webhook_enabled'], '1' ); ?>>
									Disparar petición HTTP POST (JSON) en cada envío de formulario hacia una herramienta externa
								</label>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="cfg-webhook-url">URL de Webhook General (Leads / Contacto / Estudio)</label></th>
							<td>
								<input type="url" id="cfg-webhook-url" name="cfg[webhook_url]" value="<?php echo esc_attr( $cfg['webhook_url'] ); ?>" class="large-text" placeholder="https://hook.eu1.make.com/... o https://n8n.tudominio.com/webhook/...">
								<p class="description">Recibe un JSON estructurado con <code>form_type</code>, <code>form_title</code>, <code>data</code>, <code>cv_url</code>, <code>page_url</code> y <code>lead_id</code>.</p>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="cfg-webhook-nl">URL de Webhook exclusivo para Newsletter (Opcional)</label></th>
							<td>
								<input type="url" id="cfg-webhook-nl" name="cfg[webhook_newsletter_url]" value="<?php echo esc_attr( $cfg['webhook_newsletter_url'] ); ?>" class="large-text" placeholder="Si se deja vacío, usa la URL de Webhook General">
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="cfg-webhook-secret">Firma HMAC Secret (Opcional)</label></th>
							<td>
								<input type="text" id="cfg-webhook-secret" name="cfg[webhook_secret]" value="<?php echo esc_attr( $cfg['webhook_secret'] ); ?>" class="regular-text" placeholder="Clave secreta para cabecera X-Isigenere-Signature">
							</td>
						</tr>
						<tr>
							<th scope="row">Sincronización con Hostinger Reach</th>
							<td>
								<label>
									<input type="checkbox" name="cfg[hostinger_reach_sync]" value="1" <?php checked( $cfg['hostinger_reach_sync'], '1' ); ?>>
									Sincronizar suscriptores y contactos que acepten comunicaciones comerciales con el plugin <strong>Hostinger Reach</strong> (si está activo)
								</label>
							</td>
						</tr>
					</table>
				</div>
			</div>

			<p class="submit">
				<button type="submit" name="fs_forms_save" value="1" class="button button-primary button-hero" style="background:#57a232;border-color:#468a26;">Guardar toda la configuración</button>
			</p>
		</form>

		<!-- HERRAMIENTAS DE DIAGNOSTICO EN VIVO -->
		<div class="card" style="max-width:none;margin-top:16px;padding:20px;">
			<h2 style="margin-top:0;border-bottom:1px solid #eee;padding-bottom:10px;">4. Pruebas de Diagnóstico en Vivo (SMTP y Webhook)</h2>
			<form method="post" action="" style="display:flex;flex-wrap:wrap;gap:24px;align-items:flex-end;">
				<?php wp_nonce_field( 'fs_forms_test_action' ); ?>
				<div>
					<label for="test-email-to" style="display:block;font-weight:600;margin-bottom:6px;">Probar envío de correo a:</label>
					<input type="email" id="test-email-to" name="test_email_to" value="<?php echo esc_attr( wp_get_current_user()->user_email ?: $cfg['to_default'] ); ?>" class="regular-text">
					<button type="submit" name="fs_forms_test_email" value="1" class="button button-secondary">Enviar Correo de Prueba</button>
				</div>
				<div>
					<label style="display:block;font-weight:600;margin-bottom:6px;">Probar disparo de Webhook:</label>
					<button type="submit" name="fs_forms_test_webhook" value="1" class="button button-secondary">Enviar Payload de Prueba al Webhook</button>
				</div>
			</form>
		</div>
	</div>
	<?php
}

// ============================================================================
// 4. ENDPOINT REST NATIVO `/wp-json/isigenere/v1/submit` + LOCALIZACION JS
// ============================================================================

add_action(
	'wp_enqueue_scripts',
	static function () {
		wp_localize_script(
			'fs-assets-js-formularios-js',
			'fsFormsConfig',
			array(
				'endpoint' => esc_url_raw( rest_url( 'isigenere/v1/submit' ) ),
				'tk'       => fs_as_token(), // Token firmado antispam (ver includes/antispam.php)
				'i18n'     => array(
					'sending'   => 'Enviando...',
					'ok_ev'     => 'Hemos recibido tu solicitud de Estudio de Viabilidad. Nuestro equipo de ingeniería te responderá en menos de 48 horas.',
					'ok_cto'    => 'Hemos recibido tu mensaje correctamente. Contactaremos contigo a la mayor brevedad.',
					'ok_cand'   => 'Hemos recibido tu candidatura y tu CV correctamente. Muchas gracias por tu interés en Isigenere.',
					'ok_pdet'   => 'Hemos recibido tu consulta sobre este proyecto. Contactaremos contigo antes de 48 horas.',
					'ok_nl'     => 'Suscripción confirmada. Gracias por unirte a nuestro ecosistema de conocimiento.',
					'err_gen'   => 'No se pudo completar el envío en este momento. Por favor, inténtalo de nuevo en unos segundos.',
				),
			)
		);
	},
	30
);

add_action(
	'rest_api_init',
	static function () {
		register_rest_route(
			'isigenere/v1',
			'/submit',
			array(
				'methods'             => 'POST',
				'callback'            => 'fs_forms_handle_rest_submit',
				'permission_callback' => '__return_true',
			)
		);
	}
);

/**
 * Construye la plantilla HTML corporativa para los correos de notificación.
 */
function fs_forms_email_html( string $titulo, array $filas, string $page_url = '', string $cv_url = '' ): string {
	$rows_html = '';
	foreach ( $filas as $k => $v ) {
		if ( '' === trim( (string) $v ) ) {
			continue;
		}
		$rows_html .= sprintf(
			'<tr><td style="padding:10px 14px;border-bottom:1px solid #e6eae4;font-weight:600;color:#4a4a4a;width:36%%;vertical-align:top;">%s</td><td style="padding:10px 14px;border-bottom:1px solid #e6eae4;color:#222;vertical-align:top;">%s</td></tr>',
			esc_html( (string) $k ),
			nl2br( esc_html( (string) $v ) )
		);
	}
	if ( $cv_url ) {
		$rows_html .= sprintf(
			'<tr><td style="padding:10px 14px;border-bottom:1px solid #e6eae4;font-weight:600;color:#4a4a4a;">CV Adjunto (PDF)</td><td style="padding:10px 14px;border-bottom:1px solid #e6eae4;"><a href="%s" style="color:#57a232;font-weight:600;">Descargar PDF</a> (también adjunto en este correo)</td></tr>',
			esc_url( $cv_url )
		);
	}
	if ( $page_url ) {
		$rows_html .= sprintf(
			'<tr><td style="padding:10px 14px;font-weight:600;color:#4a4a4a;">Página de origen</td><td style="padding:10px 14px;"><a href="%s" style="color:#57a232;">%s</a></td></tr>',
			esc_url( $page_url ),
			esc_html( $page_url )
		);
	}

	return '<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"></head><body style="margin:0;padding:24px;background:#f4f6f3;font-family:Montserrat,Arial,sans-serif;">'
		. '<div style="max-width:640px;margin:0 auto;background:#ffffff;border-radius:16px;overflow:hidden;border:1px solid #dce2d9;">'
		. '<div style="background:#57a232;color:#ffffff;padding:20px 24px;">'
		. '<p style="margin:0;font-size:11px;letter-spacing:1.5px;text-transform:uppercase;opacity:0.9;">Isigenere Solar Flotante</p>'
		. '<h1 style="margin:6px 0 0;font-size:20px;line-height:26px;">' . esc_html( $titulo ) . '</h1>'
		. '</div>'
		. '<div style="padding:20px 24px;">'
		. '<table style="width:100%;border-collapse:collapse;font-size:14px;line-height:20px;">' . $rows_html . '</table>'
		. '</div>'
		. '</div></body></html>';
}

/**
 * Procesa el envío de cualquiera de los 6 formularios.
 */
function fs_forms_handle_rest_submit( \WP_REST_Request $request ): \WP_REST_Response {
	// Honeypot anti-bots
	$hp = trim( (string) $request->get_param( 'fs_website_hp' ) );
	if ( '' !== $hp ) {
		return new \WP_REST_Response( array( 'ok' => true, 'message' => 'Enviado.' ), 200 );
	}

	// Antispam capa 1: solo se aceptan envíos hechos desde el propio dominio (Origin / Referer)
	if ( 'foreign' === fs_as_origin_status() ) {
		return new \WP_REST_Response( array( 'ok' => false, 'message' => 'Origen no permitido.' ), 403 );
	}

	$ip = sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0' ) );

	$form_type = sanitize_key( (string) $request->get_param( 'form_type' ) );
	$perfil    = sanitize_key( (string) $request->get_param( 'perfil' ) );
	if ( ! $form_type && $perfil ) {
		$form_type = 'contacto_' . $perfil;
	}
	$tipos = fs_forms_tipos();
	if ( ! isset( $tipos[ $form_type ] ) ) {
		return new \WP_REST_Response( array( 'ok' => false, 'message' => 'Tipo de formulario no reconocido.' ), 400 );
	}

	// Antispam capa 1: rate limit (3 envíos / 10 min por IP y formulario, 10 / hora por IP)
	if ( fs_as_rate_limited( $ip, $form_type ) ) {
		return new \WP_REST_Response(
			array(
				'ok'      => false,
				'message' => 'Demasiados intentos seguidos. Por favor espera unos minutos.',
			),
			429
		);
	}

	// Recolección y sanitización de campos
	$nombre          = sanitize_text_field( (string) $request->get_param( 'nombre' ) );
	$apellidos       = sanitize_text_field( (string) $request->get_param( 'apellidos' ) );
	$nombre_apellido = sanitize_text_field( (string) $request->get_param( 'nombre_apellido' ) );
	$email           = sanitize_email( (string) $request->get_param( 'email' ) );
	$telefono        = sanitize_text_field( (string) $request->get_param( 'telefono' ) );
	$cargo           = sanitize_text_field( (string) $request->get_param( 'cargo' ) );
	$compania        = sanitize_text_field( (string) $request->get_param( 'compania' ) );
	$pais            = sanitize_text_field( (string) $request->get_param( 'pais' ) );
	$relacion        = sanitize_text_field( (string) $request->get_param( 'relacion' ) );
	$cuerpo_agua     = sanitize_text_field( (string) $request->get_param( 'cuerpo_de_agua' ) );
	$latitud         = sanitize_text_field( (string) $request->get_param( 'latitud' ) );
	$longitud        = sanitize_text_field( (string) $request->get_param( 'longitud' ) );
	$area            = sanitize_text_field( (string) $request->get_param( 'area' ) );
	$linkedin        = esc_url_raw( (string) $request->get_param( 'linkedin' ) );
	$proyecto        = sanitize_text_field( (string) $request->get_param( 'proyecto' ) );
	$mensaje         = sanitize_textarea_field( (string) $request->get_param( 'mensaje' ) );
	$privacidad      = ! empty( $request->get_param( 'privacidad' ) ) ? 'Aceptada' : 'No';
	$comunicaciones  = ! empty( $request->get_param( 'comunicaciones' ) ) ? 'Sí' : 'No';
	$conservar_cv    = ! empty( $request->get_param( 'conservar_cv' ) ) ? 'Sí' : 'No';
	$page_url        = esc_url_raw( (string) $request->get_param( 'page_url' ) );

	if ( ! is_email( $email ) ) {
		return new \WP_REST_Response( array( 'ok' => false, 'message' => 'El correo electrónico no es válido.' ), 422 );
	}
	if ( 'Aceptada' !== $privacidad ) {
		return new \WP_REST_Response( array( 'ok' => false, 'message' => 'Debes aceptar la Política de Privacidad.' ), 422 );
	}

	$nombre_completo = trim( $nombre_apellido ?: ( $nombre . ' ' . $apellidos ) );

	// Antispam capa 1 + 2: puntuación. Si supera el umbral, el lead se guarda en cuarentena (fs_spam)
	// sin email, webhook, Reach ni guardado de CV.
	$antispam = fs_as_evaluate(
		$request,
		array(
			'nombre'          => $nombre,
			'apellidos'       => $apellidos,
			'nombre_apellido' => $nombre_apellido,
			'compania'        => $compania,
			'cargo'           => $cargo,
		),
		$mensaje,
		$email,
		$ip
	);
	$es_spam  = $antispam['spam'];

	// Gestión segura del archivo CV en PDF (para Contacto — Candidatos)
	$cv_url  = '';
	$cv_path = '';
	$files   = $request->get_file_params();
	if ( ! $es_spam && 'contacto_candidatos' === $form_type && ! empty( $files['cv']['tmp_name'] ) ) {
		$file = $files['cv'];
		if ( ! empty( $file['error'] ) ) {
			return new \WP_REST_Response( array( 'ok' => false, 'message' => 'Error al recibir el archivo PDF.' ), 422 );
		}
		if ( (int) $file['size'] > 5 * 1024 * 1024 ) {
			return new \WP_REST_Response( array( 'ok' => false, 'message' => 'El CV no puede superar los 5 MB.' ), 422 );
		}
		$checked = wp_check_filetype_and_ext( $file['tmp_name'], $file['name'], array( 'pdf' => 'application/pdf' ) );
		if ( 'pdf' !== ( $checked['ext'] ?? '' ) ) {
			return new \WP_REST_Response( array( 'ok' => false, 'message' => 'El CV debe ser un archivo PDF válido.' ), 422 );
		}

		require_once ABSPATH . 'wp-admin/includes/file.php';
		$upload_dir = wp_upload_dir();
		$target_dir = trailingslashit( $upload_dir['basedir'] ) . 'isigenere-cv';
		if ( ! file_exists( $target_dir ) ) {
			wp_mkdir_p( $target_dir );
			// Proteger listado de directorio
			@file_put_contents( $target_dir . '/index.php', "<?php // Silence is golden.\n" );
		}
		$safe_name = wp_unique_filename( $target_dir, sanitize_file_name( 'cv-' . gmdate( 'Ymd-His' ) . '-' . wp_generate_password( 6, false ) . '-' . $file['name'] ) );
		$dest_path = trailingslashit( $target_dir ) . $safe_name;
		if ( @move_uploaded_file( $file['tmp_name'], $dest_path ) ) {
			$cv_path = $dest_path;
			$cv_url  = trailingslashit( $upload_dir['baseurl'] ) . 'isigenere-cv/' . $safe_name;
		}
	}

	// Armar diccionario ordenado de campos según el formulario
	$filas = array();
	switch ( $form_type ) {
		case 'estudio_viabilidad':
			$filas = array(
				'Nombre'                      => $nombre,
				'Apellidos'                   => $apellidos,
				'Correo electrónico'          => $email,
				'Teléfono móvil'              => $telefono,
				'Cargo'                       => $cargo,
				'Compañía'                    => $compania,
				'Relación con cuerpo de agua' => $relacion,
				'País'                        => $pais,
				'Nombre del cuerpo de agua'   => $cuerpo_agua,
				'Latitud (WGS 84)'            => $latitud,
				'Longitud (WGS 84)'           => $longitud,
				'Mensaje / Detalles'          => $mensaje,
				'Política de Privacidad'      => $privacidad,
				'Comunicaciones comerciales'  => $comunicaciones,
			);
			break;

		case 'contacto_clientes':
			$filas = array(
				'Perfil'                     => 'Clientes',
				'Nombre'                     => $nombre,
				'Apellidos'                  => $apellidos,
				'Correo electrónico'         => $email,
				'Teléfono móvil'             => $telefono,
				'Cargo'                      => $cargo,
				'Compañía'                   => $compania,
				'País'                       => $pais,
				'Mensaje'                    => $mensaje,
				'Política de Privacidad'     => $privacidad,
				'Comunicaciones comerciales' => $comunicaciones,
			);
			break;

		case 'contacto_proveedores':
			$filas = array(
				'Perfil'                     => 'Proveedores',
				'Nombre y apellido'          => $nombre_apellido,
				'Correo electrónico'         => $email,
				'Teléfono móvil'             => $telefono,
				'Cargo'                      => $cargo,
				'Compañía'                   => $compania,
				'Mensaje'                    => $mensaje,
				'Política de Privacidad'     => $privacidad,
				'Comunicaciones comerciales' => $comunicaciones,
			);
			break;

		case 'contacto_candidatos':
			$filas = array(
				'Perfil'                      => 'Candidatos',
				'Nombre'                      => $nombre,
				'Apellidos'                   => $apellidos,
				'Correo electrónico'          => $email,
				'Teléfono móvil'              => $telefono,
				'Área de interés'             => $area,
				'País'                        => $pais,
				'Perfil de LinkedIn'          => $linkedin,
				'Mensaje'                     => $mensaje,
				'Política de Privacidad'      => $privacidad,
				'Conservar CV para selección' => $conservar_cv,
			);
			break;

		case 'ficha_proyecto':
			$filas = array(
				'Proyecto de referencia'     => $proyecto,
				'Nombre'                     => $nombre,
				'Apellidos'                  => $apellidos,
				'Correo electrónico'         => $email,
				'Teléfono móvil'             => $telefono,
				'Compañía'                   => $compania,
				'Mensaje'                    => $mensaje,
				'Política de Privacidad'     => $privacidad,
				'Comunicaciones comerciales' => $comunicaciones,
			);
			break;

		case 'newsletter':
			$filas = array(
				'Nombre'                     => $nombre,
				'Apellidos'                  => $apellidos,
				'Correo corporativo'         => $email,
				'Política de Privacidad'     => $privacidad,
				'Comunicaciones comerciales' => $comunicaciones,
			);
			break;
	}

	// 1. Guardar siempre el Lead en Base de Datos (CPT fs_lead)
	$lead_title = sprintf(
		'[%s] %s (%s)',
		$tipos[ $form_type ],
		$nombre_completo ?: $email,
		$compania ?: ( $proyecto ?: $pais )
	);
	$lead_id    = wp_insert_post(
		array(
			'post_type'   => 'fs_lead',
			'post_status' => $es_spam ? 'fs_spam' : 'publish',
			'post_title'  => $lead_title,
		)
	);

	if ( $lead_id && ! is_wp_error( $lead_id ) ) {
		update_post_meta( $lead_id, '_fs_form_type', $form_type );
		update_post_meta( $lead_id, '_fs_nombre', $nombre_completo );
		update_post_meta( $lead_id, '_fs_email', $email );
		update_post_meta( $lead_id, '_fs_telefono', $telefono );
		update_post_meta( $lead_id, '_fs_compania', $compania );
		update_post_meta( $lead_id, '_fs_pais', $pais );
		update_post_meta( $lead_id, '_fs_proyecto', $proyecto ?: $area );
		update_post_meta( $lead_id, '_fs_fields', $filas );
		update_post_meta( $lead_id, '_fs_page_url', $page_url );
		update_post_meta( $lead_id, '_fs_ip', $ip );
		if ( $cv_url ) {
			update_post_meta( $lead_id, '_fs_cv_url', $cv_url );
			update_post_meta( $lead_id, '_fs_cv_path', $cv_path );
		}
		update_post_meta( $lead_id, '_fs_spam_score', $antispam['score'] );
		update_post_meta( $lead_id, '_fs_spam_reasons', $antispam['reasons'] );
	}

	// Cuarentena: respuesta idéntica a un envío correcto (no se le revela al bot), sin notificaciones.
	if ( $es_spam ) {
		return new \WP_REST_Response(
			array(
				'ok'        => true,
				'lead_id'   => 0,
				'mail_sent' => true,
				'form_type' => $form_type,
			),
			200
		);
	}

	// 2. Enviar notificación por correo
	$cfg     = fs_forms_settings();
	$raw_to  = $cfg[ 'to_' . $form_type ] ?: $cfg['to_default'];
	$to_list = array_filter( array_map( 'trim', explode( ',', (string) $raw_to ) ) );
	$subject = sprintf( '[Isigenere] %s — %s', $tipos[ $form_type ], $nombre_completo ?: $email );
	$html    = fs_forms_email_html( $tipos[ $form_type ], $filas, $page_url, $cv_url );

	$mail_res = fs_forms_send_email( $to_list, $subject, $html, $email, $cv_path, $cfg['bcc_default'] );
	if ( $lead_id && ! is_wp_error( $lead_id ) ) {
		update_post_meta( $lead_id, '_fs_mail_status', $mail_res['ok'] ? 'sent' : 'failed' );
		if ( ! $mail_res['ok'] ) {
			update_post_meta( $lead_id, '_fs_mail_error', $mail_res['error'] );
		}
	}

	// Acuse de recibo opcional al usuario
	if ( ! empty( $cfg['autoresponder_enabled'] ) && $mail_res['ok'] ) {
		$ack_html = fs_forms_email_html(
			'Hemos recibido tu solicitud',
			array(
				'Hola'       => $nombre_completo ?: $email,
				'Formulario' => $tipos[ $form_type ],
				'Estado'     => 'Tu solicitud ha sido registrada correctamente por el equipo de Isigenere.',
			)
		);
		fs_forms_send_email( array( $email ), 'Hemos recibido tu solicitud — Isigenere', $ack_html );
	}

	// 3. Disparar Webhook externo si está habilitado
	if ( ! empty( $cfg['webhook_enabled'] ) ) {
		$wh_url = ( 'newsletter' === $form_type && ! empty( $cfg['webhook_newsletter_url'] ) )
			? $cfg['webhook_newsletter_url']
			: $cfg['webhook_url'];
		if ( $wh_url ) {
			$wh_payload = array(
				'event'      => 'isigenere.form.submitted',
				'lead_id'    => (int) $lead_id,
				'form_type'  => $form_type,
				'form_title' => $tipos[ $form_type ],
				'timestamp'  => gmdate( 'c' ),
				'page_url'   => $page_url,
				'cv_url'     => $cv_url,
				'data'       => $filas,
			);
			$wh_body    = wp_json_encode( $wh_payload );
			$wh_headers = array( 'Content-Type' => 'application/json' );
			if ( ! empty( $cfg['webhook_secret'] ) ) {
				$wh_headers['X-Isigenere-Signature'] = hash_hmac( 'sha256', (string) $wh_body, $cfg['webhook_secret'] );
			}
			$wh_res = wp_remote_post(
				$wh_url,
				array(
					'timeout' => 8,
					'headers' => $wh_headers,
					'body'    => $wh_body,
				)
			);
			if ( $lead_id && ! is_wp_error( $lead_id ) ) {
				update_post_meta(
					$lead_id,
					'_fs_webhook_status',
					is_wp_error( $wh_res ) ? 'Error' : 'HTTP ' . wp_remote_retrieve_response_code( $wh_res )
				);
			}
		}
	}

	// 4. Sincronización opcional con Hostinger Reach (si acepta comunicaciones o es newsletter)
	if ( ! empty( $cfg['hostinger_reach_sync'] ) && ( 'newsletter' === $form_type || 'Sí' === $comunicaciones ) ) {
		do_action(
			'hostinger_reach_contact_submitted',
			array(
				'email'      => $email,
				'first_name' => $nombre ?: $nombre_completo,
				'last_name'  => $apellidos,
				'source'     => 'isigenere_' . $form_type,
			)
		);
	}

	return new \WP_REST_Response(
		array(
			'ok'        => true,
			'lead_id'   => (int) $lead_id,
			'mail_sent' => $mail_res['ok'],
			'form_type' => $form_type,
		),
		200
	);
}
