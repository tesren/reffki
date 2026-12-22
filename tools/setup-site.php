<?php
// Deja el WordPress local listo para el tema. Se puede ejecutar varias veces. Uso: tools/php.sh tools/setup-site.php
'cli' === PHP_SAPI || exit; // Solo desde la terminal: arranca WordPress y cambia datos.
$_SERVER['HTTP_HOST'] = 'localhost:8888';
$_SERVER['REQUEST_URI'] = '/wordpress-reffki-films/';
require dirname( __DIR__, 4 ) . '/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/misc.php';
require_once ABSPATH . 'wp-admin/includes/file.php';

switch_theme( 'reffki' );

$ids = [];
foreach ( [ 'inicio' => 'Inicio', 'servicios' => 'Servicios', 'nosotros' => 'Nosotros', 'contacto' => 'Contacto', 'proyectos' => 'Proyectos', 'blog' => 'Blog', 'fotografia' => 'Fotografía fija' ] as $slug => $titulo ) {
	$pagina = get_page_by_path( $slug );
	$ids[ $slug ] = $pagina ? $pagina->ID : wp_insert_post( [ 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $titulo, 'post_name' => $slug ] );
}
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $ids['inicio'] );
update_option( 'page_for_posts', $ids['blog'] ); // el listado del blog es home.php

// La entrada de ejemplo de WordPress no es contenido del sitio.
$ejemplo = get_page_by_path( 'hello-world', OBJECT, 'post' ) ?: get_page_by_path( 'hola-mundo', OBJECT, 'post' );
if ( $ejemplo && 'publish' === $ejemplo->post_status ) {
	wp_update_post( [ 'ID' => $ejemplo->ID, 'post_status' => 'draft' ] );
}

// Las cuatro verticales (tipo de contenido propio); su contenido sale de reffki_galeria().
foreach ( [ 'real-estate' => 'Real Estate', 'turismo' => 'Turismo', 'storytelling' => 'Storytelling', 'produccion' => 'Servicios de producción' ] as $slug => $titulo ) {
	if ( ! get_page_by_path( $slug, OBJECT, 'vertical' ) ) {
		wp_insert_post( [ 'post_type' => 'vertical', 'post_status' => 'publish', 'post_title' => $titulo, 'post_name' => $slug ] );
	}
}

global $wp_rewrite;
$wp_rewrite->set_permalink_structure( '/%postname%/' );
flush_rewrite_rules();
echo "Listo\n";
