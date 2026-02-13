<?php
/*
* The template for displaying 404 page (not found)
*/ 
get_header(); ?>

  <section id="error-section">
    <div class="container">
      <div class="row">
        <div class="col-md-12 error_page text-center">
            <p><?php echo esc_html(get_theme_mod('tecnologytheme-title1-setting')); ?></p>
            <h2><?php echo esc_html(get_theme_mod('tecnologytheme-title2-setting')); ?></h2>
            <p class="homepage">Back to <i class="bi bi-arrow-right"></i> <a href="<?php print home_url(); ?>"><?php echo esc_html(get_theme_mod('tecnologytheme-link-setting')); ?></a></p>
        </div>
      </div>
    </div>
  </section>

<?php get_footer();?>