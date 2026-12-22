<?php
/** Imágenes y carga: tamaños adaptados en WebP y qué se baja en cada página. */
defined( 'ABSPATH' ) || exit;

// Los recortes que genera WordPress salen en WebP (el original que se sube se conserva).
add_filter( 'image_editor_output_format', fn ( array $formatos ) => [ 'image/jpeg' => 'image/webp' ] + $formatos );

add_action( 'after_setup_theme', function () {
	add_image_size( 'reffki-chica', 480 );
	add_image_size( 'reffki-media', 960 );
	add_image_size( 'reffki-ancha', 1440 );
} );

/** Atributos srcset y sizes (ya escapados) para que cada pantalla baje el tamaño que necesita; '' si no hay recortes. */
function reffki_srcset( int $id, string $sizes ): string {
	$srcset = $id ? wp_get_attachment_image_srcset( $id, 'reffki-ancha' ) : '';
	return $srcset ? sprintf( ' srcset="%s" sizes="%s"', esc_attr( $srcset ), esc_attr( $sizes ) ) : '';
}

// La letra principal se pide desde el principio, sin esperar a que se lea la hoja de estilos.
add_action( 'wp_head', function () {
	printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( reffki_asset( 'fonts/inter-tight-latin-wght-normal.woff2' ) ) );
}, 1 );

// El plugin de Instagram carga sus estilos y su script en todo el sitio; solo hacen falta en Nosotros.
add_action( 'wp_enqueue_scripts', function () {
	if ( reffki_es_pagina( 'nosotros' ) ) {
		return;
	}
	wp_dequeue_style( 'sbi_styles' );
	wp_dequeue_style( 'sbi-tokens-local' );
	wp_dequeue_script( 'sbi_scripts' );
}, 100 );

/**
 * Miniatura de un video de YouTube: la grande si ese video la tiene. Se pregunta una vez al mes.
 */
function reffki_youtube_miniatura( string $video ): string {
	$nombre = get_transient( "reffki_yt_$video" );
	if ( ! $nombre ) {
		$respuesta = wp_remote_head( "https://i.ytimg.com/vi/$video/maxresdefault.jpg", [ 'timeout' => 3 ] );
		$nombre    = 200 === wp_remote_retrieve_response_code( $respuesta ) ? 'maxresdefault' : 'hqdefault';
		set_transient( "reffki_yt_$video", $nombre, MONTH_IN_SECONDS );
	}
	return "https://i.ytimg.com/vi/$video/$nombre.jpg";
}

// Videos de YouTube del blog: se ve la miniatura y el reproductor (sin cookies) solo se carga al dar play.
add_filter( 'embed_oembed_html', function ( $html ) {
	$html = str_replace( 'youtube.com/embed/', 'youtube-nocookie.com/embed/', (string) $html );
	if ( is_admin() || wp_is_json_request() || ! preg_match( '#youtube-nocookie\.com/embed/([\w-]{11})#', $html, $video ) ) {
		return $html; // en el editor se ve el reproductor normal
	}
	$titulo = preg_match( '/title="([^"]*)"/', $html, $t ) ? html_entity_decode( $t[1], ENT_QUOTES ) : __( 'Video', 'reffki' );
	return sprintf(
		'<a class="rf-yt" href="%s" target="_blank" rel="noopener noreferrer" data-yt="%s" data-titulo="%s" aria-label="%s"><img src="%s" alt="" loading="lazy" decoding="async"></a>',
		esc_url( "https://www.youtube.com/watch?v={$video[1]}" ),
		esc_attr( $video[1] ),
		esc_attr( $titulo ),
		/* translators: %s: título del video */
		esc_attr( sprintf( __( 'Reproducir video: %s', 'reffki' ), $titulo ) ),
		esc_url( reffki_youtube_miniatura( $video[1] ) )
	);
} );
