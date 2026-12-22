<?php
/**
 * Título de página: bloque alto con el h1 y, si hay, una frase de entrada.
 * Args: 'titulo' (string), 'texto' (?string), 'clase_texto' (?string: otra clase para la entrada; por omisión la de Proyectos),
 *       'despues' (?callable que imprime más contenido dentro del mismo bloque).
 */
defined( 'ABSPATH' ) || exit;
?>
<div class="pt-36 md:pt-52">
	<div class="mx-auto w-full max-w-[1320px] px-6 md:px-10">
		<h1 data-px="titulo" class="m-0 font-medium leading-[0.94] tracking-[-0.05em] text-[var(--ink)]" style="font-size: clamp(52px, 10vw, 160px); text-wrap: balance;"><?php echo esc_html( $args['titulo'] ?? '' ); ?></h1>
		<?php if ( ! empty( $args['texto'] ) ) : ?>
			<p data-px="entrada" class="<?php echo esc_attr( $args['clase_texto'] ?? 'mt-8 max-w-[26em] text-[clamp(19px,1.8vw,26px)] font-medium leading-snug tracking-[-0.02em] text-[var(--ink-soft)]' ); ?>"><?php echo esc_html( $args['texto'] ); ?></p>
		<?php endif; ?>
		<?php if ( ! empty( $args['despues'] ) ) { ( $args['despues'] )(); } ?>
	</div>
</div>
