<?php
/**
 * Datos del sitio. En la etapa 3 estas funciones leerán contenido editable
 * sin que cambien las plantillas.
 */
defined( 'ABSPATH' ) || exit;

function reffki_asset( string $path ): string {
	return get_template_directory_uri() . '/assets/' . ltrim( $path, '/' );
}

function reffki_contact(): array {
	return [
		'phone'     => '+52 322 110 0006',
		'whatsapp'  => '523221100006',
		'agenda'    => 'https://cal.com/reffki-films-a1w8hr/15min', // la reunión de 15 min de la cuenta de Cal.com
		'email'     => 'info@reffki.com',
		'instagram' => 'https://www.instagram.com/reffkifilms/',
		'youtube'   => 'https://www.youtube.com/@reffkifilms',
		'vimeo'     => 'https://vimeo.com/reffki',
		'flickr'    => 'https://www.flickr.com/photos/201919506@N02/',
	];
}

function reffki_whatsapp_url( string $tipo = 'general' ): string {
	$mensajes = [
		'general' => __( 'Hola Reffki, me gustaría platicar de un proyecto.', 'reffki' ),
		'hotel'   => __( 'Hola Reffki, tengo un hotel o destino y me gustaría platicar de un proyecto.', 'reffki' ),
		'real'    => __( 'Hola Reffki, tengo un desarrollo o propiedad y me gustaría platicar de un proyecto.', 'reffki' ),
		'brand'   => __( 'Hola Reffki, tengo una marca y me gustaría platicar de un proyecto.', 'reffki' ),
	];
	// Misma codificación que encodeURIComponent, para que el enlace coincida con el diseño.
	$texto = strtr( rawurlencode( $mensajes[ $tipo ] ?? $mensajes['general'] ), [ '%21' => '!', '%27' => "'", '%28' => '(', '%29' => ')', '%2A' => '*' ] );
	return 'https://wa.me/' . reffki_contact()['whatsapp'] . '?text=' . $texto;
}

function reffki_hero_videos(): array {
	$nombres = [ 're2', 'bts_cam', 'hk_sliders', 'am_facade', 'ho1', 'st_fire', 're3', 'bts_palo', 'hk_plates', 'dj1', 'mk_mural', 'dr4', 're1', 'st_fashion', 'hk_chef', 'amapas', 'mk_water', 'bahiaazul', 'jaguar' ];
	return array_map( fn ( $n ) => reffki_asset( "media/hv/$n.mp4" ), $nombres );
}

/** Lee un JSON de datos que genera tools/extract-assets.mjs junto a las imágenes. */
function reffki_datos( string $ruta ): array {
	$archivo = get_template_directory() . "/assets/$ruta";
	return file_exists( $archivo ) ? (array) json_decode( (string) file_get_contents( $archivo ), true ) : [];
}

/** La versión WebP de una imagen del tema si ya se generó (tools/optimizar-imagenes.sh); si no, la original. */
function reffki_asset_ligero( string $ruta ): string {
	$webp = (string) preg_replace( '/\.(png|jpe?g)$/', '.webp', $ruta );
	return reffki_asset( file_exists( get_template_directory() . "/assets/$webp" ) ? $webp : $ruta );
}

/** Los 15 laureles, en el orden del diseño. `fila`: 0 = la de arriba (5), 1 = la de abajo (10). */
function reffki_laureles(): array {
	return array_map( fn ( $l ) => [
		'name' => $l['name'],
		'src'  => reffki_asset_ligero( "img/laureles/{$l['archivo']}" ),
		'fila' => (int) $l['fila'],
	], reffki_datos( 'img/laureles/laureles.json' ) );
}

/** @return array{0: array, 1: array} los laureles de cada fila. */
function reffki_laureles_filas(): array {
	$filas = [ [], [] ];
	foreach ( reffki_laureles() as $laurel ) {
		$filas[ $laurel['fila'] ][] = $laurel;
	}
	return $filas;
}

/** Los 44 logos del carril, en el orden del diseño. `ig`: usuario de Instagram del cliente ('' si no hay). */
function reffki_logos(): array {
	return array_map( fn ( $l ) => [
		'name' => $l['name'],
		'src'  => reffki_asset_ligero( "img/logos/{$l['archivo']}" ),
		'ig'   => (string) $l['ig'],
	], reffki_datos( 'img/logos/logos.json' ) );
}

