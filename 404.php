<?php
/** Página 404. El diseño no la trae: se arma con el titular enorme de las verticales y las mismas etiquetas de navegación, todo centrado. */
defined( 'ABSPATH' ) || exit;
get_header();
?>
<section class="vt vt-in" style="min-height: 100svh; display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; padding-bottom: clamp(56px, 6vw, 96px);">
	<p class="vt-k" style="margin-bottom: clamp(18px, 2vw, 28px);"><?php esc_html_e( 'Error 404', 'reffki' ); ?></p>
	<h1 class="vt-h">404</h1>
	<div class="vt-cta" style="padding-block: clamp(32px, 4vw, 56px) 0;">
		<h2><?php esc_html_e( 'Esta página no existe.', 'reffki' ); ?></h2>
		<p class="pg-sub" style="margin-inline: auto;"><?php esc_html_e( 'Puede que el enlace haya cambiado. Estas son las rutas principales del sitio:', 'reffki' ); ?></p>
		<div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 12px; margin-top: clamp(26px, 3vw, 40px);">
			<a class="vt-btn" style="margin-top: 0;" href="<?php echo esc_url( reffki_inicio_url() ); ?>"><?php esc_html_e( 'Volver al inicio', 'reffki' ); ?></a>
			<a class="ft-b" style="height: 54px; padding-inline: 30px; align-items: center; border: 1px solid var(--rule); background: transparent; color: var(--ink);" href="<?php echo esc_url( reffki_whatsapp_url() ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Escríbenos por WhatsApp', 'reffki' ); ?></a>
		</div>
		<div class="vt-nx">
			<a href="<?php echo esc_url( reffki_url( 'servicios' ) ); ?>"><?php esc_html_e( 'Servicios', 'reffki' ); ?></a>
			<a href="<?php echo esc_url( reffki_url( 'proyectos' ) ); ?>"><?php esc_html_e( 'Proyectos', 'reffki' ); ?></a>
			<a href="<?php echo esc_url( reffki_url( 'nosotros' ) ); ?>"><?php esc_html_e( 'Nosotros', 'reffki' ); ?></a>
			<a href="<?php echo esc_url( reffki_url( 'blog' ) ); ?>"><?php esc_html_e( 'Blog', 'reffki' ); ?></a>
			<a href="<?php echo esc_url( reffki_url( 'contacto' ) ); ?>"><?php esc_html_e( 'Contacto', 'reffki' ); ?></a>
		</div>
	</div>
</section>
<?php get_footer(); ?>
