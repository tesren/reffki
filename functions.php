<?php
defined( 'ABSPATH' ) || exit;

require get_template_directory() . '/inc/idioma.php';
require get_template_directory() . '/inc/content.php';
require get_template_directory() . '/inc/tipos.php';
require get_template_directory() . '/inc/formularios.php';
require get_template_directory() . '/inc/campos.php';
require get_template_directory() . '/inc/imagenes.php';
require get_template_directory() . '/inc/analitica.php';

add_action( 'after_setup_theme', function () {
	load_theme_textdomain( 'reffki', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', [ 'search-form', 'gallery', 'caption', 'style', 'script' ] );
} );

// Súbela para obligar a todos los navegadores a descargar de nuevo el CSS y el JS, aunque los archivos no hayan cambiado.
const REFFKI_VERSION_ASSETS = '2';

add_action( 'wp_enqueue_scripts', function () {
	$dir = get_template_directory();
	$uri = get_template_directory_uri();
	$version = fn ( string $archivo ): string => REFFKI_VERSION_ASSETS . '.' . ( file_exists( "$dir/$archivo" ) ? filemtime( "$dir/$archivo" ) : wp_get_theme()->get( 'Version' ) );
	wp_enqueue_style( 'reffki', "$uri/assets/dist/app.css", [], $version( 'assets/dist/app.css' ) );
	wp_enqueue_script_module( 'reffki', "$uri/assets/dist/main.js", [], $version( 'assets/dist/main.js' ) );
	// Los estilos de bloques alteran las medidas del diseño; solo hacen falta en entradas del blog.
	if ( ! is_singular( 'post' ) ) {
		foreach ( [ 'wp-block-library', 'global-styles', 'classic-theme-styles' ] as $hoja ) {
			wp_dequeue_style( $hoja );
		}
	}
}, 20 );

// Si los estilos o el script cambiaron (se subió el tema a mano), las páginas guardadas en la caché del servidor
// siguen apuntando a la versión anterior: se purgan en la primera petición que llegue a PHP.
add_action( 'init', function () {
	$dist   = get_template_directory() . '/assets/dist/';
	$huella = REFFKI_VERSION_ASSETS . '-' . (int) @filemtime( "{$dist}app.css" ) . '-' . (int) @filemtime( "{$dist}main.js" );
	if ( get_option( 'reffki_huella_dist' ) !== $huella ) {
		update_option( 'reffki_huella_dist', $huella );
		do_action( 'litespeed_purge_all' );
	}
} );

remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );

add_filter( 'body_class', fn ( $clases ) => [ ...$clases, 'reffki' ] );

/** Sin diseño para búsqueda, autores ni archivos por fecha o categoría: llevan al blog en vez de mostrar una página vacía. */
add_action( 'template_redirect', function () {
	if ( is_search() || is_author() || is_date() || is_category() || is_tag() ) {
		$blog = (int) get_option( 'page_for_posts' );
		wp_safe_redirect( $blog ? get_permalink( $blog ) : home_url( '/' ), 301 );
		exit;
	}
}, 0 ); // Antes del redirect_canonical de WordPress, que llevaría ?author=1 a /author/{login}/ y revelaría el login.

/** La API pública no lista usuarios (revelaría el login del administrador). */
add_filter( 'rest_endpoints', function ( array $rutas ): array {
	if ( ! current_user_can( 'list_users' ) ) {
		unset( $rutas['/wp/v2/users'], $rutas['/wp/v2/users/(?P<id>[\d]+)'] );
	}
	return $rutas;
} );

/**
 * Las reglas de reescritura del tipo "vertical" (/servicios/{slug}/) se actualizan solas una vez por versión del tema,
 * al activarlo o al subirlo a otro servidor, sin pasar por Ajustes → Enlaces permanentes.
 */
const REFFKI_REGLAS_VERSION = '2';
function reffki_asegurar_reglas(): void {
	if ( get_option( 'reffki_reglas' ) !== REFFKI_REGLAS_VERSION ) {
		flush_rewrite_rules( false );
		update_option( 'reffki_reglas', REFFKI_REGLAS_VERSION, true );
	}
}
add_action( 'init', 'reffki_asegurar_reglas', 99 );
