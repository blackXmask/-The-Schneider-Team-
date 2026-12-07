<?php

if (!defined('ABSPATH')) {
    exit;
}

define('DWELL_WASHINGTON_VERSION', '1.2.4');

function dwell_washington_setup()
{
    load_theme_textdomain('dwell-washington', get_template_directory() . '/languages');

    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('automatic-feed-links');
    add_theme_support('wp-block-styles');
    add_theme_support('html5', array('comment-list', 'comment-form', 'search-form', 'gallery', 'caption', 'style', 'script'));

    register_nav_menus(array(
        'primary' => __('Primary navigation', 'dwell-washington'),
    ));
}
add_action('after_setup_theme', 'dwell_washington_setup');

function techpulse_page_url($slug, $section = 'top')
{
    $slug = rawurldecode(trim((string) $slug, '/'));
    if ('' === $slug) {
        return home_url('/');
    }

    $page = get_page_by_path($slug, OBJECT, 'page');

    if ($page instanceof WP_Post && 'publish' === $page->post_status) {
        return get_permalink($page);
    }

    return add_query_arg('site_page', $slug, home_url('/'));
}

function techpulse_source_page_url($source_url)
{
    $path = wp_parse_url($source_url, PHP_URL_PATH);
    $slug = rawurldecode(trim((string) $path, '/'));

    return techpulse_page_url($slug);
}

function techpulse_localize_source_menu_items($items)
{
    foreach ($items as $item) {
        $host = wp_parse_url($item->url, PHP_URL_HOST);
        if ('techpulsekorea.com' !== strtolower((string) preg_replace('/^www\\./i', '', $host))) {
            continue;
        }

        $item->url = techpulse_source_page_url($item->url);
    }

    return $items;
}
add_filter('wp_nav_menu_objects', 'techpulse_localize_source_menu_items');

function techpulse_fallback_menu($args = array())
{
    $items = array(
        __('Home', 'dwell-washington') => home_url('/'),
        __('Journal', 'dwell-washington') => home_url('/#past'),
        __('Residential', 'dwell-washington') => techpulse_page_url('residential', 'property-tools'),
        __('Buying', 'dwell-washington') => techpulse_page_url('buy', 'property-tools'),
        __('Selling', 'dwell-washington') => techpulse_page_url('selling', 'property-tools'),
        __('Property search', 'dwell-washington') => techpulse_page_url('properties', 'recent-listings'),
        __('Recent listings', 'dwell-washington') => techpulse_page_url('recent-properties', 'recent-listings'),
        __('Recently sold', 'dwell-washington') => techpulse_page_url('recently-sold', 'recent-listings'),
        __('Areas', 'dwell-washington') => techpulse_page_url('our-areas', 'areas'),
        __('Agents', 'dwell-washington') => techpulse_page_url('our-agents', 'team'),
        __('Seminars', 'dwell-washington') => techpulse_page_url('seminars', 'seminars'),
        __('News', 'dwell-washington') => techpulse_page_url('news', 'subscribe'),
        __('Register', 'dwell-washington') => techpulse_page_url('registration', 'services'),
        __('Paper subscription', 'dwell-washington') => techpulse_page_url('paper-subscription', 'services'),
        __('Contact', 'dwell-washington') => techpulse_page_url('contact', 'contact'),
    );
    $menu_id = is_object($args) && isset($args->menu_id) ? $args->menu_id : 'navrow';

    echo '<ul id="' . esc_attr($menu_id) . '" class="navrow">';
    foreach ($items as $label => $url) {
        echo '<li><a href="' . esc_url($url) . '">' . esc_html($label) . '</a></li>';
    }
    echo '</ul>';
}

function dwell_washington_enqueue_assets()
{
    wp_enqueue_style(
        'dwell-washington-fonts',
        'https://fonts.googleapis.com/css2?family=Noto+Sans+KR:wght@400;500;600;700;800;900&family=Noto+Serif+KR:wght@500;600;700;800;900&family=Noto+Sans+SC:wght@400;500;600;700;800;900&family=Noto+Serif+SC:wght@500;600;700;800;900&display=swap',
        array(),
        null
    );
    wp_enqueue_style('dwell-washington-style', get_stylesheet_uri(), array('dwell-washington-fonts'), DWELL_WASHINGTON_VERSION);
    wp_enqueue_style(
        'dwell-washington-site-pages',
        get_template_directory_uri() . '/assets/css/site-pages.css',
        array('dwell-washington-style'),
        DWELL_WASHINGTON_VERSION
    );
    wp_enqueue_script('dwell-washington-navigation', get_template_directory_uri() . '/assets/js/navigation.js', array(), DWELL_WASHINGTON_VERSION, true);

    if (is_front_page() && empty($_GET['site_page'])) {
        wp_enqueue_style('dwell-washington-leaflet', 'https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css', array(), '1.9.4');
        wp_enqueue_script('dwell-washington-leaflet', 'https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js', array(), '1.9.4', true);
        wp_enqueue_script(
            'dwell-washington-home',
            get_template_directory_uri() . '/assets/js/site.js',
            array('dwell-washington-leaflet'),
            DWELL_WASHINGTON_VERSION,
            true
        );
        wp_add_inline_script(
            'dwell-washington-home',
            'window.dwellWashingtonConfig = ' . wp_json_encode(array(
                'importedMediaBase' => get_template_directory_uri() . '/assets/imported/uploads/sites/2256/',
            )) . ';',
            'before'
        );
    }

    wp_enqueue_script(
        'dwell-washington-page-tools',
        get_template_directory_uri() . '/assets/js/page-tools.js',
        array(),
        DWELL_WASHINGTON_VERSION,
        true
    );
}
add_action('wp_enqueue_scripts', 'dwell_washington_enqueue_assets');
