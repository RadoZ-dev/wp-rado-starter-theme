<?php

namespace RadoTheme\Blocks;

use RadoTheme\Traits\Singleton;

if ( ! defined( 'ABSPATH' ) ) exit;

class Loader
{
    use Singleton;

    private function __construct()
    {
        add_action( 'init', [ $this, 'registerBlocks' ] );
    }

    public function registerBlocks()
    {
        $blocks_dir = get_template_directory() . '/blocks';

        if ( ! is_dir( $blocks_dir ) ) {
            return;
        }

        foreach ( glob( $blocks_dir . '/*', GLOB_ONLYDIR ) as $block_dir ) {
            register_block_type_from_metadata( $block_dir );
        }
    }
}
