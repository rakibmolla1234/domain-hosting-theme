<?php
/*
 *Template Name: Email Hosting 
 */
get_header();?>

<!--======= Hero Section Start ==========-->
<section id="vps-email-hero-section">
   <div class="custom-container">
      <div class="row">
         <div class="col-lg-6 hero-content">
            <div class="title">
               <h4><?php echo esc_html(get_theme_mod('technologytheme-email-title1')); ?></h4>
               <h2 class="type-text" data-text="<?php echo esc_attr(get_theme_mod('technologytheme-email-title2', 'Secure Email Hosting')); ?>"></h2>
            </div>
            <div class="paragraph">
               <p><?php echo esc_html(get_theme_mod('technologytheme-email-para'));?></p>
            </div>
            <div class="buttons">
               <a href="#hosting-plans" class="btn"><?php echo esc_html(get_theme_mod('technologytheme-email-button1'));?></a>
               <a href="" class="btn"><?php echo esc_html(get_theme_mod('technologytheme-email-button2'));?></a>
            </div>
         </div>
         <div class="col-lg-6 image-area">
            <img src="<?php echo esc_attr(get_theme_mod('technologytheme-email-image'));?>
            " alt="vps-img">
         </div>
      </div>
   </div>
</section>
<!--========= Hero Section End ==========-->
<!--==== hosting Plans Section Start ====-->
<section id="hosting-plans">
   <div class="custom-container">
      <div class="heading">
         <h2><?php echo esc_html(get_theme_mod('technologytheme-email-plan-title'));?></h2>
         <p><?php echo esc_html(get_theme_mod('technologytheme-email-plan-subtitle'));?></p>
      </div>
      <div class="switch-area">
         <label class="form-check-label me-2">Monthly</label>
         <div class="form-check form-switch d-inline-block">
            <input type="checkbox" class="form-check-input" id="pricing-toggle">
         </div>
         <label class="form-check-label ms-2">Yearly</label>
      </div>
      <div class="row">
         <?php
            query_posts('post_type=email-plan&post_status=publish&posts_per_page=-1&order=ASC&paged'. get_query_var('post'));

            if(have_posts()):
               while(have_posts()):the_post();
            
            $monthly_usd_price = get_field('monthly_usd_price');
            $monthly_bdt_price = get_field('monthly_bdt_price');

            $yearly_usd_price = get_field('yearly_usd_price');
            $yearly_bdt_price = get_field('yearly_bdt_price');
            $features = get_field('feature_list');
            $button_text = get_field('button_text');
            $button_url = get_field('button_url');
         ?>
         <div class="col-md-6 col-lg-4 col-xl-3">
            <div class="card shadow fade-in">
               <div class="card-body">
                  <div class="card-header">
                     <h4 class="card-title"><?php the_title(); ?></h4>
                     <h5 class="price" 
                        data-usd-month="<?php echo esc_attr($monthly_usd_price); ?>" 
                        data-bdt-month="<?php echo esc_attr($monthly_bdt_price); ?>" 
                        data-usd-year="<?php echo esc_attr($yearly_usd_price); ?>" 
                        data-bdt-year="<?php echo esc_attr($yearly_bdt_price); ?>">
                        <span class="amount-symbol">৳</span><span class="price-amount"><?php echo esc_html($monthly_bdt_price);?></span><spa class="billing-period">/Monthly</spa>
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

<!--=== features Plans Section Start ===-->
<section id="feature-section" class="paddingTopBottom">
   <div class="custom-container">
      <div class="heading">
         <h2><?php echo esc_html(get_theme_mod('technologytheme-email-fea-title'));?></h2>
         <p><?php echo esc_html( get_theme_mod('technologytheme-email-fea-subtitle'));?></p>
      </div>
      <div class="row">
         <?php
            query_posts('post_type=email-feature&post_status=publish&posts_per_page=-1&order=ASC&paged='.get_query_var('post'));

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
<!--=== features Plans Section End ===-->

<!--==== why choose plan Section start ====-->
<section id="why-choose-plan" class="paddingTopBottom">
   <div class="custom-container">
      <div class="heading">
      <h2><?php echo esc_html(get_theme_mod('technologytheme-why-email-title')); ?></h2>
      <p><?php echo esc_html(get_theme_mod('technologytheme-why-email-subtitle'));?></p>
      </div>
      <div class="why-choose-area">
         <div class="row">
            <div class="col-md-4">
               <div class="feature fade-in">
                  <?php dynamic_sidebar('why-email-hosting');?>
               </div>
               <div class="feature fade-in">
                  <?php dynamic_sidebar('why-email-hosting2');?>
               </div>
            </div>
            <div class="col-md-4">
               <div class="image-area h-100 fade-in">
                  <?php dynamic_sidebar('why-ch-email-image');?>
               </div>
            </div>
            <div class="col-md-4">
               <div class="feature fade-in">
                  <?php dynamic_sidebar('why-email-hosting3');?>
               </div>
               <div class="feature fade-in">
                  <?php dynamic_sidebar('why-email-hosting4');?>
               </div>
            </div>
         </div>
      </div>
   </div>
</section>
<!--==== why choose plan Section End ====-->

<!--========= CTA Section Start =========-->
<section id="cta-section" class="paddingTopBottom">
   <div class="custom-container">
      <div class="heading">
         <h2 class="fade-in"><?php echo esc_html(get_theme_mod('technologytheme-email-CTA-title')); ?></h2>
         <p class="fade-in"><?php echo esc_html(get_theme_mod('technologytheme-email-CTA-subtitle'));?></p>
      </div>
      <div class="cta-button fade-in">
         <a href="#hosting-plans" class="btn"><?php echo esc_html(get_theme_mod('technologytheme-cta-button'));?> <i class="bi bi-arrow-right-circle"></i></a>      
      </div>
   </div>
</section>
<!--========= CTA Section End ===========-->


<?php get_footer();?>