<?php
/*
*My Theme Function
*/

//Add Block Editor Support
function technologytheme_register_block_styles() {
    register_block_style(
        'core/paragraph',
        array(
            'name'  => 'fancy-paragraph',
            'label' => __( 'Fancy Paragraph', 'technologytheme' ),
        )
    );
}
add_action( 'init', 'technologytheme_register_block_styles' );

//Block editor supports 
function technologytheme_support() {
   //default css
    add_theme_support( 'wp-block-styles' );
    add_theme_support('align-wide');
   //support responsive embds
    add_theme_support( 'responsive-embeds');
    // Add theme support for block widgets
    add_theme_support('widgets-block-editor');
    //Support Html5
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );
}
add_action( 'after_setup_theme', 'technologytheme_support' );


//enqueue file
include_once('inc/enqueue.php');

//Default File
include_once('inc/default.php');

//menu register File
include_once('inc/menu-register.php');

//widgets register
include_once('inc/widgets.php');

//added slug to body class 
include_once('inc/add-class.php');

//customize register
include_once('inc/customize.php');

function technologytheme_load_custom_theme_translations() {
    load_theme_textdomain('technologytheme', get_template_directory() . '/languages');
}
add_action('after_setup_theme', 'technologytheme_load_custom_theme_translations');