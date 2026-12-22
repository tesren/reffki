<?php
/** Titular de una vertical o de Fotografía fija. Args: 'clave' (reffki_galeria). */
defined( 'ABSPATH' ) || exit;
$g = reffki_galeria( $args['clave'] );
?>
<section class="vth">
	<p class="vth-k"><?php echo esc_html( $g['nombre'] ); ?></p>
	<h1 class="vth-h"><?php echo esc_html( $g['titular'] ); ?></h1>
	<a class="vth-go" href="<?php echo esc_url( reffki_url( 'contacto/#agenda' ) ); ?>"><?php esc_html_e( 'Conoce más', 'reffki' ); ?></a>
</section>
