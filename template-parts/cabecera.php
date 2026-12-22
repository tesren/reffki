<?php
defined( 'ABSPATH' ) || exit;
$en_portada   = is_front_page();
$en_servicios = reffki_es_pagina( 'servicios', 'fotografia' ) || is_singular( 'vertical' );
$enlaces    = [ 'servicios' => __( 'Servicios', 'reffki' ), 'nosotros' => __( 'Nosotros', 'reffki' ), 'contacto' => __( 'Contacto', 'reffki' ) ];
?>
<div data-px="velo" aria-hidden="true" class="pointer-events-none fixed inset-x-0 top-0 z-30 h-36 transition-opacity duration-700" style="opacity: <?php echo $en_portada ? '0' : '1'; ?>; background: linear-gradient(to bottom, color-mix(in srgb, var(--paper) 90%, transparent) 0%, color-mix(in srgb, var(--paper) 62%, transparent) 38%, color-mix(in srgb, var(--paper) 22%, transparent) 70%, transparent 100%); -webkit-backdrop-filter: blur(10px); backdrop-filter: blur(10px); -webkit-mask-image: linear-gradient(to bottom, #000 0%, #000 45%, transparent 100%); mask-image: linear-gradient(to bottom, #000 0%, #000 45%, transparent 100%);"></div>
<header data-estado="<?php echo $en_portada ? 'hero' : 'pagina'; ?>"<?php echo $en_portada ? ' data-portada' : ''; ?> class="fixed inset-x-0 top-0 z-40 flex flex-wrap items-center justify-center gap-x-4 gap-y-2 px-6 pt-5 md:px-8">
	<div class="hidden md:flex md:flex-1">
		<a data-px="logo" href="<?php echo esc_url( reffki_inicio_url() ); ?>" aria-label="Reffki" class="transition-opacity duration-500 <?php echo $en_portada ? 'pointer-events-none opacity-0' : 'opacity-100'; ?>">
			<img src="<?php echo esc_url( reffki_asset( 'img/reffki-negro.webp' ) ); ?>" alt="REFFKI" class="block h-[22px] w-auto dark:hidden" draggable="false">
			<img src="<?php echo esc_url( reffki_asset( 'img/reffki-blanco.webp' ) ); ?>" alt="REFFKI" loading="lazy" class="hidden h-[22px] w-auto dark:block" draggable="false">
		</a>
	</div>
	<nav data-px="nav" aria-label="<?php esc_attr_e( 'Principal', 'reffki' ); ?>" class="gn-nav">
		<span data-px="burbuja" aria-hidden="true" class="gn-bubble" data-moving="false" style="opacity: 0; filter: blur(8px); transform: scale(0.92);"></span>
		<div class="svn" data-menu-servicios style="position: relative; z-index: 1;">
			<a href="<?php echo esc_url( reffki_url( 'servicios' ) ); ?>" class="gn-link"<?php echo $en_servicios ? ' aria-current="page"' : ''; ?>><?php esc_html_e( 'Servicios', 'reffki' ); ?></a>
			<div class="svn-m" style="color: var(--nav-ink); font-size: 15px; font-weight: 600;">
				<?php foreach ( reffki_verticales() as $opcion ) : ?>
					<a href="<?php echo esc_url( $opcion['url'] ); ?>"><?php echo esc_html( $opcion['name'] ); ?></a>
				<?php endforeach; ?>
			</div>
		</div>
		<?php foreach ( [ 'nosotros', 'contacto' ] as $slug ) : ?>
			<a href="<?php echo esc_url( reffki_url( $slug ) ); ?>" class="gn-link"<?php echo reffki_es_pagina( $slug ) ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $enlaces[ $slug ] ); ?></a>
		<?php endforeach; ?>
	</nav>
	<div data-idioma class="items-center md:flex md:flex-1 md:justify-end flex" style="color: var(--ink); transition: color .4s;">
		<div data-px="idioma" role="group" aria-label="<?php esc_attr_e( 'Idioma', 'reffki' ); ?>" style="display: inline-flex; align-items: center; gap: 2px; padding: 3px; border-radius: 999px; border: 1px solid color-mix(in srgb, currentColor 28%, transparent);">
			<?php foreach ( reffki_idiomas() as $codigo => $idioma ) : $activo = $idioma['activo']; ?>
				<a href="<?php echo esc_url( $idioma['url'] ); ?>" hreflang="<?php echo esc_attr( $codigo ); ?>"<?php echo $activo ? ' aria-current="true"' : ''; ?> style="display: inline-flex; align-items: center; justify-content: center; height: 30px; min-width: 44px; padding: 0 10px; border-radius: 999px; font-size: 12px; font-weight: 600; letter-spacing: 0.06em; color: inherit; background: <?php echo $activo ? 'color-mix(in srgb, currentColor 16%, transparent)' : 'transparent'; ?>; opacity: <?php echo $activo ? '1' : '.6'; ?>; cursor: pointer; transition: background .25s, opacity .25s;"><?php echo esc_html( $idioma['rotulo'] ); ?></a>
			<?php endforeach; ?>
		</div>
	</div>
</header>
