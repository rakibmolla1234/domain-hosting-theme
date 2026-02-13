      
      /*=========== Custom Javascript=======*/

/*======= Preloder animation Start ==========*/
function createParticles(){
   const particles = document.getElementById('particles');
   const particleCounts = 50;

   if(particles){
      for (let i = 0; i < particleCounts; i++) {
         const particle = document.createElement('div');
         particle.className = 'particle';
         particle.style.left = Math.random() * 100 + '%';
         particle.style.animationDelay = Math.random() * 6 + 's';
         particle.style.animationDuration = (Math.random() * 3 + 3) + 's';
         particles.appendChild(particle);
      }
   }
}

function hidePreloader() {
   const preloader = document.getElementById('preloader');
   if(preloader){
      preloader.classList.add('hide');
      setTimeout(() => {
         preloader.style.display = 'none';
         document.body.style.overflow = 'auto';
      },500);
   }
  
}

window.addEventListener('load', () => {
   createParticles();
   setTimeout(hidePreloader, 500);
});

let progress = 0;
const progressInterval = setInterval(() => {
   progress += Math.random() * 30;
   if (progress >= 100) {
      progress = 100;
      clearInterval(progressInterval);
   }
   const progressBar = document.getElementById('progressBar');
   if(progressBar){
      progressBar.style.width = progress + '%';
   }
},300);
/*======== Preloder animation End ===========*/

