<?php
defined( 'ABSPATH' ) || exit;

/**
 * Campos personalizados editables desde el administrador.
 * Meta Box (gratuito) dibuja los campos; la lectura va por get_post_meta para que el sitio no dependa del plugin.
 */

const REFFKI_META_VIDEO  = 'reffki_video_inicio';  // ID del adjunto (video MP4)
const REFFKI_META_POSTER = 'reffki_video_poster';  // ID de la imagen de portada (opcional)
const REFFKI_VIDEO_MB    = 20;                     // peso recomendado: por encima de esto, el administrador avisa

// Verticales (ID de imágenes de la biblioteca) y, en cada imagen, su filtro y su encuadre.
const REFFKI_META_GALERIA   = 'reffki_galeria_fotos';
const REFFKI_META_COTIZA    = 'reffki_foto_cotiza';
const REFFKI_META_FONDO     = 'reffki_foto_fondo';
const REFFKI_META_CATEGORIA = 'reffki_categoria';
const REFFKI_META_ENCUADRE  = 'reffki_encuadre'; // object-position; solo lo pone la migración

/**
 * El video que se ve en Inicio: el subido en la página de portada, o el que trae el tema.
 *
 * @param int $pagina_id Página de portada; 0 = la configurada en Ajustes → Lectura.
 * @return array{src: string, poster: string} `poster` va vacío si el video elegido no tiene portada propia.
 */
function reffki_video_inicio( int $pagina_id = 0 ): array {
	// La portada en inglés usa el video subido en la portada en español.
	$pagina_id = reffki_traducido( $pagina_id ?: (int) get_option( 'page_on_front' ), 'es' );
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

/** ID de la entrada que se está editando en el administrador, o 0. */
function reffki_editando_id(): int {
	return is_admin() ? (int) ( $_GET['post'] ?? $_POST['post_ID'] ?? 0 ) : 0; // phpcs:ignore WordPress.Security.NonceVerification -- solo lectura del ID para decidir qué cajas mostrar.
}

/** ¿Se está editando la página de portada en el administrador? */
function reffki_editando_portada(): bool {
	$portada = reffki_traducido( (int) get_option( 'page_on_front' ), 'es' );
	return $portada && reffki_editando_id() === $portada;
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

/* ───────── Fotos de las verticales ───────── */

/** URL de una imagen de la biblioteca (reducida si es enorme), o '' si ya no existe. */
function reffki_foto_url( int $id, string $tamano = 'reffki-ancha' ): string {
	return $id && wp_attachment_is_image( $id ) ? (string) wp_get_attachment_image_url( $id, $tamano ) : '';
}

/** ¿Se está editando la versión en inglés de una galería? Sus fotos son las de la versión en español. */
function reffki_editando_galeria_en_ingles(): bool {
	$editando = reffki_editando_id();
	if ( ! $editando || ! function_exists( 'pll_get_post_language' ) || 'en' !== pll_get_post_language( $editando ) ) {
		return false;
	}
	$foto = reffki_galeria_entrada( 'foto' );
	return 'vertical' === get_post_type( $editando ) || ( $foto && reffki_traducido( $foto, 'en' ) === $editando );
}

add_filter( 'rwmb_meta_boxes', function ( array $cajas ): array {
	// El filtro de cada foto se elige en su ficha, al editarla desde la galería o la biblioteca.
	$cajas[] = [
		'id'          => 'reffki_caja_categoria',
		'title'       => __( 'Galería', 'reffki' ),
		'post_types'  => [ 'attachment' ],
		'media_modal' => true,
		'fields'      => [
			[
				'id'          => REFFKI_META_CATEGORIA,
				'name'        => __( 'Filtro (Real Estate)', 'reffki' ),
				'type'        => 'select',
				'options'     => reffki_galeria_categorias(),
				'placeholder' => __( 'Sin filtro', 'reffki' ),
			],
		],
	];
	if ( reffki_editando_galeria_en_ingles() ) {
		return $cajas;
	}
	// En las páginas, la caja solo sale en Fotografía fija.
	$foto    = reffki_galeria_entrada( 'foto' );
	$cajas[] = [
		'id'         => 'reffki_caja_fotos',
		'title'      => __( 'Fotos de la galería', 'reffki' ),
		'post_types' => [ $foto && reffki_editando_id() === $foto ? 'page' : 'vertical' ],
		'context'    => 'normal',
		'priority'   => 'high',
		'fields'     => [
			[
				'id'         => REFFKI_META_GALERIA,
				'name'       => __( 'Galería', 'reffki' ),
				'type'       => 'image_advanced',
				'max_status' => false,
				'desc'       => __( 'Se muestran en este orden (arrastra para cambiarlo), en tres columnas: conviene un múltiplo de 3. Para los filtros de Real Estate, edita cada foto y elige el suyo. Sin fotos, se ven las que trae el tema.', 'reffki' ),
			],
			[
				'id'   => REFFKI_META_COTIZA,
				'name' => __( 'Foto de la tarjeta de cotización', 'reffki' ),
				'type' => 'single_image',
			],
			[
				'id'   => REFFKI_META_FONDO,
				'name' => __( 'Fondo de la tarjeta de cotización', 'reffki' ),
				'type' => 'single_image',
			],
		],
	];
	return $cajas;
} );

add_action( 'admin_notices', function () {
	if ( reffki_editando_galeria_en_ingles() ) {
		printf( '<div class="notice notice-info"><p>%s</p></div>', esc_html__( 'Las fotos de esta galería se administran en su versión en español.', 'reffki' ) );
	}
} );
