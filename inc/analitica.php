<?php
defined( 'ABSPATH' ) || exit;

/** Contenedor de Google Tag Manager. Analytics y demás etiquetas se configuran dentro de él, no en el tema. */
const REFFKI_GTM_ID = 'GTM-TTWVHL3L';

/**
 * El fragmento oficial de GTM, pero el archivo se pide cuando la página ya terminó de cargar y el navegador está libre:
 * así no retrasa lo que se ve. Cambio: una visita que se va antes de que termine la carga no se cuenta.
 */
add_action( 'wp_head', function () {
	?>
<script>
window.dataLayer = window.dataLayer || [];
window.dataLayer.push( { 'gtm.start': Date.now(), event: 'gtm.js' } );
addEventListener( 'load', function () {
	var cargar = function () {
		var s = document.createElement( 'script' );
		s.async = true;
		s.src = 'https://www.googletagmanager.com/gtm.js?id=<?php echo esc_js( REFFKI_GTM_ID ); ?>';
		document.head.appendChild( s );
	};
	window.requestIdleCallback ? requestIdleCallback( cargar, { timeout: 2000 } ) : setTimeout( cargar, 1 );
} );
</script>
	<?php
}, 20 );

add_action( 'wp_body_open', function () {
	printf(
		'<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=%s" height="0" width="0" style="display:none;visibility:hidden" title="Google Tag Manager"></iframe></noscript>',
		esc_attr( REFFKI_GTM_ID )
	);
} );
