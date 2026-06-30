<?php
defined( 'ABSPATH' ) || exit;

/* ─────────────────────────────────────────────
   THEME SETUP
───────────────────────────────────────────── */
add_action( 'after_setup_theme', function () {
    load_theme_textdomain( 'aemis', get_template_directory() . '/languages' );

    add_theme_support( 'wp-block-styles' );
    add_theme_support( 'editor-styles' );
    add_editor_style( 'assets/css/editor.css' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'html5', [ 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ] );

    // WooCommerce
    add_theme_support( 'woocommerce' );
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );

    // Nav menus
    register_nav_menus( [
        'primary'   => __( 'Navigation principale', 'aemis' ),
        'footer-1'  => __( 'Footer — Solutions', 'aemis' ),
        'footer-2'  => __( 'Footer — Company', 'aemis' ),
        'footer-3'  => __( 'Footer — Legal', 'aemis' ),
    ] );
} );

/* ─────────────────────────────────────────────
   ASSETS
───────────────────────────────────────────── */
add_action( 'wp_enqueue_scripts', function () {
    $ver = wp_get_theme()->get( 'Version' );

    // Montserrat via Google Fonts (with preconnect)
    wp_enqueue_style(
        'aemis-montserrat',
        'https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap',
        [],
        null
    );

    wp_enqueue_style( 'aemis-style', get_template_directory_uri() . '/assets/css/main.css', [], $ver );
    wp_enqueue_script( 'aemis-main', get_template_directory_uri() . '/assets/js/main.js', [], $ver, true );

    // WooCommerce cart fragments
    if ( class_exists( 'WooCommerce' ) ) {
        wp_enqueue_script( 'wc-cart-fragments' );
    }
} );

add_action( 'wp_head', function () {
    echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
}, 1 );

/* ─────────────────────────────────────────────
   CUSTOM POST TYPE : RESOURCE (Academy)
───────────────────────────────────────────── */
add_action( 'init', function () {
    register_post_type( 'resource', [
        'labels' => [
            'name'               => __( 'Ressources Academy', 'aemis' ),
            'singular_name'      => __( 'Ressource', 'aemis' ),
            'add_new_item'       => __( 'Ajouter une ressource', 'aemis' ),
            'edit_item'          => __( 'Modifier la ressource', 'aemis' ),
            'new_item'           => __( 'Nouvelle ressource', 'aemis' ),
            'view_item'          => __( 'Voir la ressource', 'aemis' ),
            'search_items'       => __( 'Rechercher dans l\'Academy', 'aemis' ),
            'not_found'          => __( 'Aucune ressource trouvée.', 'aemis' ),
            'menu_name'          => __( 'Academy', 'aemis' ),
        ],
        'public'             => true,
        'show_in_rest'       => true,
        'has_archive'        => 'academy',
        'rewrite'            => [ 'slug' => 'academy', 'with_front' => false ],
        'menu_icon'          => 'dashicons-welcome-learn-more',
        'menu_position'      => 5,
        'supports'           => [ 'title', 'editor', 'thumbnail', 'excerpt', 'author', 'custom-fields', 'revisions' ],
        'taxonomies'         => [ 'resource_type', 'resource_topic' ],
        'template'           => [],
    ] );

    // Taxonomy: Type de ressource
    register_taxonomy( 'resource_type', 'resource', [
        'labels' => [
            'name'          => __( 'Types de ressource', 'aemis' ),
            'singular_name' => __( 'Type', 'aemis' ),
            'menu_name'     => __( 'Types', 'aemis' ),
        ],
        'hierarchical'  => true,
        'show_in_rest'  => true,
        'rewrite'       => [ 'slug' => 'academy/type' ],
        'show_admin_column' => true,
    ] );

    // Taxonomy: Domaine technique
    register_taxonomy( 'resource_topic', 'resource', [
        'labels' => [
            'name'          => __( 'Domaines', 'aemis' ),
            'singular_name' => __( 'Domaine', 'aemis' ),
            'menu_name'     => __( 'Domaines', 'aemis' ),
        ],
        'hierarchical'  => true,
        'show_in_rest'  => true,
        'rewrite'       => [ 'slug' => 'academy/domaine' ],
        'show_admin_column' => true,
    ] );
} );

