<?php
defined( 'ABSPATH' ) || exit;
$videos = array_slice( reffki_hero_videos(), 0, 15 );
$poster = fn ( string $src ) => reffki_asset( 'media/poster/' . basename( $src, '.mp4' ) . '.jpg' );
// Panel central del diseño (valores backdrop* de AJUSTES): ancho, alto y borde suave.
$borde   = 'transparent 0px, transparent 8px, #000 max(9px, 30%), #000 min(100% - 9px, 70%), transparent calc(100% - 8px), transparent 100%';
$mascara = "linear-gradient(to right, $borde), linear-gradient($borde)";
$panel   = "position: absolute; left: 50%; top: 50%; transform: translate3d(-50%, -50%, 0); width: round(min(100%, max(50%, 560px)), 2px); height: round(46%, 2px); isolation: isolate; -webkit-mask-image: $mascara; mask-image: $mascara; -webkit-mask-composite: source-in; mask-composite: intersect; pointer-events: none;";

// Cuadrícula fija para cuando no hay WebGL ni JavaScript: tres filas con los cuadros de los videos.
ob_start();
?>
<div data-px="respaldo" class="rf-respaldo" style="position: absolute; inset: 0; display: flex; flex-direction: column; justify-content: center; align-items: center; overflow: hidden; -webkit-mask-image: linear-gradient(to right, transparent, #000 4%, #000 96%, transparent); mask-image: linear-gradient(to right, transparent, #000 4%, #000 96%, transparent);">
	<?php foreach ( [ 0.15, 0.55, 0.35 ] as $fila => $avance ) : ?>
		<div class="rf-fila" style="--avance: <?php echo esc_attr( $avance ); ?>;">
			<?php foreach ( array_slice( $videos, $fila * 5, 5 ) as $src ) : ?>
				<img src="<?php echo esc_url( $poster( $src ) ); ?>" alt="" width="360" height="270" decoding="async">
			<?php endforeach; ?>
		</div>
	<?php endforeach; ?>
</div>
<?php
$respaldo = ob_get_clean();
?>
<section data-px="hero" data-hero aria-label="Reffki" class="relative flex h-[100svh] w-full select-none items-center justify-center overflow-hidden text-[var(--ink)] font-[family-name:var(--font-ui)]" style="touch-action: auto; background: #f6f6f4; --ink: #0e0f12; --ink-soft: #4a4d55; --ink-muted: rgba(14,15,18,.6); --block: #ffffff; --on-block: #0c0c0e; --glow-t1: transparent; --glow-t2: transparent; --glow-a: transparent; --glow-b: transparent;">
	<div data-px="carrusel" data-hero-carrusel data-urls="<?php echo esc_attr( wp_json_encode( $videos ) ); ?>" aria-hidden="true" class="absolute inset-0 z-10 motion-reduce:hidden" style="cursor: grab; touch-action: pan-y;">
		<div data-videos style="position: absolute; width: 2px; height: 2px; overflow: hidden; opacity: 0; pointer-events: none;"></div>
		<canvas style="position: absolute; inset: 0; width: 100%; height: 100%; display: block; pointer-events: none;"></canvas>
		<div data-px="panel-desenfoque" style="<?php echo esc_attr( $panel ); ?> backdrop-filter: blur(17px); -webkit-backdrop-filter: blur(17px);"></div>
		<div data-px="panel-fondo" style="<?php echo esc_attr( $panel ); ?> background: #f6f6f4; opacity: 1;"></div>
		<div data-px="carrusel-velo" data-velo-carrusel style="position: absolute; inset: -10%; background: var(--paper); pointer-events: none; opacity: 0;"></div>
		<template data-respaldo><?php echo $respaldo; // phpcs:ignore WordPress.Security.EscapeOutput -- marcado propio, ya escapado arriba. ?></template>
		<noscript><?php echo $respaldo; // phpcs:ignore WordPress.Security.EscapeOutput ?></noscript>
	</div>
	<div data-px="hero-centro" data-centro class="relative z-20 flex max-w-[1000px] flex-col items-center px-6 text-center">
		<h1 class="m-0 leading-[0]">
			<img data-px="hero-logo" src="<?php echo esc_url( reffki_asset( 'img/reffki-negro.webp' ) ); ?>" fetchpriority="high" alt="<?php esc_attr_e( 'Reffki Films, casa productora en Puerto Vallarta', 'reffki' ); ?>" draggable="false" class="block h-auto dark:hidden [filter:drop-shadow(0_0_14px_var(--glow-a))_drop-shadow(0_0_46px_var(--glow-b))]" style="width: clamp(220px, 30vw, 440px);">
		</h1>
		<a data-px="hero-cta" href="<?php echo esc_url( reffki_whatsapp_url() ); ?>" target="_blank" rel="noopener noreferrer" class="mt-10 inline-flex h-14 items-center justify-center rounded-full px-9 text-[17px] font-semibold transition-transform focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 gap-3" style="background: #0E0F12; color: #fff;"><?php esc_html_e( 'Cotiza tu proyecto', 'reffki' ); ?></a>
		<p data-px="hero-lugar" class="mt-9 text-[13px] font-medium uppercase tracking-[0.14em] text-[var(--ink)] [text-shadow:0_0_8px_var(--glow-t1)]"><?php esc_html_e( 'La casa productora del pacífico.', 'reffki' ); ?></p>
	</div>
</section>
