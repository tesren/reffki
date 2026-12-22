<?php
/**
 * Carril de verticales: tarjetas que corren con el scroll y la deriva.
 * Args: 'solo_carril' (bool) — true es la versión del Inicio (sin título ni botón).
 */
defined( 'ABSPATH' ) || exit;
$solo = ! empty( $args['solo_carril'] );
?>
<?php
// Las tres copias de tarjetas; el marcado es el mismo en las dos versiones.
$pista = function () {
	?>
	<div data-px="carril-pista" class="svl-tr">
		<?php foreach ( [ 0, 1, 2 ] as $copia ) : // Tres copias: la pista da la vuelta sin corte. ?>
			<div class="svl-g"<?php echo $copia > 0 ? ' aria-hidden="true"' : ''; ?>>
				<?php foreach ( reffki_verticales() as $vertical ) : ?>
					<a href="<?php echo esc_url( $vertical['url'] ); ?>" draggable="false" aria-label="<?php echo esc_attr( $vertical['name'] ); ?>"<?php echo $copia > 0 ? ' tabindex="-1"' : ' id="servicios-' . esc_attr( $vertical['id'] ) . '"'; ?> class="svr-card svl-card" style="display: block; color: inherit; cursor: pointer;">
						<img src="<?php echo esc_url( $vertical['image'] ); ?>" alt="" loading="eager" fetchpriority="low" decoding="async" draggable="false">
						<h3><?php echo esc_html( $vertical['name'] ); ?></h3>
					</a>
				<?php endforeach; ?>
			</div>
		<?php endforeach; ?>
	</div>
	<?php
};
?>
<?php if ( $solo ) : ?>
<section data-px="carril" data-carril="solo" style="overflow: hidden;">
	<?php $pista(); ?>
</section>
<?php else : ?>
<section data-px="carril" data-carril="grande" class="svl">
	<div class="svl-st">
		<div class="svl-in">
			<h2 class="svr-h"><?php esc_html_e( 'Elige una vertical. Producimos casi cualquier idea.', 'reffki' ); ?></h2>
			<a class="svr-b" href="<?php echo esc_url( reffki_whatsapp_url() ); ?>" target="_blank" rel="noopener noreferrer" style="gap: 8px; align-items: center;"><?php esc_html_e( 'Cotiza tu proyecto', 'reffki' ); ?></a>
		</div>
		<?php $pista(); ?>
	</div>
</section>
<?php endif; ?>