document.addEventListener('DOMContentLoaded', function () {
   /*=======Responsive Menu Bar Start=========*/
   const MenuBtn = document.querySelector('.bi-list');
   const navigationMenu = document.querySelector('.navigation-menu');
   const closeBtn = document.querySelector('.bi-x-lg');


   //Menu Bar toggle function
   MenuBtn.addEventListener('click', function () {
      navigationMenu.classList.add('active');
   });

   //menu bar close function
   closeBtn.addEventListener('click', function () {
      navigationMenu.classList.remove('active');
   });
   /*========Responsive Menu Bar End==========*/

   /*======Responsive Menu Bar Accordion Start=====*/
   const dropdown = document.querySelectorAll('.dropdown > a');
   dropdown.forEach(dropdownBtn => {
      dropdownBtn.addEventListener('click', function (e) {
         e.preventDefault();
         const submenus = this.nextElementSibling;
         const icon = this.querySelector('i');
         document.querySelectorAll('.sub-menu').forEach(menus => {
            if (menus !== submenus) {
               menus.classList.remove('show');
            }
         });

         document.querySelectorAll('.dropdown > a i').forEach(i => {
            if (i !== icon) {
               i.classList.remove('rotate');
            }
         });

         submenus.classList.toggle('show');
         icon.classList.toggle('rotate');
      });
   });
   /*======Responsive Menu Bar Accordion End=======*/

   /*============= Pricing Tab Start ==============*/
   const tabBtn = document.querySelectorAll('.tab-btn');
   const content = document.querySelectorAll('.tab-content-area');
   tabBtn.forEach(btn => {
      btn.addEventListener('click', function () {
         tabBtn.forEach(btn => btn.classList.remove('active'));
         content.forEach(c => c.classList.remove('active'));

         this.classList.add('active');
         const tabID = this.dataset.tab;
         document.getElementById('tab-' + tabID).classList.add('active');
      });
   });
   /*============= Pricing Tab End ================*/

  
   /*========= fade in Animation Start ============*/
   const allItem = document.querySelectorAll('.fade-in');
   const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
         if (entry.isIntersecting) {
            entry.target.classList.add('visible');
         }
      });
   });
   allItem.forEach((item) => observer.observe(item));
   /*=======fade in Animationn End=========*/


   /*=======whyus section counter start=========*/
   const counters = document.querySelectorAll('.counter');
   const observing = new IntersectionObserver(entry => {
      entry.forEach(ent => {
         if (ent.isIntersecting) {
            const counter = ent.target;
            const targets = parseFloat(counter.getAttribute('data-target'));
            const suffix = counter.getAttribute('data-suffix') || '';
            const duration = 5000;
            const increments = Math.ceil(targets / (duration / 30));

            let counts = 0;
            const updateCounting = () => {
               counts += increments;
               if (counts < targets) {
                  counter.innerText = counts;
                  requestAnimationFrame(updateCounting);
               } else {
                  counter.innerText = targets % 1 !== 0 ? targets.toFixed(2) + suffix : targets + suffix;
               }
            }
            updateCounting();
            observing.unobserve(counter);
         }
      }, {
         threshold: 0.6
      });
   });
   counters.forEach(counter => observing.observe(counter));
   /*=======whyus section counter End=========*/

   /*=======FAQ section accordion Start=========*/
   const accordionBtn = document.querySelectorAll('.faq-question');
   accordionBtn.forEach(buttons => {
      buttons.addEventListener('click', function () {
         const faqAnswer = this.nextElementSibling;
         const icons = this.querySelector('i');

         document.querySelectorAll('.faq-answer').forEach(answer => {
            if (answer != faqAnswer) {
               answer.classList.remove('show');
            }
         });

         document.querySelectorAll('.faq-question i').forEach(icon => {
            icon.classList.remove('bi-plus');
            icon.classList.add('bi-plus');
         })

         faqAnswer.classList.toggle('show');

         if (faqAnswer.classList.contains('show')) {
            icons.classList.remove('bi-plus');
            icons.classList.add('bi-dash');
         } else {
            icons.classList.add('bi-plus');
            icons.classList.remove('bi-dash');
         };
      });
   })
   /*=======FAQ section accordion End===========*/

   /*========= scrolltop js Start ==============*/
   const scrollup = document.querySelector('.scrollTop');
   window.addEventListener('scroll', function () {
      if (window.scrollY) {
         scrollup.classList.add('active');
      } else {
         scrollup.classList.remove('active');
      }
   });
   /*========= scrolltop js End ==============*/

   /*========== Position Sticky Start =========*/
   const mainMenu = document.getElementById('header-section');
   window.addEventListener('scroll', function () {
      if (window.scrollY) {
         mainMenu.classList.add('sticky');
         mainMenu.style.top = '0px';
      } else {
         mainMenu.classList.remove('sticky');
      }
   });
   /*========== Position Sticky End ===========*/

   /*========= Typing Text Animation Start ===========*/
   const typeText = document.querySelector('.type-text');
   if (typeText) {
      const text = typeText.getAttribute('data-text');
      let index = 0;

      function typingText() {
         if (index <= text.length) {
            typeText.textContent = text.slice(0, index);
            index++;
            setTimeout(typingText, 100);
         } else {
            setTimeout(() => {
               index = 0;
               typingText();
            },1500)
         }
      }
      typingText();
   }
   /*========== Typing Text Animation End ============*/

   /*========== Duel Currency Code Start =============*/
   let currentCurrency = localStorage.getItem('currency') || 'bdt';
   let currentBilling = 'month';

   const currencyToggle = document.getElementById('currencyToggle');
   const billingToggle = document.getElementById('pricing-toggle');

   function formatAmount(rawAmount, currency) {
      if (currency === 'usd') {
         return parseFloat(rawAmount).toFixed(2);
      } else if (currency === 'bdt') {
         let amountStr = rawAmount.toString();
         if (amountStr.includes(',')) {
            return amountStr;
         } else {
            let num = Number(amountStr);
            return Number.isInteger(num) ? num.toString() : num.toFixed(2);
         }
      }
      return rawAmount;
   }

   function updatePrices() {
    document.querySelectorAll('.price').forEach(price => {
        let symbol = (currentCurrency === 'usd') ? '$' : '৳';
        let rawAmount = price.getAttribute(`data-${currentCurrency}-${currentBilling}`);

        let billingLabel = currentBilling; 
        if (!rawAmount) {
            rawAmount = price.getAttribute(`data-${currentCurrency}-month`);
            billingLabel = 'month';
        }

        if(!rawAmount) return;

        let amount = formatAmount(rawAmount, currentCurrency);

        price.innerHTML = `
            <span class="amount-symbol">${symbol}</span><span class="price-amount">${amount}</span><span class="billing-period">/${billingLabel}</span>
        `;
    });

    // Save only currency
    localStorage.setItem('currency', currentCurrency);
   }


   // Currency Toggle
   if (currencyToggle) {
      currencyToggle.checked = (currentCurrency === 'usd');
      currencyToggle.addEventListener('change', function () {
         currentCurrency = currencyToggle.checked ? 'usd' : 'bdt';
         updatePrices();
      });
   }

   // Billing Toggle (do not save)
   if (billingToggle) {
      billingToggle.checked = (currentBilling === 'year');
      billingToggle.addEventListener('change', function () {
         currentBilling = billingToggle.checked ? 'year' : 'month';
         updatePrices();
      });
   }

   // Initial Load
   updatePrices();

   /*=========== Duel Currency Code End ==============*/

   /*===== Set target attribute social icons =========*/
   const links = document.querySelectorAll('.wp-block-social-links a');
  links.forEach(link => {
    link.setAttribute('target', '_blank');
    link.setAttribute('rel', 'noopener noreferrer');
  });
});
/*===== Set target attribute social icons =========*/
   (function () {
    var showResults;
    jQuery('#search-box').keyup(function () {
        var searchText;
        searchText = jQuery('#search-box').val();
        return showResults(searchText);
    });
    showResults = function (searchText) {
        jQuery('tbody tr:not(:first-child)').hide();
        return jQuery('tbody tr:Contains(' + searchText + ')').show();
    };
    jQuery.expr[':'].Contains = jQuery.expr.createPseudo(function (arg) {
        return function (elem) {
            return jQuery(elem).text().toUpperCase().indexOf(arg.toUpperCase()) >= 0;
        };
    });
}.call(this));

/*========== jQuery plugin setup==========*/
jQuery(document).ready(function () {
   // domain name price Slider
   jQuery('.domain-carousel').owlCarousel({
      loop: true,
      margin: 20,
      nav: true,
      autoplay: true,
      autoplayTimeout: 2000,
      autoplayHoverPause: true,
      smartSpeed: 600,
      responsive: {
         0: {
            items: 2
         },
         600: {
            items: 4
         },
         1000: {
            items: 6
         }
      }
   }).show();

   // testimonials card slider
   jQuery('.testimonial-carousel').owlCarousel({
      loop: true,
      margin: 50,
      nav: true,
      autoplay: true,
      autoplayTimeout: 4000,
      smartSpeed: 1500,
      dots: true,
      center: true,
      items: 3,            
      responsive: {
        0: { items: 1 },
        768: { items: 2 },
        992: { items: 3 }
      }
    });
});
