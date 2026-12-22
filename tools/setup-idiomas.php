<?php
// Crea la versión en inglés: páginas y verticales enlazadas con las de español, /en/ como portada, SEO y aviso de
// privacidad. Se puede ejecutar varias veces: lo que ya existe no se pisa. Uso: tools/php.sh tools/setup-idiomas.php
// (solo en local; en producción los datos viajan con la base de datos). Antes hace falta setup-seo.php.
'cli' === PHP_SAPI || exit; // Solo desde la terminal: arranca WordPress y cambia datos.
$_SERVER['HTTP_HOST'] = 'localhost:8888';
$_SERVER['REQUEST_URI'] = '/wordpress-reffki-films/';
require dirname( __DIR__, 4 ) . '/wp-load.php';
function_exists( 'reffki_idioma' ) && function_exists( 'pll_save_post_translations' ) || exit( "Hacen falta el tema reffki y Polylang activos.\n" );
in_array( 'en', pll_languages_list(), true ) || exit( "Falta el idioma «en» en Polylang (Idiomas → Añadir).\n" );

// [tipo, slug en español, slug en inglés, título, título SEO, descripción SEO]
$paginas = [
	[ 'page', 'inicio', 'home', 'Home', 'Film production company in Puerto Vallarta', 'Advertising and film production house in Puerto Vallarta. We create audiovisual stories for hospitality, real estate, tourism and brands.' ],
	[ 'page', 'servicios', 'services', 'Services', 'Audiovisual production services', 'Video and photography production for real estate, tourism, brands and agencies. Based in Puerto Vallarta, shooting anywhere in Mexico.' ],
	[ 'page', 'nosotros', 'about', 'About', 'About us: film production in Puerto Vallarta', 'We are an advertising and film production house based in Puerto Vallarta since 2014. A director and cinematographer duo looks after every project.' ],
	[ 'page', 'contacto', 'contact', 'Contact', 'Contact: get a video quote in Puerto Vallarta', 'Book a 15-minute call or message us on WhatsApp. Tell us about your video or photography project and we will reply within a day.' ],
	[ 'page', 'proyectos', 'projects', 'Projects', 'Video, film and advertising projects', 'Hospitality, real estate, brands and film, shot from the Mexican Pacific. See some of our recent projects.' ],
	[ 'page', 'blog', 'blog-en', 'Blog', 'Blog on film and video production', 'Notes from set by Reffki Films: our process, what each shoot teaches us and how we think about the image.' ],
	[ 'page', 'fotografia', 'photography', 'Still photography', 'Still photography in Puerto Vallarta', 'Photography of properties, hotels, restaurants and brands with the same lighting as our films. Ready for web, social and print.' ],
	[ 'page', 'aviso-de-privacidad', 'privacy-notice', 'Privacy notice', 'Privacy notice and personal data', 'Reffki Films privacy notice: what data we collect on this site, what we use it for and how to exercise your rights.' ],
	[ 'vertical', 'real-estate', 'real-estate-en', 'Real Estate', 'Real estate video in Puerto Vallarta', 'Video and photography for properties and developments: we capture the atmosphere of your space and its details, ready to sell or rent.' ],
	[ 'vertical', 'turismo', 'tourism', 'Tourism', 'Video for tourism and hospitality', 'Cinematic content for hotels and destinations: the light, rhythm and people of your destination, ready for campaigns, social and direct bookings.' ],
	[ 'vertical', 'storytelling', 'storytelling-en', 'Storytelling', 'Commercials and product films for brands', 'Commercials and product films with a cinematic approach, from concept to a full-crew shoot, delivered ready for web and paid campaigns.' ],
	[ 'vertical', 'produccion', 'production', 'Production services', 'Production services in Puerto Vallarta', 'Local crew, gear, locations and permits for agencies and production companies shooting in Puerto Vallarta and Riviera Nayarit.' ],
];

foreach ( $paginas as [ $tipo, $slug_es, $slug_en, $titulo, $seo_titulo, $seo_descripcion ] ) {
	$es = get_page_by_path( $slug_es, OBJECT, $tipo );
	if ( ! $es ) {
		fwrite( STDERR, "AVISO: no existe $tipo/$slug_es\n" );
		continue;
	}
	if ( ! pll_get_post_language( $es->ID ) ) {
		pll_set_post_language( $es->ID, 'es' );
	}
	$en    = (int) pll_get_post( $es->ID, 'en' );
	$datos = [ 'post_type' => $tipo, 'post_status' => 'publish', 'post_title' => $titulo, 'post_name' => $slug_en ];
	if ( 'aviso-de-privacidad' === $slug_es ) {
		$datos['post_content'] = (string) file_get_contents( __DIR__ . '/aviso-privacidad.en.html' );
	}
	if ( ! $en ) {
		$en = wp_insert_post( $datos );
		pll_set_post_language( $en, 'en' );
		pll_save_post_translations( [ 'es' => $es->ID, 'en' => $en ] + pll_get_post_translations( $es->ID ) );
		echo "Creada: $tipo/$slug_en\n";
	} elseif ( 'inicio-english' === get_post_field( 'post_name', $en ) ) {
		wp_update_post( [ 'ID' => $en ] + $datos ); // la portada EN vacía que se creó al activar Polylang
		echo "Renombrada: inicio-english → home\n";
	}
	foreach ( [ '_genesis_title' => $seo_titulo, '_genesis_description' => $seo_descripcion ] as $meta => $valor ) {
		if ( $valor && '' === trim( (string) get_post_meta( $en, $meta, true ) ) ) {
			update_post_meta( $en, $meta, $valor );
		}
	}
}

// La portada en inglés es /en/, no /en/home/.
PLL()->model->options['redirect_lang'] = true;
PLL()->model->clean_languages_cache();

// Los textos generales (lema y SEO de la portada) se traducen como cadenas de Polylang.
$ajustes = (array) get_option( 'autodescription-site-settings', [] );
$cadenas = [
	(string) get_option( 'blogdescription' )      => 'Film production company in Puerto Vallarta',
	(string) ( $ajustes['homepage_description'] ?? '' ) => 'Advertising and film production house in Puerto Vallarta. We create audiovisual stories for hospitality, real estate, tourism and brands.',
];
$ingles = PLL()->model->get_language( 'en' );
$mo     = new PLL_MO();
$mo->import_from_db( $ingles );
foreach ( $cadenas as $original => $traduccion ) {
	if ( '' !== $original && $mo->translate( $original ) === $original ) {
		$mo->add_entry( $mo->make_entry( $original, $traduccion ) );
	}
}
$mo->export_to_db( $ingles );

delete_option( 'rewrite_rules' ); // se regeneran en la siguiente visita, ya con /en/
echo "Listo\n";