/* ─────────────────────────────────────────────
   DEFAULT TAXONOMY TERMS (first install)
───────────────────────────────────────────── */
add_action( 'init', function () {
    $types = [
        'Guide technique'  => 'guide',
        'Étude de cas'     => 'case-study',
        'Livre blanc'      => 'white-paper',
        'FAQ experte'      => 'faq',
        'Vidéo & démo'    => 'video',
        'Note d\'application' => 'application-note',
    ];
    foreach ( $types as $name => $slug ) {
        if ( ! term_exists( $slug, 'resource_type' ) ) {
            wp_insert_term( $name, 'resource_type', [ 'slug' => $slug ] );
        }
    }

    $topics = [
        'RF & Microwave'         => 'rf-microwave',
        'DC Power & Reliability' => 'dc-power',
        'Wireless Connectivity'  => 'wireless',
        'Solutions intégrées'   => 'integrated',
        'Semiconducteurs'        => 'semiconductor',
        'Défense & Espace'       => 'defense-space',
        'Quantum'                => 'quantum',
    ];
    foreach ( $topics as $name => $slug ) {
        if ( ! term_exists( $slug, 'resource_topic' ) ) {
            wp_insert_term( $name, 'resource_topic', [ 'slug' => $slug ] );
        }
    }
}, 20 );

/* ─────────────────────────────────────────────
   CUSTOM POST TYPE : SOLUTION
───────────────────────────────────────────── */
add_action( 'init', function () {
    register_post_type( 'solution', [
        'labels' => [
            'name'          => __( 'Solutions', 'aemis' ),
            'singular_name' => __( 'Solution', 'aemis' ),
            'menu_name'     => __( 'Solutions', 'aemis' ),
        ],
        'public'       => true,
        'show_in_rest' => true,
        'has_archive'  => 'solutions',
        'rewrite'      => [ 'slug' => 'solutions', 'with_front' => false ],
        'menu_icon'    => 'dashicons-networking',
        'menu_position'=> 4,
        'supports'     => [ 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ],
        'taxonomies'   => [ 'solution_pillar' ],
    ] );

    register_taxonomy( 'solution_pillar', 'solution', [
        'labels' => [
            'name'          => __( 'Piliers', 'aemis' ),
            'singular_name' => __( 'Pilier', 'aemis' ),
        ],
        'hierarchical' => true,
        'show_in_rest' => true,
        'rewrite'      => [ 'slug' => 'solutions/pilier' ],
        'show_admin_column' => true,
    ] );
} );

/* ─────────────────────────────────────────────
   FLUSH REWRITE ON ACTIVATION
───────────────────────────────────────────── */
add_action( 'after_switch_theme', function () {
    flush_rewrite_rules();
} );

/* ─────────────────────────────────────────────
   CUSTOM FIELDS (ACF fallback via post meta)
───────────────────────────────────────────── */
add_filter( 'rest_resource_query', function ( $args ) {
    $args['meta_key'] = $args['meta_key'] ?? '';
    return $args;
} );

/* ─────────────────────────────────────────────
   ACADEMY READING TIME
───────────────────────────────────────────── */
function aemis_reading_time( int $post_id = 0 ): string {
    $content    = get_post_field( 'post_content', $post_id ?: get_the_ID() );
    $word_count = str_word_count( wp_strip_all_tags( $content ) );
    $minutes    = max( 1, (int) ceil( $word_count / 200 ) );
    return sprintf( _n( '%d min de lecture', '%d min de lecture', $minutes, 'aemis' ), $minutes );
}

/* ─────────────────────────────────────────────
   CLEAN WP HEAD
───────────────────────────────────────────── */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rsd_link' );
add_filter( 'the_generator', '__return_empty_string' );

/* ─────────────────────────────────────────────
   WOOCOMMERCE CUSTOMIZATIONS
───────────────────────────────────────────── */
// Remove WooCommerce default styles (we control everything)
add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );

// Add product pillars
add_action( 'init', function () {
    if ( ! class_exists( 'WooCommerce' ) ) {
        return;
    }
    register_taxonomy( 'product_pillar', 'product', [
        'labels' => [
            'name'     => __( 'Piliers produits', 'aemis' ),
            'singular_name' => __( 'Pilier', 'aemis' ),
        ],
        'hierarchical' => true,
        'show_in_rest' => true,
        'show_admin_column' => true,
        'rewrite'  => [ 'slug' => 'boutique/pilier' ],
    ] );
}, 30 );

/* ─────────────────────────────────────────────
   SETUP WIZARD
───────────────────────────────────────────── */
require_once get_template_directory() . '/inc/setup-wizard.php';

/* ─────────────────────────────────────────────
   EXCERPT LENGTH
───────────────────────────────────────────── */
add_filter( 'excerpt_length', fn() => 25 );
add_filter( 'excerpt_more', fn() => '…' );

/* ─────────────────────────────────────────────
   BODY CLASSES
───────────────────────────────────────────── */
add_filter( 'body_class', function ( array $classes ): array {
    if ( is_singular( 'resource' ) ) {
        $classes[] = 'is-academy-single';
    }
    if ( is_post_type_archive( 'resource' ) || is_tax( [ 'resource_type', 'resource_topic' ] ) ) {
        $classes[] = 'is-academy-archive';
    }
    return $classes;
} );
