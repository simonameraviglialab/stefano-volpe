<?php
/**
 * Tema leggero Vocal Coaching Project.
 * Le pagine del sito nuovo sono file statici in pages/ (generati dal sito Astro).
 * WordPress resta per: amministrazione, media, iubenda, WPCode (GTM), Yoast (solo backend).
 */
if (!defined('ABSPATH')) exit;
define('VCP_DIR', __DIR__);
define('VCP_URL', get_template_directory_uri());

/** Percorso richiesto, normalizzato con la barra finale (tranne i file con estensione). */
function vcp_path() {
    $p = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    $p = $p ? rawurldecode($p) : '/';
    if (substr($p, -1) !== '/' && !preg_match('/\.[a-z0-9]+$/i', $p)) $p .= '/';
    return $p;
}
function vcp_json($file) {
    static $cache = [];
    if (!isset($cache[$file])) {
        $raw = @file_get_contents(VCP_DIR . '/' . $file);
        $cache[$file] = $raw ? (json_decode($raw, true) ?: []) : [];
    }
    return $cache[$file];
}
function vcp_current() {
    $map = vcp_json('pages.json');
    return $map[vcp_path()] ?? null;
}
/** Intestazione e piè di pagina condivisi, presi dalla home: servono per 404 e contenuti WordPress. */
function vcp_shell() {
    static $shell = null;
    if ($shell === null) {
        $body = (string) @file_get_contents(VCP_DIR . '/pages/home.body.html');
        $a = strpos($body, '<main');
        $b = strrpos($body, '</main>');
        $shell = [
            'before' => $a !== false ? substr($body, 0, $a) : '',
            'after'  => $b !== false ? substr($body, $b + 7) : '',
            'head'   => (string) @file_get_contents(VCP_DIR . '/pages/home.head.html'),
        ];
        // la home ha title, canonical e dati strutturati propri: nel guscio tengo solo stile e icone
        $shell['head'] = preg_replace('#<title>.*?</title>|<link rel="canonical"[^>]*>|<meta (name|property)="(description|og:[^"]*|twitter:[^"]*)"[^>]*>|<script type="application/ld\+json">.*?</script>|<link rel="preload"[^>]*>#s', '', $shell['head']);
    }
    return $shell;
}

/** Il sito nuovo gestisce da sé titolo, meta, canonical e dati strutturati: tolgo i duplicati di WordPress e Yoast. */
function vcp_clean_head() {
    add_filter('wpseo_frontend_presenters', '__return_empty_array', 999);
    add_filter('wpseo_json_ld_output', '__return_false', 999);
    add_filter('wpseo_debug_markers', '__return_false');
    remove_action('wp_head', '_wp_render_title_tag', 1);
    remove_action('wp_head', 'rel_canonical');
    remove_action('wp_head', 'wp_shortlink_wp_head', 10);
    remove_action('wp_head', 'rest_output_link_wp_head', 10);
    remove_action('wp_head', 'wp_oembed_add_discovery_links');
    remove_action('wp_head', 'feed_links', 2);
    remove_action('wp_head', 'feed_links_extra', 3);
    remove_action('wp_head', 'rsd_link');
    remove_action('wp_head', 'wlwmanifest_link');
    remove_action('wp_head', 'wp_generator');
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('wp_head', 'wp_site_icon', 99);
    // via stili e script di Elementor, blocchi e jQuery: restano solo iubenda e la barra di amministrazione
    $strip = function () {
        foreach (['wp_scripts', 'wp_styles'] as $g) {
            global $$g;
            if (empty($$g) || empty($$g->queue)) continue;
            foreach ($$g->queue as $h) {
                if (!preg_match('/iubenda|admin-bar|dashicons/', $h)) {
                    $g === 'wp_scripts' ? wp_dequeue_script($h) : wp_dequeue_style($h);
                }
            }
        }
        wp_dequeue_style('global-styles');
        wp_dequeue_style('classic-theme-styles');
        wp_dequeue_style('wp-block-library');
    };
    add_action('wp_enqueue_scripts', $strip, 9999);
    add_action('wp_print_styles', $strip, 1);
    add_action('wp_print_footer_scripts', $strip, 1);
}

/**
 * Indirizzo unico per ogni pagina: senza www e con la barra finale.
 * Il tema mostra le pagine prima che WordPress faccia i suoi redirect canonici,
 * quindi li fa qui, in un solo 301 (niente catene), prima di qualsiasi altra cosa.
 */
