<?php
// Configura The SEO Framework y crea la página «Aviso de privacidad». Es una carga inicial: no pisa lo que ya se haya editado
// desde el administrador (solo llena lo vacío). Con REFFKI_SEO_FORZAR=1 sí sobrescribe lo que define este archivo.
// Uso: tools/php.sh tools/setup-seo.php   (solo en local; en producción los datos viajan con la base de datos)
'cli' === PHP_SAPI || exit; // Solo desde la terminal: arranca WordPress y cambia datos.
$_SERVER['HTTP_HOST'] = 'localhost:8888';
$_SERVER['REQUEST_URI'] = '/wordpress-reffki-films/';
require dirname( __DIR__, 4 ) . '/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
function_exists( 'reffki_contact' ) || exit( "El tema reffki debe estar activo.\n" );

$forzar = (bool) getenv( 'REFFKI_SEO_FORZAR' );
$vacio  = static fn ( $v ) => '' === trim( (string) $v ) || '0' === (string) $v || [] === $v;

// Imagen para redes (1200×630, del póster del video): se importa a la biblioteca una sola vez.
function reffki_importar_imagen( string $ruta, string $clave, string $titulo ): array {
	$existente = get_posts( [ 'post_type' => 'attachment', 'post_status' => 'inherit', 'numberposts' => 1, 'meta_key' => '_reffki_origen', 'meta_value' => $clave ] );
	if ( $existente ) {
		return [ $existente[0]->ID, wp_get_attachment_url( $existente[0]->ID ) ];
	}
	$subida = wp_upload_bits( basename( $ruta ), null, (string) file_get_contents( $ruta ) );
	if ( $subida['error'] ) {
		fwrite( STDERR, "No se pudo importar $ruta: {$subida['error']}\n" );
		return [ 0, '' ];
	}
	$id = wp_insert_attachment( [ 'post_mime_type' => 'image/jpeg', 'post_title' => $titulo, 'post_status' => 'inherit' ], $subida['file'] );
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $subida['file'] ) );
	update_post_meta( $id, '_reffki_origen', $clave );
	return [ $id, $subida['url'] ];
}
[ $og_id, $og_url ] = reffki_importar_imagen( get_template_directory() . '/assets/media/og.jpg', 'og', 'Reffki Films — imagen para redes' );

// 1. Ajustes generales del plugin.
$contacto = reffki_contact();
$slogan   = 'Casa productora en Puerto Vallarta';
if ( $forzar || $vacio( get_option( 'blogdescription' ) ) ) {
	update_option( 'blogdescription', $slogan );
}
$ajustes = (array) get_option( 'autodescription-site-settings', [] );
$deseado = [
	'site_title'                 => 'Reffki Films',
	'homepage_title'             => 'Reffki Films',
	'homepage_description'       => 'Casa productora de publicidad y cine en Puerto Vallarta. Creamos historias audiovisuales para hospitality, real estate, turismo y marcas.',
	'homepage_social_image_url'  => $og_url,
	'homepage_social_image_id'   => $og_id,
	'social_image_fb_url'        => $og_url, // imagen por defecto de las páginas que no tengan una propia
	'social_image_fb_id'         => $og_id,
	'knowledge_name'             => 'Reffki Films',
	'knowledge_instagram'        => $contacto['instagram'],
	'knowledge_youtube'          => $contacto['youtube'],
	'author_noindex'             => 1, // un solo autor: su archivo no aporta nada
	'display_seo_bar_metabox'    => 1, // semáforo de ayuda al editar cada página
];
foreach ( $deseado as $clave => $valor ) {
	if ( $forzar || $vacio( $ajustes[ $clave ] ?? '' ) ) {
		$ajustes[ $clave ] = $valor;
	}
}
$ajustes['ld_json_searchbox'] = 0; // el sitio no tiene buscador: no se le anuncia a Google
update_option( 'autodescription-site-settings', $ajustes );

// 2. Aviso de privacidad: se reutiliza la página borrador que WordPress trae (la política de ejemplo) si nadie la tocó.
$aviso = get_page_by_path( 'aviso-de-privacidad' );
if ( ! $aviso ) {
	$base = get_post( (int) get_option( 'wp_page_for_privacy_policy' ) );
	$aviso = ( $base && 'draft' === $base->post_status && str_contains( $base->post_content, 'Texto sugerido' ) ) ? $base : null;
}
$datos = [
	'post_type'    => 'page',
	'post_status'  => 'publish',
	'post_title'   => 'Aviso de privacidad',
	'post_name'    => 'aviso-de-privacidad',
	'post_content' => (string) file_get_contents( __DIR__ . '/aviso-privacidad.es.html' ),
];
if ( ! $aviso ) {
	$aviso_id = wp_insert_post( $datos );
} else {
	$aviso_id = $aviso->ID;
	// Si ya se publicó y alguien lo editó, no se pisa su texto (salvo REFFKI_SEO_FORZAR=1).
	if ( $forzar || 'draft' === $aviso->post_status ) {
		wp_update_post( $datos + [ 'ID' => $aviso_id ] );
	}
}
update_option( 'wp_page_for_privacy_policy', $aviso_id );
if ( function_exists( 'pll_set_post_language' ) && ! pll_get_post_language( $aviso_id ) ) {
	pll_set_post_language( $aviso_id, pll_default_language() );
}

