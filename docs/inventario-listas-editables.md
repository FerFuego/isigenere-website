# Inventario de listas editables y plan de liberación — isigenere.com

Fecha: 2026-12-07. Fuente: copia local `backup/plugins/copilot-isigenere-widgets` y `backup/themes/copilot-web-isigenere-elementor`
(hay que confirmar que coincide con producción antes del paso 1).

## Estado

| Paso | Estado | Fecha |
|---|---|---|
| 0. Preparación | Hecho. La copia local estaba desactualizada (formularios.php, widget-base.php, antispam.php, plugin principal y proyectos-destacados.php difieren); no hay WordPress local. Usuario de prueba `fs-test-editor` (id 7, Editor). | 2026-12-07 |
| 1. Editor sin confusión | En producción: `listas_libres()` en las plantillas; administradores del cliente en modo 'listas'; rótulo y botones por lista. Agencia = `superadmin` y `Agency-Isigenere` (opción `fs_usuarios_agencia`). | 2026-12-07 |
| 2. Cifras, certificaciones, equipo y logos de Compañía | En producción: libres. Sin cambios visuales con el contenido actual (comparación al píxel en 1440 y 390). | 2026-12-07 |
| 3. Servicios (Inicio y página Servicios) | En producción: tarjetas de Inicio, pestañas y filas de Servicios libres. Fila nueva: id automático desde su etiqueta; pestaña con enlace vacío apunta a la fila del mismo orden. Anclas existentes sin cambios. Los 4 ítems de cada fila siguen siendo campos fijos. | 2026-12-07 |
| 4. Listas simples | En producción: puntos de emp-decisiones y emp-modelo, 3 listas de roles de emp-ecosistema (tarjetas con min-height 340), chips de tec-rendimiento y tec-integra, ítems de tec-anclaje (×2), documentos de tec-sistema-03. Pasan al paso 5: cifras de emp-decisiones, tec-rendimiento y tec-aporta, etiquetas de apl-superficies. icon_list nativo: no se usa en ninguna página. | 2026-12-07 |
| 5 y 6 | Pendientes | |

## Cómo leer este inventario

- **Fija:** el Editor no puede agregar ni quitar filas, solo editar sus textos e imágenes. Un Administrador sí puede, y es ahí donde se rompe el diseño.
- **Libre:** se pueden agregar, quitar y reordenar filas.
- **Atributos de diseño por fila:** cada fila tiene un campo oculto (clase modificadora, id de ancla, tamaño o ícono). Una fila nueva lo trae vacío y sale sin estilo: hay que darle un valor por defecto o generarlo.
- **Dificultad para liberar:**
  - **A, fácil:** solo cambia la declaración, o hace falta un ajuste mínimo de CSS.
  - **B, media:** hay que reescribir el CSS que hoy fija la posición de cada fila (`nth-child`, posiciones absolutas, anchos en px) y pasarlo a una grilla flexible.
  - **C, se recomienda dejarla fija:** es una composición gráfica (un diagrama o pestañas conectadas con su contenido). Se rotula en el editor y en la guía.

Los `nth-child` que solo escalonan la animación de entrada no cuentan como dependencia: con más filas siguen funcionando.

## Inventario por página

### Inicio (home)

| Sección (widget) | Lista | Hoy | Dificultad | Qué depende de la cantidad |
|---|---|---|---|---|
| hero | logos | libre (prod 2026-12-14) | B | los 4 originales conservan tamaño por variante; uno nuevo sale `--auto` (40 alto desktop / 30 mobile); la fila pasa a otra línea |
| cifras | items | fija | **A/B** | ancho fijo por posición (199/70/98/132 px) y grilla 2×2 en móvil |
| proceso | pasos | libre (local 2026-12-14) | B | flex-shrink sin wrap; línea punteada por tramos (un tramo por paso) |
| tecnologia | claves | libre (local 2026-12-14) | B | grilla 2 col con filas minmax(128, auto); padding por defecto para las nuevas |
| cuerpos | cards | libre (local 2026-12-14) | B | desktop: 5.ª en adelante en otra fila (gap 40); valores por defecto para la card nueva; mobile carrusel |
| servicios | cards | fija | **B** | cada tarjeta con posiciones absolutas; fila de 4 de 312 px |
| testimonios | certificaciones | fija | **A** | cinta en movimiento; el tamaño del logo sale de una clase oculta (unef/spr/appa/sgs) |
| testimonios | testimonios | libre | | |
| proyectos-destacados | proyectos | libre | | |
| porque | puntos | libre | | |
| faq-home | preguntas | libre | | |

