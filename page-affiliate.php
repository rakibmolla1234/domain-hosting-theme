<?php
/*
 * Template Name: Affiliate
 */
get_header()?>
<!--=====affiliate hero section start ====-->
<section id="vps-email-hero-section">
   <div class="custom-container">
      <div class="row">
         <div class="col-lg-6 hero-content">
            <div class="title">
               <h4><?php echo esc_html(get_theme_mod('affiliate-hero-title1')); ?></h4>
               <h2 class="type-text" data-text="<?php echo esc_attr(get_theme_mod('affiliate-hero-title2', 'Earn Money by Promoting Us')); ?>"></h2>
            </div>
            <div class="paragraph">
               <p><?php echo esc_html(get_theme_mod('affiliate-hero-para'));?></p>
            </div>
            <div class="buttons">
               <a href="" class="btn"><?php echo esc_html(get_theme_mod('affiliate-hero-btn'));?></a>
            </div>
         </div>
         <div class="col-lg-6 image-area">
            <img src="<?php echo esc_attr(get_theme_mod('affiliate-hero-img'));?>
            " alt="vps-img">
         </div>
      </div>
   </div>
</section>
<!--=====affiliate hero section End=======-->

<!--====affiliate works section start=====-->
<section id="works-system" class="paddingTopBottom">
   <div class="custom-container">
      <div class="heading">
         <h2><?php echo esc_html(get_theme_mod('technologytheme-works-title')); ?></h2>
         <p><?php echo esc_html(get_theme_mod('technologytheme-works-subtitle')); ?></p>
      </div>
      <div class="works-system-cintent">
         <div class="row">
            <?php 
               query_posts('post_type=work-system&post_status=publish&posts_per_page=-1&order=ASC&paged' . get_query_var('post'));

               if(have_posts()):
                  while (have_posts()) : the_post();

               $iconClass = get_field('icon_class');
            ?>
            <div class="col-md-6 col-xl-3">
               <div class="step-box shadow fade-in">
                  <div class="icon">
                     <i class="bi <?php echo esc_attr($iconClass);?>"></i>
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
               wp_reset_postdata();
            ?>
         </div>
      </div>
   </div>
</section>
<!--====affiliate works section end=======-->

<!--=== Benefits Section Start ===-->
<section id="feature-section" class="paddingTopBottom">
   <div class="custom-container">
      <div class="heading">
         <h2><?php echo esc_html(get_theme_mod('technologytheme-benefits-title')); ?></h2>
         <p><?php echo esc_html(get_theme_mod('technologytheme-benefits-subtitle'));?></p>
      </div>
      <div class="row">
         <?php
            query_posts('post_type=benefits&post_status=publish&posts_per_page=-1&order=ASC&paged='.get_query_var('post'));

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
<!--=== Benefits Plans Section End ===-->

<!--= Affiliate comission Section Start =-->
<section id="commission" class="paddingTopBottom">
   <div class="custom-container">
      <div class="row">
         <div class="col-md-6 fade-in">
            <div class="heading">
               <h2>Affiliate Commission</h2>
            </div>
            <div class="commi-area">
               <?php dynamic_sidebar('affilliate-commission'); ?>
            </div>
         </div>
         <div class="col-md-6">
            <div class="commi-img w-100 h-100 fade-in">
               <?php dynamic_sidebar('commission-image'); ?>
            </div>
         </div>
      </div>
   </div>
</section>
<!--= Affiliate comission Section End ===-->

<!--==== Affiliate FAQ Section Start ====-->
<section id="faq-section" class="paddingTopBottom">
   <div class="custom-container">
      <div class="heading">
         <h2><?php echo esc_html(get_theme_mod('Affiliate-faq-title')); ?></h2>
         <p><?php echo esc_html(get_theme_mod('Affiliate-faq-subtitle')); ?></p>
      </div>
      <div class="faq-area">
         <?php
            query_posts('post_type=affiliate-faq&post_status=publish&posts_per_page=-1&order=ASC&paged'.get_query_var('post'));

            if(have_posts()):
               while(have_posts()) : the_post();
         ?>
         <div class="faq-items fade-in">
            <h5 class="faq-question"><?php echo the_title();?> <i class="bi bi-plus"></i></h5>
            <div class="faq-answer">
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
<!--==== Affiliate FAQ Section end ======-->
<?php get_footer()?>