#!/usr/bin/env python3
"""
Genera el bloque "Espejo del diseño" de emp-nativo.css.

Con widgets nativos, cada contenedor es un .e-con y cada widget un .elementor-widget: Elementor les pone display,
flex, ancho, max-width, padding, etc. con selectores que le ganan a las clases del diseño (0,1,0). En vez de corregir
propiedad por propiedad, este script copia las reglas de las hojas de diseño de la página (emp-*.css) que tocan una
clase usada en compania-es.json y las cuelga de ".elementor .fs-nat.fs-nat" (+0,3,0). Como emp-nativo.css se carga
después de frontend.min.css, el diseño vuelve a mandar. Respeta @media y @supports; los @keyframes no hacen falta
(siguen en la hoja original). Las secciones escritas a mano (hero, mvv) se excluyen.

Uso: python3 espejo.py compania-es.json ../../assets/css/sections [emp] > bloque.css
     python3 espejo.py servicios-es.json ../../assets/css/sections serv > bloque.css
     python3 espejo.py aplicaciones-es.json ../../assets/css/sections apl > bloque.css
     python3 espejo.py tecnologia-es.json ../../assets/css/sections tec > bloque.css
     python3 espejo.py inicio-es.json ../../assets/css/sections ini > bloque.css
El tercer argumento es el prefijo de la página (emp por defecto): lee las hojas <prefijo>-*.css y las clases fs-<prefijo>-*.
Aplicaciones usa además las pestañas de Servicios (clases fs-serv-tab*): de serv-servicios.css se espeja solo lo que
nombra a .fs-apl-entornos (la rama ":is(.fs-serv-servicios, .fs-apl-entornos)"); lo genérico ya está en serv-nativo.css.
Inicio (ini): las clases de la Home no llevan prefijo de página (fs-hero, fs-cifras, fs-proceso…), así que las hojas van
en una lista (HOJAS) y las clases se reconocen por su raíz exacta (fs-hero, fs-hero__x, fs-hero--x; no fs-hero-in /
fs-hero-bg, que son de motion.js). En esas hojas el botón del diseño (.wp-block-button__link) es el .elementor-button del
widget Botón. Las clases que van dentro del HTML de un widget (la <ul> de una lista, el <video> del hero) también cuentan.
"""
import glob
import json
import os
import re
import sys

data, css_dir = sys.argv[1:3]
PRE = sys.argv[3] if len(sys.argv) > 3 else 'emp'
# Hojas y bloques escritos a mano en <prefijo>-nativo.css (no se espejan)
EXCLUIR = {
    'emp': (('emp-hero.css', 'emp-mvv.css', 'emp-bloque-mvv.css'), ('fs-emp-hero', 'fs-emp-mvv', 'fs-emp-tabs')),
    'serv': (('serv-hero.css',), ('fs-serv-hero',)),
    'apl': (('apl-hero.css', 'apl-faq.css'), ('fs-apl-hero', 'fs-apl-faq')),
    'tec': ((), ()),  # Tecnología: el hero también se espeja (tec-nativo.css solo agrega el botón)
    'ini': ((), ()),
}[PRE]
# Hojas de la Home (no siguen el patrón <prefijo>-*.css) y raíces de sus clases
HOJAS = {'ini': ('hero.css', 'cifras.css', 'proceso.css', 'tecnologia.css', 'cuerpos-de-agua.css', 'servicios.css',
                 'proyectos-destacados.css', 'testimonios.css', 'testimonios-carrusel.css',
                 'porque-sistema-flotante.css')}.get(PRE)
RAICES = {'ini': ('fs-hero', 'fs-cifras', 'fs-proceso', 'fs-tecno', 'fs-cuerpos', 'fs-servicios', 'fs-proyectos',
                  'fs-testimonios', 'fs-tcar', 'fs-certificaciones', 'fs-cert-marquee', 'fs-porque', 'fs-tic-list')}.get(PRE)
BOTON = {'ini': ('.wp-block-button__link', '.elementor-button')}.get(PRE)
# Prefijos de clase del diseño que usa la página y hojas extra (hoja, texto que debe aparecer en el selector espejado)
PREFIJOS = {'apl': ('fs-apl-', 'fs-serv-')}.get(PRE, ('fs-' + PRE + '-',))
EXTRA = {'apl': (('serv-servicios.css', '.fs-apl-'),)}.get(PRE, ())
CLASE = '(?:' + '|'.join(re.escape(x) for x in PREFIJOS) + ')'
if RAICES:
    PREFIJOS = RAICES
    CLASE = '(?:' + '|'.join(re.escape(x) for x in RAICES) + r')(?:__[\w-]+|--[\w-]+)?(?![\w-])'


def es_del_diseno(c):
    return re.fullmatch(CLASE, c) is not None if RAICES else c.startswith(PREFIJOS)


clases = set()
arbol = json.load(open(data, encoding='utf-8'))


