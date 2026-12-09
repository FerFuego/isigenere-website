<?php
/**
 * Navegación global (header y footer): ubicaciones wp_nav_menu con soporte Polylang (ES/EN),
 * walkers que preservan el markup de header.css/footer.css/JS y helpers de idioma.
 */

defined( 'ABSPATH' ) || exit;

/** Menú principal (fallback localizado y retrocompatibilidad). Etiqueta => [URL, ancho Figma (px), alineación]. */
function fs_menu_principal(): array {
	$is_en = ( 'en' === fs_idioma_actual() );
	return array(
		( $is_en ? 'Technology' : 'Tecnología' )     => array( fs_pagina_url( 'tecnologia', $is_en ? '/en/technology/' : '/tecnologia/' ), 81.465, 'left' ),
		( $is_en ? 'Applications' : 'Aplicaciones' ) => array( fs_pagina_url( 'aplicaciones', $is_en ? '/en/applications/' : '/aplicaciones/' ), 94.756, 'left' ),
		( $is_en ? 'Projects' : 'Proyectos' )        => array( fs_pagina_url( 'proyectos', $is_en ? '/en/projects/' : '/proyectos/' ), 73.723, 'left' ),
		( $is_en ? 'Services' : 'Servicios' )        => array( fs_pagina_url( 'servicios', $is_en ? '/en/services/' : '/servicios/' ), 66.181, 'left' ),
		( $is_en ? 'Company' : 'Compañía' )          => array( fs_pagina_url( 'compania', $is_en ? '/en/company/' : '/compania/' ), 73, 'left' ),
		( $is_en ? 'Contact' : 'Contacto' )          => array( fs_pagina_url( 'contacto', $is_en ? '/en/contact/' : '/contacto/' ), 68, 'center' ),
	);
}

/**
 * Devuelve ' aria-current="page"' si $url_or_path corresponde a la página actual o una de sus madres.
 * En entradas de noticias marca Conocimiento/Knowledge y Noticias/News. Nunca marca la portada.
 */
function fs_nav_actual( string $url_or_path, int $object_id = 0 ): string {
	if ( '' === $url_or_path || '#' === $url_or_path || 0 === strpos( $url_or_path, '#' ) || is_front_page() ) {
		return '';
	}
	if ( false !== strpos( $url_or_path, ':' ) && 0 !== strpos( $url_or_path, 'http' ) ) {
		return '';
	}
	if ( 0 === strpos( $url_or_path, 'http' ) ) {
		$home_host = (string) wp_parse_url( home_url( '/' ), PHP_URL_HOST );
		$href_host = (string) wp_parse_url( $url_or_path, PHP_URL_HOST );
		if ( '' !== $href_host && '' !== $home_host && strtolower( $href_host ) !== strtolower( $home_host ) ) {
			return '';
		}
	}
	$full_url  = 0 === strpos( $url_or_path, 'http' ) ? $url_or_path : home_url( $url_or_path );
	$href_path = trailingslashit( (string) wp_parse_url( $full_url, PHP_URL_PATH ) );
	if ( '/' === $href_path || '/en/' === $href_path ) {
		return '';
	}
	if ( is_singular( 'post' ) ) {
		if ( in_array( $object_id, array( 209, 2606, 203, 2601 ), true ) ) {
			return ' aria-current="page"';
		}
		if ( in_array( $href_path, array( '/conocimiento/', '/en/knowledge/', '/conocimiento/noticias/', '/en/knowledge/news/' ), true ) ) {
			return ' aria-current="page"';
		}
	}
	$actual_path = trailingslashit( (string) wp_parse_url( home_url( add_query_arg( array() ) ), PHP_URL_PATH ) );
	return 0 === strpos( $actual_path, $href_path ) ? ' aria-current="page"' : '';
}

/** URL de un archivo del tema, escapada. */
function fs_tema_uri( string $rel ): string {
	return esc_url( get_stylesheet_directory_uri() . '/' . ltrim( $rel, '/' ) );
}

