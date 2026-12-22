<?php
defined( 'ABSPATH' ) || exit;
$logos = reffki_logos();
?>
<section style="padding-block: clamp(20px, 2.4vw, 36px);">
	<div class="mx-auto w-full max-w-[1320px] px-6 md:px-10 flex flex-col items-center text-center"></div>
	<div data-px="logos-franja" class="rk-belt overflow-hidden [mask-image:linear-gradient(to_right,transparent,#000_10%,#000_90%,transparent)]" style="width: calc(0.74 * (100vw - 2 * clamp(12px, 2vw, 28px))); margin-inline: auto; -webkit-mask-image: linear-gradient(to right, transparent, #000 8%, #000 92%, transparent); mask-image: linear-gradient(to right, transparent, #000 8%, #000 92%, transparent);">
		<div class="reffki-marquee flex w-max">
			<?php foreach ( [ false, true ] as $es_copia ) : // La lista va dos veces para que la franja no tenga corte. ?>
				<ul class="m-0 flex shrink-0 list-none items-center gap-16 p-0 pr-16 md:gap-24 md:pr-24" <?php echo $es_copia ? 'aria-hidden="true"' : 'aria-label="' . esc_attr__( 'Marcas que confían', 'reffki' ) . '"'; ?>>
					<?php foreach ( $logos as $i => $logo ) : ?>
						<li class="flex h-12 shrink-0 items-center">
							<?php
							$imagen = sprintf(
								'<img%s src="%s" alt="%s" draggable="false" data-k="%s" class="h-8 w-auto max-w-none opacity-70 invert transition-opacity hover:opacity-100 dark:invert-0 md:h-9">',
								$es_copia ? '' : ' data-px="logo-' . (int) $i . '"',
								esc_url( $logo['src'] ),
								$es_copia ? '' : esc_attr( $logo['name'] ),
								esc_attr( $logo['name'] )
							);
							if ( $logo['ig'] ) {
								printf(
									'<a href="%s" target="_blank" rel="noopener noreferrer"%s%s class="flex items-center">%s</a>',
									esc_url( 'https://www.instagram.com/' . $logo['ig'] . '/' ),
									$es_copia ? '' : ' aria-label="' . esc_attr( sprintf( /* translators: %s: nombre del cliente */ __( '%s en Instagram', 'reffki' ), $logo['name'] ) ) . '"',
									$es_copia ? ' tabindex="-1"' : '',
									$imagen // phpcs:ignore WordPress.Security.EscapeOutput -- armado arriba con esc_url/esc_attr.
								);
							} else {
								echo $imagen; // phpcs:ignore WordPress.Security.EscapeOutput
							}
							?>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endforeach; ?>
		</div>
	</div>
</section>