function reffki_verticales(): array {
	return array_map( fn ( $v ) => [
		'id'    => $v[0],
		'name'  => $v[1],
		'image' => reffki_asset( "media/{$v[2]}" ),
		'url'   => reffki_url( 'fotografia' === $v[0] ? 'fotografia' : "servicios/{$v[0]}" ),
	], [
		[ 'real-estate', __( 'Real Estate', 'reffki' ), 'real-estate.webp' ],
		[ 'turismo', __( 'Turismo', 'reffki' ), 'turismo-costa.webp' ],
		[ 'storytelling', __( 'Storytelling', 'reffki' ), 'storytelling-campo.webp' ],
		[ 'produccion', __( 'Servicios de producción', 'reffki' ), 'produccion.webp' ],
		[ 'fotografia', __( 'Fotografía fija', 'reffki' ), 'foto-fija.webp' ],
	] );
}

/** SVG propio del tema, para incrustarlo en la página. */
function reffki_svg( string $nombre ): string {
	return (string) file_get_contents( get_template_directory() . "/assets/img/$nombre.svg" );
}

/** Los dos fundadores, en el orden del diseño. */
function reffki_fundadores(): array {
	return [
		[
			'name'  => 'Diego Ruvalcaba',
			'role'  => __( 'Director de fotografía · Departamento comercial', 'reffki' ),
			'tag'   => __( 'CEO', 'reffki' ),
			'body'  => __( 'Su mirada define la luz, la atmósfera y el pulso visual de cada proyecto, del largometraje a la campaña de marca.', 'reffki' ),
		],
		[
			'name'  => 'André González',
			'role'  => __( 'Director · Finanzas', 'reffki' ),
			'tag'   => __( 'CEO', 'reffki' ),
			'body'  => __( 'Traduce la idea de cada marca en una narrativa clara y cuida que el rodaje y la entrega avancen con orden.', 'reffki' ),
		],
	];
}

/** Seis cuadros provisionales de Instagram; las publicaciones oficiales las elige el cliente (etapa 4). */
function reffki_instagram(): array {
	return array_map( fn ( $n ) => reffki_asset( "img/instagram/$n.jpg" ), range( 1, 6 ) );
}

/** Las cuatro palabras de la esfera de valores. */
function reffki_valores(): array {
	return [ __( 'Creatividad', 'reffki' ), __( 'Calidad', 'reffki' ), __( 'Confianza', 'reffki' ), __( 'Autenticidad', 'reffki' ) ];
}

/** Pestañas de la página Servicios: [rótulo, texto]. */
function reffki_servicios_pestanas(): array {
	return [
		[
			__( 'Producción audiovisual', 'reffki' ),
			__( 'Reffki ofrece servicios de producción completos para llevar la visión de nuestros clientes a la pantalla. Desde Puerto Vallarta y con capacidad para filmar en todo México, entregamos soluciones a la medida con un crew multidisciplinario y una red de colaboradores.', 'reffki' ),
		],
		[
			__( 'Fotografía fija', 'reffki' ),
			__( 'Fotografía fija con el mismo criterio de nuestro cine: luz, encuadre y atmósfera para propiedades, hoteles, marcas y experiencias. Imágenes listas para web, campañas y redes.', 'reffki' ),
		],
	];
}

/**
 * Lo que muestran las verticales y Fotografía fija: titular, fotos y tarjeta de cotización.
 *
 * @param string $clave real-estate | turismo | storytelling | produccion | foto
 * @return array{nombre:string,titular:string,piezas:array<int,array{src:string,cat:string,posicion:string}>,pregunta:string,etiqueta:string,texto:string,imagen:string,fondo:string}|array{} vacío si la clave no existe
 */