/**
 * Devuelve el código de idioma actual ('es', 'en', etc.) de forma fiable tanto en frontend como en Elementor/AJAX.
 */
function fs_idioma_actual(): string {
	if ( function_exists( 'pll_current_language' ) ) {
		$lang = (string) pll_current_language( 'slug' );
		if ( '' !== $lang ) {
			return $lang;
		}
	}
	$qid = get_queried_object_id();
	if ( $qid && function_exists( 'pll_get_post_language' ) ) {
		$lang = (string) pll_get_post_language( $qid, 'slug' );
		if ( '' !== $lang ) {
			return $lang;
		}
	}
	$pid = get_the_ID();
	if ( $pid && function_exists( 'pll_get_post_language' ) ) {
		$lang = (string) pll_get_post_language( $pid, 'slug' );
		if ( '' !== $lang ) {
			return $lang;
		}
	}
	return function_exists( 'pll_default_language' ) ? (string) pll_default_language( 'slug' ) : 'es';
}

/**
 * Devuelve la URL de una página por su ruta en español (ej. 'proyectos', 'conocimiento/noticias'),
 * resolviendo automáticamente la página traducida de Polylang en el idioma actual.
 */
function fs_pagina_url( string $es_path, string $fallback = '/' ): string {
	$lang = fs_idioma_actual();
	$page = get_page_by_path( trim( $es_path, '/' ) );
	if ( $page ) {
		if ( function_exists( 'pll_get_post' ) ) {
			$tr_id = (int) pll_get_post( $page->ID, $lang );
			if ( $tr_id > 0 ) {
				$url = get_permalink( $tr_id );
				if ( $url ) {
					return $url;
				}
			}
		}
		$url = get_permalink( $page );
		if ( $url ) {
			return $url;
		}
	}
	if ( '/' === $fallback && function_exists( 'pll_home_url' ) ) {
		return (string) pll_home_url( $lang );
	}
	return home_url( $fallback );
}

/**
 * Idioma actual y lista de idiomas alternativos desde Polylang para el selector del header (desktop y mobile).
 * Fallback seguro a ES/EN si Polylang no está activo o aún no devuelve idiomas.
 *
 * @return array{actual: array{slug: string, label: string, name: string}, otros: array<int, array{slug: string, label: string, name: string, url: string}>}
 */
function fs_idiomas_selector(): array {
	$actual = array(
		'slug'  => 'es',
		'label' => 'ES',
		'name'  => 'español',
	);
	$otros  = array();

	if ( function_exists( 'pll_the_languages' ) ) {
		$raw = pll_the_languages(
			array(
				'raw'                    => 1,
				'hide_if_empty'          => 0,
				'hide_if_no_translation' => 0,
			)
		);
		if ( is_array( $raw ) && ! empty( $raw ) ) {
			$cur_slug = function_exists( 'pll_current_language' ) ? (string) pll_current_language( 'slug' ) : '';
			if ( '' === $cur_slug && function_exists( 'pll_default_language' ) ) {
				$cur_slug = (string) pll_default_language( 'slug' );
			}
			if ( '' === $cur_slug ) {
				$cur_slug = 'es';
			}

			foreach ( $raw as $lang ) {
				$slug   = isset( $lang['slug'] ) ? (string) $lang['slug'] : '';
				$is_cur = ! empty( $lang['current_lang'] ) || ( $slug === $cur_slug );
				$url    = ! empty( $lang['url'] ) ? (string) $lang['url'] : '';
				if ( '' === $url || false !== strpos( $url, '__trashed' ) ) {
					$def_slug = function_exists( 'pll_default_language' ) ? (string) pll_default_language( 'slug' ) : 'es';
					$url      = ( $slug === $def_slug ) ? home_url( '/' ) : home_url( '/' . $slug . '/' );
				}
				$item = array(
					'slug'  => $slug,
					'label' => strtoupper( $slug ),
					'name'  => isset( $lang['name'] ) ? (string) $lang['name'] : $slug,
					'url'   => $url,
				);
				if ( $is_cur ) {
					$actual = $item;
				} else {
					$otros[] = $item;
				}
			}
		}
	}

	if ( empty( $otros ) && ! function_exists( 'pll_the_languages' ) ) {
		$otros[] = array(
			'slug'  => 'en',
			'label' => 'EN',
			'name'  => 'English',
			'url'   => '#',
		);
	}

	return array(
		'actual' => $actual,
		'otros'  => $otros,
	);
}

