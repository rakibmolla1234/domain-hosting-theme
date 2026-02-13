<?php
/*
 *This template displaying the footer
 */
?>

   <!-- =========footer Section start========= -->
   <footer id="footer">
      <div class="top-footer-area">
         <div class="custom-container">
            <div class="top-footer-content">
               <div class="row">
                  <div class="col-xl-4 col-md-6">
                     <?php dynamic_sidebar('footer-1'); ?>
                  </div>
                  <div class="col-xl-2 col-md-3 col-sm-6">
                     <?php dynamic_sidebar('footer-2');?>
                  </div>
                  <div class="col-xl-2 col-md-3 col-sm-6 ">
                     <?php dynamic_sidebar('footer-3') ?>
                  </div>
                  <div class="col-xl-4">
                     <?php dynamic_sidebar('footer-4');?>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <div class="bottom-footer-area">
         <div class="custom-container">
            <div class="copyright-area">
               <div class="copyright-text">
                  <p><?php echo esc_html(get_theme_mod('tecnologytheme-copyright-setting')); ?></p>
               </div>
               <div class="privacy-policy">
                  <p><a href="">Terms & Condition</a></p>
                  <p><a href="">Careers</a></p>
                  <p><a href="">Privacy Policy</a></p>
               </div>
            </div>
         </div>
      </div>
   </footer>
   <!-- =========footer Section End=========== -->
<?php wp_footer(); ?>
<!--========== scroll to start ============-->
   <a href="#top" class="scrollTop">
      <i class="bi bi-chevron-double-up"></i>
   </a>
   <!--========== scroll to End ============-->
</body>
</html>