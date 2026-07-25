<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<header class="orvyn-header">
    <div class="container header-flex">
        <div class="logo">ORVYN</div>
        <nav>
            <?php wp_nav_menu(['theme_location' => 'header-menu']); ?>
        </nav>
    </div>
</header>
