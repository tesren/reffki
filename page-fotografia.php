<?php
defined( 'ABSPATH' ) || exit;
get_header();
foreach ( [ 'titular', 'galeria', 'cotiza' ] as $parte ) {
	get_template_part( "template-parts/vertical/$parte", null, [ 'clave' => 'foto' ] );
}
get_footer();
