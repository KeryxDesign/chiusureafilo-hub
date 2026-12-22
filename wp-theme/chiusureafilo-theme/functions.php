<?php
if (!defined('ABSPATH')) exit;

function caf_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'gallery', 'caption', 'style', 'script']);
    add_theme_support('editor-styles');
    add_editor_style('assets/hub.css');
    register_nav_menus([
        'primary'        => 'Menu Principale (Testata)',
        'footer_explore' => 'Footer · Esplora',
    ]);
}
add_action('after_setup_theme', 'caf_theme_setup');

function caf_enqueue_assets() {
    $uri = get_template_directory_uri();
    wp_enqueue_style('caf-fonts', $uri . '/fonts/fonts.css', [], '1.0');
    if (!is_front_page()) {
        wp_enqueue_style('caf-hub', $uri . '/assets/hub.css', ['caf-fonts'], '1.0.2');
    }
    wp_enqueue_script('caf-ui', $uri . '/assets/a11y-widget.js', [], '5.0', true);
}
add_action('wp_enqueue_scripts', 'caf_enqueue_assets');

// Custom Post Type: Casi studio (/casi-studio/)
function caf_register_cpt() {
    register_post_type('caso_studio', [
        'labels' => [
            'name'          => 'Casi studio',
            'singular_name' => 'Caso studio',
            'add_new_item'  => 'Aggiungi nuovo caso studio',
            'edit_item'     => 'Modifica caso studio',
        ],
        'public'        => true,
        'has_archive'   => 'casi-studio',
        'rewrite'       => ['slug' => 'casi-studio', 'with_front' => false],
        'menu_icon'     => 'dashicons-building',
        'show_in_rest'  => true, // Abilita Gutenberg + Markdown copy-paste
        'supports'      => ['title', 'editor', 'thumbnail', 'excerpt', 'revisions'],
        'taxonomies'    => ['category', 'post_tag'],
    ]);
}
add_action('init', 'caf_register_cpt');

// Meta Box Scheda Fissa per Casi studio
function caf_add_case_metabox() {
    add_meta_box('caf_case_sheet', 'Scheda fissa del caso studio', 'caf_render_case_metabox', 'caso_studio', 'normal', 'high');
}
add_action('add_meta_boxes', 'caf_add_case_metabox');

function caf_render_case_metabox($post) {
    wp_nonce_field('caf_case_save', 'caf_case_nonce');
    $fields = [
        '_caf_problema'    => 'Una riga sul problema',
        '_caf_ambiente'    => 'Tipo di ambiente e città (es. Residenza privata · Milano)',
        '_caf_progettista' => 'Progettista e/o impresa (facoltativo)',
        '_caf_rivista'     => 'Pubblicazione rivista (es. Pubblicato anche su Casa&Clima)',
        '_caf_marche'      => 'Tag di marca (es. PERMALINE®, ECA®)',
    ];
    echo '<table class="form-table">';
    foreach ($fields as $key => $label) {
        $val = get_post_meta($post->ID, $key, true);
        echo '<tr><th><label for="' . esc_attr($key) . '">' . esc_html($label) . '</label></th>';
        echo '<td><input type="text" id="' . esc_attr($key) . '" name="' . esc_attr($key) . '" value="' . esc_attr($val) . '" class="large-text"></td></tr>';
    }
    echo '</table>';
}

