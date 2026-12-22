<?php
/** Página genérica (aviso de privacidad, términos…): título grande y contenido del editor. El diseño no la trae; usa las piezas de la entrada del blog. */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	?>
<article>
	<div class="pt-36 md:pt-52">
		<div class="mx-auto w-full max-w-[1320px] px-6 md:px-10">
			<h1 class="m-0 font-medium leading-[0.94] tracking-[-0.05em] text-[var(--ink)]" style="font-size: clamp(40px, 7vw, 112px); text-wrap: balance; max-width: 14em;"><?php the_title(); ?></h1>
		</div>
	</div>
	<div class="mx-auto w-full max-w-[1320px] px-6 md:px-10" style="padding-bottom: clamp(64px, 8vw, 128px);">
		<div class="reffki-contenido"><?php the_content(); ?></div>
	</div>
</article>
<?php endwhile; ?>
<?php get_footer(); ?>
