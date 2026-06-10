<?php

namespace RadoTheme\Controllers;

use RadoTheme\Traits\Singleton;

if ( ! defined( 'ABSPATH' ) ) exit;

class Enqueue
{
    use Singleton;

    public function __construct()
    {
        add_action('wp_enqueue_scripts',    [$this, 'themeEnqueueStyles']);
        add_action('admin_enqueue_scripts', [$this, 'adminEnqueueStyles']);
        add_action('enqueue_block_assets',  [$this, 'blockEditorStyles']);
    }

    public function themeEnqueueStyles()
    {
        $theme   = wp_get_theme();
        $version = $theme->get( 'Version' );

        $cssFile = get_stylesheet_directory() . '/assets/public/dist/css/theme.min.css';
        $jsFile  = get_stylesheet_directory() . '/assets/public/dist/js/theme.min.js';

        $cssVersion = file_exists( $cssFile ) ? $version . '.' . filemtime( $cssFile ) : $version;
        $jsVersion  = file_exists( $jsFile )  ? $version . '.' . filemtime( $jsFile )  : $version;

        wp_enqueue_style(
            'rado-theme-styles',
            get_stylesheet_directory_uri() . '/assets/public/dist/css/theme.min.css',
            [],
            $cssVersion
        );

        wp_enqueue_script(
            'rado-theme-scripts',
            get_stylesheet_directory_uri() . '/assets/public/dist/js/theme.min.js',
            [],
            $jsVersion,
            true
        );
    }

    public function adminEnqueueStyles()
    {
        $adminFile    = get_stylesheet_directory() . '/assets/admin/dist/css/theme-admin.min.css';
        $adminVersion = file_exists( $adminFile ) ? filemtime( $adminFile ) : '1';

        wp_enqueue_style(
            'rado-admin-styles',
            get_stylesheet_directory_uri() . '/assets/admin/dist/css/theme-admin.min.css',
            [],
            $adminVersion
        );
    }

    /**
     * Load theme styles inside the block editor so Tailwind classes
     * applied to ACF blocks render correctly while editing.
     */
    public function blockEditorStyles()
    {
        if ( ! is_admin() ) {
            return;
        }

        $cssFile    = get_stylesheet_directory() . '/assets/public/dist/css/theme.min.css';
        $cssVersion = file_exists( $cssFile ) ? filemtime( $cssFile ) : '1';

        wp_enqueue_style(
            'rado-editor-styles',
            get_stylesheet_directory_uri() . '/assets/public/dist/css/theme.min.css',
            [],
            $cssVersion
        );
    }
}
