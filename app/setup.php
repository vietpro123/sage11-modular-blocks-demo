<?php

declare(strict_types=1);

namespace App;

use Illuminate\Support\Facades\Vite;

/**
 * Register the theme assets.
 *
 * @return void
 */
add_action('wp_enqueue_scripts', function () {
    // Standard Sage 11 handles frontend assets in the layouts/app.blade.php
    // using the @vite directive: @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    // Optional fallback or secondary enqueues can go here using Vite::asset()
}, 100);

/**
 * Register the theme block editor assets.
 *
 * @return void
 */
add_action('enqueue_block_editor_assets', function () {
    // Enqueue editor script and styles
    if (class_exists('Illuminate\Support\Facades\Vite')) {
        wp_enqueue_script(
            'sage11/editor-js',
            Vite::asset('resources/js/editor.js'),
            ['wp-blocks', 'wp-dom', 'wp-edit-post'],
            null,
            true
        );

        wp_enqueue_style(
            'sage11/editor-css',
            Vite::asset('resources/css/editor.css'),
            ['common'],
            null
        );
    }
}, 100);

/**
 * Register the initial theme setup.
 *
 * @return void
 */
add_action('after_setup_theme', function () {
    /**
     * Disable full-site editing support.
     */
    remove_theme_support('block-templates');

    /**
     * Register the navigation menus.
     */
    register_nav_menus([
        'primary_navigation' => __('Primary Navigation', 'vietwebdev'),
    ]);

    /**
     * Disable the default block patterns.
     */
    remove_theme_support('core-block-patterns');

    /**
     * Enable plugins to manage the document title.
     * @link https://developer.wordpress.org/reference/functions/add_theme_support/#title-tag
     */
    add_theme_support('title-tag');

    /**
     * Enable post thumbnails.
     * @link https://developer.wordpress.org/reference/themes/functionality/featured-images-post-thumbnails/
     */
    add_theme_support('post-thumbnails');

    /**
     * Enable responsive embedded content.
     * @link https://developer.wordpress.org/reference/themes/functionality/responsive-embeds/
     */
    add_theme_support('responsive-embeds');

    /**
     * Enable HTML5 markup support.
     * @link https://developer.wordpress.org/reference/functions/add_theme_support/#html5
     */
    add_theme_support('html5', [
        'caption',
        'comment-form',
        'comment-list',
        'gallery',
        'search-form',
        'script',
        'style',
    ]);

    /**
     * Enable selective refresh for widgets in customize.
     * @link https://developer.wordpress.org/reference/functions/add_theme_support/#customize-selective-refresh-widgets
     */
    add_theme_support('customize-selective-refresh-widgets');

    /**
     * Map theme.json path to the Vite build directory.
     */
    add_filter('theme_file_path', function ($path, $file) {
        return $file === 'theme.json'
            ? public_path('build/assets/theme.json')
            : $path;
    }, 10, 2);
}, 20);

/**
 * Register the theme sidebars.
 *
 * @return void
 */
add_action('widgets_init', function () {
    $config = [
        'before_widget' => '<section class="widget %1$s %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3>',
        'after_title'   => '</h3>',
    ];

    register_sidebar([
        'name'          => __('Primary', 'vietwebdev'),
        'id'            => 'sidebar-primary',
    ] + $config);

    register_sidebar([
        'name'          => __('Footer', 'vietwebdev'),
        'id'            => 'sidebar-footer',
    ] + $config);
});