/** Prepara título, atributos de enlace y clases personalizadas de un ítem de wp_nav_menu. */
function fs_nav_item_data( object $item, int $depth, $args ): array {
	$wp_classes = empty( $item->classes ) ? array() : (array) $item->classes;
	$li_classes = array();
	foreach ( $wp_classes as $cls ) {
		$cls = trim( (string) $cls );
		if ( '' === $cls || preg_match( '/^(menu-item|current[-_]|page[-_]item)/', $cls ) ) {
			continue;
		}
		$li_classes[] = sanitize_html_class( $cls );
	}

	$href      = ! empty( $item->url ) ? (string) $item->url : '#';
	$object_id = ( 'post_type' === ( $item->type ?? '' ) && ! empty( $item->object_id ) ) ? (int) $item->object_id : 0;
	$current   = fs_nav_actual( $href, $object_id );
	if ( '' === $current && ! is_front_page() && array_intersect( array( 'current-menu-item', 'current-menu-ancestor', 'current-page-ancestor' ), $wp_classes ) ) {
		$current = ' aria-current="page"';
	}

	$attrs = 'href="' . esc_url( $href ) . '"';
	$rel   = ! empty( $item->xfn ) ? (string) $item->xfn : '';
	if ( ! empty( $item->target ) ) {
		$attrs .= ' target="' . esc_attr( $item->target ) . '"';
		if ( '_blank' === $item->target && '' === $rel ) {
			$rel = 'noopener';
		}
	}
	if ( '' !== $rel ) {
		$attrs .= ' rel="' . esc_attr( $rel ) . '"';
	}
	if ( ! empty( $item->attr_title ) ) {
		$attrs .= ' title="' . esc_attr( $item->attr_title ) . '"';
	}
	$attrs .= $current;

	$title = (string) apply_filters( 'the_title', $item->title, $item->ID );
	$title = (string) apply_filters( 'nav_menu_item_title', $title, $item, $args, $depth );

	return array(
		'title'      => $title,
		'attrs'      => $attrs,
		'li_classes' => $li_classes,
		'wp_classes' => $wp_classes,
	);
}

/** Walker para el menú de cabecera en escritorio (.fs-nav__menu). */
class FS_Walker_Header_Desktop extends Walker_Nav_Menu {
	private string $parent_title = '';

	public function start_lvl( &$output, $depth = 0, $args = null ): void {
		$output .= '<ul class="fs-nav__sub" aria-label="' . esc_attr( $this->parent_title ) . '">';
	}

	public function end_lvl( &$output, $depth = 0, $args = null ): void {
		$output .= '</ul>';
	}

