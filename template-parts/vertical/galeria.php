<?php
/** Cuadrícula de 9 fotos, con filtros si las fotos traen categoría (Real Estate). Args: 'clave'. */
defined( 'ABSPATH' ) || exit;
$g          = reffki_galeria( $args['clave'] );
$categorias = array_intersect_key( reffki_galeria_categorias(), array_flip( array_filter( array_column( $g['piezas'], 'cat' ) ) ) );
?>
<section class="vtg" aria-label="<?php esc_attr_e( 'Portafolio', 'reffki' ); ?>" data-galeria>
	<?php if ( $categorias ) : ?>
		<div class="vtg-f" role="group">
			<button type="button" aria-pressed="true" data-filtro=""><?php esc_html_e( 'Todo', 'reffki' ); ?></button>
			<?php foreach ( $categorias as $clave => $rotulo ) : ?>
				<button type="button" aria-pressed="false" data-filtro="<?php echo esc_attr( $clave ); ?>"><?php echo esc_html( $rotulo ); ?></button>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
	<div class="vtg-g">
		<?php foreach ( $g['piezas'] as $pieza ) : ?>
			<div class="vtg-i"<?php echo $pieza['cat'] ? ' data-cat="' . esc_attr( $pieza['cat'] ) . '"' : ''; ?>><img src="<?php echo esc_url( $pieza['src'] ); ?>"<?php echo $pieza['posicion'] ? ' style="object-position: ' . esc_attr( $pieza['posicion'] ) . ';"' : ''; ?> alt="<?php echo esc_attr( $pieza['alt'] ?? '' ); ?>"<?php echo reffki_srcset( $pieza['id'] ?? 0, '(min-width: 1440px) 470px, 33vw' ); // phpcs:ignore WordPress.Security.EscapeOutput ?> loading="lazy" decoding="async"></div>
		<?php endforeach; ?>
	</div>
</section>
