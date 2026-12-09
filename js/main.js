(function ($) {
  "use strict";

  // Sticky Header on Scroll
  $(window).on('scroll', function () {
    var scroll = $(window).scrollTop();
    if (scroll < 50) {
      $("#sticky-header").removeClass("sticky");
    } else {
      $("#sticky-header").addClass("sticky");
    }
  });

  $(document).ready(function () {
    // Mobile Drawer Menu (SlickNav)
    var menu = $('ul#navigation');
    if (menu.length && $.fn.slicknav) {
      menu.slicknav({
        prependTo: ".mobile_menu",
        closedSymbol: '+',
        openedSymbol: '-'
      });
    }

    // Nice Select (guarded so subpages without nice-select never error)
    if ($.fn.niceSelect && $('select.wide').length) {
      $('select.wide').niceSelect();
    }

    // Owl Carousels (guarded)
    if ($.fn.owlCarousel) {
      if ($('.slider_active').length) {
        $('.slider_active').owlCarousel({
          loop: true,
          margin: 0,
          items: 1,
          autoplay: true,
          navText: ['<i class="ti-angle-left"></i>', '<i class="ti-angle-right"></i>'],
          nav: true,
          dots: false,
          autoplayHoverPause: true,
          autoplaySpeed: 800,
          animateOut: 'fadeOut',
          animateIn: 'fadeIn'
        });
      }

      if ($('.testmonial_active').length) {
        $('.testmonial_active').owlCarousel({
          loop: true,
          margin: 0,
          items: 1,
          autoplay: true,
          nav: false,
          dots: true,
          autoplayHoverPause: true,
          autoplaySpeed: 800
        });
      }
    }

    // Magnific Popup (guarded)
    if ($.fn.magnificPopup) {
      if ($('.popup-image').length) {
        $('.popup-image').magnificPopup({
          type: 'image',
          gallery: { enabled: true }
        });
      }
      if ($('.popup-video').length) {
        $('.popup-video').magnificPopup({ type: 'iframe' });
      }
    }

    // WOW Animations (guarded)
    if (typeof WOW !== 'undefined') {
      new WOW().init();
    }

    // CounterUp (guarded)
    if ($.fn.counterUp && $('.counter').length) {
      $('.counter').counterUp({ delay: 10, time: 2000 });
    }

    // ScrollUp (guarded)
    if ($.scrollUp) {
      $.scrollUp({
        scrollName: 'scrollUp',
        topDistance: '800',
        topSpeed: 300,
        animation: 'fade',
        animationInSpeed: 200,
        animationOutSpeed: 200,
        scrollText: '<i class="fa fa-angle-double-up"></i>',
        activeOverlay: false
      });
    }
  });
})(jQuery);
