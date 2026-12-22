<?php
/** Entrada del blog. El diseño no la trae: se arma con las piezas del listado (etiquetas bl-m, imagen bl-i) y los titulares de la marca. */
defined( 'ABSPATH' ) || exit;
get_header();
$pagina_blog = (int) get_option( 'page_for_posts' );
$url_blog    = $pagina_blog ? get_permalink( $pagina_blog ) : reffki_url( 'blog' );
while ( have_posts() ) :
	the_post();
	$categoria  = reffki_categoria_entrada();
	$imagen     = get_the_post_thumbnail_url( null, 'reffki-ancha' );
	?>
<article>
	<div class="pt-36 md:pt-52">
		<div class="mx-auto w-full max-w-[1320px] px-6 md:px-10">
			<div class="bl-m" style="margin-bottom: clamp(20px, 2vw, 28px);">
				<?php if ( $categoria ) : ?><span><?php echo esc_html( $categoria ); ?></span><?php endif; ?>
				<span><?php echo esc_html( get_the_date( 'j M Y' ) ); ?></span>
			</div>
			<h1 class="m-0 font-medium leading-[0.94] tracking-[-0.05em] text-[var(--ink)]" style="font-size: clamp(40px, 7vw, 112px); text-wrap: balance; max-width: 14em;"><?php the_title(); ?></h1>
			<?php if ( has_excerpt() ) : ?><p class="pg-sub"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
		</div>
	</div>
	<div class="mx-auto w-full max-w-[1320px] px-6 md:px-10">
		<?php if ( $imagen ) : ?>
			<div class="bl-i" style="aspect-ratio: 16 / 8.4; margin-top: clamp(40px, 5vw, 72px);"><img src="<?php echo esc_url( $imagen ); ?>" alt=""<?php echo reffki_srcset( (int) get_post_thumbnail_id(), '(min-width: 1320px) 1240px, 100vw' ); // phpcs:ignore WordPress.Security.EscapeOutput ?> fetchpriority="high"></div>
		<?php endif; ?>
		<div class="reffki-contenido"><?php the_content(); ?></div>
		<div class="ft-cta" style="padding-top: clamp(48px, 6vw, 88px);">
			<p><?php esc_html_e( '¿Tienes una propiedad que mostrar?', 'reffki' ); ?></p>
			<div style="display: flex; flex-wrap: wrap; gap: 12px;">
				<a class="bl-volver" href="<?php echo esc_url( $url_blog ); ?>"><?php esc_html_e( '← Volver al blog', 'reffki' ); ?></a>
				<a class="ft-b" href="<?php echo esc_url( reffki_whatsapp_url() ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Cotiza tu proyecto', 'reffki' ); ?></a>
			</div>
		</div>
	</div>
</article>
<?php endwhile; ?>
<?php get_footer(); ?>
