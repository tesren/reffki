<?php
// Vuelve a generar los recortes (WebP) de las imágenes de la biblioteca. No toca los originales y se puede repetir.
// Uso: tools/php.sh tools/regenerar-imagenes.php
'cli' === PHP_SAPI || exit; // Solo desde la terminal: arranca WordPress y cambia datos.
$_SERVER['HTTP_HOST']   = 'localhost:8888';
$_SERVER['REQUEST_URI'] = '/wordpress-reffki-films/';
require dirname( __DIR__, 4 ) . '/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/image.php';
$hechas = 0;
foreach ( get_posts( [ 'post_type' => 'attachment', 'post_mime_type' => 'image', 'post_status' => 'inherit', 'numberposts' => -1, 'lang' => '' ] ) as $imagen ) {
	$archivo = wp_get_original_image_path( $imagen->ID );
	if ( ! $archivo || ! file_exists( $archivo ) ) {
		fwrite( STDERR, "Sin archivo: {$imagen->ID} {$imagen->post_title}\n" );
		continue;
	}
	wp_update_attachment_metadata( $imagen->ID, wp_generate_attachment_metadata( $imagen->ID, get_attached_file( $imagen->ID ) ) );
	++$hechas;
}
echo "Listo: $hechas imágenes\n";
