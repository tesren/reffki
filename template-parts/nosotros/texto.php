<?php
/** Nosotros: párrafo de presentación, centrado; las palabras aparecen una tras otra. */
defined( 'ABSPATH' ) || exit;
?>
<section><?php // El diseño pide relleno arriba y abajo, pero su CSS no lo trae: la sección va sin relleno. ?>
	<div class="mx-auto w-full max-w-[1320px] px-6 md:px-10">
		<div class="nos-in">
			<div>
				<p data-reveal-words data-delay="0.15" data-stagger="0.05" class="m-0 font-medium tracking-[-0.025em] text-[var(--ink-soft)]" style="font-size: clamp(19px, 1.9vw, 28px); line-height: 1.4;"><?php esc_html_e( 'Somos una casa productora de publicidad y cine con base en Puerto Vallarta desde 2014. Detrás de cada proyecto hay un dúo de director y cinefotógrafo, André González y Diego Ruvalcaba, que cuida la mirada de principio a fin.', 'reffki' ); ?></p>
			</div>
		</div>
	</div>
</section>
