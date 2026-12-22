<?php
/**
 * Español e inglés con Polylang. Las páginas en inglés son traducciones enlazadas y sus textos salen de
 * languages/en_US.mo. Polylang gratuito no traduce «servicios/» en la dirección ni deja repetir un slug entre idiomas:
 * eso se resuelve aquí. Sin Polylang el sitio funciona en español.
 */
defined( 'ABSPATH' ) || exit;

/** Direcciones públicas en inglés que no salen del slug de WordPress: ruta => [tipo, slug]. Las crea tools/setup-idiomas.php. */
const REFFKI_RUTAS_EN = [
	'blog'                  => [ 'page', 'blog-en' ],
	'services/real-estate'  => [ 'vertical', 'real-estate-en' ],
	'services/tourism'      => [ 'vertical', 'tourism' ],
	'services/storytelling' => [ 'vertical', 'storytelling-en' ],
	'services/production'   => [ 'vertical', 'production' ],
];

/** 'es' o 'en'. */
function reffki_idioma(): string {
	return function_exists( 'pll_current_language' ) && 'en' === pll_current_language( 'slug' ) ? 'en' : 'es';
}

/** Id de la traducción a ese idioma, o el mismo id si no la hay. */
function reffki_traducido( int $id, string $idioma ): int {
	return function_exists( 'pll_get_post' ) ? ( (int) pll_get_post( $id, $idioma ) ?: $id ) : $id;
}

/** Slug en español de una página o vertical: con esa clave la reconoce el tema en cualquier idioma. */
function reffki_clave( int $id = 0 ): string {
	$id = $id ?: (int) get_queried_object_id();
	return $id ? (string) get_post_field( 'post_name', reffki_traducido( $id, 'es' ) ) : '';
}

function reffki_es_pagina( string ...$claves ): bool {
	return is_page() && in_array( reffki_clave(), $claves, true );
}

function reffki_inicio_url(): string {
	return function_exists( 'pll_home_url' ) ? pll_home_url( reffki_idioma() ) : home_url( '/' );
}

/** Dirección en el idioma actual, a partir de la ruta en español: 'contacto', 'servicios/turismo', 'contacto/#agenda'. */
function reffki_url( string $ruta ): string {
	[ $ruta, $ancla ] = array_pad( explode( '#', $ruta, 2 ), 2, '' );
	$ruta    = trim( $ruta, '/' );
	$ancla   = $ancla ? "#$ancla" : '';
	$entrada = str_starts_with( $ruta, 'servicios/' )
		? get_page_by_path( substr( $ruta, strlen( 'servicios/' ) ), OBJECT, 'vertical' )
		: get_page_by_path( $ruta );
	return ( $entrada ? get_permalink( reffki_traducido( $entrada->ID, reffki_idioma() ) ) : home_url( "/$ruta/" ) ) . $ancla;
}

/**
 * El selector ESP/ENG: la misma página en cada idioma; si no está traducida, el inicio de ese idioma.
 *
 * @return array<string,array{rotulo:string,url:string,activo:bool}>
 */
function reffki_idiomas(): array {
	$id    = ( is_singular() || is_home() ) && ! is_front_page() ? (int) get_queried_object_id() : 0;
	$lista = [];
	foreach ( [ 'es' => 'ESP', 'en' => 'ENG' ] as $codigo => $rotulo ) {
		$url        = function_exists( 'pll_home_url' ) ? pll_home_url( $codigo ) : home_url( '/' );
		$traduccion = $id && function_exists( 'pll_get_post' ) ? (int) pll_get_post( $id, $codigo ) : 0;
		if ( $traduccion && 'publish' === get_post_status( $traduccion ) ) {
			$url = get_permalink( $traduccion );
		}
		$lista[ $codigo ] = [ 'rotulo' => $rotulo, 'url' => $url, 'activo' => reffki_idioma() === $codigo ];
	}
	return $lista;
}

// Las verticales se traducen como las páginas.
add_filter( 'pll_get_post_types', fn ( array $tipos ) => $tipos + [ 'vertical' => 'vertical' ] );

// Una página traducida usa la misma plantilla que la española (page-nosotros.php sirve para /en/about/).
add_filter( 'page_template_hierarchy', function ( array $plantillas ): array {
	$clave = reffki_clave();
	return $clave ? [ "page-$clave.php", ...$plantillas ] : $plantillas;
} );

/* ───────── Direcciones en inglés ───────── */

function reffki_enlace_en( string $url, int $id ): string {
	$post = get_post( $id );
	$ruta = $post ? array_search( [ $post->post_type, $post->post_name ], REFFKI_RUTAS_EN, true ) : false;
	return $ruta && function_exists( 'pll_home_url' ) ? trailingslashit( pll_home_url( 'en' ) ) . "$ruta/" : $url;
}
add_filter( 'page_link', fn ( $url, $id ) => reffki_enlace_en( $url, (int) $id ), 30, 2 );
add_filter( 'post_type_link', fn ( $url, $post ) => reffki_enlace_en( $url, (int) $post->ID ), 30, 2 );

add_action( 'init', function () {
	add_rewrite_rule( '^en/(blog|services/[^/]+)(?:/page/([0-9]+))?/?$', 'index.php?lang=en&reffki_en=$matches[1]&paged=$matches[2]', 'top' );
} );
add_filter( 'query_vars', fn ( array $vars ) => [ ...$vars, 'reffki_en' ] );
add_filter( 'request', function ( array $consulta ): array {
	if ( empty( $consulta['reffki_en'] ) ) {
		return $consulta;
	}
	[ $tipo, $slug ] = REFFKI_RUTAS_EN[ $consulta['reffki_en'] ] ?? [ 'page', 'reffki-no-existe' ];
	unset( $consulta['reffki_en'] );
	return $consulta + ( 'page' === $tipo ? [ 'pagename' => $slug ] : [ 'post_type' => $tipo, 'name' => $slug, $tipo => $slug ] );
} );
