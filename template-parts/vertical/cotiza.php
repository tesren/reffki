<?php
/** Tarjeta de cotización al final de una vertical o de Fotografía fija. Args: 'clave'. */
defined( 'ABSPATH' ) || exit;
$g = reffki_galeria( $args['clave'] );
?>
<section class="vtc vtb" aria-label="<?php echo esc_attr( $g['pregunta'] ); ?>">
	<div class="vtc-bg" aria-hidden="true" style="background-image: url(&quot;<?php echo esc_url( $g['fondo'] ); ?>&quot;);"></div>
	<div class="vtc-in">
		<div class="vtc-m">
			<img src="<?php echo esc_url( $g['imagen'] ); ?>" alt=""<?php echo reffki_srcset( $g['imagen_id'], '(max-width: 760px) 100vw, 720px' ); // phpcs:ignore WordPress.Security.EscapeOutput ?> loading="lazy" decoding="async">
			<h2 class="vtb-q"><?php echo esc_html( $g['pregunta'] ); ?></h2>
		</div>
		<div class="vtc-t">
			<span class="vtc-tag"><?php echo esc_html( $g['etiqueta'] ); ?></span>
			<p class="vtc-p"><?php echo esc_html( $g['texto'] ); ?></p>
			<div class="vtb-a">
				<a class="vtc-go" href="<?php echo esc_url( reffki_whatsapp_url() ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Cotiza tu proyecto', 'reffki' ); ?></a>
				<a class="vtb-cal" href="<?php echo esc_url( reffki_url( 'contacto/#agenda' ) ); ?>"><?php esc_html_e( 'o agenda una llamada', 'reffki' ); ?></a>
			</div>
		</div>
	</div>
</section>
