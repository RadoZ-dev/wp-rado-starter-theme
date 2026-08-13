<?php

namespace RadoTheme\Controllers;

use RadoTheme\Traits\Singleton;

if ( ! defined( 'ABSPATH' ) ) exit;

class Enqueue
{
    use Singleton;

    private function __construct()
    {
        add_action('wp_enqueue_scripts',    [$this, 'themeEnqueueStyles']);
        add_action('admin_enqueue_scripts', [$this, 'adminEnqueueStyles']);
        add_action('enqueue_block_assets',  [$this, 'blockEditorStyles']);
    }

    public function themeEnqueueStyles()
    {
        wp_enqueue_style(
            'rado-theme-styles',
            get_stylesheet_directory_uri() . '/assets/public/dist/css/theme.min.css',
            [],
            $this->assetVersion( '/assets/public/dist/css/theme.min.css' )
        );

        wp_enqueue_script(
            'rado-theme-scripts',
            get_stylesheet_directory_uri() . '/assets/public/dist/js/theme.min.js',
            [],
            $this->assetVersion( '/assets/public/dist/js/theme.min.js' ),
            true
        );
    }

    public function adminEnqueueStyles()
    {
        wp_enqueue_style(
            'rado-admin-styles',
            get_stylesheet_directory_uri() . '/assets/public/dist/css/theme-admin.min.css',
            [],
            $this->assetVersion( '/assets/public/dist/css/theme-admin.min.css' )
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

        wp_enqueue_style(
            'rado-editor-styles',
            get_stylesheet_directory_uri() . '/assets/public/dist/css/theme.min.css',
            [],
            $this->assetVersion( '/assets/public/dist/css/theme.min.css' )
        );
    }

    /**
     * Cache-busting version string: theme version plus the file mtime,
     * so a rebuild always invalidates browser caches.
     */
    private function assetVersion( string $relativePath ): string
    {
        $file = get_stylesheet_directory() . $relativePath;

        return file_exists( $file ) ? RADO_VERSION . '.' . filemtime( $file ) : RADO_VERSION;
    }
}
