<?php
'cli' === PHP_SAPI || exit; // Solo desde la terminal: arranca WordPress y cambia datos.
// Cambia un momento las fotos de la vertical Turismo o de la página Fotografía fija y las deja como estaban.
// Uso: tools/php.sh tests/php/galeria-prueba.php poner|vaciar|cajas turismo|fotografia   ·   restaurar (las dos)
$_SERVER['HTTP_HOST']   = 'localhost:8888';
$_SERVER['REQUEST_URI'] = '/wordpress-reffki-films/';
require dirname( __DIR__, 5 ) . '/wp-load.php';

$claves    = [ 'reffki_galeria_fotos', 'reffki_foto_cotiza', 'reffki_foto_fondo' ];
$entradas  = [
	'turismo'    => get_page_by_path( 'turismo', OBJECT, 'vertical' )->ID,
	'fotografia' => get_page_by_path( 'fotografia' )->ID,
];
$accion    = $argv[1] ?? '';
$id        = $entradas[ $argv[2] ?? 'turismo' ];

$borrar_adjuntos = function () {
	foreach ( get_posts( [ 'post_type' => 'attachment', 's' => 'Prueba Reffki galeria', 'numberposts' => -1, 'post_status' => 'any' ] ) as $a ) {
		wp_delete_attachment( $a->ID, true );
	}
};
$vaciar = function ( int $entrada ) use ( $claves ) {
	foreach ( $claves as $clave ) {
		delete_post_meta( $entrada, $clave );
	}
};
$respaldar = function ( int $entrada ) use ( $claves ) {
	if ( false === get_option( "reffki_prueba_galeria_$entrada" ) ) {
		update_option( "reffki_prueba_galeria_$entrada", array_combine( $claves, array_map( fn ( $c ) => get_post_meta( $entrada, $c ), $claves ) ), false );
	}
};
$crear = function ( string $nombre ) use ( $id ): int {
	$destino = wp_upload_dir()['path'] . "/prueba-reffki-$nombre.jpg";
	copy( get_template_directory() . '/assets/media/poster/inicio.jpg', $destino );
	return (int) wp_insert_attachment( [ 'post_mime_type' => 'image/jpeg', 'post_title' => "Prueba Reffki galeria $nombre", 'post_status' => 'inherit' ], $destino, $id );
};

switch ( $accion ) {
	case 'poner':
		$respaldar( $id );
		$vaciar( $id );
		$borrar_adjuntos();
		[ $a, $b, $fondo ] = [ $crear( 'a' ), $crear( 'b' ), $crear( 'fondo' ) ];
		foreach ( [ $b, $a ] as $foto ) { // en este orden
			add_post_meta( $id, 'reffki_galeria_fotos', $foto );
		}
		update_post_meta( $a, 'reffki_categoria', 'villas' ); // el filtro es solo de Real Estate
		update_post_meta( $a, '_wp_attachment_image_alt', 'Texto alternativo de prueba' );
		update_post_meta( $id, 'reffki_foto_fondo', $fondo );
		break;
	case 'vaciar':
		$respaldar( $id );
		$vaciar( $id );
		break;
	case 'restaurar':
		foreach ( $entradas as $entrada ) {
			$antes = get_option( "reffki_prueba_galeria_$entrada" );
			if ( is_array( $antes ) ) {
				$vaciar( $entrada );
				foreach ( $antes as $clave => $valores ) {
					foreach ( $valores as $valor ) {
						add_post_meta( $entrada, $clave, $valor );
					}
				}
				delete_option( "reffki_prueba_galeria_$entrada" );
			}
		}
		$borrar_adjuntos();
		break;
	case 'cajas': // cuántas cajas de fotos ve quien edita la versión en español y la inglesa
		require_once ABSPATH . 'wp-admin/includes/class-wp-screen.php';
		require_once ABSPATH . 'wp-admin/includes/screen.php';
		set_current_screen( get_post_type( $id ) );
		$contar = function ( int $editando ): int {
			$_GET['post'] = $editando;
			$tipo         = get_post_type( $editando );
			return count( array_filter( apply_filters( 'rwmb_meta_boxes', [] ), fn ( $c ) => 'reffki_caja_fotos' === $c['id'] && in_array( $tipo, $c['post_types'], true ) ) );
		};
		echo wp_json_encode( [ 'es' => $contar( $id ), 'en' => $contar( (int) pll_get_post( $id, 'en' ) ) ] ) . "\n";
		break;
}