	public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ): void {
		$data         = fs_nav_item_data( $data_object, (int) $depth, $args );
		$has_children = ( 0 === (int) $depth && ( ! empty( $args->has_children ) || in_array( 'menu-item-has-children', $data['wp_classes'], true ) ) );
		$li_classes   = $data['li_classes'];
		if ( $has_children ) {
			$li_classes[]       = 'fs-nav__has-sub';
			$this->parent_title = wp_strip_all_tags( $data['title'] );
		}
		$class_attr = $li_classes ? ' class="' . esc_attr( implode( ' ', array_unique( $li_classes ) ) ) . '"' : '';
		$output    .= '<li' . $class_attr . '><a ' . $data['attrs'] . '>' . esc_html( $data['title'] ) . '</a>';
		if ( $has_children ) {
			$prefix     = 'en' === fs_idioma_actual() ? 'View options for ' : 'Ver opciones de ';
			$aria_label = $prefix . wp_strip_all_tags( $data['title'] );
			$output    .= '<button type="button" class="fs-nav__sub-toggle" aria-label="' . esc_attr( $aria_label ) . '" aria-expanded="false"><img src="' . fs_tema_uri( 'assets/icons/chevron.svg' ) . '" width="7" height="4" alt=""></button>';
		}
	}

	public function end_el( &$output, $data_object, $depth = 0, $args = null ): void {
		$output .= '</li>';
	}
}

/** Walker para el menú de cabecera en móvil (.fs-mnav__menu). */
class FS_Walker_Header_Mobile extends Walker_Nav_Menu {
	private string $sub_id = 'fs-mnav-sub';

	public function start_lvl( &$output, $depth = 0, $args = null ): void {
		$output .= '<ul class="fs-mnav__sub" id="' . esc_attr( $this->sub_id ) . '" hidden>';
	}

	public function end_lvl( &$output, $depth = 0, $args = null ): void {
		$output .= '</ul>';
	}

	public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ): void {
		$data         = fs_nav_item_data( $data_object, (int) $depth, $args );
		$has_children = ( 0 === (int) $depth && ( ! empty( $args->has_children ) || in_array( 'menu-item-has-children', $data['wp_classes'], true ) ) );
		$li_classes   = $data['li_classes'];
		if ( $has_children ) {
			$li_classes[] = 'fs-mnav__has-sub';
			$this->sub_id = 'fs-mnav-sub-' . (int) $data_object->ID;
		}
		$class_attr = $li_classes ? ' class="' . esc_attr( implode( ' ', array_unique( $li_classes ) ) ) . '"' : '';
		$link       = '<a ' . $data['attrs'] . '>' . esc_html( $data['title'] ) . '</a>';
		if ( $has_children ) {
			$prefix     = 'en' === fs_idioma_actual() ? 'View options for ' : 'Ver opciones de ';
			$aria_label = $prefix . wp_strip_all_tags( $data['title'] );
			$output    .= '<li' . $class_attr . '><div class="fs-mnav__acc">' . $link
				. '<button type="button" class="fs-mnav__toggle" aria-expanded="false" aria-controls="' . esc_attr( $this->sub_id ) . '" aria-label="' . esc_attr( $aria_label ) . '"><svg width="11" height="7" viewBox="0 0 11.06 6.59" aria-hidden="true"><path d="M0.53 0.53L5.53 5.53L10.53 0.53" fill="none" stroke="currentColor" stroke-width="1.5"/></svg></button>'
				. '</div>';
		} else {
			$output .= '<li' . $class_attr . '>' . $link;
		}
	}

	public function end_el( &$output, $data_object, $depth = 0, $args = null ): void {
		$output .= '</li>';
	}
}

/** Walker para las columnas de menú del footer (.fs-footer__links). */
class FS_Walker_Footer extends Walker_Nav_Menu {
	public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ): void {
		$data       = fs_nav_item_data( $data_object, (int) $depth, $args );
		$class_attr = $data['li_classes'] ? ' class="' . esc_attr( implode( ' ', array_unique( $data['li_classes'] ) ) ) . '"' : '';
		$output    .= '<li' . $class_attr . '><a ' . $data['attrs'] . '>' . esc_html( $data['title'] ) . '</a>';
	}

	public function end_el( &$output, $data_object, $depth = 0, $args = null ): void {
		$output .= '</li>';
	}
}

