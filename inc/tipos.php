<?php
defined( 'ABSPATH' ) || exit;

// Meta Box gratuito no crea tipos de contenido: se registran aquí. Las cuatro verticales viven en /servicios/{slug}/.
add_action( 'init', function () {
	register_post_type( 'vertical', [
		'labels'       => [ 'name' => __( 'Verticales', 'reffki' ), 'singular_name' => __( 'Vertical', 'reffki' ) ],
		'public'       => true,
		'has_archive'  => false,
		'show_in_rest' => true,
		'menu_icon'    => 'dashicons-video-alt3',
		'supports'     => [ 'title', 'thumbnail' ],
		'rewrite'      => [ 'slug' => 'servicios', 'with_front' => false ],
	] );
} );
