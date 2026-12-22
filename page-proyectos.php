<?php
defined( 'ABSPATH' ) || exit;
get_header();
get_template_part( 'template-parts/comunes/encabezado', null, [
	'titulo'  => __( 'Proyectos', 'reffki' ),
	'texto'   => __( 'Hospitality, real estate, marcas y cine, filmados desde el Pacífico mexicano.', 'reffki' ),
	'despues' => fn () => get_template_part( 'template-parts/proyectos/filtros' ),
] );
?>
<section class="py-16 md:py-24">
	<div class="mx-auto w-full max-w-[1320px] px-6 md:px-10">
		<div data-px="tarjetas" data-filtrable class="grid gap-x-8 gap-y-16 md:grid-cols-2 lg:grid-cols-3">
			<?php
			foreach ( reffki_proyectos() as $proyecto ) {
				get_template_part( 'template-parts/proyectos/tarjeta', null, [ 'p' => $proyecto ] );
			}
			?>
		</div>
	</div>
</section>
<?php
get_template_part( 'template-parts/comunes/manifiesto' );
get_footer();
