<?php
defined( 'ABSPATH' ) || exit;
$titulo = __( 'Clientes', 'reffki' );
?>
<section class="pt-10">
	<div class="mx-auto w-full max-w-[1320px] px-6 md:px-10">
		<div class="grid gap-6 md:gap-8" style="grid-template-columns: minmax(0, 1fr);">
			<div class="rk-ch">
				<div data-reveal>
					<h2 data-px="clientes-titulo" data-reveal-scrub aria-label="<?php echo esc_attr( $titulo ); ?>" class="m-0 font-medium leading-[0.98] tracking-[-0.04em] text-[var(--ink)]" style="font-size: clamp(38px, 6.2vw, 92px);"><?php echo esc_html( $titulo ); ?></h2>
				</div>
			</div>
			<div data-reveal data-delay="0.1">
				<p data-px="clientes-texto" class="m-0 text-[clamp(17px,1.35vw,21px)] font-medium leading-[1.5] text-[var(--ink-soft)]"><?php esc_html_e( 'Cada proyecto se diseña a medida.', 'reffki' ); ?></p>
			</div>
		</div>
	</div>
	<div style="margin-top: clamp(32px, 4vw, 56px);">
		<?php get_template_part( 'template-parts/comunes/carril', null, [ 'solo_carril' => true ] ); ?>
	</div>
</section>
