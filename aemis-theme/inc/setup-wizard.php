<?php
/**
 * ÆMIS Setup Wizard — exécuté une seule fois à l'activation du thème.
 * Crée les pages essentielles et les options de base si elles n'existent pas.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_switch_theme', 'aemis_run_setup_wizard' );

function aemis_run_setup_wizard(): void {
    if ( get_option( 'aemis_setup_done' ) ) {
        return;
    }

    // Pages to create: [ title, slug, template ]
    $pages = [
        [ 'Accueil',             '',              'front-page' ],
        [ 'Solutions',           'solutions',     'page-solutions' ],
        [ 'Marchés',            'marches',       'page' ],
        [ 'ÆMIS Academy',       'academy',       'page-academy' ],
        [ 'Actualités',         'news',          'page' ],
        [ 'À propos',           'a-propos',      'page-about' ],
        [ 'Contact',             'contact',       'page-contact' ],
        [ 'formerly AMCAD',     'amcad',         'page' ],
        [ 'formerly ITEST',     'itest',         'page' ],
        [ 'formerly WUPATEC',   'wupatec',       'page' ],
        [ 'Mentions légales',   'mentions-legales', 'page' ],
        [ 'Politique de confidentialité', 'confidentialite', 'page' ],
    ];

    $home_id = 0;

    foreach ( $pages as [ $title, $slug, $template ] ) {
        if ( get_page_by_path( $slug ) ) {
            continue;
        }
        $id = wp_insert_post( [
            'post_title'  => $title,
            'post_name'   => $slug,
            'post_status' => 'publish',
            'post_type'   => 'page',
        ] );
        if ( $id && ! is_wp_error( $id ) ) {
            update_post_meta( $id, '_wp_page_template', $template );
            if ( $slug === '' ) {
                $home_id = $id;
            }
        }
    }

    // Set static front page
    if ( $home_id ) {
        update_option( 'show_on_front', 'page' );
        update_option( 'page_on_front', $home_id );
    }

    // Permalinks: /%postname%/
    update_option( 'permalink_structure', '/%postname%/' );

    // WooCommerce shop base
    if ( class_exists( 'WooCommerce' ) ) {
        update_option( 'woocommerce_shop_page_display', 'subcategories' );
    }

    update_option( 'aemis_setup_done', true );
    flush_rewrite_rules();
}
