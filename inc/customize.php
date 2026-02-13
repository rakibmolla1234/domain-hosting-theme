<?php
function tecnologytheme_customize($wp_customize){
   /*======== Preloder Logo Customize Start ==========*/
     $wp_customize->add_section('tecnologytheme_pre_logo_customaize', array(
      'title'=>__('Preloder Logo Customize & Preloder On Off Control', 'technologytheme'),
      'description'=> 'If you Interested to change and update your Preloader Logo Customize , you can do it here',
      'priority'=> 30,
   ));

   $wp_customize->add_setting('enable_preloder', array(
      'default' => false,
      'transport'=> 'refresh',
      'sanitize_callback' => 'wp_validate_boolean',
   ));

   $wp_customize->add_control('enable_preloder', array(
      'label'=>'Enable Preloder',
      'section'=> 'tecnologytheme_pre_logo_customaize',
      'settings'=> 'enable_preloder',
      'type' => 'checkbox',
   ));

   $wp_customize->add_setting('tecnologytheme_pre_logo_settings', array(
      'default'=> get_template_directory_uri() .'/img/logo.png',
      'sanitize_callback' => 'esc_url',
   ));

   $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize,'tecnologytheme_pre_logo_settings', array(
      'label'=> 'Preloder Logo Customize',
      'section'=> 'tecnologytheme_pre_logo_customaize',
      'settings'=> 'tecnologytheme_pre_logo_settings',
   )));
   /*======== Preloder Logo Customize End ============*/

   /*======== Header Content Customize Start ==========*/
   //top header area text customize start
    $wp_customize->add_section('tecnologytheme_header_customaize', array(
      'title'=>__('Header Area Customize', 'technologytheme'),
      'description'=> 'If you Interested to change and update your header Content , you can do it here',
   ));

   $wp_customize->add_setting('tecnologytheme_number_settings', array(
      'default'=> '+240-3355-2231',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('tecnologytheme_number_settings', array(
      'label'=> 'Contact Number Customize',
      'section'=> 'tecnologytheme_header_customaize',
      'settings'=> 'tecnologytheme_number_settings',
   ));


   $wp_customize->add_setting('tecnologytheme_chat_settings', array(
      'default'=> 'Live Chat',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('tecnologytheme_chat_settings', array(
      'label'=> 'Chat Text Customize',
      'section'=> 'tecnologytheme_header_customaize',
      'settings'=> 'tecnologytheme_chat_settings',
   ));


   $wp_customize->add_setting('tecnologytheme_login_settings', array(
      'default'=> 'Login',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('tecnologytheme_login_settings', array(
      'label'=> 'Login Text Customize',
      'section'=> 'tecnologytheme_header_customaize',
      'settings'=> 'tecnologytheme_login_settings',
   ));

   //customize client area button text
   $wp_customize->add_setting('tecnologytheme-client-settings', array(
      'default'=> 'Client Area',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('tecnologytheme-client-settings', array(
      'label'=>'Customize Client Area Text',
      'settings'=> 'tecnologytheme-client-settings',
      'section'=> 'tecnologytheme_header_customaize'
   ));

   //customize client area button Url
   $wp_customize->add_setting('tecnologytheme-client-url-settings', array(
      'default'=> 'https://self.genvps.com/index.php?rp=/login',
      'sanitize_callback' => 'esc_url_raw',
   ));

   $wp_customize->add_control('tecnologytheme-client-url-settings', array(
      'label'=>'Changing Client Area URL',
      'settings'=> 'tecnologytheme-client-url-settings',
      'section'=> 'tecnologytheme_header_customaize'
   ));
   /*======== Header Content Customize Start ==========*/

   /*======== Homepage Content Customize Start ========*/
   $wp_customize->add_section('tecnologytheme_home_customaize', array(
      'title'=>__('Homepage Customize', 'technologytheme'),
      'description'=> 'If you Interested to change and update your homepage Content , you can do it here',
   ));

   //Customize Hero area Heading
   $wp_customize->add_setting('tecnologytheme-home-hero-heading', array(
      'default'=> '<span>Powerful</span> Web Hosting for Your <span>Website</span>',
      'sanitize_callback' => 'wp_kses_post',
   ));

   $wp_customize->add_control('tecnologytheme-home-hero-heading', array(
      'label'=>'Change Hero Heading',
      'description'=>__('শব্দ পরিবর্তন করুন, কিন্তু span ট্যাগ অক্ষত রাখুন — এটি ডিজাইন বজায় রাখতে সাহায্য করে।', 'technologytheme'),
      'settings'=> 'tecnologytheme-home-hero-heading',
      'section'=> 'tecnologytheme_home_customaize',
      'type'=>'textarea',
   ));

   //Customize Hero area Paragraph
   $wp_customize->add_setting('tecnologytheme-home-hero-para', array(
      'default'=> 'Launch your website with blazing fast, ultra-secure, and budget-friendly Web hosting – trusted by professionals worldwide.',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('tecnologytheme-home-hero-para', array(
      'label'=>'Change Hero Paragraph',
      'settings'=> 'tecnologytheme-home-hero-para',
      'section'=> 'tecnologytheme_home_customaize',
   ));

   //Customize Hero area Button Text
   $wp_customize->add_setting('tecnologytheme-hero-btn-text', array(
      'default'=> 'View Hosting Plans',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('tecnologytheme-hero-btn-text', array(
      'label'=>'Change Hero Button Text',
      'settings'=> 'tecnologytheme-hero-btn-text',
      'section'=> 'tecnologytheme_home_customaize',
   ));

   //Customize Hero area service heading
   $wp_customize->add_setting('tecnologytheme-hero-service-heading', array(
      'default'=> 'Our Service:',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('tecnologytheme-hero-service-heading', array(
      'label'=>'Change Hero Service Heading',
      'settings'=> 'tecnologytheme-hero-service-heading',
      'section'=> 'tecnologytheme_home_customaize',
   ));
   

   //Customize Hero area service1
   $wp_customize->add_setting('tecnologytheme-hero-service1', array(
      'default'=> 'it <br> Solutions',
      'sanitize_callback' => 'wp_kses_post',
   ));

   $wp_customize->add_control('tecnologytheme-hero-service1', array(
      'label'=>'Change Service 1',
      'description'=>__('শব্দ পরিবর্তন করুন, কিন্তু br ট্যাগ অক্ষত রাখুন — এটি ডিজাইন বজায় রাখতে সাহায্য করে।', 'technologytheme'),
      'settings'=> 'tecnologytheme-hero-service1',
      'section'=> 'tecnologytheme_home_customaize',
      'type'=>'textarea',
   ));

   
   //Customize Hero area service Icon 1
   $wp_customize->add_setting('tecnologytheme-hero-service1-icon', array(
      'default'=> '<i class="bi bi-cpu"></i>',
      'sanitize_callback' => 'wp_kses_post',
   ));

   $wp_customize->add_control('tecnologytheme-hero-service1-icon', array(
      'label'=>'Change Service 1 Icon',
      'description'=>__('Bootstrap Icon পরিবর্তন করুন', 'technologytheme'),
      'settings'=> 'tecnologytheme-hero-service1-icon',
      'section'=> 'tecnologytheme_home_customaize',
      'type'=>'textarea',
   ));

   //Customize Hero area service2
   $wp_customize->add_setting('tecnologytheme-hero-service2', array(
      'default'=> 'Web <br> Development',
      'sanitize_callback' => 'wp_kses_post',
   ));

   $wp_customize->add_control('tecnologytheme-hero-service2', array(
      'label'=>'Change Service 2',
      'description'=>__('শব্দ পরিবর্তন করুন, কিন্তু br ট্যাগ অক্ষত রাখুন — এটি ডিজাইন বজায় রাখতে সাহায্য করে।', 'technologytheme'),
      'settings'=> 'tecnologytheme-hero-service2',
      'section'=> 'tecnologytheme_home_customaize',
      'type'=>'textarea',
   ));

   
   //Customize Hero area service Icon 2
   $wp_customize->add_setting('tecnologytheme-hero-service2-icon', array(
      'default'=> '<i class="bi bi-code-slash"></i>',
      'sanitize_callback' => 'wp_kses_post',
   ));

   $wp_customize->add_control('tecnologytheme-hero-service2-icon', array(
      'label'=>'Change Service 2 Icon',
      'description'=>__('Bootstrap Icon পরিবর্তন করুন', 'technologytheme'),
      'settings'=> 'tecnologytheme-hero-service2-icon',
      'section'=> 'tecnologytheme_home_customaize',
      'type'=>'textarea',
   ));

   //Customize Hero area service3
   $wp_customize->add_setting('tecnologytheme-hero-service3', array(
      'default'=> 'Graphic <br> Design',
      'sanitize_callback' => 'wp_kses_post',
   ));

   $wp_customize->add_control('tecnologytheme-hero-service3', array(
      'label'=>'Change Service 3',
      'description'=>__('শব্দ পরিবর্তন করুন, কিন্তু br ট্যাগ অক্ষত রাখুন — এটি ডিজাইন বজায় রাখতে সাহায্য করে।', 'technologytheme'),
      'settings'=> 'tecnologytheme-hero-service3',
      'section'=> 'tecnologytheme_home_customaize',
      'type'=>'textarea',
   ));

   
   
   //Customize Hero area service Icon 3
   $wp_customize->add_setting('tecnologytheme-hero-service3-icon', array(
      'default'=> '<i class="bi bi-palette"></i>',
      'sanitize_callback' => 'wp_kses_post',
   ));

   $wp_customize->add_control('tecnologytheme-hero-service3-icon', array(
      'label'=>'Change Service 3 Icon',
      'description'=>__('Bootstrap Icon পরিবর্তন করুন', 'technologytheme'),
      'settings'=> 'tecnologytheme-hero-service3-icon',
      'section'=> 'tecnologytheme_home_customaize',
      'type'=>'textarea',
   ));

   //Customize Hero area cases text
   $wp_customize->add_setting('tecnologytheme-hero-cases-text', array(
      'default'=> '<i class="bi bi-cup"></i> 1000+ cases solved <br> with satisfaction',
      'sanitize_callback' => 'wp_kses_post',
   ));

   $wp_customize->add_control('tecnologytheme-hero-cases-text', array(
      'label'=>'Change Cases Text',
      'description'=>__('শব্দ পরিবর্তন করুন, কিন্তু br এবং i ট্যাগ অক্ষত রাখুন — এটি ডিজাইন বজায় রাখতে সাহায্য করে।', 'technologytheme'),
      'settings'=> 'tecnologytheme-hero-cases-text',
      'section'=> 'tecnologytheme_home_customaize',
      'type'=>'textarea',
   ));
   
   //Customize domain search section Heading
   $wp_customize->add_setting('tecnologytheme-heading-settings', array(
      'default'=> 'Search your perfect domain here',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('tecnologytheme-heading-settings', array(
      'label'=>'Change Domain heading Text',
      'settings'=> 'tecnologytheme-heading-settings',
      'section'=> 'tecnologytheme_home_customaize'
   ));

   //Hosting section title and sub title
   $wp_customize->add_setting('tecnologytheme-hosting-plan-title', array(
      'default'=> 'Choose Your Hosting Plans',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('tecnologytheme-hosting-plan-title', array(
      'label'=>'Customize Hosting plan title',
      'settings'=> 'tecnologytheme-hosting-plan-title',
      'section'=> 'tecnologytheme_home_customaize',
   ));

   $wp_customize->add_setting('tecnologytheme-hosting-subtitle', array(
      'default'=> 'Lorem ipsum dolor, sit amet consectetur adipisicing elit.Commodi, sapiente.
      Lorem ipsum dolor sit amet.',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('tecnologytheme-hosting-subtitle', array(
      'label'=>'Customize Hosting plan sub title',
      'settings'=> 'tecnologytheme-hosting-subtitle',
      'section'=> 'tecnologytheme_home_customaize',
   ));


   //features section title and sub title
   $wp_customize->add_setting('tecnologytheme-features-title', array(
      'default'=> 'Your Website Deserves The Best Hosting',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('tecnologytheme-features-title', array(
      'label'=>'Customize features section title',
      'settings'=> 'tecnologytheme-features-title',
      'section'=> 'tecnologytheme_home_customaize',
   ));

   $wp_customize->add_setting('tecnologytheme-features-subtitle', array(
      'default'=> 'From personal blogs to enterprise-level websites — we’ve got you covered.',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('tecnologytheme-features-subtitle', array(
      'label'=>'Customize features section subtitle',
      'settings'=> 'tecnologytheme-features-subtitle',
      'section'=> 'tecnologytheme_home_customaize',
   ));

   //Whyus section title, subtitle
   $wp_customize->add_setting('technologytheme-whyus-title', array(
      'default'=> 'Why Choose Us for Our Hosting Needs',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-whyus-title', array(
      'label'=>'Customize whyus section title',
      'settings'=> 'technologytheme-whyus-title',
      'section'=> 'tecnologytheme_home_customaize',
   ));

   $wp_customize->add_setting('technologytheme-whyus-subtitle', array(
      'default'=> 'Powerful hosting, reliable uptime and world-class support—delivered consistently.',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-whyus-subtitle', array(
      'label'=>'Customize whyus section subtitle',
      'settings'=> 'technologytheme-whyus-subtitle',
      'section'=> 'tecnologytheme_home_customaize',
   ));


   //testimonils section title, subtitle
   $wp_customize->add_setting('technologytheme-testimonials-title', array(
      'default'=> 'What Our Clients Say',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-testimonials-title', array(
      'label'=>'testimonials section title Customize',
      'settings'=> 'technologytheme-testimonials-title',
      'section'=> 'tecnologytheme_home_customaize',
   ));

   $wp_customize->add_setting('technologytheme-testimonials-subtitle', array(
      'default'=> 'Our happy clients love our service and support, and their feedback inspires us to continue delivering excellence every day.',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-testimonials-subtitle', array(
      'label'=>'testimonials section subtitle',
      'settings'=> 'technologytheme-testimonials-subtitle',
      'section'=> 'tecnologytheme_home_customaize',
   ));


   //FAQ section title, subtitle
   $wp_customize->add_setting('technologytheme-faq-title', array(
      'default'=> 'Your Questions, Answered',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-faq-title', array(
      'label'=>'FAQ section title Customize',
      'settings'=> 'technologytheme-faq-title',
      'section'=> 'tecnologytheme_home_customaize',
   ));

   $wp_customize->add_setting('technologytheme-faq-subtitle', array(
      'default'=> 'Browse through our frequently asked questions to learn more about our services and support. ',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-faq-subtitle', array(
      'label'=>'FAQ section subtitle Customize',
      'settings'=> 'technologytheme-faq-subtitle',
      'section'=> 'tecnologytheme_home_customaize',
   ));

   //FAQ section accordion heading sub heading  customize
   $wp_customize->add_setting('faq-details-h5', array(
      'default'=> 'Frequently Asked Questions (FAQ)',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('faq-details-h5', array(
      'label'=>'FAQ Primary color heading customize',
      'settings'=> 'faq-details-h5',
      'section'=> 'tecnologytheme_home_customaize',
   ));

   $wp_customize->add_setting('faq-details-p', array(
      'default'=> 'This section contains answers to the questions we are frequently asked by our customers.<br> If you don’t find the answer here, our support team is always ready to help! no tention.',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('faq-details-p', array(
      'label'=>'faq paragraph text Customize',
      'settings'=> 'faq-details-p',
      'section'=> 'tecnologytheme_home_customaize',
   ));

   //Cta section title, subtitle, button customization

   // CTA title
   $wp_customize->add_setting('technologytheme-cta-title', array(
      'default'=> 'Ready to Get Started?',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-cta-title', array(
      'label'=>'Cta Title customize',
      'settings'=> 'technologytheme-cta-title',
      'section'=> 'tecnologytheme_home_customaize',
   ));


   // CTA Subtitle
   $wp_customize->add_setting('technologytheme-cta-subtitle', array(
      'default'=> 'Find and register the perfect domain name for your business in seconds. Our domain & hosting Fast, reliable, and affordable domain services!',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-cta-subtitle', array(
      'label'=>'Cta subtitle customize',
      'settings'=> 'technologytheme-cta-subtitle',
      'section'=> 'tecnologytheme_home_customaize',
   ));

   // CTA button customize
   $wp_customize->add_setting('technologytheme-cta-button', array(
      'default'=> 'Get Started Now',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-cta-button', array(
      'label'=>'Cta Button customize',
      'settings'=> 'technologytheme-cta-button',
      'section'=> 'tecnologytheme_home_customaize',
   ));

   //Partner section title, subtitle customization

   $wp_customize->add_setting('technologytheme-partner-title', array(
      'default'=> 'Our Trusted Partners',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-partner-title', array(
      'label'=>'partner logos Title customize',
      'settings'=> 'technologytheme-partner-title',
      'section'=> 'tecnologytheme_home_customaize',
   ));


   $wp_customize->add_setting('technologytheme-partner-subtitle', array(
      'default'=> 'We are proud to be trusted by industry-leading companies',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-partner-subtitle', array(
      'label'=>'Partner Logos subtitle customize',
      'settings'=> 'technologytheme-partner-subtitle',
      'section'=> 'tecnologytheme_home_customaize',
   ));
   /*======== Homepage Content Customize End ========*/

   /*======= Logo & image Customization Start =======*/
   $wp_customize->add_section('tecnologytheme-logo-section', array(
      'title'=>__('Logo and image Customize', 'technologytheme'),
      'description'=> 'If you interested to change and update your logo and image, you can do it here',
   ));

   //Logo Customize
   $wp_customize->add_setting('tecnologytheme-logo-settings', array(
      'default'=> get_template_directory_uri() .'/img/logo.png',
      'sanitize_callback' => 'esc_url',
   ));

   $wp_customize->add_control(new WP_Customize_image_control($wp_customize,'tecnologytheme-logo-settings', array(
      'label'=>'Logo Upload',
      'settings'=> 'tecnologytheme-logo-settings',
      'section'=> 'tecnologytheme-logo-section'
   )));

   //Homepage Hero Image Customize
   $wp_customize->add_setting('tecnologytheme-home-hero-img', array(
      'default'=> get_template_directory_uri() .'/img/home-hero.png',
      'sanitize_callback' => 'esc_url',
   ));

   $wp_customize->add_control(new WP_Customize_image_control($wp_customize,'tecnologytheme-home-hero-img', array(
      'label'=>'Home Hero Img Upload',
      'settings'=> 'tecnologytheme-home-hero-img',
      'section'=> 'tecnologytheme-logo-section'
   )));


   // why as section  image customization
   $wp_customize->add_setting('tecnologytheme-whyus-image', array(
      'default'=> get_template_directory_uri() .'/img/whyus-img.png',
      'sanitize_callback' => 'esc_url',

   ));

   $wp_customize->add_control(new WP_Customize_image_control($wp_customize,'tecnologytheme-whyus-image', array(
      'label'=>'Whyus image Upload',
      'settings'=> 'tecnologytheme-whyus-image',
      'section'=> 'tecnologytheme-logo-section'
   )));


   // footer background image customization
   $wp_customize->add_setting('tecnologytheme-footer-image', array(
      'default'=> get_template_directory_uri() .'/img/footer-bg.png',
      'sanitize_callback' => 'esc_url',
   ));

   $wp_customize->add_control(new WP_Customize_Image_control($wp_customize,'tecnologytheme-footer-image', array(
      'label'=>'footer background image Upload',
      'settings'=> 'tecnologytheme-footer-image',
      'section'=> 'tecnologytheme-logo-section'
   )));

   // domain page hero background image customization
   $wp_customize->add_setting('domain-page-hero-bg', array(
      'default'=> get_template_directory_uri() .'/img/domain-hero-bg.png',
      'sanitize_callback' => 'esc_url',
   ));

   $wp_customize->add_control(new WP_Customize_Image_control($wp_customize,'domain-page-hero-bg', array(
      'label'=>'domin page hero bg image Upload',
      'settings'=> 'domain-page-hero-bg',
      'section'=> 'tecnologytheme-logo-section'
   )));

   // domain page steps section image customization
   $wp_customize->add_setting('domain-step-img', array(
      'default'=> get_template_directory_uri() .'/img/domain-step-img.png',
      'sanitize_callback' => 'esc_url',
   ));

   $wp_customize->add_control(new WP_Customize_Image_control($wp_customize,'domain-step-img', array(
      'label'=>'Domin Steps image Upload',
      'settings'=> 'domain-step-img',
      'section'=> 'tecnologytheme-logo-section'
   )));


   // Basic hosting page hero background image customization
   $wp_customize->add_setting('hosting-hero-bg', array(
      'default'=> get_template_directory_uri() .'/img/hosting-bg.jpg',
      'sanitize_callback' => 'esc_url',
   ));

   $wp_customize->add_control(new WP_Customize_Image_control($wp_customize,'hosting-hero-bg', array(
      'label'=>'Basic Hosting Hero BG Upload',
      'settings'=> 'hosting-hero-bg',
      'section'=> 'tecnologytheme-logo-section'
   )));


   // Premium hosting page hero background image customization
   $wp_customize->add_setting('pre-hosting-hero-bg', array(
      'default'=> get_template_directory_uri() .'/img/premium-host-hero.jpg',
      'sanitize_callback' => 'esc_url',
   ));

   $wp_customize->add_control(new WP_Customize_Image_control($wp_customize,'pre-hosting-hero-bg', array(
      'label'=>'Premium Hosting Hero BG Upload',
      'settings'=> 'pre-hosting-hero-bg',
      'section'=> 'tecnologytheme-logo-section'
   )));


   // Reseller hosting page hero background image customization
   $wp_customize->add_setting('resse-hosting-hero-bg', array(
      'default'=> get_template_directory_uri() .'/img/resseller-host-hero-bg.jpg',
      'sanitize_callback' => 'esc_url',
   ));

   $wp_customize->add_control(new WP_Customize_Image_control($wp_customize,'resse-hosting-hero-bg', array(
      'label'=>'Reseller Hosting Hero BG Upload',
      'settings'=> 'resse-hosting-hero-bg',
      'section'=> 'tecnologytheme-logo-section'
   )));

   //vps hero section image Customize
   $wp_customize->add_setting('technologytheme-vps-image', array(
      'default'=> get_template_directory_uri().'/img/VPS-Server-hero.png',
      'sanitize_callback' => 'esc_url',
   ));

   $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize,'technologytheme-vps-image', array(
      'label'=>'Vps Hero Image Customize',
      'section'=>'tecnologytheme-logo-section',
      'settings'=>'technologytheme-vps-image'
   )));

   //Email Page  hero image Customize
   $wp_customize->add_setting('technologytheme-email-image', array(
      'default'=> get_template_directory_uri().'/img/emil-hero-img.png',
      'sanitize_callback' => 'esc_url',
   ));

   $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize,'technologytheme-email-image', array(
      'label'=>'Email Hero Image Customize',
      'section'=>'tecnologytheme-logo-section',
      'settings'=>'technologytheme-email-image'
   )));

   /*Affiliate page hero section Image Customize*/
   $wp_customize->add_setting('affiliate-hero-img', array(
      'default'=> get_template_directory_uri() .'/img/affi-hero-img.png',
      'sanitize_callback' => 'esc_url',
   ));

   $wp_customize->add_control(new WP_Customize_image_control($wp_customize,'affiliate-hero-img', array(
      'label'=>'affiliate hero img Upload',
      'settings'=> 'affiliate-hero-img',
      'section'=> 'tecnologytheme-logo-section'
   )));
   /*======= Logo & image Customization End =======*/


   /*=== domain registration Page Customization Start===*/
   $wp_customize->add_Section('technologytheme-domain-regi', array(
      'title'=> __('Domain Registration Page Customize','technologytheme'),
      'description'=>'If you interested change and update your Domain Registration page content, You Can do it Here',
   ));

    //Domain Checker URL Control Start
   $wp_customize->add_setting('technologttheme-domain-cecker-url', array(
      'default'=> 'https://self.genvps.com/domainchecker.php',
      'sanitize_callback' => 'esc_url',
   ));

   $wp_customize->add_control('technologttheme-domain-cecker-url', array(
      'label'=> 'Changing Search Input Domain Checker URL',
      'section'=> 'technologytheme-domain-regi',
      'settings'=> 'technologttheme-domain-cecker-url',
   ));


   //Domain Pricing API Start
   $wp_customize->add_setting('technologttheme-domain-pricing-api', array(
      'default'=> 'https://self.genvps.com/feeds/domainpricing.php?currency=2',
      'sanitize_callback' => 'esc_url',
   ));

   $wp_customize->add_control('technologttheme-domain-pricing-api', array(
      'label'=> 'Changing Domain Pricing API',
      'section'=> 'technologytheme-domain-regi',
      'settings'=> 'technologttheme-domain-pricing-api',
   ));

   // domain registration hero title, sub title customize
   $wp_customize->add_setting('technologytheme-hero-title', array(
      'default'=> 'Find Your Perfect Domain Name',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-hero-title', array(
      'label'=>'Domain Hero Title customize',
      'settings'=> 'technologytheme-hero-title',
      'section'=> 'technologytheme-domain-regi',
   ));

   $wp_customize->add_setting('technologytheme-hero-subtitle', array(
      'default'=> 'Search your domain below and get online in minutes',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-hero-subtitle', array(
      'label'=>'Domain Hero Subtitle Customize',
      'settings'=> 'technologytheme-hero-subtitle',
      'section'=> 'technologytheme-domain-regi',
   ));

   // domain price section title, sub title customize
   $wp_customize->add_setting('technologytheme-price-title', array(
      'default'=> 'Popular Domain Prices',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-price-title', array(
      'label'=>'Domain Price Title customize',
      'settings'=> 'technologytheme-price-title',
      'section'=> 'technologytheme-domain-regi',
   ));

   $wp_customize->add_setting('technologytheme-price-subtitle', array(
      'default'=> 'Choose from top-level domains at great prices.',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-price-subtitle', array(
      'label'=>'Domain Price Subtitle customize',
      'settings'=> 'technologytheme-price-subtitle',
      'section'=> 'technologytheme-domain-regi',
   ));

   // domain features secion title, sub title customize
   $wp_customize->add_setting('technologytheme-feature-title', array(
      'default'=> 'Powerful Domain Features Included',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-feature-title', array(
      'label'=>'Domain Feature Title Customize',
      'settings'=> 'technologytheme-feature-title',
      'section'=> 'technologytheme-domain-regi',
   ));

   $wp_customize->add_setting('technologytheme-feature-subtitle', array(
      'default'=> 'Get more than just a name — enjoy complete control, privacy, and performance with every domain you register.',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-feature-subtitle', array(
      'label'=>'Domain Feature Subtitle Customize',
      'settings'=> 'technologytheme-feature-subtitle',
      'section'=> 'technologytheme-domain-regi',
   ));

   // domain steps secion title, sub title customize
   $wp_customize->add_setting('technologytheme-steps-title', array(
      'default'=> 'How to Register Your Domain',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-steps-title', array(
      'label'=>'Domain Steps Title Customize',
      'settings'=> 'technologytheme-steps-title',
      'section'=> 'technologytheme-domain-regi',
   ));

   $wp_customize->add_setting('technologytheme-steps-subtitle', array(
      'default'=> 'Just follow these simple steps to secure your perfect domain name',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-steps-subtitle', array(
      'label'=>'Domain Steps Subtitle Customize',
      'settings'=> 'technologytheme-steps-subtitle',
      'section'=> 'technologytheme-domain-regi',
   ));


   // domain tips section title, sub title customize
   $wp_customize->add_setting('technologytheme-tips-title', array(
      'default'=> 'Tips for Choosing the Perfect Domain Name ',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-tips-title', array(
      'label'=>'Domain Tips Title Customize',
      'settings'=> 'technologytheme-tips-title',
      'section'=> 'technologytheme-domain-regi',
   ));

   $wp_customize->add_setting('technologytheme-tips-subtitle', array(
      'default'=> 'Follow these expert suggestions to pick a domain that works for your brand and business.',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-tips-subtitle', array(
      'label'=>'Domain Tips Subtitle Customize',
      'settings'=> 'technologytheme-tips-subtitle',
      'section'=> 'technologytheme-domain-regi',
   ));

   /*=== domain registration Page Customization End=====*/


   /*===== Basic Hosting Page Customization Start========*/
   $wp_customize->add_section('technologytheme-bHost-cus', array(
      'title'=> __('Basic Hosting page Customize', 'technologytheme'),
      'description'=>'If you interested update and Change your basic hosting page, You can do it here',
   ));

    // Basic hosting hero section title, sub title customize
   $wp_customize->add_setting('technologytheme-bHost-title', array(
      'default'=> 'Basic Hosting',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-bHost-title', array(
      'label'=>'Basic Hosting Hero Title customize',
      'settings'=> 'technologytheme-bHost-title',
      'section'=> 'technologytheme-bHost-cus',
   ));

   $wp_customize->add_setting('technologytheme-bHost-subtitle', array(
      'default'=> 'Essential hosting features at an affordable price',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-bHost-subtitle', array(
      'label'=>'Basic Hosting Hero Subtitle customize',
      'settings'=> 'technologytheme-bHost-subtitle',
      'section'=> 'technologytheme-bHost-cus',
   ));

   
   // why choose Basic Plan section title, sub title customize
   $wp_customize->add_setting('technologytheme-whyP-title', array(
      'default'=> 'Why Choose Our Basic Hosting Plan?',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-whyP-title', array(
      'label'=>'Why choose Basic Plan Title customize',
      'settings'=> 'technologytheme-whyP-title',
      'section'=> 'technologytheme-bHost-cus',
   ));

   $wp_customize->add_setting('technologytheme-whyP-subtitle', array(
      'default'=> 'Designed for small websites, startups, and beginners who want reliable, fast, and secure hosting at an affordable price.',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-whyP-subtitle', array(
      'label'=>'why choose Basic plan Subtitle customize',
      'settings'=> 'technologytheme-whyP-subtitle',
      'section'=> 'technologytheme-bHost-cus',
   ));
   /*====== Basic Hosting Page Customization End ========*/


   /*==== Premium Hosting Page Customization Start ======*/
   $wp_customize->add_section('technologytheme-pHost-cus', array(
      'title'=> __('Premium Hosting page Customize', 'technologytheme'),
      'description'=>'If you interested update and Change your premium hosting page, You can do it here',
   ));

  // Premium hosting hero section title, sub title customize
   $wp_customize->add_setting('technologytheme-pHost-title', array(
      'default'=> 'Premium Hosting',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-pHost-title', array(
      'label'=>'Premium Hosting Hero Title customize',
      'settings'=> 'technologytheme-pHost-title',
      'section'=> 'technologytheme-pHost-cus',
   ));

   $wp_customize->add_setting('technologytheme-pHost-subtitle', array(
      'default'=> 'Ideal for business, eCommerce, and heavy traffic websites.',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-pHost-subtitle', array(
      'label'=>'Premium Hosting Hero Subtitle customize',
      'settings'=> 'technologytheme-pHost-subtitle',
      'section'=> 'technologytheme-pHost-cus',
   ));


   // why choose Premium Plan section title, sub title customize
   $wp_customize->add_setting('technologytheme-premium-title', array(
      'default'=> 'Why Choose Premium Hosting?',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-premium-title', array(
      'label'=>'Why choose Premium Plan Title customize',
      'settings'=> 'technologytheme-premium-title',
      'section'=> 'technologytheme-pHost-cus',
   ));

   $wp_customize->add_setting('technologytheme-premium-subtitle', array(
      'default'=> 'Perfect for professionals and businesses that demand speed, security, and stability.',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-premium-subtitle', array(
      'label'=>'why choose Premium plan Subtitle customize',
      'settings'=> 'technologytheme-premium-subtitle',
      'section'=> 'technologytheme-pHost-cus',
   ));

   /*==== Premium Hosting Page Customization End ========*/


   /*==== Reseller Hosting Page Customization Start =====*/
   $wp_customize->add_section('technologytheme-rHost-cus', array(
      'title'=> __('Reseller Hosting page Customize', 'technologytheme'),
      'description'=>'If you interested update and Change your Reseller hosting page, You can do it here',
   ));

   // Reseller hosting hero section title, sub title customize
   $wp_customize->add_setting('technologytheme-rHost-title', array(
      'default'=> 'Reseller Hosting',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-rHost-title', array(
      'label'=>'Reseller Hosting Hero Title customize',
      'settings'=> 'technologytheme-rHost-title',
      'section'=> 'technologytheme-rHost-cus',
   ));

   $wp_customize->add_setting('technologytheme-rHost-subtitle', array(
      'default'=> 'White-label Reseller Hosting with cPanel, WHM & 24/7 Support.',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-rHost-subtitle', array(
      'label'=>'Reseller Hosting Hero Subtitle customize',
      'settings'=> 'technologytheme-rHost-subtitle',
      'section'=> 'technologytheme-rHost-cus',
   ));

   // why choose Reseller Plan section title, sub title customize
   $wp_customize->add_setting('technologytheme-reseller-title', array(
      'default'=> 'Why Choose Our Reseller Hosting?',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-reseller-title', array(
      'label'=>'Why choose Reseller Plan Title customize',
      'settings'=> 'technologytheme-reseller-title',
      'section'=> 'technologytheme-rHost-cus',
   ));

   $wp_customize->add_setting('technologytheme-reseller-subtitle', array(
      'default'=> 'Empowering you to build and grow your own hosting brand with powerful tools and support.',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-reseller-subtitle', array(
      'label'=>'why choose Reseller plan Subtitle customize',
      'settings'=> 'technologytheme-reseller-subtitle',
      'section'=> 'technologytheme-rHost-cus',
   ));

    //Reseller page cta section title, sub title customize
   $wp_customize->add_setting('technologytheme-reseller-cta-title', array(
      'default'=> 'Ready to Launch Your Hosting Business?',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-reseller-cta-title', array(
      'label'=>'Reseller host page CTA Title customize',
      'settings'=> 'technologytheme-reseller-cta-title',
      'section'=> 'technologytheme-rHost-cus',
   ));

   $wp_customize->add_setting('technologytheme-reseller-cta-subtitle', array(
      'default'=> 'Start earning with our white-label Reseller Hosting',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-reseller-cta-subtitle', array(
      'label'=>'Reseller host page CTA Subtitle customize',
      'settings'=> 'technologytheme-reseller-cta-subtitle',
      'section'=> 'technologytheme-rHost-cus',
   ));
   /*==== Reseller Hosting Page Customization End ======*/

   //Basic, Reseller, Premium Hosting features title, sub title 
   $wp_customize->add_section('technologytheme-HostF-cus', array(
      'title'=> __('Basic, Premium, Reseller Hosting feature title subtitle Customize','technologytheme'),
      'description'=>'If you interested update and Change your Reseller, basic, premium hosting feature setion title subtitle, You can do it here',
   ));

   $wp_customize->add_setting('technologytheme-hostingF-title', array(
      'default'=> 'Everything You Need to Get Online',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-hostingF-title', array(
      'label'=>'Hosting Feature Title customize',
      'settings'=> 'technologytheme-hostingF-title',
      'section'=> 'technologytheme-HostF-cus',
   ));

   $wp_customize->add_setting('technologytheme-hostingF-subtitle', array(
      'default'=> 'Our Hosting plan is packed with powerful features designed to help your website succeed from day one.',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-hostingF-subtitle', array(
      'label'=>'Hosting Feature Subtitle customize',
      'settings'=> 'technologytheme-hostingF-subtitle',
      'section'=> 'technologytheme-HostF-cus',
   ));


   /*==== VPS Server Page Customization Start ======*/
   $wp_customize->add_section('technologytheme-vps-cus', array(
      'title'=>__('VPS Page Customize', 'technologytheme'),
      'description'=> 'If you interested to change and update your VPS page, you can do it here',
   ));

      //Vps Server page Hero Section Customization

                  /* vps hero title1*/
   $wp_customize->add_setting('technologytheme-vps-title1', array(
      'default'=>'We Provide',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-vps-title1', array(
      'label'=>'vps hero title1 customize',
      'section'=>'technologytheme-vps-cus',
      'settings'=>'technologytheme-vps-title1'
   ));
                  /* vps hero title2*/
   $wp_customize->add_setting('technologytheme-vps-title2', array(
      'default'=>'Powerful VPS Hosting',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-vps-title2', array(
      'label'=>'vps hero title2 customize',
      'section'=>'technologytheme-vps-cus',
      'settings'=>'technologytheme-vps-title2'
   ));
              /* vps hero Paragraph*/
   $wp_customize->add_setting('technologytheme-vps-para', array(
      'default'=>'Get full control with root access and SSD storage',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-vps-para', array(
      'label'=>'Vps Hero Paragraph Customize',
      'section'=>'technologytheme-vps-cus',
      'settings'=>'technologytheme-vps-para'
   ));
                  /* vps hero button1*/
   $wp_customize->add_setting('technologytheme-vps-button1', array(
      'default'=>'Get Started',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-vps-button1', array(
      'label'=>'Vps Hero Button1 Customize',
      'section'=>'technologytheme-vps-cus',
      'settings'=>'technologytheme-vps-button1'
   ));
                  /* vps hero button2*/
   $wp_customize->add_setting('technologytheme-vps-button2', array(
      'default'=>'Learn More',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-vps-button2', array(
      'label'=>'Vps Hero Button2 Customize',
      'section'=>'technologytheme-vps-cus',
      'settings'=>'technologytheme-vps-button2'
   ));

   // why choose VPS Plan section title, sub title customize
   $wp_customize->add_setting('technologytheme-why-vps-title', array(
      'default'=> 'Why Choose VPS Hosting Plans?',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-why-vps-title', array(
      'label'=>'Why choose VPS Plan Title customize',
      'settings'=> 'technologytheme-why-vps-title',
      'section'=> 'technologytheme-vps-cus',
   ));

   $wp_customize->add_setting('technologytheme-why-vps-subtitle', array(
      'default'=> 'Discover the key advantages that make our VPS hosting the perfect choice for performance, control, and reliability.',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-why-vps-subtitle', array(
      'label'=>'why choose VPS plan Subtitle customize',
      'settings'=> 'technologytheme-why-vps-subtitle',
      'section'=> 'technologytheme-vps-cus',
   ));
   
    //VPS page hosting section title, sub title customize
   $wp_customize->add_setting('technologytheme-VPS-plan-title', array(
      'default'=> 'VPS Plan',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-VPS-plan-title', array(
      'label'=>'VPS Page Plan Title customize',
      'settings'=> 'technologytheme-VPS-plan-title',
      'section'=> 'technologytheme-vps-cus',
   ));

   $wp_customize->add_setting('technologytheme-VPS-plan-subtitle', array(
      'default'=> 'Choose the best VPS plan for your needs.',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-VPS-plan-subtitle', array(
      'label'=>'VPS Page Plan subTitle customize',
      'settings'=> 'technologytheme-VPS-plan-subtitle',
      'section'=> 'technologytheme-vps-cus',
   ));

   //VPS hosting page  CTA title, sub title customize
   $wp_customize->add_setting('technologytheme-VPS-CTA-title', array(
      'default'=> 'Ready to Power Up with VPS Hosting?',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-VPS-CTA-title', array(
      'label'=>'VPS Page CTA Title customize',
      'settings'=> 'technologytheme-VPS-CTA-title',
      'section'=> 'technologytheme-vps-cus',
   ));

   $wp_customize->add_setting('technologytheme-VPS-CTA-subtitle', array(
      'default'=> 'Get unmatched speed, full control, and expert support — all in one powerful VPS plan.',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-VPS-CTA-subtitle', array(
      'label'=>'VPS Page CTA subTitle customize',
      'settings'=> 'technologytheme-VPS-CTA-subtitle',
      'section'=> 'technologytheme-vps-cus',
   ));


   //VPS page feature section title, sub title customize
   $wp_customize->add_setting('technologytheme-vps-fea-title', array(
      'default'=> 'Everything You Need to Get Online',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-vps-fea-title', array(
      'label'=>'VPS Page Feature Title customize',
      'settings'=> 'technologytheme-vps-fea-title',
      'section'=> 'technologytheme-vps-cus',
   ));

   $wp_customize->add_setting('technologytheme-VPS-fea-subtitle', array(
      'default'=> 'Our VPS plans are packed with powerful features designed to help your website succeed from day one.',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-VPS-fea-subtitle', array(
      'label'=>'VPS Page Feature subTitle customize',
      'settings'=> 'technologytheme-VPS-fea-subtitle',
      'section'=> 'technologytheme-vps-cus',
   ));
   /*==== VPS Server Page Customization End ======*/


   /*=== Email Hosting Page Customization Start ===*/
   $wp_customize->add_section('technologytheme-email-cus', array(
      'title'=>__('Email Hosting Page Customize', 'technologytheme'),
      'description'=> 'If you interested to change and update your Email page, you can do it here',
   ));

    //Email Hosting page Hero Section Customization

                  /* Email hero title1*/
   $wp_customize->add_setting('technologytheme-email-title1', array(
      'default'=>'We Provide',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-email-title1', array(
      'label'=>'Email page hero title1 customize',
      'section'=>'technologytheme-email-cus',
      'settings'=>'technologytheme-email-title1'
   ));
                  /* Email hero title2*/
   $wp_customize->add_setting('technologytheme-email-title2', array(
      'default'=>'Secure Email Hosting',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-email-title2', array(
      'label'=>'Email hero title2 customize',
      'section'=>'technologytheme-email-cus',
      'settings'=>'technologytheme-email-title2'
   ));
              /* Email hero Paragraph*/
   $wp_customize->add_setting('technologytheme-email-para', array(
      'default'=>'Create a branded, secure, and fast email for your domain — perfect for business communication.',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-email-para', array(
      'label'=>'Email Hero Paragraph Customize',
      'section'=>'technologytheme-email-cus',
      'settings'=>'technologytheme-email-para'
   ));
                  /* Email hero button1*/
   $wp_customize->add_setting('technologytheme-email-button1', array(
      'default'=>'Get Started',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-email-button1', array(
      'label'=>'Email Hero Button1 Customize',
      'section'=>'technologytheme-email-cus',
      'settings'=>'technologytheme-email-button1'
   ));
                  /* Email hero button2*/
   $wp_customize->add_setting('technologytheme-email-button2', array(
      'default'=>'Learn More',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-email-button2', array(
      'label'=>'Email Hero Button2 Customize',
      'section'=>'technologytheme-email-cus',
      'settings'=>'technologytheme-email-button2'
   ));

   //Email page hosting section title, sub title customize
   $wp_customize->add_setting('technologytheme-email-plan-title', array(
      'default'=> 'Choose Your Perfect Email Plan',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-email-plan-title', array(
      'label'=>'Email Page Plan Title customize',
      'settings'=> 'technologytheme-email-plan-title',
      'section'=> 'technologytheme-email-cus',
   ));

   $wp_customize->add_setting('technologytheme-email-plan-subtitle', array(
      'default'=> 'Scalable, secure, and professional email solutions for individuals, startups, and enterprises.',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-email-plan-subtitle', array(
      'label'=>'VPS Page Plan subTitle customize',
      'settings'=> 'technologytheme-email-plan-subtitle',
      'section'=> 'technologytheme-email-cus',
   ));

   // why choose email Plan section title, sub title customize
   $wp_customize->add_setting('technologytheme-why-email-title', array(
      'default'=> 'Why Choose Email Hosting Plans?',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-why-email-title', array(
      'label'=>'Why choose Email Plan Title customize',
      'settings'=> 'technologytheme-why-email-title',
      'section'=> 'technologytheme-email-cus',
   ));

   $wp_customize->add_setting('technologytheme-why-email-subtitle', array(
      'default'=> 'Empower your business with secure, professional, and fully controlled email — built for branding, privacy, and productivity.',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-why-email-subtitle', array(
      'label'=>'why choose Email plan Subtitle customize',
      'settings'=> 'technologytheme-why-email-subtitle',
      'section'=> 'technologytheme-email-cus',
   ));

   //Email hosting page CTA title, sub title customize
   $wp_customize->add_setting('technologytheme-email-CTA-title', array(
      'default'=> 'Ready to Get Your Business Email?',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-email-CTA-title', array(
      'label'=>'Email Page CTA Title customize',
      'settings'=> 'technologytheme-email-CTA-title',
      'section'=> 'technologytheme-email-cus',
   ));

   $wp_customize->add_setting('technologytheme-email-CTA-subtitle', array(
      'default'=> 'Start with a secure, branded email address today — fast setup, full control.',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-email-CTA-subtitle', array(
      'label'=>'Email Page CTA subTitle customize',
      'settings'=> 'technologytheme-email-CTA-subtitle',
      'section'=> 'technologytheme-email-cus',
   ));

   //Email page feature section title, sub title customize
   $wp_customize->add_setting('technologytheme-email-fea-title', array(
      'default'=> 'Powerful Features for Smarter Email',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-email-fea-title', array(
      'label'=>'Email Page Feature Title customize',
      'settings'=> 'technologytheme-email-fea-title',
      'section'=> 'technologytheme-email-cus',
   ));

   $wp_customize->add_setting('technologytheme-email-fea-subtitle', array(
      'default'=> 'Everything you need for fast, secure, and professional email communication — backed by enterprise-grade reliability.',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-email-fea-subtitle', array(
      'label'=>'Email Page Feature subTitle customize',
      'settings'=> 'technologytheme-email-fea-subtitle',
      'section'=> 'technologytheme-email-cus',
   ));

   /*=== Email Hosting Page Customization End =====*/


   /*===== Affiliate Page Content Customize Start =====*/
   $wp_customize->add_section('tecnologytheme-affi-content', array(
      'title'=>__('Affiliate Page Customize', 'technologytheme'),
      'description'=> 'If you interested to change and update your affiliate page, you can do it here',
   ));

               /*section title1*/
   $wp_customize->add_setting('affiliate-hero-title1', array(
      'default'=> 'PARTNER WITH US',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('affiliate-hero-title1', array(
      'label'=>'Affiliate hero title Customize',
      'settings'=> 'affiliate-hero-title1',
      'section'=> 'tecnologytheme-affi-content'
   ));

               /* section title2*/
   $wp_customize->add_setting('affiliate-hero-title2', array(
      'default'=> 'Earn Money by Promoting Us',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('affiliate-hero-title2', array(
      'label'=>'Affiliate hero title Customize',
      'settings'=> 'affiliate-hero-title2',
      'section'=> 'tecnologytheme-affi-content'
   ));

               /*section Paragraph*/
   $wp_customize->add_setting('affiliate-hero-para', array(
      'default'=> 'Join our affiliate program and earn commission for every customer you refer.',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('affiliate-hero-para', array(
      'label'=>'Affiliate hero title Customize',
      'settings'=> 'affiliate-hero-para',
      'section'=> 'tecnologytheme-affi-content'
   ));

               /* hero section btn */
   $wp_customize->add_setting('affiliate-hero-btn', array(
      'default'=> 'Become an Affiliate',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('affiliate-hero-btn', array(
      'label'=>'Affiliate hero Btn Customize',
      'settings'=> 'affiliate-hero-btn',
      'section'=> 'tecnologytheme-affi-content'
   ));


         /*Affiliate Steps section title, subtitle*/
   $wp_customize->add_setting('technologytheme-works-title', array(
      'default'=> 'How It Works',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-works-title', array(
      'label'=>'Works section Title customize',
      'settings'=> 'technologytheme-works-title',
      'section'=> 'tecnologytheme-affi-content',
   ));

   $wp_customize->add_setting('technologytheme-works-subtitle', array(
      'default'=> 'Join, promote, and get paid — it’s that easy to grow your income.',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-works-subtitle', array(
      'label'=>'Works subTitle customize',
      'settings'=> 'technologytheme-works-subtitle',
      'section'=> 'tecnologytheme-affi-content',
   ));

         /*Affiliate benefits section title, subtitle*/
   $wp_customize->add_setting('technologytheme-benefits-title', array(
      'default'=> 'Affiliate Benefits',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-benefits-title', array(
      'label'=>'Benefits section Title customize',
      'settings'=> 'technologytheme-benefits-title',
      'section'=> 'tecnologytheme-affi-content',
   ));

   $wp_customize->add_setting('technologytheme-benefits-subtitle', array(
      'default'=> 'Why Partners Love Working with Us',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-benefits-subtitle', array(
      'label'=>'Works subTitle customize',
      'settings'=> 'technologytheme-benefits-subtitle',
      'section'=> 'tecnologytheme-affi-content',
   ));

         /*Affiliate Faq section title, subtitle*/
   $wp_customize->add_setting('Affiliate-faq-title', array(
      'default'=> 'Frequently Asked Questions',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('Affiliate-faq-title', array(
      'label'=>'Faq section Title customize',
      'settings'=> 'Affiliate-faq-title',
      'section'=> 'tecnologytheme-affi-content',
   ));

   $wp_customize->add_setting('Affiliate-faq-subtitle', array(
      'default'=> 'Find answers to the most common questions about our affiliate program, commissions, and how to get started.',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('Affiliate-faq-subtitle', array(
      'label'=>'Faq section Subitle customize',
      'settings'=> 'Affiliate-faq-subtitle',
      'section'=> 'tecnologytheme-affi-content',
   ));
   /*====== Affiliate Page Content Customize End ======*/


   /*====== Contact Page Content Customize Start ======*/
   $wp_customize->add_section('technologytheme-contact-content', array(
     'title'=>__('Contact Page Customize','technologytheme'),
      'description'=> 'If you interested to change and update your Contact page, you can do it here', 
   ));

            /* Contact section title, subtitle*/
   $wp_customize->add_setting('technologytheme-contact-title', array(
      'default'=> 'Contact Us',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-contact-title', array(
      'label'=>'Benefits section Title customize',
      'settings'=> 'technologytheme-contact-title',
      'section'=> 'technologytheme-contact-content',
   ));

   $wp_customize->add_setting('technologytheme-contact-subtitle', array(
      'default'=> 'Contact our team for inquiries, support, or collaboration.',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('technologytheme-contact-subtitle', array(
      'label'=>'Works subTitle customize',
      'settings'=> 'technologytheme-contact-subtitle',
      'section'=> 'technologytheme-contact-content',
   ));
   /*====== Contact Page Content Customize End ========*/

   /*====== Footer section Content Customize Start =====*/
     //Customize Copyright text
   $wp_customize->add_section('tecnologytheme-copyright-section', array(
      'title'=>__('Copyright Text Customize', 'technologytheme'),
      'description'=> 'If you interested to change and update your copyright text, you can do it here',
   ));

   $wp_customize->add_setting('tecnologytheme-copyright-settings', array(
      'default'=> '©Copyrights 2025 HexoHost All rights reserved',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('tecnologytheme-copyright-settings', array(
      'label'=>'Customize Copyright Text',
      'settings'=> 'tecnologytheme-copyright-settings',
      'section'=> 'tecnologytheme-copyright-section'
   ));
   /*====== Footer section Content Customize End =======*/

   /*====== 404 error page Content Customize start ======*/
   $wp_customize->add_section('tecnologytheme-404-page', array(
      'title'=>__('404 page Content Customize', 'technologytheme'),
      'description'=> 'If you interested to change and update your 404 error page, you can do it here',
   ));

   // title1 customize
   $wp_customize->add_setting('tecnologytheme-title1-settings', array(
      'default'=> '404 Error - Page not Found',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('tecnologytheme-title1-settings', array(
      'label'=>'Customize Not Found Text',
      'settings'=> 'tecnologytheme-title1-settings',
      'section'=> 'tecnologytheme-404-page'
   ));

   // title2 customize
   $wp_customize->add_setting('tecnologytheme-title2-settings', array(
      'default'=> 'Oops! Looks Like Something Went Wrong',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('tecnologytheme-title2-settings', array(
      'label'=>'Customize heading Text',
      'settings'=> 'tecnologytheme-title2-settings',
      'section'=> 'tecnologytheme-404-page'
   ));

   // Homepage Link customize 
   $wp_customize->add_setting('tecnologytheme-link-settings', array(
      'default'=> 'Homepage',
      'sanitize_callback' => 'sanitize_text_field',
   ));

   $wp_customize->add_control('tecnologytheme-link-settings', array(
      'label'=>'Customize Homepage Link',
      'settings'=> 'tecnologytheme-link-settings',
      'section'=> 'tecnologytheme-404-page'
   ));
   /*====== 404 error page Content Customize End ========*/

   /*=========== Theme Color Customize Start ===========*/
   $wp_customize->add_section('tecnologytheme_color_customize', array(
      'title'=>__('Theme Colors Customization', 'technologytheme'),
      'description'=>'If you interested change and update your theme colors, you can do it here',
   ));

   //Theme Primary Color Customize
   $wp_customize->add_setting('tecnologytheme-primary', array(
      'default'=> '#107dea',
      'sanitize_callback' => 'sanitize_hex_color',
   ));

   $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize,'tecnologytheme-primary', array(
      'label'=>'Primary Color Customize',
      'section'=>'tecnologytheme_color_customize',
      'settings'=>'tecnologytheme-primary',
   )));

   //Theme Secondary Color Customize
   $wp_customize->add_setting('tecnologytheme-secondary', array(
      'default'=> '#85fad3',
      'sanitize_callback' => 'sanitize_hex_color',
   ));

   $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize,'tecnologytheme-secondary', array(
      'label'=>'Secondary Color Customize',
      'section'=>'tecnologytheme_color_customize',
      'settings'=>'tecnologytheme-secondary',
   )));

   //Theme Dark Color Customize
   $wp_customize->add_setting('tecnologytheme-dark', array(
      'default'=> '#141044',
      'sanitize_callback' => 'sanitize_hex_color',
   ));

   $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize,'tecnologytheme-dark', array(
      'label'=>'Dark Color Customize',
      'section'=>'tecnologytheme_color_customize',
      'settings'=>'tecnologytheme-dark',
   )));

   //Theme white Color Customize
   $wp_customize->add_setting('tecnologytheme-white', array(
      'default'=> '#ffffff',
      'sanitize_callback' => 'sanitize_hex_color',
   ));

   $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize,'tecnologytheme-white', array(
      'label'=>'White Color Customize',
      'section'=>'tecnologytheme_color_customize',
      'settings'=>'tecnologytheme-white',
   )));

   //Theme Background Color Customize
   $wp_customize->add_setting('tecnologytheme-bg', array(
      'default'=> '#def1fb ',
      'sanitize_callback' => 'sanitize_hex_color',
   ));

   $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize,'tecnologytheme-bg', array(
      'label'=>'Background Color Customize',
      'section'=>'tecnologytheme_color_customize',
      'settings'=>'tecnologytheme-bg',
   )));

   //Theme Second White Color Customize
   $wp_customize->add_setting('tecnologytheme-secondary-wh', array(
      'default'=> '#fef6f4',
      'sanitize_callback' => 'sanitize_hex_color',
   ));

   $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize,'tecnologytheme-secondary-wh', array(
      'label'=>'Second White Color Customize',
      'section'=>'tecnologytheme_color_customize',
      'settings'=>'tecnologytheme-secondary-wh',
   )));

   //Theme Yellow Color Customize
   $wp_customize->add_setting('tecnologytheme-yellow-color', array(
      'default'=> '#ffb300',
      'sanitize_callback' => 'sanitize_hex_color',
   ));

   $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize,'tecnologytheme-yellow-color', array(
      'label'=>'Yellow Color Customize',
      'section'=>'tecnologytheme_color_customize',
      'settings'=>'tecnologytheme-yellow-color',
   )));
   /*=========== Theme Color Customize End  ============*/

}
add_action('customize_register','tecnologytheme_customize');


function tecnologytheme_image_color(){
  ?>
  <style>
   /* Bg Image Customize */
   #footer .top-footer-area {
      background: url(<?php echo esc_url(get_theme_mod('tecnologytheme-footer-image')); ?>)no-repeat bottom center / cover;
   }

   .page-slug-domain-registration #hero-section {
      background: url(<?php echo esc_url(get_theme_mod('domain-page-hero-bg')); ?>)no-repeat center center / cover;
   }

   .page-slug-basic-hosting #hosting-hero-section {
      background: url(<?php echo esc_url(get_theme_mod('hosting-hero-bg')); ?>)no-repeat center center / cover;
   }

   .page-slug-premium-hosting #hosting-hero-section {
      background: url(<?php echo esc_url(get_theme_mod('pre-hosting-hero-bg'));?>)no-repeat center center / cover;
   }

   .page-slug-reseller-hosting #hosting-hero-section {
      background: url(<?php echo esc_url(get_theme_mod('resse-hosting-hero-bg'));?>)no-repeat center center / cover;
   }

   /* Theme Color Customize */
   :root {
      --primaryColor: <?php echo esc_html(get_theme_mod('tecnologytheme-primary')); ?>;
      --secondaryColor:<?php echo esc_html(get_theme_mod('tecnologytheme-secondary')); ?>;
       --darkColor:<?php echo esc_html(get_theme_mod('tecnologytheme-dark')); ?>;
      --whiteColor: <?php echo esc_html(get_theme_mod('tecnologytheme-white')); ?>;
      --bgColor: <?php echo esc_html(get_theme_mod('tecnologytheme-bg')); ?>;
      --secondaryWhiteColor: <?php echo esc_html(get_theme_mod('tecnologytheme-secondary-wh')); ?>;
      --yellowColor: <?php echo esc_html(get_theme_mod('tecnologytheme-yellow-color')); ?>; 
   }
  </style>
  <?php
}
add_action('wp_head', 'tecnologytheme_image_color');