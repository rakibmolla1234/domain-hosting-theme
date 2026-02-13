<?php get_header(); ?>
<section id="contact-section" class="paddingTopBottom">
   <div class="custom-container">
      <div class="heading">
         <h2><?php echo esc_html(get_theme_mod('technologytheme-contact-title')); ?></h2>
         <p><?php echo esc_html(get_theme_mod('technologytheme-contact-subtitle')); ?></p>
      </div>
      <div class="contact-form w-50 mx-auto">
         <?php echo do_shortcode("[bitform id='1']"); ?>
      </div>
   </div>
</section>
<?php get_footer(); ?>