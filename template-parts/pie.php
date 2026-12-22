<?php
defined( 'ABSPATH' ) || exit;
$contacto = reffki_contact();
$iconos   = [
	'whatsapp'  => [ reffki_whatsapp_url(), 'WhatsApp ' . $contacto['phone'], true ],
	'correo'    => [ 'mailto:' . $contacto['email'], $contacto['email'], false ],
	'instagram' => [ $contacto['instagram'], 'Instagram', false ],
	'youtube'   => [ $contacto['youtube'], 'YouTube', false ],
	'vimeo'     => [ $contacto['vimeo'], 'Vimeo', false ],
	'flickr'    => [ $contacto['flickr'], 'Flickr', false ],
];
$directores = [
	'Diego Ruvalcaba' => 'https://www.instagram.com/nanofilmss/',
	'André González'  => 'https://www.instagram.com/andregonzalez_777/',
];
$menu = [
	'servicios'  => __( 'Servicios', 'reffki' ),
	'nosotros'   => __( 'Nosotros', 'reffki' ),
	'contacto'   => __( 'Contacto', 'reffki' ),
	'blog'       => __( 'Blog', 'reffki' ),
	'fotografia' => __( 'Fotografía fija', 'reffki' ),
];
$estilo_director = 'display: inline; font-style: italic; text-decoration: underline; text-underline-offset: 3px;';
?>
<footer class="gf">
	<div data-px="footer" class="gf-p">
		<a href="<?php echo esc_url( reffki_inicio_url() ); ?>" class="gf-logo" aria-label="Reffki Films"><img data-px="footer-logo" src="<?php echo esc_url( reffki_asset( 'media/logo-stack-footer.webp' ) ); ?>" loading="lazy" alt="REFFKI Films" draggable="false"></a>
		<div class="gf-body">
			<div class="gf-cols">
				<div data-px="footer-col-0" class="gf-col">
					<h4>Reffki Films</h4>
					<p>Puerto Vallarta, Jalisco, MX<br>C.P. 48312<br><?php esc_html_e( 'Disponibles a nivel mundial', 'reffki' ); ?></p>
				</div>
				<div data-px="footer-col-1" class="gf-col">
					<h4><?php esc_html_e( 'Contacto directo', 'reffki' ); ?></h4>
					<p><?php esc_html_e( 'Directores:', 'reffki' ); ?>
						<?php $n = 0; foreach ( $directores as $nombre => $url ) : ?><?php echo $n++ ? ' &amp; ' : ''; ?><a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer" style="<?php echo esc_attr( $estilo_director ); ?>"><?php echo esc_html( $nombre ); ?></a><?php endforeach; ?>
					</p>
					<div data-px="footer-iconos" class="gf-ic" style="justify-content: flex-start;">
						<?php foreach ( $iconos as $icono => [ $url, $rotulo, $con_titulo ] ) : $fuera = ! str_starts_with( $url, 'mailto:' ); ?>
							<a href="<?php echo esc_url( $url ); ?>"<?php echo $fuera ? ' target="_blank" rel="noopener noreferrer"' : ''; ?> aria-label="<?php echo esc_attr( $rotulo ); ?>"<?php echo ( $con_titulo || 'correo' === $icono ) ? ' title="' . esc_attr( $rotulo ) . '"' : ''; ?>><?php echo reffki_svg( "pie-$icono" ); // phpcs:ignore -- SVG propio del tema. ?></a>
						<?php endforeach; ?>
					</div>
				</div>
				<div data-px="footer-col-2" class="gf-col">
					<h4><?php esc_html_e( 'Menú', 'reffki' ); ?></h4>
					<?php foreach ( $menu as $slug => $texto ) : ?><a href="<?php echo esc_url( reffki_url( $slug ) ); ?>"><?php echo esc_html( $texto ); ?></a><?php endforeach; ?>
				</div>
				<?php if ( ! is_front_page() ) : // La portada va sin la ilustración, como el diseño. ?>
				<div data-px="footer-arte" class="gf-art" role="img" aria-label="<?php esc_attr_e( 'Ilustración de Nano con cámara y André con claqueta', 'reffki' ); ?>"><?php echo reffki_svg( 'footer-art' ); // phpcs:ignore -- SVG propio del tema. ?></div>
				<?php endif; ?>
			</div>
			<?php if ( get_privacy_policy_url() ) : ?>
			<div class="gf-b"><a href="<?php echo esc_url( get_privacy_policy_url() ); ?>"><?php esc_html_e( 'Aviso de privacidad', 'reffki' ); ?></a></div>
			<?php endif; ?>
		</div>
	</div>
</footer>
