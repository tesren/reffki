#!/usr/bin/env python3
"""Imprime una función o constante del bundle de referencia. Uso: python3 -I tools/ref-component.py NOMBRE [largo]"""
import re, sys, pathlib

html = (pathlib.Path(__file__).resolve().parent.parent / 'docs/design-reference/index.html').read_text(encoding='utf-8')
html = re.sub(r'data:([\w/+.-]+);base64,[A-Za-z0-9+/=]+', r'data:\1;B64', html)
js = max(re.findall(r'<script[^>]*>(.*?)</script>', html, re.S), key=len)
js = re.sub(r'\\x([0-9a-fA-F]{2})', lambda m: chr(int(m[1], 16)), re.sub(r'\\u([0-9a-fA-F]{4})', lambda m: chr(int(m[1], 16)), js))
nombre, largo = re.escape(sys.argv[1]), int(sys.argv[2]) if len(sys.argv) > 2 else 3000
m = re.search(r'function %s\(' % nombre, js) or re.search(r'(?<![\w$.])%s=(?=[({\[\w"`])' % nombre, js)
print(js[m.start():m.start() + largo] if m else 'no encontrado')