/** Renderiza el menú del header (desktop o mobile) desde wp_nav_menu con fallback localizado. */
function fs_render_header_menu( bool $mobile = false ): void {
	$selected_menu = function_exists( 'fs_hf_opt' ) ? absint( fs_hf_opt( 'header_menu_id', '' ) ) : 0;
	if ( $selected_menu > 0 && wp_get_nav_menu_object( $selected_menu ) ) {
		wp_nav_menu(
			array(
				'menu'        => $selected_menu,
				'container'   => false,
				'items_wrap'  => '<ul>%3$s</ul>',
				'depth'       => 2,
				'walker'      => $mobile ? new FS_Walker_Header_Mobile() : new FS_Walker_Header_Desktop(),
				'fallback_cb' => false,
			)
		);
		return;
	}

	if ( has_nav_menu( 'header-principal' ) ) {
		wp_nav_menu(
			array(
				'theme_location' => 'header-principal',
				'container'      => false,
				'items_wrap'     => '<ul>%3$s</ul>',
				'depth'          => 2,
				'walker'         => $mobile ? new FS_Walker_Header_Mobile() : new FS_Walker_Header_Desktop(),
				'fallback_cb'    => false,
			)
		);
		return;
	}

	$is_en = ( 'en' === fs_idioma_actual() );
	$con   = fs_pagina_url( 'conocimiento', $is_en ? '/en/knowledge/' : '/conocimiento/' );
	$sub   = array(
		( $is_en ? 'Documents' : 'Documentos' ) => fs_pagina_url( 'conocimiento/documentacion-tecnica', $is_en ? '/en/knowledge/technical-documentation/' : '/conocimiento/documentacion-tecnica/' ),
		( $is_en ? 'News' : 'Noticias' )        => fs_pagina_url( 'conocimiento/noticias', $is_en ? '/en/knowledge/news/' : '/conocimiento/noticias/' ),
	);
	echo '<ul>';
	foreach ( fs_menu_principal() as $label => $item ) {
		$href = $item[0];
		echo '<li><a href="' . esc_url( $href ) . '"' . fs_nav_actual( $href ) . '>' . esc_html( $label ) . '</a></li>';
	}
	$con_label = $is_en ? 'Knowledge' : 'Conocimiento';
	$aria_btn  = ( $is_en ? 'View options for ' : 'Ver opciones de ' ) . $con_label;
	if ( $mobile ) {
		echo '<li class="fs-mnav__has-sub"><div class="fs-mnav__acc"><a href="' . esc_url( $con ) . '"' . fs_nav_actual( $con ) . '>' . esc_html( $con_label ) . '</a>'
			. '<button type="button" class="fs-mnav__toggle" aria-expanded="false" aria-controls="fs-mnav-sub" aria-label="' . esc_attr( $aria_btn ) . '"><svg width="11" height="7" viewBox="0 0 11.06 6.59" aria-hidden="true"><path d="M0.53 0.53L5.53 5.53L10.53 0.53" fill="none" stroke="currentColor" stroke-width="1.5"/></svg></button>'
			. '</div><ul class="fs-mnav__sub" id="fs-mnav-sub" hidden>';
	} else {
		echo '<li class="fs-nav__has-sub"><a href="' . esc_url( $con ) . '"' . fs_nav_actual( $con ) . '>' . esc_html( $con_label ) . '</a>'
			. '<button type="button" class="fs-nav__sub-toggle" aria-label="' . esc_attr( $aria_btn ) . '" aria-expanded="false"><img src="' . fs_tema_uri( 'assets/icons/chevron.svg' ) . '" width="7" height="4" alt=""></button>'
			. '<ul class="fs-nav__sub" aria-label="' . esc_attr( $con_label ) . '">';
	}
	foreach ( $sub as $slabel => $shref ) {
		echo '<li><a href="' . esc_url( $shref ) . '"' . fs_nav_actual( $shref ) . '>' . esc_html( $slabel ) . '</a></li>';
	}
	echo '</ul></li></ul>';
}

