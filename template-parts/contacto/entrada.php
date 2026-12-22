<?php defined( 'ABSPATH' ) || exit; ?>
<section data-px="entrada" class="fcb-section">
	<div data-px="banner" class="fcb-banner">
		<div class="fcb-blinds" aria-hidden="true" data-persianas>
			<div style="position: absolute; inset: 0; overflow: hidden; border-radius: inherit;"><canvas aria-hidden="true" style="position: absolute; inset: 0; width: 100%; height: 100%; display: block;"></canvas></div>
		</div>
		<div class="fcb-scrim" aria-hidden="true"></div>
		<div class="fcb-logo fcb-dive" aria-hidden="true" data-buzo></div>
		<div class="fcb-copy">
			<h1 class="fcb-heading"><?php esc_html_e( 'Hablemos de tu proyecto.', 'reffki' ); ?></h1>
			<p class="fcb-body"><?php esc_html_e( 'Agenda una llamada de 15 minutos o escríbenos por WhatsApp.', 'reffki' ); ?></p>
			<div class="fcb-actions">
				<button type="button" data-ir-agenda class="fcb-primary"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="flex: 0 0 auto;"><rect x="3" y="4.5" width="18" height="16.5" rx="2.5"></rect><path d="M8 2.5v4M16 2.5v4M3 9.5h18"></path></svg><?php esc_html_e( 'Agenda una llamada', 'reffki' ); ?></button>
				<a href="<?php echo esc_url( reffki_whatsapp_url() ); ?>" class="fcb-secondary" target="_blank" rel="noopener noreferrer" style="gap: 8px;"><?php esc_html_e( 'Escríbenos por WhatsApp', 'reffki' ); ?></a>
			</div>
		</div>
	</div>
</section>