function reffki_galeria( string $clave ): array {
	$datos = [
		'real-estate'  => [
			'nombre'   => __( 'Real Estate', 'reffki' ),
			'titular'  => __( 'Capturamos la atmósfera de tu espacio.', 'reffki' ),
			'prefijo'  => 're',
			'pregunta' => __( '¿Qué propiedad quieres mostrar?', 'reffki' ),
			'texto'    => __( 'Capturamos la atmósfera de tu espacio, sus comodidades y los detalles de cada rincón para crear un resultado extraordinario, listo para reservar o vender.', 'reffki' ),
			'cats'     => [ 'rentas', 'ventas', 'ventas', 'villas', 'villas', 'ventas', 'rentas', 'villas', 'villas' ],
		],
		'turismo'      => [
			'nombre'   => __( 'Turismo', 'reffki' ),
			'titular'  => __( 'Capturamos la luz, el ritmo y la gente de tu destino.', 'reffki' ),
			'prefijo'  => 'tur',
			'pregunta' => __( '¿Qué quieres que sientan tus huéspedes antes de llegar?', 'reffki' ),
			'texto'    => __( 'Capturamos la luz, el ritmo y la gente de tu destino para que cada huésped sienta el viaje antes de llegar. Contenido cinematográfico listo para campañas, redes y reservas directas.', 'reffki' ),
		],
		'storytelling' => [
			'nombre'   => __( 'Storytelling', 'reffki' ),
			'titular'  => __( 'Tu marca, dirigida con un enfoque cinematográfico.', 'reffki' ),
			'prefijo'  => 'sto',
			'pregunta' => __( '¿Qué tiene tu marca que todavía nadie ha contado?', 'reffki' ),
			'texto'    => __( 'Spots publicitarios y product films que compiten por percepción, no por precio. Del concepto al rodaje con crew completo, y una entrega profesional pensada para web, pantallas y campañas pagadas.', 'reffki' ),
		],
		'produccion'   => [
			'nombre'   => __( 'Servicios de producción', 'reffki' ),
			'titular'  => __( 'Tu crew en el Pacífico mexicano.', 'reffki' ),
			'prefijo'  => 'pro',
			'pregunta' => __( '¿Dónde y cuándo es tu rodaje?', 'reffki' ),
			'texto'    => __( 'Para agencias y productoras que filman en Puerto Vallarta y Riviera Nayarit. Crew local, equipo, locaciones y permisos coordinados por un productor responsable, con presupuesto por días de trabajo.', 'reffki' ),
		],
		'foto'         => [
			'nombre'   => __( 'Fotografía fija', 'reffki' ),
			'titular'  => __( 'Luz, encuadre y atmósfera.', 'reffki' ),
			'prefijo'  => 'foto',
			'pregunta' => __( '¿Qué quieres fotografiar?', 'reffki' ),
			'texto'    => __( 'Para propiedades, hoteles, restaurantes y marcas. La misma dirección de luz y encuadre de nuestras películas, en fotografía lista para web, redes e impresión.', 'reffki' ),
		],
	];
	if ( ! isset( $datos[ $clave ] ) ) {
		return [];
	}
	$d = $datos[ $clave ];
	// Las fotos se eligen al editar la vertical (o la página Fotografía fija); la versión en español sirve para
	// los dos idiomas. Lo que esté sin elegir usa las fotos que trae el tema.
	$id       = reffki_galeria_entrada( $clave );
	$piezas   = [];
	foreach ( $id ? get_post_meta( $id, REFFKI_META_GALERIA ) : [] as $foto ) {
		$src = reffki_foto_url( (int) $foto );
		if ( ! $src ) {
			continue;
		}
		$cat      = (string) get_post_meta( (int) $foto, REFFKI_META_CATEGORIA, true );
		$piezas[] = [
			'src'      => $src,
			'cat'      => 'real-estate' === $clave && isset( reffki_galeria_categorias()[ $cat ] ) ? $cat : '',
			'posicion' => (string) get_post_meta( (int) $foto, REFFKI_META_ENCUADRE, true ),
			'alt'      => (string) get_post_meta( (int) $foto, '_wp_attachment_image_alt', true ), // se escribe en la biblioteca
			'id'       => (int) $foto,
		];
	}
	if ( ! $piezas ) {
		for ( $i = 1; $i <= 9; $i++ ) {
			$piezas[] = [
				'src'      => reffki_asset( "img/galeria/{$d['prefijo']}-grid-$i.jpg" ),
				'cat'      => $d['cats'][ $i - 1 ] ?? '',
				'posicion' => 'tur-grid-4' === "{$d['prefijo']}-grid-$i" ? '30% 50%' : '',
			];
		}
	}
	$elegida = fn ( string $meta ) => $id ? (int) get_post_meta( $id, $meta, true ) : 0;
	$suelta  = fn ( string $meta, int $n, string $tamano ) => reffki_foto_url( $elegida( $meta ), $tamano )
		?: reffki_asset( "img/galeria/{$d['prefijo']}-ban-$n.jpg" );
	return [
		'nombre'   => $d['nombre'],
		'titular'  => $d['titular'],
		'piezas'   => $piezas,
		'pregunta' => $d['pregunta'],
		'etiqueta' => $d['nombre'],
		'texto'    => $d['texto'],
		'imagen'    => $suelta( REFFKI_META_COTIZA, 1, 'reffki-ancha' ),
		'imagen_id' => $elegida( REFFKI_META_COTIZA ),
		'fondo'     => $suelta( REFFKI_META_FONDO, 2, 'large' ),
	];
}