### Servicios

| Sección | Lista | Hoy | Dificultad | Notas |
|---|---|---|---|---|
| serv-servicios | tab_filas (pestañas) | fija | **B+** | ancho fijo de cada pestaña; cada pestaña enlaza a una fila por ancla |
| serv-servicios | row_filas (filas) | fija | **B+** | id de ancla en un atributo oculto; `nth-child(4) { width:1076px }` y 36 reglas por posición |

### Aplicaciones

| Sección | Lista | Hoy | Dificultad | Notas |
|---|---|---|---|---|
| apl-entornos | filas | fija | B+ | igual que serv-servicios: pestaña con href y fila con id ocultos |
| apl-superficies | tags (×2) | fija | A | chips |
| apl-superficies | cards | fija | B | 37 reglas por posición |
| apl-usos | items | fija | B | el ícono es un atributo oculto: hay que hacerlo campo de imagen editable |
| apl-fases | fases | fija | B | 7 reglas por posición |
| apl-faq | preguntas | libre | | |

### Compañía

| Sección | Lista | Hoy | Dificultad | Notas |
|---|---|---|---|---|
| emp-equipo | directivos y negocio | fija | **A** | fila flex de 1110 px sin salto de línea; con 6 o más personas desborda; falta `flex-wrap` y gap |
| emp-logos | logos (cinta) | fija | **A** | la altura sale de un atributo oculto (`--h`); hace falta un valor por defecto |
| emp-decisiones | ítems de lista y cifras | fija | A | solo animación escalonada |
| emp-modelo | ítems | fija | A | solo animación |
| emp-ecosistema | 3 listas de roles | fija | A | listas de texto |
| emp-ecosistema | tags | fija | C | clase de color por actor (isigenere/epc/banca) |
| emp-historia | títulos e ítems del carrusel | fija | B | cuatro listas que tienen que coincidir entre sí |
| emp-socio | tarjetas | fija | B | clase modificadora por tarjeta y 11 reglas |
| emp-mvv | pestañas | fija | C | ids y aria enlazados con los paneles |
| emp-mvv | tarjetas de cada pestaña (mision_cards, vision_cards, valores_cards) | libre (prod 2026-12-14) | B | antes 28 campos sueltos (migrados); ícono por select |

### Tecnología

| Sección | Lista | Hoy | Dificultad | Notas |
|---|---|---|---|---|
| tec-sistemas | tarjetas | fija | A/B | una sola regla por posición |
| tec-rendimiento | stats y chips | fija | A | |
| tec-integra | chips | fija | A | |
| tec-anclaje | ítems (×2) | fija | A | lista de texto |
| tec-sistema-03 | docs | fija | A | lista de texto |
| tec-aporta | kpi | fija | A | |
| tec-aporta | columnas | fija | B | clase por columna (materiales/rendimiento/instalación) |
| tec-expertos | tarjetas | fija | B | clase modificadora por tarjeta |
| tec-agua | pestañas | fija | C | |
| tec-sistema-01 | factores | fija | C | diagrama (nivel/viento/oleaje) |
| tec-sistema-02 | pasos | fija | C | diagrama |
| tec-sistema-03 | elementos | fija | C | diagrama |

### Otras páginas

| Sección | Lista | Hoy | Dificultad |
|---|---|---|---|
| con-hub (Conocimiento) | tarjetas | fija | B (grilla fija) |
| cto-oficinas (Contacto) | oficinas | libre | |
| faqs-preguntas | filtros y preguntas | libre | |
| apo-proyectos | proyectos | libre | |
| Listas de íconos (`includes/editable.php`) | icon_list | fija | A |

### Totales

- **Libres hoy:** 10 listas.
- **Fijas:** unas 45 listas.
  - **A:** unas 20.
  - **B:** unas 17.
  - **C:** 7. Son las que se recomienda dejar fijas y rotular.

## Plan paso a paso

