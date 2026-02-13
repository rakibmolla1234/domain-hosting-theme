<?php
// add widgets Top Header Area
function technolgytheme_widgets(){
   // top header icons widgets
   register_sidebar(array(
      'name'=>__('Top Header icons Customize', 'technologytheme'),
      'id'=>'top-header-area',
      'description'=>__('You can change and update your icons and icons text', 'technologytheme'),
      'before_widget'=>'<div class="social-icons">',
      'after_widget'=>'</div>',
   ));
   
    // footer widgets
   register_sidebar(array(
      'name'=>__('Customize Top Footer Row-1', 'technologytheme'),
      'id'=>'footer-1',
      'description'=>__('If you interested to change and update your Top Footer Row-1', 'technologytheme'),
      'before_widget'=>'<div class="logo-area">',
      'after_widget'=>'</div>',
   ));
   
   register_sidebar(array(
      'name'=>__('Customize Top Footer Row-2', 'technologytheme'),
      'id'=>'footer-2',
      'description'=>__('If you interested to change and update your Top Footer Row-2', 'technologytheme'),
      'before_widget'=>'<div class="navigation-menu">',
      'after_widget'=>'</div>',
   ));
   
   register_sidebar(array(
      'name'=>__('Customize Top Footer Row-3', 'technologytheme'),
      'id'=>'footer-3',
      'description'=>__('If you interested to change and update your Top Footer Row-3', 'technologytheme'),
      'before_widget'=>'<div class="navigation-menu">',
      'after_widget'=>'</div>',
   ));
   
   register_sidebar(array(
      'name'=>__('Customize Top Footer Row-4', 'technologytheme'),
      'id'=>'footer-4',
      'description'=>__('If you interested to change and update your Top Footer Row-4', 'technologytheme'),
      'before_widget'=>'<div class="subscribe">',
      'after_widget'=>'</div>',
   ));

   //Responsive menu social icons 
   register_sidebar(array(
      'name'=>__('Responsive Navigation Menu social icons Customize', 'technologytheme'),
      'id'=>'responsive-social-icon',
      'description'=>__('If you interested to change and update your Responsive Navigation Menu social icons', 'technologytheme'),
      'before_widget'=>'<div class="responsive-social-icons">',
      'after_widget'=>'</div>',
   ));

   //domain Slider shortcode widgets
   register_sidebar(array(
      'name'=>__('Shortcode Domain Slider', 'technologytheme'),
      'id'=>'domain-name',
   ));

   //faq section shortcode widgets
   register_sidebar(array(
      'name'=>__('FAQ Section Shortcode', 'technologytheme'),
      'id'=>'faq-section',
   ));

   //Basic Hosting CloudLinux Environment widgets
   register_sidebar(array(
      'name'=>__('Basic & Reseller Hosting Cloudlinux Section Row-1', 'technologytheme'),
      'id'=>'cloudlinux1',
   ));
   
   register_sidebar(array(
      'name'=>__('Basic & Reseller Hosting Cloudlinux Section Row-2', 'technologytheme'),
      'id'=>'cloudlinux2',
   ));

   register_sidebar(array(
      'name'=>__('Basic Hosting Cloudlinux Section Row-3', 'technologytheme'),
      'id'=>'cloudlinux3',
   ));
   
   register_sidebar(array(
      'name'=>__('Basic Hosting Cloudlinux Section Row-4', 'technologytheme'),
      'id'=>'cloudlinux4',
   ));

   register_sidebar(array(
      'name'=>__('Basic Hosting Cloudlinux Section Row-5', 'technologytheme'),
      'id'=>'cloudlinux5',
   ));

   //Reseller Hosting CloudLinux Environment widgets
   register_sidebar(array(
      'name'=>__('Reseller Hosting Cloudlinux Section Row-3', 'technologytheme'),
      'id'=>'reseller-cloudlinux1',
   ));
   
   register_sidebar(array(
      'name'=>__('Reseller Hosting Cloudlinux Row-4', 'technologytheme'),
      'id'=>'reseller-cloudlinux2',
   ));

   register_sidebar(array(
      'name'=>__('Reseller Hosting Cloudlinux Section Row-5', 'technologytheme'),
      'id'=>'reseller-cloudlinux3',
   ));

   //Premium Hosting CloudLinux Environment widgets
   register_sidebar(array(
      'name'=>__('Premium Hosting CloudLinux Section Row-1', 'technologytheme'),
      'id'=>'premium',
   ));

   register_sidebar(array(
      'name'=>__('Premium Hosting CloudLinux Section Row-2', 'technologytheme'),
      'id'=>'premium2',
   ));

   register_sidebar(array(
      'name'=>__('Premium Hosting CloudLinux Section Row-3', 'technologytheme'),
      'id'=>'premium3',
   ));
   
   register_sidebar(array(
      'name'=>__('Premium Hosting CloudLinux Section Row-4', 'technologytheme'),
      'id'=>'premium4',
   ));

   register_sidebar(array(
      'name'=>__('Premium Hosting CloudLinux Section Row-5', 'technologytheme'),
      'id'=>'premium5',
   ));

   //Basic hosting page why choose Section 
   register_sidebar(array(
      'name'=>__('Basic hosting page Why Choose section Content-1', 'technologytheme'),
      'id'=>'whychoose1',
      'description'=>__('If you interested to change and update your why choose plan content', 'technologytheme'),
   ));

   register_sidebar(array(
      'name'=>__('Basic hosting page Why Choose section Content-2', 'technologytheme'),
      'id'=>'whychoose2',
      'description'=>__('If you interested to change and update your why choose plan content', 'technologytheme'),
   ));

   register_sidebar(array(
      'name'=>__('Basic hosting page Why Choose section Content-3', 'technologytheme'),
      'id'=>'whychoose3',
      'description'=>__('If you interested to change and update your why choose plan content', 'technologytheme'),
   ));

   register_sidebar(array(
      'name'=>__('Basic hosting page Why Choose section Content-4', 'technologytheme'),
      'id'=>'whychoose4',
      'description'=>__('If you interested to change and update your why choose plan content', 'technologytheme'),
   ));

   register_sidebar(array(
      'name'=>__('Basic hosting page Why Choose section Center image', 'technologytheme'),
      'id'=>'why-choose-plan-image',
      'description'=>__('If you interested to change and update your why choose plan image', 'technologytheme'),
   ));

   //Premium hosting page why choose Premium plan widgets
   register_sidebar(array(
      'name'=>__('Premium hosting page Why Choose section Content-1', 'technologytheme'),
      'id'=>'premium-whychoose',
   ));

   register_sidebar(array(
      'name'=>__('Premium hosting page Why Choose section Content-2', 'technologytheme'),
      'id'=>'premium-whychoose2',
   ));

   register_sidebar(array(
      'name'=>__('Premium hosting page Why Choose section Content-3', 'technologytheme'),
      'id'=>'premium-whychoose3',
   ));

   register_sidebar(array(
      'name'=>__('Premium hosting page Why Choose section Content-4', 'technologytheme'),
      'id'=>'premium-whychoose4',
   ));

   register_sidebar(array(
      'name'=>__('Premium hosting page Why Choose section Center Image', 'technologytheme'),
      'id'=>'premium-plan-image',
   ));

   //Reseller hosting page why choose Reseller plan widgets
   register_sidebar(array(
      'name'=>__('Reseller hosting page Why Choose section Content-1', 'technologytheme'),
      'id'=>'reseller-whychoose',
   ));

   register_sidebar(array(
      'name'=>__('Reseller hosting page Why Choose section Content-2', 'technologytheme'),
      'id'=>'reseller-whychoose2',
   ));

   register_sidebar(array(
      'name'=>__('Reseller hosting page Why Choose section Content-3', 'technologytheme'),
      'id'=>'reseller-whychoose3',
   ));

   register_sidebar(array(
      'name'=>__('Reseller hosting page Why Choose section Content-4', 'technologytheme'),
      'id'=>'reseller-whychoose4',
   ));

   register_sidebar(array(
      'name'=>__('Reseller hosting page Why Choose section Center Image', 'technologytheme'),
      'id'=>'reseller-plan-image',
   ));

   //VPS hosting page why choose Reseller plan widgets
   register_sidebar(array(
      'name'=>__('VPS hosting page Why Choose section Content-1', 'technologytheme'),
      'id'=>'why-vps-server',
   ));

   register_sidebar(array(
      'name'=>__('VPS hosting page Why Choose section Content-2', 'technologytheme'),
      'id'=>'why-vps-server2',
   ));

   register_sidebar(array(
      'name'=>__('VPS hosting page Why Choose section Content-3', 'technologytheme'),
      'id'=>'why-vps-server3',
   ));

   register_sidebar(array(
      'name'=>__('VPS hosting page Why Choose section Content-4', 'technologytheme'),
      'id'=>'why-vps-server4',
   ));

   register_sidebar(array(
      'name'=>__('VPS hosting page Why Choose section Center Image', 'technologytheme'),
      'id'=>'why-vps-plan-image',
   ));


   //Email hosting page why choose Reseller plan widgets
   register_sidebar(array(
      'name'=>__('Email hosting page Why Choose section Content-1', 'technologytheme'),
      'id'=>'why-email-hosting',
   ));

   register_sidebar(array(
      'name'=>__('Email hosting page Why Choose section Content-2', 'technologytheme'),
      'id'=>'why-email-hosting2',
   ));

   register_sidebar(array(
      'name'=>__('Email hosting page Why Choose section Content-3', 'technologytheme'),
      'id'=>'why-email-hosting3',
   ));

   register_sidebar(array(
      'name'=>__('Email hosting page Why Choose section Content-4', 'technologytheme'),
      'id'=>'why-email-hosting4',
   ));

   register_sidebar(array(
      'name'=>__('Email hosting page Why Choose section Center Image', 'technologytheme'),
      'id'=>'why-ch-email-image',
   ));

   //Hosting Features Shortcode Widgets
   register_sidebar(array(
      'name'=>__('Basic, Premium, Reseller Hosting Features Shortcode', 'technologytheme'),
      'id'=>'hosting-features',
   ));

   //Affiliate Commission Widgets
   register_sidebar(array(
      'name'=>__('Customize Affiliate Commission Section Content', 'technologytheme'),
      'id'=>'affilliate-commission',
   ));
   register_sidebar(array(
      'name'=>__('Customize Affiliate Commission section Image', 'technologytheme'),
      'id'=>'commission-image',
   ));
}
add_action('widgets_init', 'technolgytheme_widgets');