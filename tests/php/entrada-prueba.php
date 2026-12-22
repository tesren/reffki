<?php
// Crea o borra la entrada de prueba del blog. Uso: tools/php.sh tests/php/entrada-prueba.php crear|borrar
'cli' === PHP_SAPI || exit; // Solo desde la terminal: arranca WordPress y cambia datos.
$_SERVER['HTTP_HOST'] = 'localhost:8888';
$_SERVER['REQUEST_URI'] = '/wordpress-reffki-films/';
require dirname( __DIR__, 5 ) . '/wp-load.php';

$existente = get_page_by_path( 'entrada-de-prueba-reffki', OBJECT, 'post' );
$accion = $argv[1] ?? '';
$simple = 'crear-simple' === $accion;
if ( 'crear' === $accion || $simple ) {
	if ( $existente ) {
		wp_delete_post( $existente->ID, true );
	}
	$id_cat = 0;
	if ( ! $simple ) {
		$categoria = wp_insert_term( 'Prueba Reffki', 'category' );
		$id_cat    = is_wp_error( $categoria ) ? (int) $categoria->get_error_data() : (int) $categoria['term_id'];
	}
	$id        = wp_insert_post( [
		'post_type'     => 'post',
		'post_status'   => 'publish',
		'post_title'    => 'Entrada de prueba Reffki',
		'post_name'     => 'entrada-de-prueba-reffki',
		'post_excerpt'  => $simple ? '' : 'Resumen de la entrada de prueba.',
		'post_content'  => 'Contenido de prueba.',
		'post_category' => $id_cat ? [ $id_cat ] : [],
	] );
	echo get_permalink( $id ) . "\n";
} elseif ( 'borrar' === $accion ) {
	if ( $existente ) {
		wp_delete_post( $existente->ID, true );
	}
	$cat = get_term_by( 'name', 'Prueba Reffki', 'category' );
	if ( $cat ) {
		wp_delete_term( $cat->term_id, 'category' );
	}
	echo "borrada\n";
}
if ( 'contar' === $accion ) {
	echo (int) wp_count_posts( 'post' )->publish . "\n";
}
