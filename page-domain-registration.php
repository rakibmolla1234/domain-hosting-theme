<?php
/*
 * Template Name : Domain Registration
 */
get_header(); ?>
<!--============hero section Start===========-->
<section id="hero-section">
   <div class="custom-container">
      <div class="hero-content">
         <div class="title-subtitle">
            <h2><?php echo esc_html( get_theme_mod('technologytheme-hero-title')); ?></h2>
            <p><?php echo esc_html(get_theme_mod('technologytheme-hero-subtitle')); ?></p>
         </div>
         <?php dynamic_sidebar('domain-name'); ?>
      </div>
   </div>
</section>
<!--============hero section End===========-->

<!--=======domain pricing section Start=====--> 
<section id="domain-price" class="paddingTopBottom">
   <div class="custom-container">
      <div class="heading">
         <h2><?php echo esc_html(get_theme_mod('technologytheme-price-title')); ?></h2>
         <p><?php echo esc_html(get_theme_mod('technologytheme-price-subtitle')); ?></p>
      </div>
       <div class="dmbox">
         <input class="form-controls w-75" id="search-box" placeholder="Search TLD ">        
       </div>         
         <script language="javascript" src="<?php echo esc_attr(get_theme_mod('technologttheme-domain-pricing-api')); ?>"></script>
   </div>
</section>
        
<!--=======domain pricing section End=======-->

<!--=====domain feature section Start======-->
<section id="feature-section" class="paddingTopBottom">
   <div class="custom-container">
      <div class="heading">
         <h2><?php echo esc_html(get_theme_mod('technologytheme-feature-title'));?></h2>
         <p><?php echo esc_html(get_theme_mod('technologytheme-feature-subtitle')); ?></p>
      </div>
      <div class="row">
         <?php
            query_posts('post_type=domain-features&post_status=publish&posts_per_page=-1&order=ASC&paged='.get_query_var('post'));

            if(have_posts()):
               while(have_posts()): the_post();
         ?>
         <div class="col-lg-6 col-md-6 fade-in">
            <div class="service-area">
               <div class="thumbnail-area">
                  <?php echo the_post_thumbnail('features');?>
               </div>
               <div class="content">
                  <h5><?php the_title(); ?></h5>
                  <?php the_content(); ?>
               </div>
            </div>
         </div>
         <?php
            endwhile;
            endif;
            wp_reset_query();
         ?>
      </div>               
      </div>
   </section>
<!--=====domain feature section End======-->

<!--===tips register domain section Start===-->
<section id="domain-regi-steps" class="paddingTopBottom">
   <div class="custom-container">
      <div class="heading">
         <h2><?php echo esc_html(get_theme_mod('technologytheme-steps-title'));?></h2>
         <p><?php echo esc_html(get_theme_mod('technologytheme-steps-subtitle'));?></p>
      </div>
      <div class="row">
         <div class="col-lg-6">
            <?php
            query_posts('post_type=how-d-register&post_status=publish&posts_per_page=-1&order=ASC&paged' . get_query_var('post'));

            if(have_posts()):
               while(have_posts()):the_post();

            $steps = get_field('steps');
            ?>
               <div class="steps-area fade-in">
                  <div class="steps">
                     <p><?php echo esc_html($steps); ?></p>
                  </div>
                  <div class="step-content">
                     <h5><?php echo the_title(); ?></h5>
                     <?php the_content(); ?>
               </div>
            </div>
            <?php
               endwhile;
               endif;
               wp_reset_query();
            ?>
         </div>
         <div class="col-lg-6">
            <div class="image-area">
               <img src="<?php echo esc_attr(get_theme_mod('domain-step-img')); ?>" alt="domain-step">
            </div>
         </div>
      </div>
   </div>
</section>
<!--===tips register domain section end ====-->

<!--===tips register domain section Start===-->
<section id="tips-regi-domain" class="paddingTopBottom">
   <div class="custom-container">
      <div class="heading">
         <h2><?php echo esc_html(get_theme_mod('technologytheme-tips-title')); ?></h2>
         <p><?php echo esc_html(get_theme_mod('technologytheme-tips-subtitle')); ?></p>
      </div>
      <div class="row">
         <?php
         query_posts('post_type=domain-tips&post_status=publish&posts_per_page=-1&order=ASC&paged' . get_query_var('post'));

         if(have_posts()):
            while(have_posts()):the_post();

         $icon = get_field('icon');
         ?>
         <div class="col-md-6 col-xl-3">
            <div class="tips fade-in shadow">
               <i class="<?php echo esc_attr($icon);?>"></i>
               <h3><?php echo the_title(); ?></h3>
               <?php the_content(); ?>
            </div>
         </div>
         <?php
            endwhile;
            endif;
            wp_reset_query();
         ?>   
      </div>
   </div>
</section>
<!--===tips register domain section end ====-->

<!--========= CTA Section Start =========-->
<section id="cta-section" class="paddingTopBottom">
   <div class="custom-container">
      <div class="heading">
         <h2 class="fade-in"><?php echo esc_html(get_theme_mod('technologytheme-cta-title'));?></h2>
         <p class="fade-in"><?php echo esc_html(get_theme_mod('technologytheme-cta-subtitle'));?></p>
      </div>
      <div class="cta-button fade-in">
         <a href="#hero-section" class="btn"><?php echo esc_html(get_theme_mod('technologytheme-cta-button'))?> <i class="bi bi-arrow-right-circle"></i></a>      
      </div>
   </div>
</section>
<!--========= CTA Section End ===========-->

<?php get_footer();?>