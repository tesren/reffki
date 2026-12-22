<?php
/** «Cuéntanos tu proyecto»: titular con las ilustraciones, frase a mano, formulario (Contact Form 7) y enlaces. */
defined( 'ABSPATH' ) || exit;

// Los puntos de polvo y las rayas: la misma fórmula del diseño (stfDust), para que queden en el mismo lugar.
$hash  = fn ( float $n ): float => sin( $n * 127.1 + 311.7 ) * 43758.5453 - floor( sin( $n * 127.1 + 311.7 ) * 43758.5453 );
$r2    = fn ( float $v ): float => floor( $v * 100 + 0.5 ) / 100;
$polvo = array_map( fn ( int $i ) => [
	'x' => $r2( $hash( $i * 1.7 + 3 ) * 100 ),
	'y' => $r2( $hash( $i * 2.9 + 3 + 4 ) * 100 ),
	's' => $r2( 1 + $hash( $i * 5.3 + 3 ) * 2.2 ),
	'o' => $r2( 0.12 + $hash( $i * 8.1 + 3 ) * 0.4 ),
], range( 0, 21 ) );

// Las ilustraciones van sobre letras concretas (posición => figura), distintas en cada idioma, como en el diseño.
$ingles  = 'en' === reffki_idioma();
$titular = [
	[ __( 'Cuéntanos', 'reffki' ), $ingles ? [ 0 => 'nano', 3 => 'cafe', 5 => 'andre' ] : [ 2 => 'cafe', 7 => 'andre' ] ],
	[ __( 'tu proyecto', 'reffki' ), $ingles ? [] : [ 0 => 'nano' ] ],
];
$frase   = __( 'todo gran rodaje empieza con una plática', 'reffki' );
$cart    = fn ( string $n ) => reffki_asset( "img/cart/$n.webp" );
$retraso = fn ( int $n ) => rtrim( rtrim( number_format( $n * 0.035, 3, '.', '' ), '0' ), '.' ) . 's';
$contacto = reffki_contact();
$enlaces  = [
	[ __( 'escríbenos ahora', 'reffki' ), 'WhatsApp · +52 322 110 0006', reffki_whatsapp_url() ],
	[ __( 'mira lo que hacemos', 'reffki' ), '@reffkifilms', 'https://www.instagram.com/reffkifilms' ],
];
$mano = '<span class="stf-hand" aria-hidden="true"><svg viewBox="0 -5 26 33" focusable="false"><path class="stf-click" d="M10 0.2V-3.4M5.6 1.4L3.3-0.9M14.4 1.4L16.7-0.9"></path><path class="stf-palm" d="M8 13V3.5A2 2 0 0 1 12 3.5V10.5A2 2 0 0 1 16 10.5V11.5A2 2 0 0 1 20 11.5V12.5A1.8 1.8 0 0 1 23.6 12.5V19Q23.6 27 16 27H13Q9.5 27 7.6 24L3 17.4Q2 15.6 3.6 14.8Q5 14.2 6.2 15.6L8 18Z"></path><path class="stf-knuckle" d="M12 10.5V15M16 11.5V15.5M20 12.5V16"></path></svg></span>';
$separador = '<svg class="stf-sep" viewBox="-6 -6 12 12" aria-hidden="true" focusable="false"><path d="M0 -5.6L0.57 -1.39L3.96 -3.96L1.39 -0.57L5.6 0L1.39 0.57L3.96 3.96L0.57 1.39L0 5.6L-0.57 1.39L-3.96 3.96L-1.39 0.57L-5.6 0L-1.39 -0.57L-3.96 -3.96L-0.57 -1.39Z"></path></svg>';
$n = 0;
// El titular, letra por letra y sin espacios entre una y otra (cada letra es inline-block: un espacio las separaría).
$letras = '';
foreach ( $titular as [ $linea, $figuras ] ) {
	$letras .= '<span class="stf-ln">';
	foreach ( mb_str_split( $linea ) as $i => $letra ) {
		$fig     = $figuras[ $i ] ?? '';
		$letras .= sprintf( '<span class="stf-ch%s" style="animation-delay: %s;">', $fig ? ' has-fig' : '', esc_attr( $retraso( $n++ ) ) );
		$letras .= ' ' === $letra ? '&nbsp;' : esc_html( 'é' === $letra && 'cafe' === $fig ? 'e' : $letra );
		if ( 'cafe' === $fig ) {
			$letras .= sprintf( '<span class="stf-fig stf-fig-cafe" aria-hidden="true"><img loading="lazy" class="stf-steam" src="%s" alt="" draggable="false"><img loading="lazy" class="stf-cup" src="%s" alt="" draggable="false"></span>', esc_url( $cart( 'steam' ) ), esc_url( $cart( 'cup' ) ) );
		} elseif ( $fig ) {
			$letras .= sprintf( '<img loading="lazy" class="stf-fig stf-fig-%s" src="%s" alt="" aria-hidden="true" draggable="false">', esc_attr( $fig ), esc_url( $cart( $fig ) ) );
		}
		$letras .= '</span>';
	}
	$letras .= '</span>';
}
?>
<section id="contacto-home" class="stf-wrap" aria-label="<?php esc_attr_e( 'Cuéntanos tu proyecto', 'reffki' ); ?>">
	<div class="stf" data-cuentanos style="--stf-bg: #f6f6f4; --stf-ink: #0e0f12; --stf-accent: #ff1f5a; --stf-display: 'Archivo Black','Arial Black','Helvetica Neue',Arial,sans-serif; --stf-sans: var(--font-ui),ui-sans-serif,system-ui,-apple-system,sans-serif; --stf-grain: 0;">
		<div class="stf-fx" aria-hidden="true">
			<?php foreach ( $polvo as $d ) : ?><span class="stf-dust" style="left: <?php echo esc_attr( $d['x'] ); ?>%; top: <?php echo esc_attr( $d['y'] ); ?>%; width: <?php echo esc_attr( $d['s'] ); ?>px; height: <?php echo esc_attr( $d['s'] ); ?>px; opacity: <?php echo esc_attr( $d['o'] ); ?>;"></span><?php endforeach; ?>
			<span class="stf-scratch" style="left: 81%; top: 64%; height: 9%; transform: rotate(14deg);"></span>
			<span class="stf-scratch" style="left: 13%; top: 22%; height: 6%; transform: rotate(-8deg);"></span>
		</div>
		<div class="stf-in">
			<div class="stf-mid">
				<div class="stf-stage">
					<h2 class="stf-h"><span class="stf-sr"><?php echo esc_html( $titular[0][0] . ' ' . $titular[1][0] . '. ' . $frase ); ?></span><span aria-hidden="true"><?php echo $letras; // phpcs:ignore WordPress.Security.EscapeOutput -- armado arriba con esc_*. ?></span></h2>
					<svg class="stf-script stf-tag" data-manuscrito="<?php echo esc_attr( $frase ); ?>" data-semilla="3" data-cap="0.3" data-retraso="0.8" aria-hidden="true" focusable="false"></svg>
				</div>
				<?php echo reffki_formulario( 'inicio' ); // phpcs:ignore WordPress.Security.EscapeOutput -- CF7 devuelve su propio marcado escapado. ?>
			</div>
			<nav class="stf-links" aria-label="<?php esc_attr_e( 'Contacto', 'reffki' ); ?>">
				<?php foreach ( $enlaces as $i => [ $rotulo, $texto, $url ] ) : ?>
					<?php echo $i > 0 ? $separador : ''; // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<div class="stf-item has-hand">
						<span class="stf-cap"><svg class="stf-script " data-manuscrito="<?php echo esc_attr( $rotulo ); ?>" data-semilla="<?php echo (int) ( $i + 7 ); ?>" data-cap="0.78" data-retraso="<?php echo esc_attr( 1.2 + $i * 0.5 ); ?>" data-paso="0.035" aria-hidden="true" focusable="false"></svg></span>
						<span class="stf-pillwrap"><a class="stf-pill" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $texto ); ?></a><?php echo $mano; // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
					</div>
				<?php endforeach; ?>
				<?php echo $separador; // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<div class="stf-item">
					<span class="stf-cap stf-cap-copied"></span>
					<span class="stf-pillwrap"><button type="button" class="stf-pill" data-copiar="<?php echo esc_attr( $contacto['email'] ); ?>" title="<?php esc_attr_e( 'Copiar correo', 'reffki' ); ?>" aria-label="<?php echo esc_attr( __( 'Copiar correo', 'reffki' ) . ': ' . $contacto['email'] ); ?>"><?php echo esc_html( $contacto['email'] ); ?></button></span>
					<span class="stf-sr" role="status"></span>
				</div>
			</nav>
		</div>
	</div>
</section>
