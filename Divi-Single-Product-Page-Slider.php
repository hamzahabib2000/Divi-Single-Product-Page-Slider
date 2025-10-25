<?php
/*
Plugin Name: Divi Single Product Page Slider
Plugin URI:  https://github.com/hamzahabib2000/Flickity-Slider-Divi-Addon
Description: 
Version:     1.0.0
Author:      Kuljeet Babber
Author URI:  https://www.linkedin.com/in/hamzahabibdev/
License:     GPL2
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Text Domain: divi1-divi1
Domain Path: /languages

Divi1 is free software: you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation, either version 2 of the License, or
any later version.

Divi1 is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
GNU General Public License for more details.

You should have received a copy of the GNU General Public License
along with Divi1. If not, see https://www.gnu.org/licenses/gpl-2.0.html.
*/


if ( ! function_exists( 'divi1_initialize_extension' ) ):
    /**
     * Creates the extension's main class instance.
     *
     * @since 1.0.0
     */
    function divi1_initialize_extension() {
    	require_once plugin_dir_path( __FILE__ ) . 'includes/Divi1.php';
    }
    add_action( 'divi_extensions_init', 'divi1_initialize_extension' );
endif;

function flickity_load_scripts($hook) {    
    wp_enqueue_script( 'flickity', 'https://unpkg.com/flickity@2/dist/flickity.pkgd.min.js', array('jquery') );
    wp_register_style( 'flickity', 'https://unpkg.com/flickity@2/dist/flickity.min.css', false );
    wp_enqueue_style ( 'flickity' );
    wp_enqueue_style( 'flickity-style', plugin_dir_url( __FILE__ ).'/styles/style.min.css' );
}
add_action('wp_enqueue_scripts', 'flickity_load_scripts');

add_action('wp_footer', function ()
{
    ?>
    <script type="text/javascript">
        jQuery(document).ready(function($){
            $('.flickity.main-carousel').flickity();
        });
    </script>
    <?php
}, 9999);