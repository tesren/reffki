#!/bin/sh
# Genera las versiones WebP (y al tamaño en que se ven) de las imágenes fijas del tema. Los originales quedan
# como fuente. Uso, desde la raíz del tema: tools/optimizar-imagenes.sh   (necesita cwebp: brew install webp)
set -e
w() { cwebp -quiet -m 6 "$@"; }
for f in foto-fija turismo-costa real-estate storytelling-campo produccion; do
	ancho=$(sips -g pixelWidth "assets/media/$f.jpg" | awk '/pixelWidth/{print $2}')
	if [ "$ancho" -gt 800 ]; then w -q 78 -resize 800 0 "assets/media/$f.jpg" -o "assets/media/$f.webp"
	else w -q 80 "assets/media/$f.jpg" -o "assets/media/$f.webp"; fi
done
for f in assets/img/cart/*.png; do w -q 86 -alpha_q 100 "$f" -o "${f%.png}.webp"; done
for f in assets/img/reffki-negro assets/img/reffki-blanco; do w -q 90 -alpha_q 100 -resize 900 0 "$f.png" -o "$f.webp"; done
w -q 90 -alpha_q 100 assets/media/logo-stack-footer.png -o assets/media/logo-stack-footer.webp
# Logos de clientes (se ven a 36 px de alto) y laureles: hasta 3 veces el tamaño en pantalla.
for f in assets/img/logos/*.png assets/img/laureles/*.png; do
	case "$f" in */logos/*) tope=108 ;; *) tope=240 ;; esac
	alto=$(sips -g pixelHeight "$f" | awk '/pixelHeight/{print $2}')
	if [ "$alto" -gt "$tope" ]; then w -q 86 -alpha_q 100 -resize 0 "$tope" "$f" -o "${f%.png}.webp"
	else w -q 86 -alpha_q 100 "$f" -o "${f%.png}.webp"; fi
done
