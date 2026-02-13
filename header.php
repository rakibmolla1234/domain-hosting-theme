<?php
/*
 * This template for displaying the header
*/
?>
<!DOCTYPE html>
<html lang="<?php language_attributes();?>" class="no-js">
<head>
   <meta charset="<?php bloginfo('charset'); ?>">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <?php wp_head(); ?>
</head>
<body id="top" <?php body_class(get_theme_mod('enable_preloder', false) ? 'has-preloader' : ''); ?>>
   <?php wp_body_open(); ?>

   <!-- ========Preloder Section Start======= -->
    <?php if(get_theme_mod('enable_preloder', false)) : ?>
    <section class="preloader" id="preloader">
      <div class="particles" id="particles"></div>

      <div class="logo-container">
         <div class="sppiniong-ring"></div>
         <div class="logo shadow" id="logo">
            <img src="<?php echo esc_url(get_theme_mod('tecnologytheme_pre_logo_setting')); ?>" alt="pre-logo">
         </div>
      </div>

      <div class="progress-container">
         <div class="progress-bar" id="progressBar"></div>
      </div>

      <div class="loading-text">
         Loading<span class="dots"></span>
      </div>
    </section>
   <?php endif; ?>
   <!-- ========Preloder Section End========= -->

   <!-- ========Header Section Start========= -->
   <header id="header-section">
      <div class="top-header-area">
         <div class="custom-container">
            <div class="row">
               <div class="col-lg-4">
                  <div class="social-icons-area">
                     <?php dynamic_sidebar('top-header-area') ?>
                  </div>
               </div>
               <div class="col-lg-8 col-12 col-md-12">
                  <div class="contact-area">
                     <p><i class="bi bi-telephone-fill"></i><?php echo esc_html(get_theme_mod('tecnologytheme_number_setting')); ?></p>
                     <p><i class="bi bi-chat-fill"></i> <?php echo esc_html(get_theme_mod('tecnologytheme_chat_setting')); ?></p>
                     <p><i class="bi bi-person-fill"></i> <?php echo esc_html(get_theme_mod('tecnologytheme_login_setting'));?></p>

                     <div class="duel-currency d-inline-block">
                        <label class="form-check-label me-2">BDT</label>
                           <div class="form-check form-switch d-inline-block">
                              <input type="checkbox" class="form-check-input" id="currencyToggle">
                           </div>
                        <label class="form-check-label ms-2">USD</label>
                  </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <div class="bottom-header-area">
         <div class="custom-container">
            <div class="row">
               <div class="col-lg-2 col-6">
                  <div class="logo-area">
                     <a href="<?php echo esc_url(home_url());?>"><img src="<?php echo esc_attr( get_theme_mod('tecnologytheme-logo-setting')); ?>" alt="logo"></a>
                  </div>
               </div>
               <div class="col-lg-8 col-6">
                  <div class="resposive-icon h-100">
                     <p><i class="bi bi-list"></i></p>
                  </div>
                  <div class="navigation-menu">
                     <div class="responsive-logo">
                        <a href="<?php echo esc_url(home_url());?>"><img src="<?php echo esc_attr(get_theme_mod('tecnologytheme-logo-setting')); ?>" alt="logo"></a>
                        <div class="close-navbar">
                           <i class="bi bi-x-lg"></i>
                        </div>
                     </div>
                     <?php wp_nav_menu(array('theme_location'=> 'main_menu', 'menu_class'=>'nav')); ?>
                     <?php dynamic_sidebar('responsive-social-icon'); ?>
                  </div>
               </div>
               <div class="col-lg-2">
                  <div class="client-area">
                     <p><a href="<?php echo esc_url(get_theme_mod('tecnologytheme-client-url-setting')); ?>"><?php echo esc_html(get_theme_mod('tecnologytheme-client-setting'));?></a></p>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </header>
   <!-- =========Header Section End========== -->

