<?php
/** Frase grande de cierre, antes del footer. */
defined( 'ABSPATH' ) || exit;
$frase = __( 'Imágenes para marcas, espacios y experiencias que se rehúsan a ser ordinarias.', 'reffki' );
?>
<section class="relative overflow-hidden pb-10 pt-24 md:pt-40">
	<div class="mx-auto w-full max-w-[1320px] px-6 md:px-10">
		<div data-reveal>
			<p data-px="manifiesto" data-reveal-words class="m-0 max-w-[17em] font-medium leading-[1] tracking-[-0.045em] text-[var(--ink)]" style="font-size: clamp(36px, 6vw, 92px);"><?php echo esc_html( $frase ); ?></p>
		</div>
	</div>
</section>
