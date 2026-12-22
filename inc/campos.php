<?php
defined( 'ABSPATH' ) || exit;

/**
 * Campos personalizados editables desde el administrador.
 * Meta Box (gratuito) dibuja los campos; la lectura va por get_post_meta para que el sitio no dependa del plugin.
 */

const REFFKI_META_VIDEO  = 'reffki_video_inicio';  // ID del adjunto (video MP4)
const REFFKI_META_POSTER = 'reffki_video_poster';  // ID de la imagen de portada (opcional)
const REFFKI_VIDEO_MB    = 20;                     // peso recomendado: por encima de esto, el administrador avisa

/**
 * El video que se ve en Inicio: el subido en la página de portada, o el que trae el tema.
 *
 * @param int $pagina_id Página de portada; 0 = la configurada en Ajustes → Lectura.
 * @return array{src: string, poster: string} `poster` va vacío si el video elegido no tiene portada propia.
 */
function reffki_video_inicio( int $pagina_id = 0 ): array {
	$pagina_id = $pagina_id ?: (int) get_option( 'page_on_front' );
	$defecto   = [
		'src'    => reffki_asset( 'media/inicio.mp4' ),
		'poster' => reffki_asset( 'media/poster/inicio.jpg' ),
	];
	$video_id = (int) get_post_meta( $pagina_id, REFFKI_META_VIDEO, true );
	$archivo  = $video_id ? get_attached_file( $video_id ) : false;
	if ( ! $archivo || ! file_exists( $archivo ) || 'video/mp4' !== get_post_mime_type( $video_id ) ) {
		return $defecto;
	}
	$poster_id = (int) get_post_meta( $pagina_id, REFFKI_META_POSTER, true );
	return [
		'src'    => (string) wp_get_attachment_url( $video_id ),
		'poster' => $poster_id && wp_attachment_is_image( $poster_id ) ? (string) wp_get_attachment_image_url( $poster_id, 'full' ) : '',
	];
}

/** ¿Se está editando la página de portada en el administrador? */
function reffki_editando_portada(): bool {
	if ( ! is_admin() ) {
		return false;
	}
	$portada  = (int) get_option( 'page_on_front' );
	$editando = (int) ( $_GET['post'] ?? $_POST['post_ID'] ?? 0 ); // phpcs:ignore WordPress.Security.NonceVerification -- solo lectura del ID para decidir si mostrar la caja.
	return $portada && $editando === $portada;
}

add_filter( 'rwmb_meta_boxes', function ( array $cajas ): array {
	if ( ! reffki_editando_portada() ) {
		return $cajas;
	}
	$cajas[] = [
		'id'         => 'reffki_caja_video_inicio',
		'title'      => __( 'Video de Inicio', 'reffki' ),
		'post_types' => [ 'page' ],
		'context'    => 'normal',
		'priority'   => 'high',
		'fields'     => [
			[
				'id'               => REFFKI_META_VIDEO,
				'name'             => __( 'Video', 'reffki' ),
				'type'             => 'video',
				'max_file_uploads' => 1,
				'desc'             => sprintf(
					/* translators: %d: peso máximo recomendado en MB */
					__( 'Archivo MP4 (H.264), de 1920×1080 o 1280×720, de %d MB o menos. Si no subes uno, Inicio usa el video que trae el tema.', 'reffki' ),
					REFFKI_VIDEO_MB
				),
			],
			[
				'id'   => REFFKI_META_POSTER,
				'name' => __( 'Imagen de portada (opcional)', 'reffki' ),
				'type' => 'single_image',
				'desc' => __( 'Se ve mientras el video carga. Un cuadro del propio video funciona bien.', 'reffki' ),
			],
		],
	];
	return $cajas;
} );

/** Avisos al editar la portada: el video pesa demasiado o no es MP4 (y entonces no se usa). */
add_action( 'admin_notices', function () {
	if ( ! reffki_editando_portada() ) {
		return;
	}
	$video_id = (int) get_post_meta( (int) get_option( 'page_on_front' ), REFFKI_META_VIDEO, true );
	$archivo  = $video_id ? get_attached_file( $video_id ) : false;
	if ( ! $archivo || ! file_exists( $archivo ) ) {
		return;
	}
	if ( 'video/mp4' !== get_post_mime_type( $video_id ) ) {
		printf( '<div class="notice notice-error"><p>%s</p></div>', esc_html__( 'El video de Inicio no es un MP4, así que no se usa: Inicio muestra el video que trae el tema. Convierte el archivo a MP4 (H.264) y vuelve a subirlo.', 'reffki' ) );
		return;
	}
	$mb = filesize( $archivo ) / 1048576;
	if ( $mb > REFFKI_VIDEO_MB ) {
		printf(
			'<div class="notice notice-warning"><p>%s</p></div>',
			esc_html( sprintf(
				/* translators: 1: peso del video, 2: peso recomendado */
				__( 'El video de Inicio pesa %1$s MB. Para que la portada cargue rápido conviene que pese %2$d MB o menos; pide una versión más ligera.', 'reffki' ),
				number_format_i18n( $mb, 1 ),
				REFFKI_VIDEO_MB
			) )
		);
	}
} );
