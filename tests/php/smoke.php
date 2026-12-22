<?php
// Uso: php tests/php/smoke.php  (termina con código 1 si algo falla)
'cli' === PHP_SAPI || exit; // Solo desde la terminal: arranca WordPress y cambia datos.
$_SERVER['HTTP_HOST'] = 'localhost:8888';
$_SERVER['REQUEST_URI'] = '/wordpress-reffki-films/';
require dirname(__DIR__, 5) . '/wp-load.php';

$fallos = [];
$ok = function (bool $cond, string $msg) use (&$fallos) { if (!$cond) { $fallos[] = $msg; } };

$ok(get_option('stylesheet') === 'reffki', 'tema activo: ' . get_option('stylesheet'));
$ok(get_option('show_on_front') === 'page' && (int) get_option('page_on_front') > 0, 'la portada no es una página estática');
if (function_exists('reffki_hero_videos')) {
	$cuentas = ['reffki_hero_videos' => 19, 'reffki_laureles' => 15, 'reffki_logos' => 44, 'reffki_verticales' => 5];
	foreach ($cuentas as $fn => $n) { $ok(count($fn()) === $n, "$fn: " . count($fn()) . " en vez de $n"); }
	$subidas = wp_upload_dir();
	$existe = fn (string $url) => file_exists(str_replace([get_template_directory_uri(), $subidas['baseurl']], [get_template_directory(), $subidas['basedir']], $url));
	foreach (reffki_hero_videos() as $src) { $ok($existe($src), "no existe $src"); }
	$filas = reffki_laureles_filas();
	$ok(count($filas[0]) === 5 && count($filas[1]) === 10, 'laureles por fila: ' . count($filas[0]) . ' y ' . count($filas[1]));
	$ok(count(array_filter(reffki_logos(), fn ($l) => $l['ig'] !== '')) > 20, 'logos con Instagram');
	foreach ([...reffki_laureles(), ...reffki_logos()] as $l) { $ok($existe($l['src']), "no existe {$l['src']}"); }
	foreach (reffki_verticales() as $v) { $ok($existe($v['image']), "no existe {$v['image']}"); }
	$ok(str_starts_with(reffki_whatsapp_url(), 'https://wa.me/523221100006?text=Hola%20Reffki'), 'whatsapp: ' . reffki_whatsapp_url());
	$ok(reffki_contact()['phone'] === '+52 322 110 0006' && reffki_contact()['email'] === 'info@reffki.com', 'datos de contacto');
	$mas = ['reffki_fundadores' => 2, 'reffki_instagram' => 6, 'reffki_proyectos' => 6, 'reffki_preguntas' => 6, 'reffki_blog_provisionales' => 3];
	foreach ($mas as $fn => $n) { $ok(function_exists($fn) && count($fn()) === $n, "$fn no devuelve $n"); }
	foreach (['real-estate', 'turismo', 'storytelling', 'produccion', 'foto'] as $clave) {
		$g = reffki_galeria($clave);
		$ok(count($g['piezas']) === 9 && $g['titular'] !== '' && $g['pregunta'] !== '', "galeria $clave incompleta");
		foreach ([...array_column($g['piezas'], 'src'), $g['imagen'], $g['fondo']] as $archivo) { $ok($existe($archivo), "no existe $archivo"); }
		if ($clave !== 'foto') { $ok(get_page_by_path($clave, OBJECT, 'vertical') !== null, "falta la entrada vertical $clave"); }
	}
	$ok(reffki_galeria('no-existe') === [], 'una clave desconocida debe dar vacio');
	foreach (reffki_proyectos() as $p) { $ok($existe($p['video']) && $existe($p['poster']), "faltan medios de {$p['id']}"); }
	foreach (['inicio', 'contacto'] as $clave) { $ok(reffki_formulario_id($clave) > 0, "falta el formulario de CF7 $clave"); }
	foreach (['servicios', 'nosotros', 'contacto', 'proyectos', 'blog', 'fotografia'] as $pagina) { $ok(get_page_by_path($pagina) !== null, "falta la pagina $pagina"); }
	$ok((int) get_option('page_for_posts') > 0, 'el blog no es la pagina de entradas');
	delete_option('reffki_reglas');
	reffki_asegurar_reglas();
	$ok(get_option('reffki_reglas') === REFFKI_REGLAS_VERSION, 'no se marcó la versión de reglas de enlaces');
	$ok(str_contains(implode(' ', array_keys((array) get_option('rewrite_rules'))), 'servicios/'), 'las reglas de enlaces no incluyen /servicios/');
} else {
	$fallos[] = 'no existen las funciones de inc/content.php';
}

if ($fallos) { echo "FALLA\n - " . implode("\n - ", $fallos) . "\n"; exit(1); }
echo "OK\n";
