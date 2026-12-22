<?php
defined( 'ABSPATH' ) || exit;
$perfil = reffki_contact()['instagram'];
// El feed real lo pone el plugin Instagram Feed; sin cuenta conectada (o sin plugin) quedan las seis fotos del tema.
$feed = shortcode_exists( 'instagram-feed' ) ? (string) do_shortcode( '[instagram-feed feed=1]' ) : '';
?>
<section class="py-20 md:py-28">
	<div class="mx-auto w-full max-w-[1320px] px-6 md:px-10">
		<div data-reveal class="mb-8 flex flex-wrap items-end justify-between gap-4">
			<div class="flex flex-col gap-2">
				<p class="m-0 text-[12px] font-semibold uppercase tracking-[0.18em] text-[var(--ink-muted)] "><?php esc_html_e( 'En Instagram', 'reffki' ); ?></p>
				<a href="<?php echo esc_url( $perfil ); ?>" target="_blank" rel="noopener noreferrer" class="flex items-center gap-3 text-[clamp(26px,3vw,40px)] font-medium tracking-[-0.03em] text-[var(--ink)] hover:opacity-70"><?php echo reffki_svg( 'icono-instagram' ); // phpcs:ignore WordPress.Security.EscapeOutput -- SVG propio. ?>@reffkifilms</a>
			</div>
		</div>
		<div data-reveal>
			<?php if ( str_contains( $feed, 'sbi_item' ) ) : ?>
			<div class="rf-ig"><?php echo $feed; // phpcs:ignore WordPress.Security.EscapeOutput -- HTML del plugin. ?></div>
			<?php else : ?>
			<div class="-mx-6 flex snap-x gap-3 overflow-x-auto px-6 pb-2 md:mx-0 md:grid md:grid-cols-6 md:overflow-visible md:px-0 [scrollbar-width:none]">
				<?php foreach ( reffki_instagram() as $n => $imagen ) : ?>
					<a href="<?php echo esc_url( $perfil ); ?>" target="_blank" rel="noopener noreferrer" aria-label="@reffkifilms <?php echo (int) ( $n + 1 ); ?>" class="group relative aspect-[4/5] w-[56vw] shrink-0 snap-start overflow-hidden border border-[var(--rule)] bg-[var(--paper-raised)] md:w-auto">
						<img src="<?php echo esc_url( $imagen ); ?>" alt="" loading="lazy" draggable="false" class="h-full w-full object-cover grayscale transition duration-700 group-hover:scale-105 group-hover:grayscale-0">
						<span class="absolute right-2.5 top-2.5 text-white/90 drop-shadow"><?php echo reffki_svg( 'icono-instagram' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
					</a>
				<?php endforeach; ?>
			</div>
			<?php endif; ?>
		</div>
	</div>
</section>
