<?php
defined( 'ABSPATH' ) || exit;
get_header();
get_template_part( 'template-parts/servicios/intro' );
get_template_part( 'template-parts/comunes/carril', null, [ 'solo_carril' => false ] );
get_template_part( 'template-parts/comunes/manifiesto' );
get_footer();
