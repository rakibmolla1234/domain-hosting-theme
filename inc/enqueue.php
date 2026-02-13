<?php
function technologytheme_add_file() {

   //======== callig css =======
   wp_enqueue_style('technologytheme-style', get_stylesheet_uri());

   //bootstrap
   wp_register_style( 'technologytheme-bootstrap', get_template_directory_uri().'/css/bootstrap.min.css', array(), '5.3.3', 'all');

   // custom css
   wp_register_style('technologytheme-custom', get_template_directory_uri().'/css/custom.css', array(), '1.0', 'all');

   //Owl Carousel
   wp_register_style('technologytheme-owl-carousel', get_template_directory_uri().'/css/owl.carousel.min.css', array(), '2.3.4', 'all');
   wp_register_style('technologytheme-owl-default', get_template_directory_uri().'/css/owl.theme.default.min.css', array(), '2.3.4', 'all');

   // responsive css
   wp_register_style('technologytheme-responsive', get_template_directory_uri().'/css/responsive.css', array(), '1.0', 'all');

   wp_enqueue_style('technologytheme-bootstrap');
   wp_enqueue_style('technologytheme-custom');
   wp_enqueue_style('technologytheme-owl-carousel');
   wp_enqueue_style('technologytheme-owl-default');
   wp_enqueue_style('technologytheme-responsive');

   //=======Calling Js========
   wp_enqueue_script('jquery');
   // bootstrap
   wp_enqueue_script( 'technologytheme-bootstrap-js', get_template_directory_uri().'/js/bootstrap.min.js', array(), '5.3.3', true);

   // Owl carousel
   wp_enqueue_script( 'technologytheme-owl-js', get_template_directory_uri().'/js/owl.carousel.min.js', array(), '2.3.4', 'true');

   // custom js
   wp_enqueue_script('technologytheme-custom-js', get_template_directory_uri().'/js/custom.js', array(), '1.0', true);

   // google fonts
   wp_enqueue_style('technologytheme-google-fonts',"https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,600;1,700&display=swap", false);

   // bootstarp Icons
   wp_enqueue_style('technologytheme-bootstrap-icons','https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css');
}
add_action('wp_enqueue_scripts', 'technologytheme_add_file');