function caf_save_case_metabox($post_id) {
    if (!isset($_POST['caf_case_nonce']) || !wp_verify_nonce($_POST['caf_case_nonce'], 'caf_case_save')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;
    foreach (['_caf_problema', '_caf_ambiente', '_caf_progettista', '_caf_rivista', '_caf_marche'] as $key) {
        if (isset($_POST[$key])) {
            update_post_meta($post_id, $key, sanitize_text_field(wp_unslash($_POST[$key])));
        }
    }
}
add_action('save_post_caso_studio', 'caf_save_case_metabox');

// JSON-LD canonico cross-domain su tutte le pagine (https://compassin.it/#organization + https://chiusureafilo.it/#brand)
function caf_output_jsonld() {
    $graph = [
        [
            '@type'         => 'Organization',
            '@id'           => 'https://compassin.it/#organization',
            'name'          => 'COMPASSiN',
            'alternateName' => 'Compass In',
            'legalName'     => 'COMPASS IN S.R.L.',
            'vatID'         => 'IT09356150962',
            'url'           => 'https://compassin.it/',
            'brand'         => ['@id' => 'https://chiusureafilo.it/#brand'],
        ],
        [
            '@type' => 'Brand',
            '@id'   => 'https://chiusureafilo.it/#brand',
            'name'  => 'Chiusure A FiLO',
            'url'   => 'https://chiusureafilo.it/',
        ],
        [
            '@type'      => 'WebSite',
            '@id'        => 'https://chiusureafilo.it/#website',
            'url'        => 'https://chiusureafilo.it/',
            'name'       => 'Chiusure A FiLO',
            'inLanguage' => 'it-IT',
            'publisher'  => ['@id' => 'https://compassin.it/#organization'],
            'about'      => ['@id' => 'https://chiusureafilo.it/#brand'],
        ],
    ];

    if (!is_front_page()) {
        $crumbs = [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => home_url('/')],
        ];
        if (is_singular('post')) {
            $crumbs[] = ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blog', 'item' => home_url('/blog/')];
            $crumbs[] = ['@type' => 'ListItem', 'position' => 3, 'name' => get_the_title(), 'item' => get_permalink()];
        } elseif (is_singular('caso_studio')) {
            $crumbs[] = ['@type' => 'ListItem', 'position' => 2, 'name' => 'Casi studio', 'item' => home_url('/casi-studio/')];
            $crumbs[] = ['@type' => 'ListItem', 'position' => 3, 'name' => get_the_title(), 'item' => get_permalink()];
        } else {
            $crumbs[] = ['@type' => 'ListItem', 'position' => 2, 'name' => wp_get_document_title(), 'item' => home_url(add_query_arg([], $GLOBALS['wp']->request) . '/')];
        }
        $graph[] = ['@type' => 'BreadcrumbList', 'itemListElement' => $crumbs];
    }

    if (is_page('kamafilo')) {
        $graph[] = [
            '@type'        => 'Product',
            '@id'          => 'https://chiusureafilo.it/kamafilo/#product',
            'name'         => 'KAMAFILO®',
            'description'  => 'Il primo filo muro che nasce. Non si applica: KAMANODO®, KAMAFULCRO® e KAMAFLUSSO®.',
            'url'          => 'https://chiusureafilo.it/kamafilo/',
            'brand'        => ['@id' => 'https://chiusureafilo.it/#brand'],
            'manufacturer' => ['@id' => 'https://compassin.it/#organization'],
        ];
    }

    if (is_singular(['post', 'caso_studio'])) {
        $graph[] = [
            '@type'            => 'Article',
            'headline'         => get_the_title(),
            'inLanguage'       => 'it-IT',
            'datePublished'    => get_the_date('c'),
            'dateModified'     => get_the_modified_date('c'),
            'author'           => ['@type' => 'Person', 'name' => 'Ecaterina Cazan', 'jobTitle' => 'Architetta'],
            'publisher'        => ['@id' => 'https://compassin.it/#organization'],
            'about'            => ['@id' => 'https://chiusureafilo.it/#brand'],
            'mainEntityOfPage' => get_permalink(),
        ];
    }

    echo "\n<script type=\"application/ld+json\">\n" . wp_json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . "\n</script>\n";
}
add_action('wp_head', 'caf_output_jsonld', 5);

// Helper: Firma autrice Ecaterina Cazan
function caf_render_author_box() {
    $img = esc_url(get_template_directory_uri() . '/img/ecaterina-cazan.jpg');
    echo '<aside class="author-box" aria-label="Autrice">';
    echo '<img class="no-zoom" src="' . $img . '" alt="Ecaterina Cazan, Architetta">';
    echo '<div><b>Ecaterina Cazan</b><p>Architetta, formata all\'Accademia di architettura di Mendrisio. Guida Chiusure A FiLO® di COMPASSiN® con Gheorghe Cazan: lei porta lo sguardo di chi progetta, lui 25 anni di cantiere.</p></div>';
    echo '</aside>';
}
