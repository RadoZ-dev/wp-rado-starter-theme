<?php
if ( ! defined( 'RADO_VERSION' ) ) {
    define( 'RADO_VERSION', '2.0.0' );
}

/**
 * Init theme main class.
 */
$rado_autoload = get_template_directory() . '/vendor/autoload.php';

if ( ! file_exists( $rado_autoload ) ) {
    wp_die( esc_html__( 'Rado Theme: missing Composer autoloader. Run "composer install" inside the theme directory.', 'wp-rado-theme' ) );
}

require $rado_autoload;

use RadoTheme\ThemeInit;

new ThemeInit();
