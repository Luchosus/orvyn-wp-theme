<?php

function orvyn_assets() {

    wp_enqueue_style('orvyn-main', get_template_directory_uri() . '/assets/css/main.css', [], '1.0');
    wp_enqueue_script('orvyn-main', get_template_directory_uri() . '/assets/js/main.js', [], '1.0', true);

    wp_enqueue_style('inter-font', 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap');
    wp_enqueue_style('playfair-font', 'https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600&display=swap');
}

add_action('wp_enqueue_scripts', 'orvyn_assets');
