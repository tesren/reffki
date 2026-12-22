<?php defined( 'ABSPATH' ) || exit; ?>
<section class="svf">
	<div class="mx-auto w-full max-w-[1320px] px-6 md:px-10">
		<div data-acordeon class="svf-g">
			<p class="svf-k"><?php esc_html_e( 'Preguntas frecuentes', 'reffki' ); ?></p>
			<span></span>
			<?php foreach ( reffki_preguntas() as $i => $pregunta ) : ?>
				<button type="button" class="svf-b" aria-expanded="false"><span><?php echo esc_html( $pregunta['q'] ); ?></span><i aria-hidden="true"></i></button>
				<span></span>
				<p class="svf-a" hidden><?php echo esc_html( $pregunta['a'] ); ?></p>
			<?php endforeach; ?>
		</div>
	</div>
</section>
