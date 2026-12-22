<?php
/** Nosotros: título con los valores, y los dos directores a los lados de la ilustración. */
defined( 'ABSPATH' ) || exit;
$fundadores = reffki_fundadores();
$director   = function ( array $f, string $clase ) {
	?>
	<div class="<?php echo esc_attr( $clase ); ?>">
		<p class="m-0 text-[12px] font-semibold uppercase tracking-[0.18em] text-[var(--ink-muted)] "><?php echo esc_html( $f['tag'] ); ?></p>
		<h3><?php echo esc_html( $f['name'] ); ?></h3>
		<p class="r"><?php echo esc_html( $f['role'] ); ?></p>
		<p class="b"><?php echo esc_html( $f['body'] ); ?></p>
	</div>
	<?php
};
?>
<section class="md:pt-40 pb-10"><?php // El diseño pide relleno superior también en móvil, pero su CSS no lo trae: se omite para que mida igual. ?>
	<div class="mx-auto w-full max-w-[1320px] px-6 md:px-10">
		<div class="nos-hd">
			<h1 class="m-0 font-medium leading-[0.94] tracking-[-0.05em] text-[var(--ink)]" style="font-size: clamp(52px, 10vw, 160px); text-wrap: balance;"><?php echo esc_html( _x( 'Nosotros', 'título de la página', 'reffki' ) ); // En inglés el menú dice «About» y el título «About us». ?></h1>
			<p style="margin: clamp(12px, 1.4vw, 20px) 0 0; font-size: clamp(15px, 1.2vw, 18px); font-weight: 500; letter-spacing: 0.14em; text-transform: uppercase; color: var(--ink-soft);"><?php echo esc_html( implode( ', ', reffki_valores() ) ); ?></p>
		</div>
		<div class="nos-pf" style="margin-top: clamp(48px, 6vw, 96px);">
			<?php $director( $fundadores[0], 'nos-c l' ); ?>
			<div class="nos-toon"><img src="<?php echo esc_url( reffki_asset( 'img/cart/saludo3.webp' ) ); ?>" fetchpriority="high" alt="<?php esc_attr_e( 'Ilustración de Nano y André saludando', 'reffki' ); ?>" draggable="false"></div>
			<?php $director( $fundadores[1], 'nos-c r2' ); ?>
		</div>
		<div class="mt-8" style="text-align: center;"></div>
	</div>
</section>