// La «Página de ejemplo» que trae WordPress no es contenido del sitio (saldría en el mapa del sitio).
$ejemplo = get_page_by_path( 'pagina-ejemplo' ) ?: get_page_by_path( 'sample-page' );
if ( $ejemplo && 'publish' === $ejemplo->post_status && str_contains( $ejemplo->post_content, 'página de ejemplo' ) ) {
	wp_update_post( [ 'ID' => $ejemplo->ID, 'post_status' => 'draft' ] );
}

// 3. Título y descripción de cada página. El plugin añade « | Reffki Films» solo. Inicio se edita en SEO → Ajustes → Página de inicio.
$paginas = [
	[ 'page', 'servicios', 'Servicios de producción audiovisual', 'Producción de video y fotografía para real estate, turismo, marcas y agencias. Desde Puerto Vallarta, con capacidad para filmar en todo México.' ],
	[ 'page', 'nosotros', 'Nosotros: casa productora en Puerto Vallarta', 'Somos una casa productora de publicidad y cine con base en Puerto Vallarta desde 2014. Un dúo de director y cinefotógrafo cuida la mirada de cada proyecto.' ],
	[ 'page', 'contacto', 'Contacto: cotiza tu video en Puerto Vallarta', 'Agenda una llamada de 15 minutos o escríbenos por WhatsApp. Cuéntanos tu proyecto de video o fotografía y te respondemos en menos de un día.' ],
	[ 'page', 'proyectos', 'Proyectos de video, cine y publicidad', 'Hospitality, real estate, marcas y cine, filmados desde el Pacífico mexicano. Mira algunos de nuestros proyectos recientes.' ],
	[ 'page', 'blog', 'Blog de cine y producción audiovisual', 'Notas desde el set: procesos, aprendizajes y la forma en que pensamos la imagen.' ],
	[ 'page', 'fotografia', 'Fotografía fija en Puerto Vallarta', 'Fotografía de propiedades, hoteles, restaurantes y marcas con la dirección de luz de nuestras películas. Lista para web, redes e impresión.' ],
	[ 'page', 'aviso-de-privacidad', 'Aviso de privacidad y datos personales', 'Aviso de privacidad de Reffki Films: qué datos recabamos en el sitio, para qué los usamos y cómo ejercer tus derechos.' ],
	[ 'vertical', 'real-estate', 'Video para real estate en Puerto Vallarta', 'Video y fotografía para propiedades y desarrollos: capturamos la atmósfera de tu espacio y sus detalles, listo para vender o rentar.' ],
	[ 'vertical', 'turismo', 'Video para turismo y hospitality', 'Contenido cinematográfico para hoteles y destinos: la luz, el ritmo y la gente de tu destino, listo para campañas, redes y reservas directas.' ],
	[ 'vertical', 'storytelling', 'Spots y product films para marcas', 'Spots publicitarios y product films con enfoque cinematográfico, del concepto al rodaje con crew completo y entrega lista para web y campañas pagadas.' ],
	[ 'vertical', 'produccion', 'Servicios de producción en Puerto Vallarta', 'Crew local, equipo, locaciones y permisos para agencias y productoras que filman en Puerto Vallarta y Riviera Nayarit, con presupuesto por días de trabajo.' ],
];
foreach ( $paginas as [ $tipo, $slug, $titulo, $descripcion ] ) {
	$p = get_page_by_path( $slug, OBJECT, $tipo );
	if ( ! $p ) {
		fwrite( STDERR, "AVISO: no existe $tipo/$slug\n" );
		continue;
	}
	foreach ( [ '_genesis_title' => $titulo, '_genesis_description' => $descripcion ] as $meta => $valor ) {
		if ( $forzar || $vacio( get_post_meta( $p->ID, $meta, true ) ) ) {
			update_post_meta( $p->ID, $meta, $valor );
		}
	}
}

flush_rewrite_rules();
echo "Listo (aviso: página $aviso_id)\n";
