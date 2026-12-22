<?php defined( 'ABSPATH' ) || exit; ?>
<section class="py-20 md:py-32">
	<div class="mx-auto w-full max-w-[1320px] px-6 md:px-10">
		<div class="grid gap-10 md:grid-cols-12 md:gap-10">
			<div data-reveal class="md:col-span-5">
				<h3 class="m-0 text-[clamp(30px,3.6vw,52px)] font-medium leading-none tracking-[-0.04em] text-[var(--ink)]"><?php esc_html_e( '¿Prefieres escribirnos?', 'reffki' ); ?></h3>
				<p class="mt-4 text-[19px] font-medium text-[var(--ink-muted)]"><?php esc_html_e( 'Déjanos tus datos y te contactamos.', 'reffki' ); ?></p>
			</div>
			<div data-reveal data-delay="0.1" class="md:col-span-7">
				<?php echo reffki_formulario( 'contacto' ); // phpcs:ignore WordPress.Security.EscapeOutput -- CF7 escapa sus campos. ?>
			</div>
		</div>
	</div>
</section>
<template data-exito>
	<div role="dialog" aria-modal="true" aria-labelledby="exito-titulo" class="fixed inset-0 flex items-center justify-center bg-black/80 backdrop-blur-md" style="z-index: 130; padding: 24px;">
		<div class="relative w-full border border-[var(--rule)] bg-[var(--paper)] text-center text-[var(--ink)]" style="max-width: 460px; border-radius: 28px; padding: 44px 32px;">
			<span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-[var(--accent)] text-[#1a1608]"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5" stroke-linecap="square"></path></svg></span>
			<p id="exito-titulo" class="m-0 font-medium leading-tight tracking-[-0.03em]" style="font-size: clamp(28px,3vw,40px); margin-top: 20px;"><?php esc_html_e( 'Recibido.', 'reffki' ); ?></p>
			<p class="m-0 text-[17px] font-medium leading-snug text-[var(--ink-soft)]" style="margin-top: 12px;"><?php esc_html_e( 'Respondemos en menos de 1 día.', 'reffki' ); ?></p>
			<button type="button" data-cerrar class="inline-flex h-12 items-center rounded-full bg-[var(--block)] px-9 text-[15px] font-semibold text-[var(--on-block)] transition-opacity hover:opacity-85" style="margin-top: 28px;">OK</button>
		</div>
	</div>
</template>
