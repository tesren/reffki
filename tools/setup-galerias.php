<?php
// Pasa a la biblioteca de medios las fotos que trae el tema y las asigna a cada vertical y a Fotografía fija,
// para administrarlas desde WordPress. Se puede ejecutar varias veces: un campo que ya tiene fotos no se toca.
// Uso: tools/php.sh tools/setup-galerias.php (solo en local; en producción viajan con la base de datos y uploads/).
'cli' === PHP_SAPI || exit; // Solo desde la terminal: arranca WordPress y cambia datos.
$_SERVER['HTTP_HOST']   = 'localhost:8888';
$_SERVER['REQUEST_URI'] = '/wordpress-reffki-films/';
require dirname( __DIR__, 4 ) . '/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
function_exists( 'reffki_galeria' ) || exit( "Hace falta el tema reffki activo.\n" );

$subir = function ( string $url, int $entrada, string $titulo ): int {
	$origen = str_replace( get_template_directory_uri(), get_template_directory(), $url );
	$tmp    = wp_tempnam( basename( $origen ) );
	copy( $origen, $tmp );
	$id = media_handle_sideload( [ 'name' => basename( $origen ), 'tmp_name' => $tmp ], $entrada, $titulo );
	is_wp_error( $id ) && exit( basename( $origen ) . ': ' . $id->get_error_message() . "\n" );
	return $id;
};

foreach ( [ 'real-estate', 'turismo', 'storytelling', 'produccion', 'foto' ] as $clave ) {
	$entrada = reffki_galeria_entrada( $clave );
	if ( ! $entrada ) {
		fwrite( STDERR, "AVISO: no existe la entrada de la galería $clave\n" );
		continue;
	}
	$g = reffki_galeria( $clave ); // sin fotos elegidas, da las del tema con su filtro y encuadre
	if ( ! get_post_meta( $entrada, REFFKI_META_GALERIA ) ) {
		foreach ( $g['piezas'] as $n => $pieza ) {
			$id = $subir( $pieza['src'], $entrada, "{$g['nombre']} " . ( $n + 1 ) );
			foreach ( [ REFFKI_META_CATEGORIA => $pieza['cat'], REFFKI_META_ENCUADRE => $pieza['posicion'] ] as $meta => $valor ) {
				if ( $valor ) {
					update_post_meta( $id, $meta, $valor );
				}
			}
			add_post_meta( $entrada, REFFKI_META_GALERIA, $id );
		}
		echo "$clave: galería\n";
	}
	foreach ( [ REFFKI_META_COTIZA => [ $g['imagen'], 'cotización' ], REFFKI_META_FONDO => [ $g['fondo'], 'fondo' ] ] as $meta => [ $url, $nombre ] ) {
		if ( ! get_post_meta( $entrada, $meta, true ) ) {
			update_post_meta( $entrada, $meta, $subir( $url, $entrada, "{$g['nombre']} $nombre" ) );
			echo "$clave: $nombre\n";
		}
	}
}
echo "Listo\n";
