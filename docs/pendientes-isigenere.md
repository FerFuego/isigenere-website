# Pendientes Isigenere (tabla de Ana)

Fecha: 2026-12-11. Estado verificado contra el repo (`backup/themes/copilot-web-isigenere-elementor` y
`backup/plugins/copilot-isigenere-widgets`) y los commits hasta `5ba9c75`. Falta confirmar en producción.

Leyenda: `[x]` resuelto en código (falta avisar/verificar en prod) · `[~]` parcial o falta responder · `[ ]` pendiente.

## Pedido general (cierre de la web)

- [ ] Guía: dónde están definidos los componentes (botones, enlaces, etiquetas, iconos, cajas, imágenes) y cómo modificarlos.
- [ ] Llevar la mayor cantidad posible de contenido a Elementor / reducir módulos prediseñados.
- [ ] Guía: ubicación del contenido en código y módulos prediseñados, con un ejemplo de modificación.
- [ ] Guía: dónde están definidos los estilos de texto (H1, H2, H3, párrafo) y cómo modificarlos.
- [ ] Guía: formularios (campos, mensajes de error, mensaje de envío correcto).
- [ ] Responder en la tabla de Ana, punto por punto.

## Puntos de la tabla

- [x] **1. Logo Isigenere editable.** Ya existe en Apariencia > Header y Footer: `header_logo_desktop`, `header_logo_mobile`, `footer_logo` (`inc/header-footer-options.php`). Falta comunicarlo.
- [x] **2. Imagen de Apoyo Institucional del footer editable.** `footer_image_desktop`, `footer_image_mobile`, link y aria-label en Apariencia > Header y Footer. Falta comunicarlo.
- [~] **3. Bloques repetidos vinculados.** Proyectos unificados (CPT Proyectos). Falta responder "¿cuál es ese lugar?" y relevar aplicaciones y servicios.
- [~] **4. Enlace "Ver caso / See project".** Texto editable por idioma (`fs_proy_enlace_txt`, commit `6b829d5`). Falta responder por la URL: es el enlace permanente (slug) de cada proyecto.
- [x] **5. "Condiciones de descarga" no abre en nueva ventana.** Causa: `assets/js/enlaces-pestana.js` compara el slug exacto y tenía `condiciones-de-descarga` / `download-terms`, pero las páginas reales son `condiciones-de-descarga-de-documentos` (194) y `document-download-terms-and-conditions` (2607). Se agregaron ambos slugs. Cubre el aviso de Documentación y el menú POLÍTICAS del footer. Subido a prod el 2026-12-14 (`ver=1797254687`). Falta comunicarlo a Ana.
- [x] **6. Enlaces Más información / Learn more.** Formato único en `base.css` (commit `6b829d5`). Falta responder: un solo formato para todos los enlaces con flecha.
- [ ] **7. Ancho de títulos y párrafos de un contenedor.** Hoy es CSS por bloque. Proponer un control en el widget o una variable global en lugar de hojas que pisen CSS.
- [x] **8. Esquinas del botón del hero al hacer hover.** Relleno con `clip-path` sin artefactos (commit `5ba9c75`). Verificar en Home.
- [x] **9. Quitar migas de pan** en Proyectos y Conocimiento; dejarlas en fichas, Documentos, Noticias y páginas anidadas. Se quitó el campo y el markup de `proy-hero` y `con-hub` (plugin), su CSS y la clave en `elementor/paginas/{proyectos,conocimiento}.json`. El título de Conocimiento conserva su posición (margen +24 desktop / +19 mobile); el hero de Proyectos sigue centrado en la foto. Fichas (`pdet-cabecera`), Documentos, Noticias y noticia individual no cambian. Subido a prod el 2026-12-14 y verificado en ES y EN. Falta comunicarlo a Ana.
- [ ] **10. Listas fijas a libres.** Hecho: cifras, certificaciones, servicios, equipo, logos de Compañía, Compañía y Tecnología. Logos del hero de Inicio: libres (`hero.php` + `hero.css`, variante `auto` por defecto, wrap). Subido a prod el 2026-12-14 (`ver=1797259140`): los 4 logos medidos en vivo ES/EN a 1440 (idénticos) y 390 (≤0,09px); simulado +1 y +4 logos: desktop sigue la fila, mobile pasa a 2.ª línea y el hero crece 42px. Pendiente: Misión/Visión/Valores (`emp-mvv`) y el resto de los pasos 5 y 6 de `docs/inventario-listas-editables.md`.
- [x] **11. Tamaño de las migas de pan.** Token global en `base.css`: `--fs-migas-fs: 14px` (desktop, igual que el menú) y `--fs-migas-fs-m: 13px` (mobile); lo usan ficha de proyecto, Documentos, Noticias y noticia. Jerarquía: menú 14/500 > migas 14/400 con la página actual en 700. Alto de línea sin cambios (nada se mueve). Subido a prod el 2026-12-14 y verificado. Falta comunicarlo a Ana.
- [x] **12. Migas de pan sin aspecto de enlace** (gris, sin subrayado) y documento de estándares de componentes. Texto de Ana: "son enlaces y aparecen en gris sin subrayar ¿Cómo sabe el usuario que es un enlace? [...] ¿Dónde podemos ver las definiciones estándar de los componentes?". Hecho en código: enlaces de las migas en gris subrayado, verdes en hover/foco; página actual en negrita sin subrayado. Un solo lugar: variables `--fs-migas-*` y regla común en `base.css` (las 4 migas). Subido a prod el 2026-12-14 y verificado.
- [x] **13. Cifras de Isifloating (250 kg) desalineadas.** Misma grilla que las 3 columnas (`tec-aporta.css`, commit `b36c8a2`).
- [x] **14. Texto de botones más chico en mobile.** 16px como desktop (`--fs-btn-fs-m`, commit `5ba9c75`).
- [x] **15. Flecha de botones distinta por navegador y botón SOLICITAR ESTUDIO DE VIABILIDAD.** Flecha SVG igual en todos los navegadores y `flex: none` en ese botón (commit `5ba9c75`). Falta responder: se ajustó el efecto actual; en mobile no hay hover, por eso no se ve la flecha.
- [x] **16. Posición y separación de botones.** Centrados y a 40px del bloque superior (Proyectos destacados, FAQ, 3 fases, formulario) (commit `5ba9c75`).
- [x] **17. Negrita y salto de línea en todos los textos.** `<strong>`, `<b>`, `<em>`, `<i>`, `<br>` en todos los campos de texto (commit `b36c8a2`).
- [~] **18. Carruseles mobile con salto al volver al inicio.** Corregido en `carousel-arrows.js` (commit `e3f0ca5`, 9/12). Verificar en producción si Ana lo revisó antes del deploy.
- [~] **19. Menú principal no centrado respecto a la pantalla.** Causa: se centraba en el hueco entre logo (169) y acciones (318): 75px a la izquierda. Ahora grilla `minmax(max-content,1fr) auto minmax(max-content,1fr)` en desktop (`header.css`): centrado exacto desde ~1505px (1920: 1px de desvío); a 1440 queda a 32px (antes 75) porque no hay lugar; a 1280 o menos, igual que antes. Subido a prod el 2026-12-14 y medido en vivo. Falta decidir si se compacta el menú para centrarlo también a 1440.
- [~] **20. Criterio unificado de imágenes.** Hecho; falta responder cuál es el criterio (encuadre centrado, `object-fit: cover`) y si el hero usa otro.
- [x] **21. Mapa de Ubicación sin coordenadas.** Sin coordenadas el bloque entero no se muestra (`inc/pdet.php`). Falta comunicarlo.
- [x] **22. CTA "PRÓXIMAMENTE" de Noticias sigue verde.** Es el botón de la tarjeta Blog en Conocimiento (ES, enlace `#`). Regla única: un botón de los widgets fs-* con enlace vacío o `#` sale como `<span class="… is-inactivo" aria-disabled="true">` (plugin `includes/botones-inactivos.php`, filtro `elementor/widget/render_content`); estilo gris en `base.css` (`--fs-btn-inactivo-*`), sin efecto en `motion.js`; ayuda en el campo de enlace del panel. Cómo ponerlo inactivo: vaciar el enlace o poner `#`; para reactivarlo, cargar la URL. "Conectar" de Compañía (ES) tenía `#` por error (EN va a /en/contact/): corregido a /contacto/ en prod. Subido a prod el 2026-12-14 (se borró `_elementor_element_cache`) y verificado: PRÓXIMAMENTE gris, sin clic. Falta comunicarlo a Ana.
- [~] **23. Captcha en formularios.** Hoy hay antispam propio (honeypot, token HMAC, tiempo mínimo, rate limit, puntuación; `includes/antispam.php`), sin captcha visible. Decidir si se suma Cloudflare Turnstile o se explica la capa actual.
- [x] **24. Quitar el "&" de la imagen de logos Isigenere y Seaflex.** No era parte de la imagen: era un `::before` con `icons/tecnologia/amp.svg` solo en desktop (Tecnología, Amarre elástico; `tec-amarre.css`). Quitado; los dos logos centrados en la caja con 32px entre ellos, como en mobile. Subido a prod el 2026-12-14 y medido en vivo (desktop y mobile). Falta comunicarlo a Ana.
- [x] **25. Tecnología, Sistema 03 (Soporte equipo eléctrico): texto que desborda las 4 cajas** al estrechar la pantalla (`tec-sistema-03.css`). Causa: las cajas tenían alto fijo de 240px y la 01 (ES, 5 líneas) desbordaba ~15px aun a 1440; entre 750 y 1279 el desktop va con zoom, así que el desborde se veía igual. Ahora `min-height: 240px`: crecen con el texto y la fila se iguala (ES fila 1: 255px). Probado inyectado en prod ES/EN a 1920, 1440, 1280, 1000 y 750: sin desbordes. Subido a prod el 2026-12-14 (`ver=1797258391`) y medido en vivo ES/EN (1440, 1280, 390). Falta comunicarlo a Ana.
