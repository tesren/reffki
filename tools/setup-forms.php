<?php
// Crea los formularios de Contact Form 7 del tema, en español e inglés. Se puede ejecutar varias veces: si el formulario ya existe, no lo toca.
// Uso: tools/php.sh tools/setup-forms.php
'cli' === PHP_SAPI || exit; // Solo desde la terminal: arranca WordPress y cambia datos.
$_SERVER['HTTP_HOST'] = 'localhost:8888';
$_SERVER['REQUEST_URI'] = '/wordpress-reffki-films/';
require dirname( __DIR__, 4 ) . '/wp-load.php';
require_once get_template_directory() . '/inc/formularios.php';

$tema = get_template_directory() . '/formularios';
// El remitente usa el dominio real del sitio (el hosting compartido envía desde buzones de su propio dominio), no "localhost".
$remitente = 'Reffki Films <no-reply@reffki.com>';

// El marcado usa [honeypot ...] de Contact Form 7 Apps: sin ese plugin el visitante vería la etiqueta como texto.
if ( ! class_exists( 'WPCF7_FormTagsManager' ) || ! WPCF7_FormTagsManager::get_instance()->tag_type_exists( 'honeypot' ) ) {
	fwrite( STDERR, "AVISO: la etiqueta [honeypot] no existe. Activa Contact Form 7 Apps (honeypot) antes de usar los formularios.\n" );
}

$definiciones = [
	'inicio' => [
		'titulo'  => 'Reffki — Inicio (es)',
		'asunto'  => 'Nuevo mensaje de [reffki_nombre] — Reffki',
		'cuerpo'  => "Tipo: [reffki_tipo]\nNombre: [reffki_nombre]\nContacto: [reffki_contacto]\n",
		'reply'   => '', // el contacto puede ser un teléfono: no hay a quién responder por correo
	],
	'contacto' => [
		'titulo'  => 'Reffki — Contacto (es)',
		'asunto'  => 'Nuevo contacto de [reffki_nombre] — Reffki',
		'cuerpo'  => "Nombre: [reffki_nombre]\nContacto: [reffki_contacto]\nInterés: [reffki_interes]\n\n¿Qué quiere lograr?\n[reffki_objetivo]\n",
		'reply'   => '',
	],
];

// El correo llega en español en los dos idiomas; el de inglés lo dice en el asunto y en el cuerpo.
$idiomas = [ 'es' => 'es_MX', 'en' => 'en_US' ];
foreach ( $idiomas as $idioma => $locale ) {
foreach ( $definiciones as $clave => $d ) {
	$archivo = "$tema/$clave.$idioma.html";
	if ( ! file_exists( $archivo ) ) {
		continue;
	}
	if ( 'en' === $idioma ) {
		$d['titulo'] = str_replace( '(es)', '(en)', $d['titulo'] );
		$d['asunto'] .= ' (sitio en inglés)';
		$d['cuerpo'] = "Escribió desde el sitio en inglés.\n" . $d['cuerpo'];
	}
	$existente = reffki_formulario_id( $clave, $idioma );
	if ( $existente ) {
		// Por omisión no se toca. Con REFFKI_FORMS_ACTUALIZAR=1 solo se vuelve a leer el marcado del archivo.
		if ( getenv( 'REFFKI_FORMS_ACTUALIZAR' ) ) {
			$actual = wpcf7_contact_form( $existente );
			$mail           = $actual->prop( 'mail' );
			$mail['sender']             = $remitente;
			$mail['subject']            = $d['asunto'];
			$mail['body']               = $d['cuerpo'];
			$mail['additional_headers'] = $d['reply'];
			$actual->set_properties( [ 'form' => file_get_contents( $archivo ), 'mail' => $mail ] );
			$actual->save();
			echo "Marcado actualizado: reffki-$clave-$idioma\n";
		} else {
			echo "Ya existe: reffki-$clave-$idioma\n";
		}
		continue;
	}
	$formulario = WPCF7_ContactForm::get_template( [ 'title' => $d['titulo'], 'locale' => $locale ] );
	// Los avisos del formulario, en su idioma (salen de languages/{locale}.mo).
	switch_to_locale( $locale );
	$mensajes = reffki_formulario_mensajes();
	restore_previous_locale();
	$formulario->set_properties( [
		'form'     => file_get_contents( $archivo ),
		'mail'     => [
			'active'             => true,
			'subject'            => $d['asunto'],
			'sender'             => $remitente,
			'recipient'          => 'info@reffki.com',
			'body'               => $d['cuerpo'],
			'additional_headers' => $d['reply'],
			'attachments'        => '',
			'use_html'           => false,
			'exclude_blank'      => false,
		],
		'mail_2'   => [ 'active' => false ],
		'messages' => array_merge( $formulario->prop( 'messages' ), $mensajes ),
	] );
	$id = $formulario->save();
	wp_update_post( [ 'ID' => $id, 'post_name' => "reffki-$clave-$idioma" ] );
	echo "Creado: reffki-$clave-$idioma (id $id)\n";
}
}
