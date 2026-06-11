<?php

namespace RadoTheme\ACF;

use RadoTheme\Traits\Singleton;

if ( ! defined( 'ABSPATH' ) ) exit;

class ACFSettings
{
    use Singleton;

    private function __construct()
    {
        add_filter( 'acf/format_value/type=textarea', [$this, 'do_shortcode'] );
        add_action( 'acf/init', [$this, 'addOptions'] );
    }

    /**
     * Render shortcodes inside ACF textarea fields on output.
     * Values without shortcodes pass through unchanged.
     */
    public function do_shortcode( $value ) {
        return do_shortcode( $value );
    }

    public function addOptions()
    {
        if ( function_exists( 'acf_add_options_page' ) ) {
            acf_add_options_page( array(
                'page_title' => __( 'Theme Settings', 'wp-rado-theme' ),
                'menu_title' => __( 'Theme Settings', 'wp-rado-theme' ),
                'menu_slug'  => 'theme-settings',
                'icon_url'   => get_stylesheet_directory_uri() . '/assets/admin/img/icon-theme-options.png',
            ) );
        }
    }
}
