<?php get_header(); ?>
   <!--======== Hero Section Start ========-->
   <main id="hero-section" class="paddingTopBottom">
      <div class="custom-container">
         <div class="circle-background"></div>
         <div class="row">
            <div class="col-md-6 order2">
               <div class="hero-content h-100">
                  <?php $heroText = get_theme_mod('tecnologytheme-home-hero-heading'); 
                  if($heroText){
                     echo '<h2>' . wp_kses_post($heroText) . '</h2>';
                  }
                  ?>
                  <p><?php echo esc_html(get_theme_mod('tecnologytheme-home-hero-para')); ?></p>
                  <div class="button">
                     <a href=""><?php echo esc_html(get_theme_mod('tecnologytheme-hero-btn-text')); ?></a>
                  </div>
                  <div class="service-header">
                     <h3><?php echo esc_html(get_theme_mod('tecnologytheme-hero-service-heading')); ?></h3>
                  </div>
                  <div class="row">
                     <div class="col-md-4">
                        <div class="service-box">
                           <!-- Service Icon -->
                          <?php $service_icon1=get_theme_mod('tecnologytheme-hero-service1-icon');
                           if($service_icon1){
                              echo '<i>' . wp_kses_post($service_icon1) . '</i>';
                           }
                           ?>

                           <!-- Service Name -->
                           <?php $service1=get_theme_mod('tecnologytheme-hero-service1');
                           if($service1){
                              echo '<h4>' . wp_kses_post($service1) . '</h4>';
                           }
                           ?>
                        </div>
                     </div>
                     <div class="col-md-4">
                        <div class="service-box">
                           <?php $service_icon2=get_theme_mod('tecnologytheme-hero-service2-icon');
                           if($service_icon2){
                              echo '<i>' . wp_kses_post($service_icon2) . '</i>';
                           }
                           ?>

                           <?php $service2=get_theme_mod('tecnologytheme-hero-service2');
                           if($service2){
                              echo '<h4>' . wp_kses_post($service2) . '</h4>';
                           }
                           ?>
                        </div>
                     </div>
                     <div class="col-md-4">
                        <div class="service-box">
                            <!-- Service Icon -->
                          <?php $service_icon3=get_theme_mod('tecnologytheme-hero-service3-icon');
                           if($service_icon3){
                              echo '<i>' . wp_kses_post($service_icon3) . '</i>';
                           }
                           ?>
                           <!-- Service Name -->
                           <?php $service3=get_theme_mod('tecnologytheme-hero-service3');
                           if($service3){
                              echo '<h4>' . wp_kses_post($service3) . '</h4>';
                           }
                           ?>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <div class="col-md-6 order1">
               <div class="image-area">
                  <img src="<?php echo esc_attr(get_theme_mod('tecnologytheme-home-hero-img')); ?>" alt="hero-img">
               </div>
               <?php $cases=get_theme_mod('tecnologytheme-hero-cases-text');
               if($cases){
                  echo '<p class="cases">' . wp_kses_post($cases) . '</p>';
               }
               ?>
            </div>
         </div>
      </div>
   </main>
   <!--======== Hero Section End ========-->

   <!--======== Searcho Section Start ======== -->
   <div id="domain-search-section">
      <div class="custom-container">
         <div class="domain-content">
            <div class="heading-area">
            <h3><?php echo esc_html(get_theme_mod('tecnologytheme-heading-setting'));?></h3>
            </div>
            <?php dynamic_sidebar('domain-name'); ?>
         </div>
      </div>
   </div>
   <!--======== Search Section End ========-->


   <!--==== hosting Plans Section Start ====-->
   <?php
      $categories = [
         'web'=> 'Web Hosting',
         'reseller'=> 'Reseller Hosting',
         'vps'=> 'VPS Server',
         'email'=> 'Email Hosting',
      ];
   ?>
     <section id="hosting-plans">
       <div class="custom-container">
         <div class="heading">
            <h2><?php echo esc_html(get_theme_mod('tecnologytheme-hosting-plan-title')); ?></h2>
            <p><?php echo esc_html(get_theme_mod('tecnologytheme-hosting-subtitle')); ?></p>
         </div>
         <div class="tab-buttons">
            <?php $i=0; foreach ($categories as $key => $label): ?>
               <button class="tab-btn <?php if($i==0) echo 'active'; ?>" data-tab="<?php echo esc_attr( $key) ?>"><?php echo esc_html($label) ?></button>
            <?php $i++; endforeach;?>
         </div>
         <?php $i = 0; foreach($categories as $key => $label):?>
         <div class="tab-content-area <?php if($i==0) echo 'active'; ?>" id="tab-<?php echo esc_attr($key)?>">
            <div class="row">
               <?php
                  $args = [
                     'post_type'=>'hosting-plans',
                     'posts_per_page'=> -1,
                     'orderby'=> 'menu_order',
                     'order'=> 'ASC',
                     'meta_query' => [
                        [
                           'key'=> 'plan_category',
                           'value' => $key,
                           'compare'=> 'LIKE'
                        ]
                     ]
                  ];

                  $query = new WP_Query($args);
                  while($query->have_posts()) : $query->the_post();

                  $monthly_usd_price = get_field('monthly_usd_price');
                  $monthly_bdt_price = get_field('monthly_bdt_price');
                  $features = get_field('feature_list');
                  $button_text = get_field('button_text');
                  $button_url = get_field('button_url');
               ?>
               <div class="col-xl-4">
                  <div class="card shadow fade-in">
                     <div class="card-body">
                        <div class="card-header">
                        <h4 class="card-title"><?php the_title(); ?></h4>
                        <h5 class="price" data-usd-month="<?php echo esc_attr($monthly_usd_price); ?>" data-bdt-month="<?php echo esc_attr($monthly_bdt_price); ?>">
                           <span class="amount-symbol">৳</span><span class="price-amount"><?php echo esc_html($monthly_bdt_price) ?></span><span>/Monthly</span>
                        </h5>
                        </div>
                        <?php
                        if( $features):
                           $lines = explode("\n", $features);
                           echo '<ul>';
                           foreach($lines as $line) {
                              echo '<li><i class="bi bi-check-circle-fill"></i>' . esc_html($line) . '</li>';
                           }
                           echo '</ul>';
                        endif;
                        ?>
                        <a href="<?php echo esc_url($button_url); ?>" class="btn"><?php echo esc_html($button_text); ?></a>
                     </div>
                  </div>
               </div>

               <?php endwhile; wp_reset_postdata();?>
            </div>
         </div>
         <?php $i++; endforeach; ?>
       </div>           
     </section>          
   <!--==== hosting Plans Section End ====-->

   <!--==== features Section Start ========-->
   <section id="feature-section" class="paddingTopBottom">
      <div class="custom-container">
         <div class="heading">
            <h2><?php echo esc_html(get_theme_mod('tecnologytheme-features-title'));?></h2>
            <p><?php echo esc_html(get_theme_mod('tecnologytheme-features-subtitle'));?></p>
         </div>
         <div class="row">
            <?php
               query_posts('post_type=features&post_status=publish&posts_per_page=-1&order=ASC&paged='.get_query_var('post'));

               if(have_posts()):
                  while(have_posts()): the_post();
            ?>
            <div class="col-lg-6 col-md-6 fade-in">
               <div class="service-area">
                  <div class="thumbnail-area">
                     <?php echo the_post_thumbnail('features');?>
                  </div>
                  <div class="content">
                     <div id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                        <h5><?php the_title(); ?></h5>
                        <?php the_content(); ?>
                        <?php wp_link_pages( array(
                           'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'technologytheme' ),
                           'after'  => '</div>',
                        ) ); ?>
                     </div>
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
   <!--==== features Section End =========-->

   <!--==== why Choose Section Start =====-->
   <section id="why-chosse-us" class="paddingTopBottom">
      <div class="custom-container">
         <div class="heading">
            <h2><?php echo esc_html(get_theme_mod('technologytheme-whyus-title')); ?></h2>
            <p><?php echo esc_html(get_theme_mod('technologytheme-whyus-subtitle'));?></p>
         </div>
         <div class="row">
            <div class="col-lg-5">
            <img src="<?php echo esc_attr(get_theme_mod('tecnologytheme-whyus-image')); ?>" alt="whyus-img">
            </div>
            <div class="col-lg-7">
               <div class="row">
               <?php
                  query_posts('post_type=whyus&post_status=publish&posts_per_page=-1&order=ASC&paged='.get_query_var('post'));

                  if(have_posts()):
                     while(have_posts()) : the_post();
                  
                  $counter = get_field('whyus_counter');
                  $suffix = get_field('suffix');
                  ?>
                  <div class="col-md-6 fade-in">
                     <div class="whyus-service">
                        <div class="counter-area">
                           <h2 class="counter" data-target="<?php echo esc_attr($counter);?>" data-suffix="<?php echo esc_attr($suffix);?>">0</h2> 
                        </div>
                        <div class="description">
                           <div id="post-<?php the_ID(); ?>" <?php  post_class(); ?>>
                              <h5><?php the_title(); ?></h5>
                              <?php the_content(); ?>
                              <?php wp_link_pages( array(
                                 'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'technologytheme' ),
                                 'after'  => '</div>',
                              ) ); ?>
                           </div>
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
         </div>
      </div>
   </section>
   <!--==== why Choose Section End =======-->

   <!--=== testimonials Section Start ====-->
   <section id="testimonial-section" class="paddingTopBottom">
      <div class="custom-container">
         <div class="heading">
            <h2><?php echo esc_html(get_theme_mod('technologytheme-testimonials-title'));?></h2>
            <p><?php echo esc_html(get_theme_mod('technologytheme-testimonials-subtitle'));?></p>
         </div>
         <div class="testimonial-carousel owl-carousel owl-theme fade-in">
            <?php
              query_posts('post_type=testimonials&post_status=publish&posts_per_page=-1&order=ASC&paged='. get_query_var('post'));

              if(have_posts()):
               while(have_posts()) : the_post();

               $client = get_field('client_position');
               $image = get_field('client_photo');
               $rating = get_field('star_rating');
            ?>
            <div class="item text-center client-area">
               <div class="client-image">
                  <?php if ($image): ?>
                     <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($client);?>">
                  <?php endif; ?>
               </div>
               <div class="client-details">
                  <h5><?php echo the_title();?></h5>
                  <p class="client-postion"><?php echo esc_html($client);?></p>
                  <div class="the-content">
                     <div id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                        <?php the_content(); ?>
                        <?php wp_link_pages( array(
                           'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'technologytheme' ),
                           'after'  => '</div>',
                        ) ); ?>
                     </div>
                  </div>
                  <p class="rating">
                     <?php
                        for($i=1; $i<=5; $i++) {
                           echo $i <= $rating ? '★' : '☆';
                        }
                     ?>
                  </p>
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
   <!--==== testimonials Section End =====-->

   <!--======= FAQ Section Start =========-->
   <?php dynamic_sidebar('faq-section')?>
   <!--========= FAQ Section End =========-->

   <!--====== partner Section Start ========-->
   <section id="partner-section" class="paddingTopBottom">
      <div class="custom-container">
         <div class="heading">
            <h2><?php echo esc_html(get_theme_mod('technologytheme-partner-title')); ?></h2>
            <p><?php echo esc_html(get_theme_mod('technologytheme-partner-subtitle')); ?></p>
         </div>
         <div class="partner-area">
            <?php 
               query_posts('post_type=partner-logos&post_status=publish&post_per_page=-1&order=ASC&paged' . get_query_var('post'));

               if(have_posts()):
                  while(have_posts()) : the_post();
            ?> 
            <div class="partner-logos fade-in">
               <?php echo the_post_thumbnail(); ?>
            </div>
            <?php
               endwhile;
               endif;
               wp_reset_query();
            ?>         
         </div>    
      </div>
   </section>
   <!--========== partner Section End ==============-->

   
   <!--========= CTA Section Start =========-->
   <section id="cta-section" class="paddingTopBottom">
      <div class="custom-container">
         <div class="heading">
            <h2 class="fade-in"><?php echo esc_html(get_theme_mod('technologytheme-cta-title')); ?></h2>
            <p class="fade-in"><?php echo esc_html(get_theme_mod('technologytheme-cta-subtitle'));?></p>
         </div>
         <div class="cta-button fade-in">
            <a href="#hosting-plans" class="btn"><?php echo esc_html(get_theme_mod('technologytheme-cta-button'));?> <i class="bi bi-arrow-right-circle"></i></a>      
         </div>
      </div>
   </section>
   <!--========= CTA Section End ===========-->
   
<?php get_footer(); ?>