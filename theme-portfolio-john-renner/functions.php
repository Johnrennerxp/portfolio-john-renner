<?php
/**
 * Functions and definitions for Portfolio John Renner
 */

if (!defined('ABSPATH')) {
    exit;
}

function portfolio_john_renner_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));
}
add_action('after_setup_theme', 'portfolio_john_renner_setup');

function portfolio_john_renner_scripts() {
    // Fonts
    wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap', array(), null);
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css', array(), '6.5.1');
    
    // Theme CSS
    wp_enqueue_style('portfolio-main-style', get_template_directory_uri() . '/css/style.css', array(), '1.0.0');
    wp_enqueue_style('portfolio-style', get_stylesheet_uri(), array('portfolio-main-style'), '1.0.0');

    // Theme JS
    wp_enqueue_script('portfolio-main-script', get_template_directory_uri() . '/js/main.js', array(), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'portfolio_john_renner_scripts');
