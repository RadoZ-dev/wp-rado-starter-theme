<?php
if ( ! defined( 'RADO_VERSION' ) ) {
    define( 'RADO_VERSION', '2.0.0' );
}

/**
 * Init theme main class
 */
require get_template_directory() . '/vendor/autoload.php';
use RadoTheme\ThemeInit;
new ThemeInit();
