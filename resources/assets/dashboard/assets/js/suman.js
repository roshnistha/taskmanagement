

$(document).ready(function () {
    $('.navbar-light .dmenu').hover(function () {
            $(this).find('.sm-menu').first().stop(true, true).slideDown(150);
        }, function () {
            $(this).find('.sm-menu').first().stop(true, true).slideUp(105)
    });
    
    
    $(window).scroll(function() {
      if ($(this).scrollTop() > 200){  
          //$('.top-header').addClass("affix");
      }
      else{
          //$('.top-header').removeClass("affix");
      }
    });
    
});


$(document).ready(function () {
    //Sticky Header
    $(window).scroll(function() {
        if ($(this).scrollTop() > 10){  
            $('.top-header').addClass("sticky-menu");
        }
        else{
            $('.top-header').removeClass("sticky-menu");
        }
    });
    
});


$(document).ready(function () {
    //Tab to top
    $(window).scroll(function() {
        if ($(this).scrollTop() > 1){  
        $('.scroll-top-wrapper').addClass("show");
        }
        else{
        $('.scroll-top-wrapper').removeClass("show");
        }
    });

    $(".scroll-top-wrapper").on("click", function() {
        $("html, body").animate({ scrollTop: 0 }, 600);
        return false;
    });

});