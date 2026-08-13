<?php 

namespace RadoTheme\ThemeSettings;

use RadoTheme\Traits\Singleton;

if ( ! defined( 'ABSPATH' ) ) exit;

class ThemeSetup
{  
    use Singleton;

    private function __construct()
    {
        add_action( 'after_setup_theme', [$this, 'rado_setup'] );
        add_action( 'after_setup_theme', [$this, 'rado_content_width'] );
        add_action( 'widgets_init', [$this, 'rado_widgets_init'] );
        add_filter( 'body_class', [$this, 'rado_body_classes'] );
        add_action( 'wp_head', [$this, 'rado_pingback_header'] );
    }

    function rado_setup() {
        load_theme_textdomain( 'wp-rado-theme', get_template_directory() . '/languages' );
        add_theme_support( 'automatic-feed-links' );
        add_theme_support( 'title-tag' );
        add_theme_support( 'post-thumbnails' );

        register_nav_menus(
            array(
                'menu-1'   => esc_html__( 'Primary', 'wp-rado-theme' ),
                'footer-1' => esc_html__( 'Footer', 'wp-rado-theme' ),
            )
        );

        add_theme_support(
            'html5',
            array(
                'search-form',
                'comment-form',
                'comment-list',
                'gallery',
                'caption',
                'style',
                'script',
            )
        );

        add_theme_support(
            'custom-background',
            apply_filters(
                'rado_custom_background_args',
                array(
                    'default-color' => 'ffffff',
                    'default-image' => '',
                )
            )
        );

        add_theme_support( 'customize-selective-refresh-widgets' );

        add_theme_support(
            'custom-logo',
            array(
                'height'      => 250,
                'width'       => 250,
                'flex-width'  => true,
                'flex-height' => true,
            )
        );

        // Block editor (Gutenberg) support.
        // Editor styles are loaded via the enqueue_block_assets hook in
        // Controllers\Enqueue so they reach the iframed editor (WP 6.3+).
        add_theme_support( 'wp-block-styles' );
        add_theme_support( 'align-wide' );
        add_theme_support( 'responsive-embeds' );
    }

    public function rado_widgets_init() {
        register_sidebar(
            array(
                'name'          => esc_html__( 'Sidebar', 'wp-rado-theme' ),
                'id'            => 'sidebar-1',
                'description'   => esc_html__( 'Add widgets here.', 'wp-rado-theme' ),
                'before_widget' => '<section id="%1$s" class="widget %2$s">',
                'after_widget'  => '</section>',
                'before_title'  => '<h2 class="widget-title">',
                'after_title'   => '</h2>',
            )
        );
    }

    public function rado_content_width() {
        $GLOBALS['content_width'] = apply_filters( 'rado_content_width', 640 );
    }

    public function rado_body_classes( $classes ) {
        // Adds a class of hfeed to non-singular pages.
        if ( ! is_singular() ) {
            $classes[] = 'hfeed';
        }
    
        // Adds a class of no-sidebar when there is no sidebar present.
        if ( ! is_active_sidebar( 'sidebar-1' ) ) {
            $classes[] = 'no-sidebar';
        }
    
        return $classes;
    }
    
    public function rado_pingback_header() {
        if ( is_singular() && pings_open() ) {
            printf( '<link rel="pingback" href="%s">', esc_url( get_bloginfo( 'pingback_url' ) ) );
        }
    }
}