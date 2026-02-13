<?php
function technology_theme_setup(){
   add_theme_support( 'automatic-feed-links' );
   add_theme_support('title-tag');

//Support Thumbnails
add_theme_support('post-thumbnails', array('page', 'post', 'domain-features', 'features', 'whyus', 'vps-feature', 'partner-logos', 'hosting-feature','email-feature', 'benefits'));
}
add_action('after_setup_theme','technology_theme_setup');
