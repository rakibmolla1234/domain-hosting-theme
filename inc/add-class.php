<?php

function add_custom_page_slug_to_body_class($classes) {
   if(is_page()){
      global $post;
      $classes[]='page-slug-' . sanitize_html_class($post->post_name);
   }
   return $classes;
}
add_filter('body_class', 'add_custom_page_slug_to_body_class');