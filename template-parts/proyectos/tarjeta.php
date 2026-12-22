<?php
/** Tarjeta de proyecto. Args: 'p' (un elemento de reffki_proyectos()). */
defined( 'ABSPATH' ) || exit;
$p = $args['p'];
$v = $p['ventana'];
?>
<div data-cat="<?php echo esc_attr( $p['cat'] ); ?>" style="opacity: 1; transform: none;">
	<button type="button" data-video-abrir data-titulo="<?php echo esc_attr( $v['titulo'] ); ?>" data-antetitulo="<?php echo esc_attr( $v['antetitulo'] ); ?>" data-linea="<?php echo esc_attr( $v['linea'] ); ?>" data-video="<?php echo esc_url( $p['video'] ); ?>" data-poster="<?php echo esc_url( $p['poster'] ); ?>"<?php echo $p['url'] ? ' data-enlace="' . esc_url( $p['url'] ) . '" data-enlace-texto="' . esc_attr( $v['enlace_texto'] ) . '"' : ''; ?> class="group flex w-full flex-col gap-5 text-left focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: nombre del proyecto */ __( 'Ver proyecto: %s', 'reffki' ), $p['name'] ) ); ?>">
		<div class="relative w-full overflow-hidden rounded-[22px] bg-[var(--paper-raised)] aspect-[16/10]">
			<video data-video-visible src="<?php echo esc_url( $p['video'] ); ?>" poster="<?php echo esc_url( $p['poster'] ); ?>" muted loop playsinline preload="none" class="h-full w-full scale-[1.12] object-cover transition-transform duration-[900ms] ease-out group-hover:scale-[1.17]"></video>
			<div class="absolute inset-0 flex items-center justify-center bg-black/0 transition-colors duration-500 group-hover:bg-black/35"><span class="translate-y-2 rounded-full border border-white/70 px-6 py-3 text-[14px] font-semibold text-white opacity-0 backdrop-blur transition-all duration-500 group-hover:translate-y-0 group-hover:opacity-100"><?php esc_html_e( 'Ver proyecto', 'reffki' ); ?></span></div>
			<span class="absolute left-4 top-4 rounded-full bg-[var(--paper)] px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.16em] text-[var(--ink)]"><?php echo esc_html( $p['market'] ); ?></span>
		</div>
		<div class="flex flex-col gap-2">
			<h3 class="m-0 text-[clamp(22px,2vw,30px)] font-medium leading-none tracking-[-0.03em] text-[var(--ink)]"><?php echo esc_html( $p['name'] ); ?></h3>
			<p class="m-0 max-w-[30em] text-[16px] font-medium leading-[1.45] text-[var(--ink-muted)]"><?php echo esc_html( $p['line'] ); ?></p>
		</div>
	</button>
</div>
