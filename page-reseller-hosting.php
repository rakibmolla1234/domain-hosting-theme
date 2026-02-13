<?php
/*
 * Template Name: Resseller Hosting
 */
get_header();?>
<?php
/*
*Template Name: Basic Hosting
*/
get_header();?>

<!--=====Hosting hero section start ====-->
<section id="hosting-hero-section">
   <div class="custom-container">
      <div class="content-area">
         <div class="heading">
            <h2><?php echo esc_html(get_theme_mod('technologytheme-rHost-title')); ?></h2>
            <p><?php echo esc_html(get_theme_mod('technologytheme-rHost-subtitle')); ?></p>
         </div>
         <div class="text-center">
           <label class="form-check-label me-2">Monthly</label>
           <div class="form-check form-switch d-inline-block">
               <input type="checkbox" class="form-check-input" id="pricing-toggle">
            </div>
           <label class="form-check-label ms-2">Yearly</label>
         </div>
      </div>
   </div>
</section>
<!--=====Hosting hero section End =======-->

<!--==== hosting Plans Section Start ====-->
<section id="hosting-plans">
   <div class="custom-container">
      <div class="row">
         <?php
            query_posts('post_type=reseller-plan&post_status=publish&posts_per_page=-1&order=ASC&paged'. get_query_var('post'));

            if(have_posts()):
               while(have_posts()):the_post();
            
            $monthly_usd_price = get_field('monthly_usd_price');
            $monthly_bdt_price = get_field('monthly_bdt_price');

            $yearly_bdt_price = get_field('yearly_bdt_price');
            $yearly_usd_price = get_field('yearly_usd_price');
            $features = get_field('feature_list');
            $button_text = get_field('button_text');
            $button_url = get_field('button_url');
         ?>
         <div class="col-md-6 col-lg-4 col-xl-3">
            <div class="card shadow">
               <div class="card-body">
                  <div class="card-header">
                     <h4 class="card-title"><?php the_title(); ?></h4>
                     <h5 class="price" 
                        data-usd-month="<?php echo esc_attr($monthly_usd_price); ?>" 
                        data-bdt-month="<?php echo esc_attr($monthly_bdt_price); ?>" 
                        data-usd-year="<?php echo esc_attr($yearly_usd_price); ?>" 
                        data-bdt-year="<?php echo esc_attr($yearly_bdt_price); ?>">
                        <span class="amount-symbol">৳</span><span class="price-amount"><?php echo esc_html($monthly_bdt_price);?></span><span class="billing-period">/Monthly</span>
                     </h5>
                  </div>
                  <?php
                     if($features):
                        $lines = explode("\n", $features);
                     echo '<ul>';
                     foreach($lines as $line) {
                        echo '<li><i class="bi bi-check-circle-fill"></i>' . esc_html($line) . '</li>';
                     }
                     echo'</ul>';
                  endif;
                  ?>
                  <a href="<?php echo esc_url($button_url); ?>" class="btn btn-primary"><?php echo esc_html($button_text); ?></a>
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
</section>          
<!--==== hosting Plans Section End ====-->

<!--==== cloudLinux Section start ====-->
<section id="cloudlinux" class="paddingTopBottom">
   <div class="custom-container">
      <div class="row">

         <div class="col-md-12 col-xl-4 fade-in">
            <?php dynamic_sidebar('cloudlinux1'); ?>
         </div>

         <div class="col-md-3 col-xl-2 fade-in">
            <div class="cloud-limits">
              <?php dynamic_sidebar('cloudlinux2'); ?> 
            </div>
         </div>

         <div class="col-md-3 col-xl-2 fade-in">
            <?php dynamic_sidebar('reseller-cloudlinux1')?>
         </div>

         <div class="col-md-3 col-xl-2 fade-in">
            <?php dynamic_sidebar('reseller-cloudlinux2')?>
         </div>

         <div class="col-md-3 col-xl-2 fade-in">
            <?php dynamic_sidebar('reseller-cloudlinux3')?>
         </div>

      </div>
   </div>
</section>
<!--==== cloudLinux Section Etart ====-->

<!--=shortcode hosting feature Section Start =-->
<?php dynamic_sidebar('hosting-features') ?>        
<!--==shortcode hosting feature Section End =-->

<!--==== why choose plan Section start ====-->
<section id="why-choose-plan" class="paddingTopBottom">
   <div class="custom-container">
      <div class="heading">
      <h2><?php echo esc_html(get_theme_mod('technologytheme-reseller-title'));?></h2>
      <p><?php echo esc_html(get_theme_mod('technologytheme-reseller-subtitle'));?></p>
      </div>
      <div class="why-choose-area">
         <div class="row">
            <div class="col-md-4">
               <div class="feature fade-in">
                  <?php dynamic_sidebar('reseller-whychoose');?>
               </div>
               <div class="feature fade-in">
                  <?php dynamic_sidebar('reseller-whychoose2');?>
               </div>
            </div>
            <div class="col-md-4">
               <div class="image-area h-100 fade-in">
                  <?php dynamic_sidebar('reseller-plan-image')?>
               </div>
            </div>
            <div class="col-md-4">
               <div class="feature fade-in">
                  <?php dynamic_sidebar('reseller-whychoose3');?>
               </div>
               <div class="feature fade-in">
                  <?php dynamic_sidebar('reseller-whychoose4');?>
               </div>
            </div>
         </div>
      </div>
   </div>
</section>
<!--==== why choose plan Section End ====-->

<!--========= faq Section Start ===========-->
<?php dynamic_sidebar('faq-section')?>
<!--========= faq Section end ===========-->

<!--========= CTA Section Start =========-->
<section id="cta-section" class="paddingTopBottom">
   <div class="custom-container">
      <div class="heading">
         <h2 class="fade-in"><?php echo esc_html(get_theme_mod('technologytheme-reseller-cta-title')); ?></h2>
         <p class="fade-in"><?php echo esc_html(get_theme_mod('technologytheme-reseller-cta-subtitle'));?></p>
      </div>
      <div class="cta-button fade-in">
         <a href="#hosting-hero-section" class="btn"><?php echo esc_html(get_theme_mod('technologytheme-cta-button'));?> <i class="bi bi-arrow-right-circle"></i></a>      
      </div>
   </div>
</section>
<!--========= CTA Section End ===========-->
<?php get_footer();?>