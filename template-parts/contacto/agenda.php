<?php
/** Ventana de agenda: el calendario de Cal.com en un iframe que solo se pide al abrirla («Agenda una llamada» o /contacto/#agenda). */
defined( 'ABSPATH' ) || exit;
$agenda = reffki_contact()['agenda'];
?>
<dialog role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Agenda una llamada de 15 minutos', 'reffki' ); ?>" data-ventana-agenda data-agenda-url="<?php echo esc_url( $agenda ); ?>">
	<div id="cal-sec" style="position: relative; width: min(100%, 920px); background: var(--paper, #f3f2ee); border-radius: 14px; overflow: hidden;">
		<button type="button" data-cerrar aria-label="<?php esc_attr_e( 'Cerrar', 'reffki' ); ?>" style="position: absolute; top: 12px; right: 12px; z-index: 2; width: 36px; height: 36px; border-radius: 999px; border: 0; background: #0e0f12; color: #fff; font-size: 18px; cursor: pointer;">×</button>
		<iframe data-agenda-marco title="<?php esc_attr_e( 'Calendario para agendar una llamada de 15 minutos', 'reffki' ); ?>" style="display: block; width: 100%; height: min(650px, calc(100dvh - 88px)); border: 0; background: var(--paper, #f3f2ee);"></iframe>
		<p class="m-0 text-center text-[13px] font-medium text-[var(--ink-muted)]" style="padding: 10px 16px;"><?php esc_html_e( '¿No carga el calendario?', 'reffki' ); ?> <a href="<?php echo esc_url( $agenda ); ?>" target="_blank" rel="noopener noreferrer" style="color: inherit; text-decoration: underline; text-underline-offset: 3px;"><?php esc_html_e( 'Ábrelo en Cal.com', 'reffki' ); ?></a></p>
	</div>
</dialog>