/** ID de la entrada donde se administran las fotos de una galería (vertical o página Fotografía fija), o 0. */
function reffki_galeria_entrada( string $clave ): int {
	$entrada = 'foto' === $clave ? get_page_by_path( 'fotografia' ) : get_page_by_path( $clave, OBJECT, 'vertical' );
	return $entrada ? $entrada->ID : 0;
}

/** Filtros de la galería de Real Estate (clave => rótulo), en el orden del diseño. */
function reffki_galeria_categorias(): array {
	return [
		'rentas' => __( 'Rentas', 'reffki' ),
		'ventas' => __( 'Ventas', 'reffki' ),
		'villas' => __( 'Villas', 'reffki' ),
	];
}

/** Preguntas frecuentes de la página Contacto. */
function reffki_preguntas(): array {
	return array_map( fn ( $p ) => [ 'q' => $p[0], 'a' => $p[1] ], [
		[
			__( '¿Cómo aportamos valor?', 'reffki' ),
			__( 'Transformamos ideas en historias audiovisuales que conectan con tu audiencia y generan valor para tu marca. Combinamos calidad cinematográfica con un proceso ordenado, para que cada proyecto avance con claridad desde el primer día.', 'reffki' ),
		],
		[
			__( '¿Cuál es el nivel de calidad?', 'reffki' ),
			__( 'Premium con criterio. Cada proyecto se filma con la cámara que necesita, de cine digital a formatos ligeros, y recibes material listo para distribuirse en cualquier canal.', 'reffki' ),
		],
		[
			__( '¿Cómo trabajamos?', 'reffki' ),
			__( 'Empezamos con una llamada de 15 minutos. Después armamos la preproducción (concepto, guion, shotlist y plan de rodaje) y te enviamos una propuesta clara. Con contrato y anticipo pasamos al rodaje y la postproducción. Revisas los cortes en Vimeo y recibes la entrega final.', 'reffki' ),
		],
		[
			__( '¿Cuánto cuesta?', 'reffki' ),
			__( 'Cada proyecto se cotiza a la medida, por días reales de trabajo (preproducción, rodaje y postproducción) y el equipo que se utiliza. Sin paquetes genéricos y sin sorpresas: todo extra se documenta antes de producirse. Para iniciar se paga un anticipo, y el esquema de pagos queda definido en la propuesta.', 'reffki' ),
		],
		[
			__( '¿Cuántas revisiones incluye y cuándo se entrega?', 'reffki' ),
			__( 'Incluimos tres revisiones de edición, que se hacen en Vimeo. La fecha de entrega queda definida en la propuesta, según el alcance.', 'reffki' ),
		],
		[
			__( '¿Hacen servicios de producción?', 'reffki' ),
			__( 'Sí. Si ya tienes tu proyecto o tu agencia, nos encargamos de la producción en Puerto Vallarta y la costa del Pacífico: crew local, renta de equipo, scouting de locaciones, permisos y logística, con un productor responsable al frente.', 'reffki' ),
		],
	] );
}

/**
 * Los seis proyectos de la página Proyectos. `cat` es el filtro (retratos, marcas, lugares, experiencias).
 * La ventana usa titulo/antetitulo/linea/enlace: en el diseño Casa Jaguar y Redna abren los datos de su ficha
 * de vertical (otro nombre, sin número, con enlace y su texto); los demás llevan su número y no tienen enlace.
 *
 * @return array<int,array{id:string,name:string,market:string,line:string,cat:string,video:string,poster:string,url:string,ventana:array<string,string>}>
 */