/** Renderiza un menú de columna del footer desde wp_nav_menu con fallback localizado. */
function fs_render_footer_menu( string $location, string $modifier ): void {
	if ( has_nav_menu( $location ) ) {
		wp_nav_menu(
			array(
				'theme_location' => $location,
				'container'      => false,
				'items_wrap'     => '<ul class="fs-footer__links fs-footer__links--' . esc_attr( $modifier ) . '">%3$s</ul>',
				'depth'          => 1,
				'walker'         => new FS_Walker_Footer(),
				'fallback_cb'    => false,
			)
		);
		return;
	}

	$is_en = ( 'en' === fs_idioma_actual() );
	if ( 'footer-sitio' === $location ) {
		$items = array(
			( $is_en ? 'Technology' : 'Tecnología' )                 => fs_pagina_url( 'tecnologia', $is_en ? '/en/technology/' : '/tecnologia/' ),
			( $is_en ? 'Applications' : 'Aplicaciones' )             => fs_pagina_url( 'aplicaciones', $is_en ? '/en/applications/' : '/aplicaciones/' ),
			( $is_en ? 'Projects' : 'Proyectos' )                    => fs_pagina_url( 'proyectos', $is_en ? '/en/projects/' : '/proyectos/' ),
			( $is_en ? 'Services' : 'Servicios' )                    => fs_pagina_url( 'servicios', $is_en ? '/en/services/' : '/servicios/' ),
			( $is_en ? 'Company' : 'Compañía' )                      => fs_pagina_url( 'compania', $is_en ? '/en/company/' : '/compania/' ),
			( $is_en ? 'Contact' : 'Contacto' )                      => fs_pagina_url( 'contacto', $is_en ? '/en/contact/' : '/contacto/' ),
			( $is_en ? 'Knowledge' : 'Conocimiento' )                => fs_pagina_url( 'conocimiento', $is_en ? '/en/knowledge/' : '/conocimiento/' ),
			( $is_en ? 'Frequently Asked Questions' : 'Preguntas Frecuentes' ) => fs_pagina_url( 'preguntas-frecuentes', $is_en ? '/en/frequently-asked-questions/' : '/preguntas-frecuentes/' ),
		);
	} else {
		$items = array(
			( $is_en ? 'Privacy Policy' : 'Política de privacidad' )    => fs_pagina_url( 'politica-de-privacidad', $is_en ? '/en/privacy-policy/' : '/politica-de-privacidad/' ),
			( $is_en ? 'Cookie Policy' : 'Política de cookies' )        => fs_pagina_url( 'politica-de-cookies', $is_en ? '/en/cookie-policy/' : '/politica-de-cookies/' ),
			( $is_en ? 'Terms of Use' : 'Condiciones de uso' )          => fs_pagina_url( 'condiciones-de-uso', $is_en ? '/en/terms-of-use/' : '/condiciones-de-uso/' ),
			( $is_en ? 'Download terms' : 'Condiciones de descarga' )   => fs_pagina_url( 'condiciones-de-descarga-de-documentos', $is_en ? '/en/document-download-terms-and-conditions/' : '/condiciones-de-descarga-de-documentos/' ),
			( $is_en ? 'Legal Notice' : 'Aviso legal' )                 => fs_pagina_url( 'aviso-legal', $is_en ? '/en/legal-notice/' : '/aviso-legal/' ),
		);
	}
	echo '<ul class="fs-footer__links fs-footer__links--' . esc_attr( $modifier ) . '">';
	foreach ( $items as $label => $href ) {
		echo '<li><a href="' . esc_url( $href ) . '"' . fs_nav_actual( $href ) . '>' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
}

/**
 * Crea o recupera un menú por nombre y lo puebla solo si está vacío.
 *
 * @param string $menu_name Nombre del menú en Apariencia > Menús.
 * @param array<int, array{title: string, page_id: int, children?: array<int, array{title: string, page_id: int}>}> $items
 */
function fs_ensure_nav_menu( string $menu_name, array $items ): int {
	$menu_obj = wp_get_nav_menu_object( $menu_name );
	if ( $menu_obj && ! is_wp_error( $menu_obj ) ) {
		$menu_id = (int) $menu_obj->term_id;
	} else {
		$created = wp_create_nav_menu( $menu_name );
		if ( is_wp_error( $created ) ) {
			return 0;
		}
		$menu_id = (int) $created;
	}

	$existing = wp_get_nav_menu_items( $menu_id, array( 'post_status' => 'any' ) );
	if ( empty( $existing ) ) {
		$pos = 1;
		foreach ( $items as $item ) {
			$page_id = (int) ( $item['page_id'] ?? 0 );
			if ( $page_id <= 0 ) {
				continue;
			}
			$parent_item_id = wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-title'     => (string) $item['title'],
					'menu-item-object'    => 'page',
					'menu-item-object-id' => $page_id,
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
					'menu-item-position'  => $pos++,
					'menu-item-parent-id' => 0,
				)
			);
			if ( ! is_wp_error( $parent_item_id ) && ! empty( $item['children'] ) && is_array( $item['children'] ) ) {
				foreach ( $item['children'] as $child ) {
					$child_page_id = (int) ( $child['page_id'] ?? 0 );
					if ( $child_page_id <= 0 ) {
						continue;
					}
					wp_update_nav_menu_item(
						$menu_id,
						0,
						array(
							'menu-item-title'     => (string) $child['title'],
							'menu-item-object'    => 'page',
							'menu-item-object-id' => $child_page_id,
							'menu-item-type'      => 'post_type',
							'menu-item-status'    => 'publish',
							'menu-item-position'  => $pos++,
							'menu-item-parent-id' => (int) $parent_item_id,
						)
					);
				}
			}
		}
	}

	return $menu_id;
}

