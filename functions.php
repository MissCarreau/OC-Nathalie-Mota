<?php

function motaphoto_setup() {
    register_nav_menus([
        'main-menu' => 'Menu principal',
        'footer-menu' => 'Menu du footer',
    ]);
}
add_action('after_setup_theme', 'motaphoto_setup');


function motaphoto_enqueue_assets() {
    $directory = get_template_directory();
    $uri = get_template_directory_uri();

    if (file_exists($directory . '/css/main.css')) {
        wp_enqueue_style(
            'motaphoto-main',
            $uri . '/css/main.css',
            [],
            filemtime($directory . '/css/main.css')
        );
    }

    if (file_exists($directory . '/js/menu.js')) {
        wp_enqueue_script(
            'motaphoto-menu',
            $uri . '/js/menu.js',
            [],
            filemtime($directory . '/js/menu.js'),
            true
        );
    }
    if (file_exists($directory . '/js/scripts.js')) {
        wp_enqueue_script(
            'motaphoto-contact',
            $uri . '/js/scripts.js',
            [],
            filemtime($directory . '/js/scripts.js'),
            true
        );
    }

    if (is_singular('photo')) {
        wp_enqueue_script(
            'motaphoto-photo-contact',
            $uri . '/js/photo-contact.js',
            ['jquery', 'motaphoto-contact'],
            filemtime($directory . '/js/photo-contact.js'),
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'motaphoto_enqueue_assets');

function motaphoto_enqueue_gallery() {
    if (!is_front_page()) {
        return;
    }

    wp_enqueue_script(
        'motaphoto-gallery',
        get_template_directory_uri() . '/js/gallery.js',
        [],
        filemtime(get_template_directory() . '/js/gallery.js'),
        true
    );
}
add_action('wp_enqueue_scripts', 'motaphoto_enqueue_gallery');


function motaphoto_load_photos() {
    if (!check_ajax_referer('motaphoto_load_photos', 'nonce', false)) {
        wp_send_json_error(
            ['message' => 'Recharge la page pour continuer.'],
            403
        );
    }

    $page = filter_var(
        wp_unslash($_POST['page'] ?? ''),
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 2]]
    );

    if (false === $page) {
        wp_send_json_error(
            ['message' => 'Numéro de page invalide.'],
            400
        );
    }

    $photos = new WP_Query([
        'post_type'      => 'photo',
        'post_status'    => 'publish',
        'posts_per_page' => 8,
        'paged'          => $page,
        'orderby'        => [
            'date' => 'DESC',
            'ID'   => 'DESC',
        ],
    ]);

    ob_start();

    while ($photos->have_posts()) {
        $photos->the_post();

        get_template_part('templates_part/photo-block');
    }

    $html = ob_get_clean();

    wp_reset_postdata();

    wp_send_json_success([
        'html'     => $html,
        'has_more' => $page < (int) $photos->max_num_pages,
    ]);
}
add_action('wp_ajax_motaphoto_load_photos', 'motaphoto_load_photos');
add_action('wp_ajax_nopriv_motaphoto_load_photos', 'motaphoto_load_photos');