function reffki_proyectos(): array {
	$base = fn ( string $id ) => [
		'video'  => reffki_asset( "media/proyectos/$id.mp4" ),
		'poster' => reffki_asset( "media/proyectos/$id.jpg" ),
	];
	$lista = [
		[ 'conrad', 'Conrad', __( 'Hospitality', 'reffki' ), __( 'Un hotel filmado como destino, no como inventario.', 'reffki' ), 'lugares', '', null ],
		[ 'tulum', 'Tulum', __( 'Turismo', 'reffki' ), __( 'Un lugar contado por su atmósfera, no por su lista de atractivos.', 'reffki' ), 'experiencias', '', null ],
		[ 'villa', 'Villa Bahía Azul', __( 'Real estate', 'reffki' ), __( 'Una propiedad que se recorre con la mirada antes de pisarla.', 'reffki' ), 'lugares', '', null ],
		[ 'jaguar', 'Casa Jaguar', __( 'Real estate', 'reffki' ), __( 'Arquitectura y selva en el mismo encuadre.', 'reffki' ), 'lugares', 'https://drive.google.com/file/d/1k1E8bwRMM7wM_U5UPx5CqSfOWlzIeAKx/view', [ 'Casa Jaguar Retreat', __( 'Turismo', 'reffki' ), __( 'Hotel · San Pancho', 'reffki' ), __( 'Ver archivo actual ↗ · Subir a Vimeo', 'reffki' ) ] ],
		[ 'redna', 'Redna Aesthetic', __( 'Marcas', 'reffki' ), __( 'Medicina estética con la calma y precisión que el paciente espera sentir.', 'reffki' ), 'marcas', 'https://drive.google.com/file/d/1tFwLVWJACQIzZGAdDQPZ-hvC0i-2Wf6f/view', [ 'Redna Aesthetic', __( 'Storytelling', 'reffki' ), __( 'Turismo médico', 'reffki' ), __( 'Ver archivo actual ↗ · Elegir pieza', 'reffki' ) ] ],
		[ 'teocintle', 'El Teocintle Perdido', __( 'Cine y documental', 'reffki' ), __( 'Cine documental con ritmo y fotografía de largometraje.', 'reffki' ), 'retratos', '', null ],
	];
	return array_map( function ( $p, $i ) use ( $base ) {
		[ $id, $name, $market, $line, $cat, $url, $otra ] = $p;
		return [
			'id' => $id, 'name' => $name, 'market' => $market, 'line' => $line, 'cat' => $cat, 'url' => $url,
		] + $base( $id ) + [
			'ventana' => $otra
				? [ 'titulo' => $otra[0], 'antetitulo' => $otra[1], 'linea' => $otra[2], 'enlace_texto' => $otra[3] ]
				: [ 'titulo' => $name, 'antetitulo' => sprintf( '%02d · %s', $i + 1, $market ), 'linea' => $line, 'enlace_texto' => '' ],
		];
	}, $lista, array_keys( $lista ) );
}

/** Filtros de Proyectos: clave => rótulo. */
function reffki_proyectos_filtros(): array {
	return [
		'todos'        => __( 'Todos', 'reffki' ),
		'retratos'     => __( 'Retratos', 'reffki' ),
		'marcas'       => __( 'Marcas', 'reffki' ),
		'lugares'      => __( 'Lugares', 'reffki' ),
		'experiencias' => __( 'Experiencias', 'reffki' ),
	];
}

/** Tarjetas "Próximamente" del blog mientras no haya entradas publicadas. */
function reffki_blog_provisionales(): array {
	return [
		[ 'image' => reffki_asset( 'media/real-estate.webp' ), 'cat' => __( 'Real estate', 'reffki' ), 'title' => __( 'Cómo preparar tu propiedad para un rodaje', 'reffki' ), 'text' => __( 'Luz, orden y horarios: lo que hace que una casa se vea como se vive.', 'reffki' ) ],
		[ 'image' => reffki_asset( 'media/turismo-costa.webp' ), 'cat' => __( 'Turismo', 'reffki' ), 'title' => __( 'Por qué el video vende destinos antes que la foto', 'reffki' ), 'text' => __( 'El deseo de estar ahí empieza en los primeros tres segundos.', 'reffki' ) ],
		[ 'image' => reffki_asset( 'media/produccion.webp' ), 'cat' => __( 'Detrás de cámara', 'reffki' ), 'title' => __( 'Un día en set con el crew de Reffki', 'reffki' ), 'text' => __( 'Del call sheet a la última toma, así se ve una producción por dentro.', 'reffki' ) ],
	];
}

/**
 * Nombre de la categoría de la entrada actual para mostrarlo, o '' si solo tiene la categoría por defecto de WordPress
 * ("Sin categoría"), que no es un dato editorial.
 */
function reffki_categoria_entrada(): string {
	$defecto = (int) get_option( 'default_category' );
	foreach ( get_the_category() as $categoria ) {
		if ( (int) $categoria->term_id !== $defecto ) {
			return $categoria->name;
		}
	}
	return '';
}
