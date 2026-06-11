<?php 
namespace RadoTheme;

use RadoTheme\Controllers\Enqueue;
use RadoTheme\Blocks\Loader;
use RadoTheme\ACF\ACFSettings;
use RadoTheme\ThemeSettings\Customizer;
use RadoTheme\ThemeSettings\ThemeSetup;

class ThemeInit
{
    function __construct()
    {
        ThemeSetup::getInstance();
        Enqueue::getInstance();
        Loader::getInstance();
        ACFSettings::getInstance();
        Customizer::getInstance();
    }

}