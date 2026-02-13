<?php

function technologytheme_custom_init_code() {
    register_nav_menu('main_menu', __('Main Menu', 'technologytheme'));
   register_nav_menu('footer_menu', __('Footer Menu', 'technologytheme'));
   register_nav_menu('hosting_menu',__('Hosting Menu', 'technologytheme'));
}
add_action( 'init', 'technologytheme_custom_init_code' );
