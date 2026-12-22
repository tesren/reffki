<?php
defined( 'ABSPATH' ) || exit;
$pestanas = reffki_servicios_pestanas();
?>
<section data-px="intro" class="svh">
	<h1 class="svh-k"><?php esc_html_e( 'Servicios', 'reffki' ); ?></h1>
	<p data-px="intro-texto" class="svh-p" aria-live="polite"><?php echo esc_html( $pestanas[0][1] ); ?></p>
	<div data-px="pestanas" data-pestanas class="svh-t" role="tablist">
		<?php foreach ( $pestanas as $i => $pestana ) : ?>
			<button type="button" role="tab" aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>" tabindex="<?php echo 0 === $i ? '0' : '-1'; ?>" data-texto="<?php echo esc_attr( $pestana[1] ); ?>"><?php echo esc_html( $pestana[0] ); ?></button>
		<?php endforeach; ?>
	</div>
</section>
