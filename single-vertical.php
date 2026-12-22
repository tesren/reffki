<?php
defined( 'ABSPATH' ) || exit;
$clave = reffki_clave();
if ( ! reffki_galeria( $clave ) || 'foto' === $clave ) {
	global $wp_query;
	$wp_query->set_404();
	status_header( 404 );
	nocache_headers();
	require get_theme_file_path( '404.php' );
	return;
}
get_header();
foreach ( [ 'titular', 'galeria', 'cotiza' ] as $parte ) {
	get_template_part( "template-parts/vertical/$parte", null, [ 'clave' => $clave ] );
}
get_footer();