def walk(els):
    for e in els:
        s = e['settings'] if isinstance(e['settings'], dict) else {}
        clases.update(s.get('_css_classes', '').split())
        clases.update(s.get('css_classes', '').split())
        for v in s.values():  # clases dentro del HTML de un widget (<ul class="…"> de una lista, <video class="…">)
            if isinstance(v, str):
                for m in re.finditer(r'class="([^"]*)"', v):
                    clases.update(m.group(1).split())
        walk(e['elements'])


walk(arbol)
clases = {c for c in clases if es_del_diseno(c) and not (EXCLUIR[1] and c.startswith(EXCLUIR[1]))}
raices = {c for e in arbol if isinstance(e['settings'], dict) for c in e['settings'].get('css_classes', '').split()
          if es_del_diseno(c)}


def partir(texto, seps):
    """Corta en los separadores (regex) que estén fuera de paréntesis: ':is(a, b)' o ':has(> .x)' no se parten."""
    out, nivel, i, ini = [], 0, 0, 0
    while i < len(texto):
        ch = texto[i]
        if ch == '(':
            nivel += 1
        elif ch == ')':
            nivel -= 1
        elif nivel == 0:
            m = re.compile(seps).match(texto, i)
            if m and m.end() > i:
                out.append(texto[ini:i])
                out.append(m.group(0))
                i = ini = m.end()
                continue
        i += 1
    out.append(texto[ini:])
    return out


def expandir(sel):
    """':is(.a, .b) resto' al principio -> ['.a resto', '.b resto'] (la página nativa usa una sola de las ramas)."""
    m = re.match(r'\s*:is\(([^()]*)\)(.*)$', sel, re.S)
    if not m:
        return [sel]
    return [p.strip() + m.group(2) for p in m.group(1).split(',')]


def bloques(css):
    """(cabecera, cuerpo, es_grupo) de primer nivel."""
    i = 0
    while True:
        m = re.compile(r'\s*([^{}]+?)\s*\{').match(css, i)
        if not m:
            return
        cab, j = m.group(1).strip(), m.end()
        depth, k = 1, j
        while depth:
            depth += {'{': 1, '}': -1}.get(css[k], 0)
            k += 1
        yield cab, css[j:k - 1], cab.startswith('@')
        i = k


def prefijar(sel):
    """Inserta el prefijo antes del primer compuesto con una clase del diseño. None si el selector no aplica."""
    if not any(c in clases for c in re.findall(r'\.([\w-]+)', sel)):
        return None
    partes = partir(sel.strip(), r'\s*[>+~]\s*|\s+')
    antes, raiz = [], ''
    for n in range(0, len(partes), 2):
        comp = partes[n]
        if re.search(r'\.' + CLASE, comp.split(':')[0]):
            base = re.findall(r'\.([\w-]+)', comp.split(':')[0])
            pre = ' '.join(antes + ['.elementor .fs-nat.fs-nat' + raiz])
            if any(c in raices for c in base):
                partes[n] = pre + comp  # la sección raíz ES el .fs-nat
            else:
                partes[n] = pre + ' ' + comp
            return ''.join(partes[n:])
        # Ancestros previos: html/body quedan delante; .fs-section es la propia sección raíz; .elementor ya está.
        if comp.startswith(('html', 'body')):
            antes.append(comp)
        elif comp == '.fs-section':
            raiz += comp
        elif comp != '.elementor':
            return None
    return None


def procesar(css, nivel=0, requiere=None):
    out = []
    for cab, cuerpo, grupo in bloques(css):
        if grupo:
            if cab.startswith(('@media', '@supports')):
                dentro = procesar(cuerpo, nivel + 1, requiere)
                if dentro:
                    out.append(cab + ' {\n' + dentro + '\n}')
            continue
        sels = [p for p in (prefijar(x) for s in partir(cab, ',')[::2] for x in expandir(s))
                if p and (requiere is None or requiere in p)]
        if sels:
            decl = ' '.join(d.strip() + ';' for d in cuerpo.split(';') if d.strip())
            out.append(',\n'.join(sels) + ' { ' + decl + ' }')
    return '\n'.join(out)


print('/* ---------- Espejo del diseño (generado por elementor/nativo/espejo.py: no editar a mano) ---------- */')
hojas = [os.path.join(css_dir, h) for h in HOJAS] if HOJAS else sorted(glob.glob(os.path.join(css_dir, PRE + '-*.css')))
for path in hojas:
    if os.path.basename(path) in EXCLUIR[0] or path.endswith('-nativo.css'):
        continue
    css = re.sub(r'/\*.*?\*/', '', open(path, encoding='utf-8').read(), flags=re.S)
    if BOTON:
        css = css.replace(BOTON[0], BOTON[1])
    bloque = procesar(css)
    if bloque:
        print('/* %s */' % os.path.basename(path))
        print(bloque)
for hoja, requiere in EXTRA:
    css = re.sub(r'/\*.*?\*/', '', open(os.path.join(css_dir, hoja), encoding='utf-8').read(), flags=re.S)
    bloque = procesar(css, requiere=requiere)
    if bloque:
        print('/* %s (solo %s) */' % (hoja, requiere))
        print(bloque)
