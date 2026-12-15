#!/usr/bin/env python3
"""
Genera el bloque "Espejo del diseño" de emp-nativo.css.

Con widgets nativos, cada contenedor es un .e-con y cada widget un .elementor-widget: Elementor les pone display,
flex, ancho, max-width, padding, etc. con selectores que le ganan a las clases del diseño (0,1,0). En vez de corregir
propiedad por propiedad, este script copia las reglas de las hojas de diseño de la página (emp-*.css) que tocan una
clase usada en compania-es.json y las cuelga de ".elementor .fs-nat.fs-nat" (+0,3,0). Como emp-nativo.css se carga
después de frontend.min.css, el diseño vuelve a mandar. Respeta @media y @supports; los @keyframes no hacen falta
(siguen en la hoja original). Las secciones escritas a mano (hero, mvv) se excluyen.

Uso: python3 espejo.py compania-es.json ../../assets/css/sections > bloque.css
"""
import glob
import json
import os
import re
import sys

data, css_dir = sys.argv[1:3]
EXCLUIR = ('emp-hero.css', 'emp-mvv.css', 'emp-bloque-mvv.css', 'emp-nativo.css')

clases = set()
arbol = json.load(open(data, encoding='utf-8'))


def walk(els):
    for e in els:
        s = e['settings'] if isinstance(e['settings'], dict) else {}
        clases.update(s.get('_css_classes', '').split())
        clases.update(s.get('css_classes', '').split())
        walk(e['elements'])


walk(arbol)
clases = {c for c in clases if c.startswith('fs-emp-') and not c.startswith(('fs-emp-hero', 'fs-emp-mvv', 'fs-emp-tabs'))}
raices = {c for e in arbol if isinstance(e['settings'], dict) for c in e['settings'].get('css_classes', '').split()
          if c.startswith('fs-emp-')}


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
    partes = re.split(r'(\s*[>+~]\s*|\s+)', sel.strip())
    antes, raiz = [], ''
    for n in range(0, len(partes), 2):
        comp = partes[n]
        if re.search(r'\.fs-emp-', comp.split(':')[0]):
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


def procesar(css, nivel=0):
    out = []
    for cab, cuerpo, grupo in bloques(css):
        if grupo:
            if cab.startswith(('@media', '@supports')):
                dentro = procesar(cuerpo, nivel + 1)
                if dentro:
                    out.append(cab + ' {\n' + dentro + '\n}')
            continue
        sels = [p for p in (prefijar(s) for s in cab.split(',')) if p]
        if sels:
            decl = ' '.join(d.strip() + ';' for d in cuerpo.split(';') if d.strip())
            out.append(',\n'.join(sels) + ' { ' + decl + ' }')
    return '\n'.join(out)


print('/* ---------- Espejo del diseño (generado por elementor/nativo/espejo.py: no editar a mano) ---------- */')
for path in sorted(glob.glob(os.path.join(css_dir, 'emp-*.css'))):
    if os.path.basename(path) in EXCLUIR:
        continue
    css = re.sub(r'/\*.*?\*/', '', open(path, encoding='utf-8').read(), flags=re.S)
    bloque = procesar(css)
    if bloque:
        print('/* %s */' % os.path.basename(path))
        print(bloque)
