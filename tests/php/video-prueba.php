<?php
'cli' === PHP_SAPI || exit; // Solo desde la terminal: arranca WordPress y cambia datos.
// Prepara el video de Inicio para las pruebas. Uso: tools/php.sh tests/php/video-prueba.php info|mp4|mov|poster|sin-archivo|limpiar
// Imprime en JSON lo que devuelve reffki_video_inicio(). Con avisos-mov|avisos-pesado|avisos-ok|cajas imprime en cambio lo que vería quien edita la portada.
$_SERVER['HTTP_HOST'] = 'localhost:8888';
$_SERVER['REQUEST_URI'] = '/wordpress-reffki-films/';
require dirname( __DIR__, 5 ) . '/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/class-wp-screen.php';
require_once ABSPATH . 'wp-admin/includes/screen.php';
require_once ABSPATH . 'wp-admin/includes/template.php';

$pagina = (int) get_option( 'page_on_front' );
$accion = $argv[1] ?? 'info';

$crear = function ( string $origen, string $nombre, string $mime ) use ( $pagina ): int {
	$subidas = wp_upload_dir();
	$destino = $subidas['path'] . '/' . $nombre;
	copy( $origen, $destino );
	return (int) wp_insert_attachment( [ 'post_mime_type' => $mime, 'post_title' => 'Prueba Reffki ' . $nombre, 'post_status' => 'inherit' ], $destino, $pagina );
};
$limpiar = function () use ( $pagina ) {
	foreach ( get_posts( [ 'post_type' => 'attachment', 's' => 'Prueba Reffki', 'numberposts' => -1, 'post_status' => 'any' ] ) as $adjunto ) {
		wp_delete_attachment( $adjunto->ID, true );
	}
	delete_post_meta( $pagina, 'reffki_video_inicio' );
	delete_post_meta( $pagina, 'reffki_video_poster' );
};

$ruta_video = get_template_directory() . '/assets/media/hv/re1.mp4';
$ruta_img   = get_template_directory() . '/assets/media/poster/inicio.jpg';
switch ( $accion ) {
	case 'mp4':
		$limpiar();
		update_post_meta( $pagina, 'reffki_video_inicio', $crear( $ruta_video, 'prueba-reffki.mp4', 'video/mp4' ) );
		break;
	case 'poster':
		update_post_meta( $pagina, 'reffki_video_poster', $crear( $ruta_img, 'prueba-reffki-poster.jpg', 'image/jpeg' ) );
		break;
	case 'mov':
		$limpiar();
		update_post_meta( $pagina, 'reffki_video_inicio', $crear( $ruta_video, 'prueba-reffki.mov', 'video/quicktime' ) );
		break;
	case 'sin-archivo': // el adjunto sigue en la base de datos, pero su archivo ya no existe
		$limpiar();
		$id = $crear( $ruta_video, 'prueba-reffki-perdido.mp4', 'video/mp4' );
		update_post_meta( $pagina, 'reffki_video_inicio', $id );
		unlink( get_attached_file( $id ) );
		break;
	case 'borrar-adjunto': // se borra el adjunto desde la biblioteca de medios
		wp_delete_attachment( (int) get_post_meta( $pagina, 'reffki_video_inicio', true ), true );
		break;
	case 'limpiar':
		$limpiar();
		break;
}
if ( str_starts_with( $accion, 'avisos' ) || 'cajas' === $accion ) {
	set_current_screen( 'page' ); // como si se estuviera en el administrador
	$_GET['post'] = $pagina;
	if ( 'avisos-pesado' === $accion ) { // un MP4 de 26 MB (de ceros: basta con su peso)
		$limpiar();
		$id = $crear( $ruta_video, 'prueba-reffki-pesado.mp4', 'video/mp4' );
		file_put_contents( get_attached_file( $id ), str_repeat( "\0", 26 * 1048576 ) );
		update_post_meta( $pagina, 'reffki_video_inicio', $id );
	} elseif ( 'avisos-ok' === $accion ) {
		$limpiar();
		update_post_meta( $pagina, 'reffki_video_inicio', $crear( $ruta_video, 'prueba-reffki.mp4', 'video/mp4' ) );
	} elseif ( 'avisos-mov' === $accion ) {
		$limpiar();
		update_post_meta( $pagina, 'reffki_video_inicio', $crear( $ruta_video, 'prueba-reffki.mov', 'video/quicktime' ) );
	}
	ob_start();
	do_action( 'admin_notices' );
	$avisos = wp_strip_all_tags( ob_get_clean() );
	$en_portada = count( apply_filters( 'rwmb_meta_boxes', [] ) );
	$_GET['post'] = $pagina + 999;
	echo wp_json_encode( [ 'avisos' => trim( $avisos ), 'cajas_en_portada' => $en_portada, 'cajas_en_otra' => count( apply_filters( 'rwmb_meta_boxes', [] ) ) ] ) . "\n";
	$limpiar();
	exit;
}
echo wp_json_encode( reffki_video_inicio() ) . "\n";
