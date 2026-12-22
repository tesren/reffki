<?php
/** Ventana de video. modal.js clona la plantilla y llena sus campos. */
defined( 'ABSPATH' ) || exit;
?>
<template data-ventana>
	<dialog class="fixed inset-0 z-[100] flex items-center justify-center bg-black/80 p-0 backdrop-blur-md md:p-10" role="dialog" aria-modal="true">
		<div data-px="ventana" data-panel class="relative flex h-full w-full max-w-[1280px] flex-col overflow-y-auto bg-[var(--paper)] md:rounded-[28px] text-[var(--ink)] md:h-auto md:max-h-full">
			<button data-px="ventana-cerrar" data-cerrar type="button" aria-label="<?php esc_attr_e( 'Cerrar', 'reffki' ); ?>" class="absolute right-6 top-6 z-10 flex h-11 w-11 items-center justify-center rounded-full bg-black/55 text-white backdrop-blur transition hover:bg-black/75">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M5 5l14 14M19 5L5 19" stroke-linecap="square"></path></svg>
			</button>
			<div class="shrink-0 p-3 pb-0 md:p-4 md:pb-0">
				<div class="flex aspect-video max-h-[66vh] w-full justify-center overflow-hidden rounded-[20px] bg-black md:rounded-[24px]">
					<video data-campo="video" controls autoplay muted loop playsinline class="h-full w-auto max-w-full object-contain"></video>
				</div>
			</div>
			<div class="flex flex-col gap-6 p-6 md:flex-row md:items-end md:justify-between md:p-10">
				<div class="flex max-w-[44em] flex-col gap-3">
					<p data-px="ventana-antetitulo" data-campo="antetitulo" class="m-0 text-[12px] font-semibold uppercase tracking-[0.18em] text-[var(--ink-muted)]"></p>
					<h3 data-px="ventana-titulo" data-campo="titulo" class="m-0 text-[clamp(28px,3.4vw,48px)] font-medium leading-none tracking-[-0.04em]"></h3>
					<p data-px="ventana-linea" data-campo="linea" class="m-0 text-[17px] font-medium leading-snug text-[var(--ink-soft)]"></p>
					<a data-px="ventana-enlace" data-campo="enlace" target="_blank" rel="noopener noreferrer" class="m-0 text-[15px] font-semibold text-[var(--ink)]"><?php esc_html_e( 'Ver video completo', 'reffki' ); ?> ↗</a>
				</div>
				<a data-px="ventana-cta" href="<?php echo esc_url( reffki_whatsapp_url() ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex h-14 items-center justify-center whitespace-nowrap rounded-full px-9 text-[17px] font-semibold transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 border border-[var(--ink-muted)]/50 text-[var(--ink)] hover:border-[var(--ink)] hover:bg-[var(--nav-hover)] shrink-0"><?php esc_html_e( 'Cuéntanos tu proyecto', 'reffki' ); ?></a>
			</div>
		</div>
	</dialog>
</template>
