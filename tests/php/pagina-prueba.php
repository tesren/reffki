<?php
// Crea o borra una página de prueba con contenido. Uso: tools/php.sh tests/php/pagina-prueba.php crear|borrar
'cli' === PHP_SAPI || exit; // Solo desde la terminal: arranca WordPress y cambia datos.
$_SERVER['HTTP_HOST'] = 'localhost:8888';
$_SERVER['REQUEST_URI'] = '/wordpress-reffki-films/';
require dirname( __DIR__, 5 ) . '/wp-load.php';
$existente = get_page_by_path( 'pagina-de-prueba-reffki' );
if ( 'crear' === ( $argv[1] ?? '' ) ) {
	if ( $existente ) { wp_delete_post( $existente->ID, true ); }
	$id = wp_insert_post( [ 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Aviso de prueba', 'post_name' => 'pagina-de-prueba-reffki', 'post_content' => "<p>Texto legal de prueba.</p>\n<h2>Datos</h2>" ] );
	echo get_permalink( $id ) . "\n";
} else {
	if ( $existente ) { wp_delete_post( $existente->ID, true ); }
	echo "borrada\n";
}
