<?php

function orvyn_setup() {

    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');

    register_nav_menus([
        'header-menu' => __('Menú Principal', 'orvyn'),
        'footer-menu' => __('Menú Footer', 'orvyn'),
    ]);
}

add_action('after_setup_theme', 'orvyn_setup');
