(function ($) {
    "use strict";
  
    // function dynamicCurrentMenuClass(selector) {
    //   let FileName = window.location.href.split("/").reverse()[0];
  
    //   selector.find("li").each(function () {
    //     let anchor = $(this).find("a");
    //     if ($(anchor).attr("href") == FileName) {
    //       $(this).addClass("current");
    //     }
    //   });
    //   selector.children("li").each(function () {
    //     if ($(this).find(".current").length) {
    //       $(this).addClass("current");
    //     }
    //   });
    //   if ("" == FileName) {
    //     selector.find("li").eq(0).addClass("current");
    //   }
    // }
  
  
  
  
  
//   if ($(".main-menu__list").length) {
//     // dynamic current class
//     let mainNavUL = $(".main-menu__list");
//     dynamicCurrentMenuClass(mainNavUL);
//   }
  
  
  if ($(".main-menu__list").length && $(".mobile-nav__container").length) {
    let navContent = document.querySelector(".main-menu__list").outerHTML;
    let mobileNavContainer = document.querySelector(".mobile-nav__container");
    mobileNavContainer.innerHTML = navContent;
  }
  
  
  
  if ($(".sticky-header__content").length) {
    let navContent = document.querySelector(".main-menu").innerHTML;
    let mobileNavContainer = document.querySelector(".sticky-header__content");
    mobileNavContainer.innerHTML = navContent;
  }
  
  
  
  if ($(".mobile-nav__container .main-menu__list").length) {
    let dropdownAnchor = $(
      ".mobile-nav__container .main-menu__list .dropdown > a"
    );
    dropdownAnchor.each(function () {
      let self = $(this);
      let toggleBtn = document.createElement("BUTTON");
      toggleBtn.setAttribute("aria-label", "dropdown toggler");
      toggleBtn.innerHTML = "<i class='fa fa-angle-down'></i>";
      self.append(function () {
        return toggleBtn;
      });
      self.find("button").on("click", function (e) {
        e.preventDefault();
        let self = $(this);
        self.toggleClass("expanded");
        self.parent().toggleClass("expanded");
        self.parent().parent().children("ul").slideToggle();
      });
    });
  }
  
  
  if ($(".mobile-nav__toggler").length) {
    $(".mobile-nav__toggler").on("click", function (e) {
      e.preventDefault();
      $(".mobile-nav__wrapper").toggleClass("expanded");
      $("body").toggleClass("locked");
    });
  }

    // window scroll event

    $(window).on("scroll", function () {
      if ($(".stricked-menu").length) {
        var headerScrollPos = 130;
        var stricky = $(".stricked-menu");
        if ($(window).scrollTop() > headerScrollPos) {
          stricky.addClass("stricky-fixed");
        } else if ($(this).scrollTop() <= headerScrollPos) {
          stricky.removeClass("stricky-fixed");
        }
      }
      if ($(".scroll-to-top").length) {
        var strickyScrollPos = 100;
        if ($(window).scrollTop() > strickyScrollPos) {
          $(".scroll-to-top").fadeIn(500);
        } else if ($(this).scrollTop() <= strickyScrollPos) {
          $(".scroll-to-top").fadeOut(500);
        }
      }
    });
  
  
  
  // if ($(".search-toggler").length) {
  //   $(".search-toggler").on("click", function (e) {
  //     e.preventDefault();
  //     $(".search-popup").toggleClass("active");
  //     $(".mobile-nav__wrapper").removeClass("expanded");
  //     $("body").toggleClass("locked");
  //   });
  // }



    // HERO SLIDER
    var menu = [];
    jQuery('.swiper-slide').each( function(index){
        menu.push( jQuery(this).find('.slide-inner').attr("data-text") );
    });
    var interleaveOffset = 0.5;
    var swiperOptions = {
        loop: true,
        speed: 1000,
        parallax: true,
        autoplay: {
            delay: 7000,
            disableOnInteraction: true,
        },
        pagination: {
          el: '.swiper-pagination',
          clickable: true,
        },
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },

        
    };

    var swiper = new Swiper(".swiper-banner", swiperOptions);

    // DATA BACKGROUND IMAGE
    var sliderBgSetting = $(".slide-bg-image");
    sliderBgSetting.each(function(indx){
        if ($(this).attr("data-background")){
            $(this).css("background-image", "url(" + $(this).data("background") + ")");
        }
    });


    // var swipers = new Swiper(".newbanne-slider", {
    //   loop: true,
    //     speed: 1000,
    //     grabCursor: true,
    //     autoplay: {
    //         delay: 5000,
    //         disableOnInteraction: false,
    //     },
    //   pagination: {
    //     el: ".swiper-pagination",
    //     clickable: true,
    //   },
    // });

     $('.service-list-slider').slick({
      dots: true,
      infinite: true,
      speed: 500,
      slidesToShow: 3,
      slidesToScroll: 1,
      autoplay: true,
      autoplaySpeed: 5000,
      arrows: true,
      nextArrow: '<button class="prev-next"><i class="fas fa-angle-right"></i></button>',
      prevArrow: '<button class="prev-btn"><i class="fas fa-angle-left"></i></button>',
      responsive: [{
        breakpoint: 991,
        settings: {
          slidesToShow: 2,
          slidesToScroll: 1
        }
      },
      {
         breakpoint: 550,
         settings: {
            arrows: false,
            slidesToShow: 1,
            slidesToScroll: 1
         }
      }]
    });


    // const counters = document.querySelectorAll(".counter");

    // counters.forEach((counter) => {
    //   counter.innerText = "0";
    //   const updateCounter = () => {
    //     const target = +counter.getAttribute("data-target");
    //     const count = +counter.innerText;
    //     const increment = target / 200;
    //     if (count < target) {
    //       counter.innerText = `${Math.ceil(count + increment)}`;
    //       setTimeout(updateCounter, 1);
    //     } else counter.innerText = target;
    //   };
    //   updateCounter();
    // });


  //   $(function(){
  //     $('.menu-item-custom .main-menu__list li a').click(function(){
  //         $('.menu-item-custom .main-menu__list li a.active').removeClass('active');
  //         $(this).addClass('active');
  //     });
  // });


    
	$.fn.jQuerySimpleCounter = function( options ) {
    var settings = $.extend({
        start:  0,
        end:    100,
        easing: 'swing',
        duration: 400,
        complete: ''
    }, options );

    var thisElement = $(this);

    $({count: settings.start}).animate({count: settings.end}, {
    duration: settings.duration,
    easing: settings.easing,
    step: function() {
      var mathCount = Math.ceil(this.count);
      thisElement.text(mathCount);
    },
    complete: settings.complete
  });
};


$('#number1').jQuerySimpleCounter({end: 675,duration: 3000});
$('#number2').jQuerySimpleCounter({end: 670,duration: 3000});
$('#number3').jQuerySimpleCounter({end: 895,duration: 2000});
$('#number3').jQuerySimpleCounter({end: 2,duration: 2000});

$(function(){
  $('a[href*=#]').click(function() {
  if (location.pathname.replace(/^\//,'') == this.pathname.replace(/^\//,'')
      && location.hostname == this.hostname) {
          var $target = $(this.hash);
          $target = $target.length && $target || $('[name=' + this.hash.slice(1) +']');
          if ($target.length) {
              var targetOffset = $target.offset().top;
              $('html,body').animate({scrollTop: targetOffset}, 1000);
              return false;
          }
      }
  });
});
  
  })(jQuery);