/** Aprovisionamiento idempotente de los 6 menús (ES/EN) y vinculación en Polylang. */
function fs_seed_polylang_nav_menus(): void {
	if ( 1 === (int) get_option( 'fs_nav_menus_migrated_v1', 0 ) ) {
		return;
	}
	if ( ! function_exists( 'PLL' ) || ! isset( PLL()->options ) ) {
		return;
	}

	$m_header_es = fs_ensure_nav_menu(
		'Cabecera principal (ES)',
		array(
			array( 'title' => 'Tecnología', 'page_id' => 156 ),
			array( 'title' => 'Aplicaciones', 'page_id' => 144 ),
			array( 'title' => 'Proyectos', 'page_id' => 212 ),
			array( 'title' => 'Servicios', 'page_id' => 177 ),
			array( 'title' => 'Compañía', 'page_id' => 123 ),
			array( 'title' => 'Contacto', 'page_id' => 216 ),
			array(
				'title'    => 'Conocimiento',
				'page_id'  => 209,
				'children' => array(
					array( 'title' => 'Documentos', 'page_id' => 200 ),
					array( 'title' => 'Noticias', 'page_id' => 203 ),
				),
			),
		)
	);

	$m_header_en = fs_ensure_nav_menu(
		'Cabecera principal (EN)',
		array(
			array( 'title' => 'Technology', 'page_id' => 2596 ),
			array( 'title' => 'Applications', 'page_id' => 2595 ),
			array( 'title' => 'Projects', 'page_id' => 2603 ),
			array( 'title' => 'Services', 'page_id' => 2597 ),
			array( 'title' => 'Company', 'page_id' => 2594 ),
			array( 'title' => 'Contact', 'page_id' => 2604 ),
			array(
				'title'    => 'Knowledge',
				'page_id'  => 2606,
				'children' => array(
					array( 'title' => 'Documents', 'page_id' => 2600 ),
					array( 'title' => 'News', 'page_id' => 2601 ),
				),
			),
		)
	);

	$m_sitio_es = fs_ensure_nav_menu(
		'Pie de página — Sitio (ES)',
		array(
			array( 'title' => 'Tecnología', 'page_id' => 156 ),
			array( 'title' => 'Aplicaciones', 'page_id' => 144 ),
			array( 'title' => 'Proyectos', 'page_id' => 212 ),
			array( 'title' => 'Servicios', 'page_id' => 177 ),
			array( 'title' => 'Compañía', 'page_id' => 123 ),
			array( 'title' => 'Contacto', 'page_id' => 216 ),
			array( 'title' => 'Conocimiento', 'page_id' => 209 ),
			array( 'title' => 'Preguntas Frecuentes', 'page_id' => 206 ),
		)
	);

	$m_sitio_en = fs_ensure_nav_menu(
		'Pie de página — Sitio (EN)',
		array(
			array( 'title' => 'Technology', 'page_id' => 2596 ),
			array( 'title' => 'Applications', 'page_id' => 2595 ),
			array( 'title' => 'Projects', 'page_id' => 2603 ),
			array( 'title' => 'Services', 'page_id' => 2597 ),
			array( 'title' => 'Company', 'page_id' => 2594 ),
			array( 'title' => 'Contact', 'page_id' => 2604 ),
			array( 'title' => 'Knowledge', 'page_id' => 2606 ),
			array( 'title' => 'Frequently Asked Questions', 'page_id' => 2602 ),
		)
	);

	$m_pol_es = fs_ensure_nav_menu(
		'Pie de página — Políticas (ES)',
		array(
			array( 'title' => 'Política de privacidad', 'page_id' => 185 ),
			array( 'title' => 'Política de cookies', 'page_id' => 191 ),
			array( 'title' => 'Condiciones de uso', 'page_id' => 197 ),
			array( 'title' => 'Condiciones de descarga', 'page_id' => 194 ),
			array( 'title' => 'Aviso legal', 'page_id' => 188 ),
		)
	);

	$m_pol_en = fs_ensure_nav_menu(
		'Pie de página — Políticas (EN)',
		array(
			array( 'title' => 'Privacy Policy', 'page_id' => 2598 ),
			array( 'title' => 'Cookie Policy', 'page_id' => 2605 ),
			array( 'title' => 'Terms of Use', 'page_id' => 2608 ),
			array( 'title' => 'Download terms', 'page_id' => 2607 ),
			array( 'title' => 'Legal Notice', 'page_id' => 2599 ),
		)
	);

	if ( $m_header_es <= 0 || $m_header_en <= 0 || $m_sitio_es <= 0 || $m_sitio_en <= 0 || $m_pol_es <= 0 || $m_pol_en <= 0 ) {
		return;
	}

	set_theme_mod(
		'nav_menu_locations',
		array(
			'header-principal' => $m_header_es,
			'footer-sitio'     => $m_sitio_es,
			'footer-politicas' => $m_pol_es,
		)
	);

	$theme     = (string) get_option( 'stylesheet' );
	$nav_menus = PLL()->options->get( 'nav_menus' );
	if ( ! is_array( $nav_menus ) ) {
		$nav_menus = array();
	}
	$nav_menus[ $theme ] = array(
		'header-principal' => array(
			'es' => (int) $m_header_es,
			'en' => (int) $m_header_en,
		),
		'footer-sitio'     => array(
			'es' => (int) $m_sitio_es,
			'en' => (int) $m_sitio_en,
		),
		'footer-politicas' => array(
			'es' => (int) $m_pol_es,
			'en' => (int) $m_pol_en,
		),
	);

	$res = PLL()->options->set( 'nav_menus', $nav_menus );
	if ( is_wp_error( $res ) && ! $res->has_errors() ) {
		if ( method_exists( PLL()->options, 'save_all' ) ) {
			PLL()->options->save_all();
		}
		update_option( 'fs_nav_menus_migrated_v1', 1, true );
	}
}
add_action( 'init', 'fs_seed_polylang_nav_menus', 25 );
