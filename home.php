<?php
/** Listado del blog (página de entradas). Sin entradas publicadas muestra las tarjetas provisionales. */
defined( 'ABSPATH' ) || exit;
get_header();
get_template_part( 'template-parts/comunes/encabezado', null, [
	'titulo'      => __( 'Blog', 'reffki' ),
	'texto'       => __( 'Notas desde el set: procesos, aprendizajes y la forma en que pensamos la imagen.', 'reffki' ),
	'clase_texto' => 'pg-sub',
] );
?>
<div class="mx-auto w-full max-w-[1320px] px-6 md:px-10">
	<div data-px="entradas" class="bl-g">
		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : the_post(); get_template_part( 'template-parts/blog/tarjeta', null, [ 'post' => true ] ); endwhile; ?>
		<?php else : ?>
			<?php foreach ( reffki_blog_provisionales() as $p ) : get_template_part( 'template-parts/blog/tarjeta', null, [ 'post' => false, 'p' => $p ] ); endforeach; ?>
		<?php endif; ?>
	</div>
	<?php if ( $GLOBALS['wp_query']->max_num_pages > 1 ) : ?>
		<nav class="bl-pag" aria-label="<?php esc_attr_e( 'Más entradas', 'reffki' ); ?>">
			<?php previous_posts_link( esc_html__( '← Más recientes', 'reffki' ) ); ?>
			<?php next_posts_link( esc_html__( 'Anteriores →', 'reffki' ) ); ?>
		</nav>
	<?php endif; ?>
</div>
<?php get_footer(); ?>