Cada paso se hace primero en local. Se prueba con un usuario Editor y con uno Administrador, con 1, 3 y 6 filas, en escritorio y en móvil. Después pasa a producción con backup previo y limpieza de caché.

### Paso 0. Preparación (sin cambios visibles)

1. Comparar los hashes del plugin y del tema locales contra producción; si difieren, bajar lo de producción.
2. Levantar la copia local en MAMP con la base de producción.
3. Crear un usuario Editor de prueba.

### Paso 1. Que el editor deje de confundir (victoria rápida; no cambia el diseño)

1. **`includes/widget-plantilla.php`:** aceptar `'libres'` como quinto elemento de cada `'lista'` en `definicion()`. Hoy todas quedan forzadas a `'fijas'`. Sin este cambio no se puede liberar ninguna lista de Servicios, Tecnología, Aplicaciones ni Compañía.
2. **Rotular las listas fijas en el panel:** agregar la descripción "Lista fija: N elementos. Edita sus textos; para cambiar la cantidad, consultar". La ven todos los roles.
3. **Aplicar a los Administradores del cliente el ocultado de "Añadir/Duplicar/Eliminar" en las listas fijas.** Hoy solo se aplica al rol Editor. El criterio deja de ser el rol y pasa a ser un permiso propio, `fs_disenar`, que tienen solo los usuarios de la agencia (superadmin, adminFloating). Esto resuelve directamente la queja del cliente.

### Paso 2. Las cuatro listas que pide el cliente (lote A)

1. **cifras:** cambiar los anchos por posición por flex con gap y ancho automático; en móvil, grilla de 2 columnas con autoajuste.
2. **certificaciones:** dar un tamaño por defecto (alto fijo, ancho automático) a los logos sin clase; marcar la lista como libre.
3. **emp-equipo (las dos listas):** `flex-wrap: wrap`, gap fijo y centrado de la última fila.
4. **emp-logos:** dar un valor por defecto a `--h` cuando el atributo viene vacío; marcar la lista como libre.

### Paso 3. Servicios de Inicio y de la página Servicios (lote B, prioridad del cliente)

1. **servicios (Home):** pasar las tarjetas de posiciones absolutas a un flujo normal con grilla de `auto-fit`.
2. **serv-servicios:** generar el id de cada fila a partir de su título (`sanitize_title`) y construir las pestañas desde las filas, de modo que sea una sola lista y no dos que tengan que coincidir. Las pestañas pasan a ancho automático y se eliminan las reglas por posición.

### Paso 4. Resto del lote A (listas simples)

Liberar, casi sin tocar el CSS:
- emp-decisiones, emp-modelo y los roles de emp-ecosistema
- tec-rendimiento, tec-integra, tec-anclaje, docs de tec-sistema-03, kpi de tec-aporta
- tags de apl-superficies
- icon_list

### Paso 5. Resto del lote B

- proceso, tecnologia (claves), cuerpos, hero logos, con-hub
- apl-entornos (mismo mecanismo que serv-servicios)
- cards de apl-superficies
- apl-usos: el ícono pasa a ser un campo de imagen
- apl-fases
- emp-historia: unificar sus cuatro listas en una
- emp-socio, tec-expertos, columnas de tec-aporta: las clases modificadoras pasan a un selector "estilo" con opciones

### Paso 6. Cierre

1. Las 7 listas C quedan fijas y rotuladas.
2. Actualizar `Guia-edicion-modulos-Isigenere.pdf` con qué es libre, qué es fijo y por qué.
3. Crear usuarios Editor para el uso diario del cliente.

## Riesgos

- **Cambios de CSS (pasos 2, 3 y 5):** pueden mover algunos píxeles respecto de Figma con la cantidad actual de filas. Hay que comparar capturas antes y después con la cantidad original.
- **Ids de serv-servicios y apl-entornos:** si se generan a partir del título y el cliente cambia el título, cambia el ancla. Hay que revisar si hay enlaces externos o del menú a `#ingenieria-y-consultoria`, etc.
- **Páginas EN:** cada cambio de datos (marcar libre, valores por defecto) se valida en las dos versiones de idioma.

*Conexiones del Grafo:* [[00 Claude Hub]] | [[Proyectos]] | [[Isigenere]]
