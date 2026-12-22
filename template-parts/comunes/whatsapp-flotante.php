<?php
/** Botón flotante de WhatsApp, en todas las páginas. */
defined( 'ABSPATH' ) || exit;
?>
<a data-px="whatsapp-flotante" href="<?php echo esc_url( reffki_whatsapp_url() ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Escríbenos por WhatsApp', 'reffki' ); ?>" class="rk-fab">
	<?php echo reffki_svg( 'icono-whatsapp' ); // phpcs:ignore WordPress.Security.EscapeOutput -- SVG propio del tema. ?>
	<span class="rk-fab-t"><?php esc_html_e( 'Escríbenos', 'reffki' ); ?></span>
</a>
