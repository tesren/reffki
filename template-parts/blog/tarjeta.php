<?php
/**
 * Tarjeta del blog. Args: 'post' (bool) — true: la entrada actual del bucle; false: provisional en 'p' (image, cat, title, text).
 */
defined( 'ABSPATH' ) || exit;
$entrada = ! empty( $args['post'] );
if ( $entrada ) {
	$imagen     = get_the_post_thumbnail_url( null, 'reffki-media' );
	$adaptadas  = reffki_srcset( (int) get_post_thumbnail_id(), '(max-width: 760px) 100vw, 440px' );
	$primera    = 0 === $GLOBALS['wp_query']->current_post; // se ve al abrir: no se difiere
	$cat        = reffki_categoria_entrada();
	$titulo     = get_the_title();
	$texto      = has_excerpt() ? get_the_excerpt() : wp_trim_words( get_the_excerpt(), 28 ); // get_the_excerpt() ya resuelve shortcodes y etiquetas
} else {
	[ 'image' => $imagen, 'cat' => $cat, 'title' => $titulo, 'text' => $texto ] = $args['p'];
}
$etiqueta = $entrada ? 'a' : 'article';
?>
<<?php echo $etiqueta; ?> class="bl-c"<?php echo $entrada ? ' href="' . esc_url( get_permalink() ) . '"' : ''; ?>>
	<div class="bl-i"><?php if ( $imagen ) : ?><img src="<?php echo esc_url( $imagen ); ?>" alt=""<?php echo $adaptadas ?? ''; // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php echo ( $primera ?? false ) ? 'fetchpriority="high"' : 'loading="lazy"'; ?> decoding="async"><?php endif; ?></div>
	<div class="bl-m"><span><?php echo esc_html( $cat ); ?></span></div>
	<h3><?php echo esc_html( $titulo ); ?></h3>
	<p><?php echo esc_html( $texto ); ?></p>
	<?php if ( ! $entrada ) : ?><span class="bl-s"><?php esc_html_e( 'Próximamente', 'reffki' ); ?></span><?php endif; ?>
</<?php echo $etiqueta; ?>>
