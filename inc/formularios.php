<?php
/**
 * Formularios del sitio con Contact Form 7: el tema pone el marcado y los estilos; CF7, el envío.
 * Cada formulario es un `wpcf7_contact_form` con slug `reffki-{clave}-{idioma}` (`es` o `en`).
 */
defined( 'ABSPATH' ) || exit;

// El marcado lo escribe el tema: sin <p> automáticos, sin la hoja de CF7 y con su JavaScript solo donde hay formulario.
add_filter( 'wpcf7_autop_or_not', '__return_false' );
add_filter( 'wpcf7_load_css', '__return_false' );
add_filter( 'wpcf7_load_js', '__return_false' );
// El marcado de los formularios lleva {{aviso-url}} en vez de una dirección fija: así sigue valiendo si cambia la página o el idioma.
add_filter( 'wpcf7_form_elements', fn ( $html ) => str_replace( '{{aviso-url}}', esc_url( get_privacy_policy_url() ), $html ) );

/** Mensajes de los formularios, en el idioma del sitio. */
function reffki_formulario_mensajes(): array {
	return [
		'mail_sent_ok'         => __( 'Gracias. Te escribimos muy pronto.', 'reffki' ),
		'mail_sent_ng'         => __( 'No pudimos enviar tu mensaje. Intenta de nuevo o escríbenos por WhatsApp.', 'reffki' ),
		'validation_error'     => __( 'Revisa los campos marcados.', 'reffki' ),
		'spam'                 => __( 'No pudimos enviar tu mensaje. Intenta de nuevo o escríbenos por WhatsApp.', 'reffki' ),
		'invalid_required'     => __( 'Campo obligatorio.', 'reffki' ),
		'invalid_email'        => __( 'Escribe un correo válido.', 'reffki' ),
		'invalid_too_long'     => __( 'El texto es demasiado largo.', 'reffki' ),
		'invalid_too_short'    => __( 'El texto es demasiado corto.', 'reffki' ),
		'acceptance_missing'   => __( 'Revisa los campos marcados.', 'reffki' ),
		'upload_failed'        => __( 'No pudimos enviar tu mensaje. Intenta de nuevo o escríbenos por WhatsApp.', 'reffki' ),
	];
}

/** Id del formulario de CF7 con ese slug, o 0 si no existe. */
function reffki_formulario_id( string $clave, string $idioma = 'es' ): int {
	$slug = "reffki-$clave-$idioma";
	$post = get_posts( [ 'post_type' => 'wpcf7_contact_form', 'name' => $slug, 'post_status' => 'publish', 'numberposts' => 1 ] );
	return $post ? (int) $post[0]->ID : 0;
}

/**
 * Resultado de un envío sin JavaScript (POST normal a la página): CF7 ya lo procesó al cargar WordPress
 * (wp_loaded); aquí solo se lee el resultado de esa petición. Null si no hubo envío para ese formulario.
 */
function reffki_formulario_resultado( int $id ): ?array {
	if ( ! class_exists( 'WPCF7_Submission' ) || (int) ( $_POST['_wpcf7'] ?? 0 ) !== $id ) { // phpcs:ignore WordPress.Security.NonceVerification
		return null;
	}
	$envio = WPCF7_Submission::get_instance();
	return $envio ? [ 'status' => $envio->get_status(), 'message' => $envio->get_response() ] : null;
}

/**
 * Imprime el formulario de CF7 de esta clave; si no existe, un enlace a WhatsApp.
 *
 * @param string $clave `inicio` o `contacto`.
 */
function reffki_formulario( string $clave ): string {
	$id = reffki_formulario_id( $clave, reffki_idioma() ) ?: reffki_formulario_id( $clave );
	// Sin Contact Form 7, o sin el plugin que aporta [honeypot], el formulario mostraría etiquetas sueltas: se ofrece WhatsApp.
	$tiene_honeypot = class_exists( 'WPCF7_FormTagsManager' ) && WPCF7_FormTagsManager::get_instance()->tag_type_exists( 'honeypot' );
	if ( ! $id || ! function_exists( 'wpcf7_enqueue_scripts' ) || ! $tiene_honeypot ) {
		return sprintf(
			'<p class="ch-fs"><a href="%s" target="_blank" rel="noopener noreferrer">%s</a></p>',
			esc_url( reffki_whatsapp_url() ),
			esc_html__( 'Escríbenos por WhatsApp', 'reffki' )
		);
	}
	$resultado = reffki_formulario_resultado( $id );
	if ( $resultado && 'mail_sent' === $resultado['status'] ) {
		if ( 'inicio' === $clave ) {
			$nombre = sanitize_text_field( wp_unslash( (string) ( $_POST['reffki_nombre'] ?? '' ) ) ); // phpcs:ignore WordPress.Security.NonceVerification -- CF7 ya validó el envío.
			/* translators: %s: nombre de quien escribió */
			return sprintf( '<div class="stf-ok" role="status"><p style="margin: 0;">%s</p></div>', esc_html( sprintf( __( '¡Gracias, %s! Te escribimos muy pronto.', 'reffki' ), $nombre ) ) );
		}
		return sprintf( '<p class="ch-fh" role="status" style="font-size: clamp(20px,1.8vw,28px)">%s</p>', esc_html( $resultado['message'] ) );
	}
	// Su JavaScript solo se carga donde hay un formulario.
	add_filter( 'wpcf7_load_js', '__return_true' );
	wpcf7_enqueue_scripts();
	remove_filter( 'wpcf7_load_js', '__return_true' );
	$clase = [ 'inicio' => 'stf-form', 'contacto' => 'rf-form' ][ $clave ] ?? '';
	return do_shortcode( sprintf( '[contact-form-7 id="%d" html_class="%s"]', $id, $clase ) );
}

/**
 * Contacto: nombre de 2 o más caracteres y un contacto con arroba o de 8 o más dígitos (las reglas del diseño),
 * cada uno con su propio mensaje. Se valida en el servidor, así vale con y sin JavaScript.
 */
add_filter( 'wpcf7_validate_text', function ( $resultado, $etiqueta ) {
	$crudo = $_POST[ $etiqueta->name ] ?? ''; // phpcs:ignore WordPress.Security.NonceVerification -- CF7 valida su propio envío.
	$valor = is_string( $crudo ) ? trim( wp_unslash( $crudo ) ) : ''; // Un arreglo manipulado cuenta como vacío.
	if ( 'reffki_nombre' === $etiqueta->name && mb_strlen( $valor ) < 2 ) {
		$resultado->invalidate( $etiqueta, __( 'Escribe tu nombre.', 'reffki' ) );
	}
	if ( 'reffki_contacto' === $etiqueta->name ) {
		$valido = str_contains( $valor, '@' ) || strlen( (string) preg_replace( '/\D/', '', $valor ) ) >= 8;
		if ( ! $valido ) {
			$resultado->invalidate( $etiqueta, __( 'Déjanos un WhatsApp o correo válido.', 'reffki' ) );
		}
	}
	return $resultado;
}, 20, 2 );