function vcp_canonical_target() {
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    if (!in_array($method, ['GET', 'HEAD'], true)) return null;
    $uri  = $_SERVER['REQUEST_URI'] ?? '/';
    $path = parse_url($uri, PHP_URL_PATH) ?: '/';
    if (preg_match('#^/(wp-admin|wp-json|wp-login\.php|wp-cron\.php|xmlrpc\.php)#', $path)) return null;
    $query = parse_url($uri, PHP_URL_QUERY);

    $home_host = strtolower((string) parse_url(home_url('/'), PHP_URL_HOST));
    $host      = strtolower(preg_replace('/:\d+$/', '', (string) ($_SERVER['HTTP_HOST'] ?? '')));
    $change    = false;
    if ($home_host && $host === 'www.' . $home_host) $change = true;

    // barra finale per le pagine del sito nuovo (i vecchi indirizzi li porta a destinazione redirects.json)
    if (substr($path, -1) !== '/' && !preg_match('/\.[a-z0-9]+$/i', $path)) {
        $with = rawurldecode($path) . '/';
        if (isset(vcp_json('pages.json')[$with])) { $path .= '/'; $change = true; }
    }
    if (!$change) return null;
    return home_url($path) . ($query !== null && $query !== '' ? '?' . $query : '');
}
add_action('parse_request', function () {
    if (is_admin() || wp_doing_ajax() || (defined('REST_REQUEST') && REST_REQUEST)) return;
    $to = vcp_canonical_target();
    if ($to) {
        wp_redirect($to, 301, 'VCP');
        exit;
    }
}, -10);

// Le pagine del sito nuovo non devono essere risolte da WordPress (bozze o vecchi articoli con lo stesso slug
// provocherebbero redirect o 404): per WordPress diventano una richiesta valida della pagina iniziale.
add_filter('request', function ($qv) {
    if (is_admin() || !vcp_current()) return $qv;
    $front = (int) get_option('page_on_front');
    return $front ? ['page_id' => $front] : [];
}, 0);

add_action('template_redirect', function () {
    if (is_admin() || wp_doing_ajax()) return;
    $path = vcp_path();

    // 2. redirect permanenti dei vecchi indirizzi
    foreach (vcp_json('redirects.json') as $r) {
        $from = $r['from'];
        $hit = substr($from, -6) === ':path*'
            ? strpos($path, substr($from, 0, -6)) === 0
            : rtrim($path, '/') === rtrim($from, '/');
        if ($hit) {
            wp_redirect(home_url($r['to']), 301, 'VCP');
            exit;
        }
    }

    // 3. pagine del sito nuovo
    $page = vcp_current();
    if ($page) {
        global $wp_query;
        if ($wp_query) { $wp_query->is_404 = false; }
        status_header(200);
        nocache_headers_if_admin();
        vcp_clean_head();
        include VCP_DIR . '/render.php';
        exit;
    }
}, 1);

/** Gli utenti collegati vedono sempre la versione aggiornata; i visitatori restano in cache. */
function nocache_headers_if_admin() {
    if (is_user_logged_in()) nocache_headers();
}

// sitemap del sito nuovo: servita prima che WordPress o Yoast interpretino la richiesta.
// Le vecchie sitemap (Yoast e WordPress) portano alla nuova, così Google non riceve due elenchi diversi.
add_filter('wpseo_enable_xml_sitemap', '__return_false');
add_filter('wp_sitemaps_enabled', '__return_false');
add_action('parse_request', function () {
    $path = vcp_path();
    if (in_array($path, ['/sitemap-index.xml', '/sitemap-0.xml'], true)) {
        status_header(200);
        header('Content-Type: application/xml; charset=UTF-8');
        header('X-Robots-Tag: noindex', true);
        readfile(VCP_DIR . $path);
        exit;
    }
    if (preg_match('#^/(sitemap_index\.xml|sitemap\.xml|wp-sitemap\.xml|[a-z_-]+-sitemap\d*\.xml)$#', $path)) {
        wp_redirect(home_url('/sitemap-index.xml'), 301, 'VCP');
        exit;
    }
}, 0);

// sitemap del sito nuovo dichiarata nel robots.txt
add_filter('robots_txt', function ($out) {
    return rtrim($out) . "\nSitemap: " . home_url('/sitemap-index.xml') . "\n";
}, 99);

// pagine 404 e contenuti WordPress rimasti (fuori dal sito nuovo): stesso stile del sito
add_action('template_redirect', function () {
    if (!vcp_current()) vcp_clean_head();
}, 2);

// Risorse del sito nuovo chiamate col percorso originale (/img/..., /brand/...): portano al file nel tema.
add_action('parse_request', function () {
    $p = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    if ($p && preg_match('#^/(img|brand|_astro|audio)/[A-Za-z0-9._/-]+$#', $p) && strpos($p, '..') === false && is_file(VCP_DIR . $p)) {
        wp_redirect(VCP_URL . $p, 301, 'VCP');
        exit;
    }
}, 0);
