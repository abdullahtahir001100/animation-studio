$(document).ready(function() {
    /*========== Toggle ==========*/
    $(document).on('click', '.toggle', function() {
        $(".toggle").toggleClass("active");
        $("html").toggleClass("flow");
        $("[nav]").toggleClass("active");
    });
    let offset = 0;
    $(function() {
        // header fix
        offSet = $("body").offset().top;
        offSet = offSet + 5;
        $(window).scroll(function() {
            scrollPos = $(window).scrollTop();
            if (scrollPos >= offSet) {
                $("header").addClass("fix");
            } else {
                $("header").removeClass("fix");
            }
        });
    });

    // _____popup_____*/
    $(document).on("click", ".popBtn", function() {
        var popUp = $(this).data("popup");
        $("body").addClass("flow");
        $(".popup[data-popup= " + popUp + "]").fadeIn();
    });
    $(document).on("click", ".crosBtn", function() {
        $(".popup").fadeOut();
        $("body").removeClass("flow");
    });

    $(".banner-carousel").owlCarousel({
        autoplay: true,
        nav: false,
        navText: [
            '<i class="fa-solid fa-circle-chevron-left"></i>',
            '<i class="fa-solid fa-circle-chevron-right"></i>',
        ],
        // navText: [ 'prev', 'next' ],
        dots: true,
        loop: true,
        autoWidth: false,
        autoHeight: true,
        smartSpeed: 1000,
        autoplayTimeout: 10000,
        margin: 20,
        autoplayHoverPause: true,
        responsive: {
            0: {
                items: 1,
                autoplay: true,
                autoHeight: true,
                dots: true,
                nav: false,
            },
            600: {
                items: 1,
            },
            991: {
                items: 1,
            },
            1000: {
                items: 1,
            },
        },
    });
    // =================owl===========
    $(".testi-carousel").owlCarousel({
        autoplay: true,
        nav: false,
        navText: [
            '<i class="fa-solid fa-circle-chevron-left"></i>',
            '<i class="fa-solid fa-circle-chevron-right"></i>',
        ],
        // navText: [ 'prev', 'next' ],
        dots: true,
        loop: true,
        autoWidth: false,
        autoHeight: true,
        smartSpeed: 1000,
        autoplayTimeout: 10000,
        margin: 20,
        autoplayHoverPause: true,
        responsive: {
            0: {
                items: 1,
                autoplay: true,
                autoHeight: true,
                dots: true,
                nav: false,
            },
            600: {
                items: 1,
            },
            991: {
                items: 2,
            },
            1000: {
                items: 2,
            },
        },
    });
    // ==============datepicker============
    $('.datepicker').datepicker({
        dateFormat: 'MM dd, yy',
        changeMonth: true,
        changeYear: true,
        yearRange: '1900:2060'
    });
    /*----- Card Sec Bar -----*/
    $(document).on('click', '.cardSecBar .lblBtn', function() {
        var checkbox = $(this).parents('.lblBtn').find('input[type=radio]');
        checkbox.prop("checked", !checkbox.prop("checked"));
        $('.cardSec').slideDown('3000');
        $('.paypalSec').slideUp('3000');
    });
    $(document).on('click', '.paypalSecBar .lblBtn', function() {
        var checkbox = $(this).parents('.lblBtn').find('input[type=radio]');
        checkbox.prop("checked", !checkbox.prop("checked"));
        $('.paypalSec').slideDown('3000');
        $('.cardSec').slideUp('3000');
    });

});