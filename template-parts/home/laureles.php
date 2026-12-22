<?php
/** Laureles de festivales, en dos filas (la de arriba más grande). */
defined( 'ABSPATH' ) || exit;
$filas = reffki_laureles_filas();
$alto  = [ 'clamp(56px, 4.8vw, 78px)', 'clamp(42px, 3.6vw, 58.5px)' ];
$sep   = [ '0', 'clamp(18px, 2vw, 30px)' ];
?>
<section style="padding-top: clamp(24px, 3vw, 48px); padding-bottom: clamp(8px, 1vw, 16px);">
	<p data-px="laureles-titulo" style="margin: 0 0 clamp(18px, 2vw, 26px); text-align: center; font-size: 11px; font-weight: 600; letter-spacing: 0.22em; text-transform: uppercase; color: var(--ink-muted);"><?php esc_html_e( 'Selección oficial en festivales', 'reffki' ); ?></p>
	<?php foreach ( $filas as $n => $laureles ) : ?>
		<ul class="m-0 flex list-none flex-wrap items-center justify-center p-0" style="width: calc((100vw - 2 * clamp(12px, 2vw, 28px)) * 0.8); margin-inline: auto; margin-top: <?php echo esc_attr( $sep[ $n ] ); ?>; gap: clamp(14px, 2.4vw, 32px) clamp(12px, 1.6vw, 28px);">
			<?php foreach ( $laureles as $laurel ) : ?>
				<li class="flex justify-center">
					<img src="<?php echo esc_url( $laurel['src'] ); ?>" alt="<?php echo esc_attr( $laurel['name'] ); ?>" draggable="false" loading="lazy" class="opacity-80 invert dark:invert-0" style="height: <?php echo esc_attr( $alto[ $n ] ); ?>; width: auto; max-width: 100%; object-fit: contain;">
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endforeach; ?>
</section>
