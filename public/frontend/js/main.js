(function ($) {
"user strict";

// preloader
$(window).on('load', function() {
  $(".preloader").delay(800).animate({
    "opacity": "0"
  }, 800, function () {
      $(".preloader").css("display", "none");
  });
});

//Create Background Image
(function background() {
  let img = $('.bg_img');
  img.css('background-image', function () {
    var bg = ('url(' + $(this).data('background') + ')');
    return bg;
  });
})();

// nice-select
$(".nice-select").niceSelect(),

// lightcase
 $(window).on('load', function () {
  $("a[data-rel^=lightcase]").lightcase();
})

// navbar-click
$(".navbar li a").on("click", function () {
  var element = $(this).parent("li");
  if (element.hasClass("show")) {
    element.removeClass("show");
    element.children("ul").slideUp(500);
  }
  else {
    element.siblings("li").removeClass('show');
    element.addClass("show");
    element.siblings("li").find("ul").slideUp(500);
    element.children('ul').slideDown(500);
  }
});

// scroll-to-top
var ScrollTop = $(".scrollToTop");
$(window).on('scroll', function () {
  if ($(this).scrollTop() < 100) {
      ScrollTop.removeClass("active");
  } else {
      ScrollTop.addClass("active");
  }
});

//Odometer
if ($(".statistics-item,.icon-box-items,.counter-single-items").length) {
  $(".statistics-item,.icon-box-items,.counter-single-items").each(function () {
    $(this).isInViewport(function (status) {
      if (status === "entered") {
        for (var i = 0; i < document.querySelectorAll(".odometer").length; i++) {
          var el = document.querySelectorAll('.odometer')[i];
          el.innerHTML = el.getAttribute("data-odometer-final");
        }
      }
    });
  });
}

// faq
$('.faq-wrapper .faq-title').on('click', function (e) {
  var element = $(this).parent('.faq-item');
  if (element.hasClass('open')) {
    element.removeClass('open');
    element.find('.faq-content').removeClass('open');
    element.find('.faq-content').slideUp(300, "swing");
  } else {
    element.addClass('open');
    element.children('.faq-content').slideDown(300, "swing");
    element.siblings('.faq-item').children('.faq-content').slideUp(300, "swing");
    element.siblings('.faq-item').removeClass('open');
    element.siblings('.faq-item').find('.faq-title').removeClass('open');
    element.siblings('.taq-item').find('.faq-content').slideUp(300, "swing");
  }
});

// slider
var mySwiper = new Swiper(".banner-slider .swiper-container", {
  direction: "vertical",
  loop: true,
  parallax: true,
  autoplay: false,
  effect: "slide",
  mousewheelControl: 1,
  autoplay: {
    speed: 1500,
    delay: 4000,
  },
  speed: 1500,
  breakpoints: {
    767: {
      direction: "horizontal",
      parallax: false,
    },
  }
});

var swiper = new Swiper(".property-thumb-slider", {
  slidesPerView: 1,
  spaceBetween: 0,
  loop: true,
  pagination: {
    el: ".swiper-pagination",
    clickable: true,
  },
  navigation: {
    nextEl: '.slider-next',
    prevEl: '.slider-prev',
  },
  autoplay: {
    speed: 1000,
    delay: 3000,
  },
  speed: 1000,
});


var swiper = new Swiper(".property-slider", {
  slidesPerView: 3,
  spaceBetween: 30,
  autoplay: {
    speed: 1000,
    delay: 3000,
  },
  speed: 1000,
  breakpoints: {
    1199: {
    slidesPerView: 3,
    },
    991: {
    slidesPerView: 2,
    },
    767: {
    slidesPerView: 2,
    },
    575: {
    slidesPerView: 1,
    },
  }
});

var swiper = new Swiper(".featured-property-slider", {
  slidesPerView: 1,
  spaceBetween: 30,
  loop: true,
  navigation: {
    nextEl: '.slider-next',
    prevEl: '.slider-prev',
  },
  autoplay: {
    speed: 1000,
    delay: 4000,
  },
  speed: 1500,
});

var swiper = new Swiper(".brand-slider", {
  slidesPerView: 5,
  spaceBetween: 30,
  loop: true,
  autoplay: {
    speed: 1000,
    delay: 3000,
  },
  speed: 1000,
  breakpoints: {
    1199: {
    slidesPerView: 5,
    },
    991: {
    slidesPerView: 4,
    },
    767: {
    slidesPerView: 3,
    },
    575: {
    slidesPerView: 2,
    },
  }
});

var mySwiper = new Swiper(".testimonial-slider .swiper-container", {
  direction: "vertical",
  loop: true,
  parallax: true,
  autoplay: false,
  effect: "slide",
  mousewheelControl: 1,
  autoplay: {
    speed: 1500,
    delay: 3000,
  },
  speed: 1000,
  breakpoints: {
    767: {
      direction: "horizontal",
      parallax: false,
    },
  }
});

$(document).ready(function () {
  var AFFIX_TOP_LIMIT = 300;
  var AFFIX_OFFSET = 110;

  var $menu = $("#menu"),
  $btn = $("#menu-toggle");

  $("#menu-toggle").on("click", function () {
      $menu.toggleClass("open");
      return false;
  });


  $(".docs-nav").each(function () {
      var $affixNav = $(this),
    $container = $affixNav.parent(),
    affixNavfixed = false,
    originalClassName = this.className,
    current = null,
    $links = $affixNav.find("a");

      function getClosestHeader(top) {
          var last = $links.first();

          if (top < AFFIX_TOP_LIMIT) {
              return last;
          }

          for (var i = 0; i < $links.length; i++) {
              var $link = $links.eq(i),
        href = $link.attr("href");

              if (href.charAt(0) === "#" && href.length > 1) {
                  var $anchor = $(href).first();

                  if ($anchor.length > 0) {
                      var offset = $anchor.offset();

                      if (top < offset.top - AFFIX_OFFSET) {
                          return last;
                      }

                      last = $link;
                  }
              }
          }
          return last;
      }


      $(window).on("scroll", function (evt) {
          var top = window.scrollY,
        height = $affixNav.outerHeight(),
        max_bottom = $container.offset().top + $container.outerHeight(),
        bottom = top + height + AFFIX_OFFSET;

          if (affixNavfixed) {
              if (top <= AFFIX_TOP_LIMIT) {
                  $affixNav.removeClass("fixed");
                  $affixNav.css("top", 0);
                  affixNavfixed = false;
              } else if (bottom > max_bottom) {
                  $affixNav.css("top", (max_bottom - height) - top);
              } else {
                  $affixNav.css("top", AFFIX_OFFSET);
              }
          } else if (top > AFFIX_TOP_LIMIT) {
              $affixNav.addClass("fixed");
              affixNavfixed = true;
          }

          var $current = getClosestHeader(top);

          if (current !== $current) {
              $affixNav.find(".active").removeClass("active");
              $current.addClass("active");
              current = $current;
          }
      });
  });
});

// sidebar
$(".sidebar-menu-item > a").on("click", function () {
  var element = $(this).parent("li");
  if (element.hasClass("active")) {
    element.removeClass("active");
    element.children("ul").slideUp(500);
  }
  else {
    element.siblings("li").removeClass('active');
    element.addClass("active");
    element.siblings("li").find("ul").slideUp(500);
    element.children('ul').slideDown(500);
  }
});

// active menu JS
function splitSlash(data) {
  return data.split('/').pop();
}
function splitQuestion(data) {
  return data.split('?').shift().trim();
}
var pageNavLis = $('.sidebar-menu a');
var dividePath = splitSlash(window.location.href);
var divideGetData = splitQuestion(dividePath);
var currentPageUrl = divideGetData;

// find current sidevar element
$.each(pageNavLis,function(index,item){
    var anchoreTag = $(item);
    var anchoreTagHref = $(item).attr('href');
    var index = anchoreTagHref.indexOf('/');
    var getUri = "";
    if(index != -1) {
      // split with /
      getUri = splitSlash(anchoreTagHref);
      getUri = splitQuestion(getUri);
    }else {
      getUri = splitQuestion(anchoreTagHref);
    }
    if(getUri == currentPageUrl) {
      var thisElementParent = anchoreTag.parents('.sidebar-menu-item');
      (anchoreTag.hasClass('nav-link') == true) ? anchoreTag.addClass('active') : thisElementParent.addClass('active');
      (anchoreTag.parents('.sidebar-dropdown')) ? anchoreTag.parents('.sidebar-dropdown').addClass('active') : '';
      (thisElementParent.find('.sidebar-submenu')) ? thisElementParent.find('.sidebar-submenu').slideDown("slow") : '';
      return false;
    }
});

//sidebar Menu
$(document).on('click', '.sidebar-menu-bar', function () {
  $('.sidebar').toggleClass('active');
  $('.navbar-wrapper').toggleClass('active');
  $('.body-wrapper').toggleClass('active');
});

// dashboard-list
$('.dashboard-list-item').on('click', function (e) {
  if(e.target.classList.contains("select-btn")) {
    $(".dashboard-list-item-wrapper .select-btn").text("Select");
    $(e.target).text("Selected");
    return false;
  }
  var element = $(this).parent('.dashboard-list-item-wrapper');
  if (element.hasClass('show')) {
    element.removeClass('show');
    element.find('.preview-list-wrapper').removeClass('show');
    element.find('.preview-list-wrapper').slideUp(300, "swing");
  } else {
    element.addClass('show');
    element.children('.preview-list-wrapper').slideDown(300, "swing");
    element.siblings('.dashboard-list-item-wrapper').children('.preview-list-wrapper').slideUp(300, "swing");
    element.siblings('.dashboard-list-item-wrapper').removeClass('show');
    element.siblings('.dashboard-list-item-wrapper').find('.dashboard-list-item').removeClass('show');
    element.siblings('.dashboard-list-item-wrapper').find('.preview-list-wrapper').slideUp(300, "swing");
  }
});

$(".dashboard-list-item-wrapper .select-btn").click(function(){
  $(".dashboard-list-item-wrapper").removeClass("selected");
  $(this).parents(".dashboard-list-item-wrapper").toggleClass("selected");
});

//info-btn
$(document).on('click', '.info-btn', function () {
  $('.support-profile-wrapper, .chat-user-wrapper').addClass('active');
});
$(document).on('click', '.chat-cross-btn', function () {
  $('.support-profile-wrapper, .chat-user-wrapper').removeClass('active');
});

// invoice-form
$('.invoice-form').on('click', '.add-row-btn', function() {
  $('.add-row-btn').closest('.invoice-form').find('.add-row-wrapper').last().clone().show().appendTo('.results');
});

$(document).on('click','.invoice-cross-btn', function (e) {
e.preventDefault();
$(this).parent().parent().hide(300);
});

//pdf
$('.pdf').on('click', function (e) {
  e.preventDefault();
  $('.pdf-area').addClass('active');
  $('.body-overlay').addClass('active');
});
$('#body-overlay, #pdf-area').on('click', function (e) {
  e.preventDefault();
  $('.pdf-area').removeClass('active');
  $('.body-overlay').removeClass('active');
})

//Notification
$('.notification-icon').on('click', function (e) {
  e.preventDefault();
  if($('.notification-wrapper').hasClass('active')) {
    $('.notification-wrapper').removeClass('active');
    $('.body-overlay').removeClass('show');
  }else {
    $('.notification-wrapper').addClass('active');
    $('.body-overlay').addClass('show');
  }
});
$('#body-overlay').on('click', function (e) {
  e.preventDefault();
  $('.notification-wrapper').removeClass('active');
  $('.body-overlay').removeClass('show');
});

//Profile Upload
function proPicURL(input) {
  if (input.files && input.files[0]) {
      var reader = new FileReader();
      reader.onload = function (e) {
          var preview = $(input).parents('.preview-thumb').find('.profilePicPreview');
          $(preview).css('background-image', 'url(' + e.target.result + ')');
          $(preview).addClass('has-image');
          $(preview).hide();
          $(preview).fadeIn(650);
      }
      reader.readAsDataURL(input.files[0]);
  }
}
$(".profilePicUpload").on('change', function () {
  proPicURL(this);
});

$(".remove-image").on('click', function () {
  $(".profilePicPreview").css('background-image', 'none');
  $(".profilePicPreview").removeClass('has-image');
});

// kyc-form
$('.kyc-form').on('click', '.add-row-btn', function() {
  $('.add-row-btn').closest('.kyc-form').find('.add-row-wrapper').last().clone().show().appendTo('.results');
});

$(document).on('click','.kyc-cross-btn', function (e) {
e.preventDefault();
$(this).parent().parent().hide(300);
});

// switch-toggles
$(document).ready(function(){
  $.each($(".switch-toggles"),function(index,item) {
    var firstSwitch = $(item).find(".switch").first();
    var lastSwitch = $(item).find(".switch").last();
    if(firstSwitch.attr('data-value') == null) {
      $(item).find(".switch").first().attr("data-value",true);
      $(item).find(".switch").last().attr("data-value",false);
    }
    if($(item).hasClass("active")) {
      $(item).find('input').val(firstSwitch.attr("data-value"));
    }else {
      $(item).find('input').val(lastSwitch.attr("data-value"));
    }
  });
});

$('.switch-toggles .switch').on('click', function () {
  $(this).parents(".switch-toggles").toggleClass('active');
  $(this).parents(".switch-toggles").find("input").val($(this).attr("data-value"));
});

// f-dropdown
(function( $ ){
  $.fn.mySelectDropdown = function(options) {
    return this.each(function() {
      var $this = $(this);
      $this.each(function () {
        var dropdown = $("<div />").addClass("f-dropdown selectDropdown");
        if($(this).is(':disabled'))
          dropdown.addClass('disabled');
        $(this).wrap(dropdown);
        var label = $("<span />").append($("<span />")
          .text($(this).attr("placeholder"))).insertAfter($(this));
        var list = $("<ul />");
        $(this)
          .find("option")
          .each(function () {
            var image = $(this).data('image');
            if(image) {
              list.append($("<li />").append(
                $("<a />").attr('data-val',$(this).val())
                .html(
                  $("<span />").append($(this).text())
                ).prepend('<img src="'+image+'">')
              ));
            } else if($(this).val() != '') {
              list.append($("<li />").append(
                $("<a />").attr('data-val',$(this).val())
                .html(
                  $("<span />").append($(this).text())
                )
              ));
            }
          });
        list.insertAfter($(this));
        if ($(this).find("option:selected").length > 0 && $(this).find("option:selected").val() != '') {
          list.find('li a[data-val="' + $(this).find("option:selected").val() + '"]').parent().addClass("active");
          $(this).parent().addClass("filled");
          label.html(list.find("li.active a").html());
        }
      });
      if(!$(this).is(':disabled')) {
        $(this).parent().on("click", "ul li a", function (e) {
          e.preventDefault();
          var dropdown = $(this).parent().parent().parent();
          var active = $(this).parent().hasClass("active");
          var label = active
            ? $(this).html()
            : $(this).html();
          dropdown.find("option").prop("selected", false);
          dropdown.find("ul li").removeClass("active");
          dropdown.toggleClass("filled", !active);
          dropdown.children("span").html(label);
          if (!active) {
            dropdown
              .find('option[value="' + $(this).attr('data-val') + '"]')
              .prop("selected", true);
            $(this).parent().addClass("active");
          }
          dropdown.removeClass("open");
        });
        $this.parent().on("click", "> span", function (e) {
          var self = $(this).parent();
          self.toggleClass("open");
        });
        $(document).on("click touchstart", function (e) {
          var dropdown = $this.parent();
          if (dropdown !== e.target && !dropdown.has(e.target).length) {
            dropdown.removeClass("open");
          }
        });
      }
    });
  };
})( jQuery );
$('select.f-dropdown').mySelectDropdown();

// custom Select
$('.custom-select').on('click', function (e) {
  e.preventDefault();
  $(".custom-select-wrapper").removeClass("active");
  if($(this).siblings(".custom-select-wrapper").hasClass('active')) {
    $(this).siblings(".custom-select-wrapper").removeClass('active');
    $('.body-overlay').removeClass('active');
  }else {
    $(this).siblings(".custom-select-wrapper").addClass('active');
    $('.body-overlay').addClass('active');
  }
});
$('#body-overlay').on('click', function (e) {
  e.preventDefault();
  $('.custom-select-wrapper').removeClass('active');
  $('.body-overlay').removeClass('active');
});

$('.custom-option').on('click', function(){
  $(this).parent().find(".custom-option").removeClass("active");
  $(this).addClass('active');
  var flag = $(this).find("img").attr("src");
  var currencyCode = $(this).find(".custom-currency").text();
  $(this).parents(".custom-select-wrapper").siblings(".custom-select").find(".custom-select-inner").find(".custom-currency").text(currencyCode);
  $(this).parents(".custom-select-wrapper").siblings(".custom-select").find(".custom-select-inner").find("img").attr("src",flag);
  $(this).parents(".custom-select-wrapper").removeClass("active");
  $('.body-overlay').removeClass('active');
});

$('.custom-option').on('click', function(){
  $(this).parent().find(".custom-option").removeClass("active");
  $(this).addClass('active');
  var method = $(this).find(".title").text();
  $(this).parents(".custom-select-wrapper").siblings(".custom-select").find(".custom-select-inner").find(".method").text(method);
  $(this).parents(".custom-select-wrapper").removeClass("active");
  $('.body-overlay').removeClass('active');
});

//price toggle
$('.price-input').on('click', function (e) {
  e.preventDefault();
  if($('.widget-range-area').hasClass('active')) {
    $('.price-input').removeClass('active');
    $('.widget-range-area').removeClass('active');
    $('.body-overlay').removeClass('active');
  }else {
    $('.price-input').addClass('active');
    $('.widget-range-area').addClass('active');
    $('.body-overlay').addClass('active');
  }
});
$('#body-overlay').on('click', function (e) {
  e.preventDefault();
  $('.price-input').removeClass('active');
  $('.widget-range-area').removeClass('active');
  $('.body-overlay').removeClass('active');
});

//advanced options toggle
$('.advanced-options-btn').on('click', function (e) {
  e.preventDefault();
  if($('.advanced-form-wrapper').hasClass('active')) {
    $('.advanced-options-btn').removeClass('active');
    $('.advanced-form-wrapper').removeClass('active');
    $('.body-overlay').removeClass('open');
  }else {
    $('.advanced-options-btn').addClass('active');
    $('.advanced-form-wrapper').addClass('active');
    $('.body-overlay').addClass('open');
  }
});
$('#body-overlay').on('click', function (e) {
  e.preventDefault();
  $('.advanced-options-btn').removeClass('active');
  $('.advanced-form-wrapper').removeClass('active');
  $('.body-overlay').removeClass('open');
});

// footer toggle
$('.footer-more-btn').on('click', function(){
  $(this).toggleClass('active');
  $(this).parents('.footer-widget').find('.footer-list').toggleClass("show-more");
});

// team hover
$(document).on('mouseover', '.team-item', function () {
  $(this).addClass('active');
  $('.team-item').removeClass('active');
  $(this).addClass('active');
});

//acoount-toggle
$('.header-account-bar').on('click', function () {
  $('.account-section').addClass('active');
});
$('.account-close').on('click', function () {
  $('.account-section').addClass('duration');
  setTimeout(signupRemoveClass, 200);
  setTimeout(signupRemoveClass2, 200);
});
function signupRemoveClass() {
  $('.account-section').removeClass("active");
}
function signupRemoveClass2() {
  $('.account-section').removeClass("duration");
}
$('.account-control-btn').on('click', function () {
  $('.account-area').toggleClass('change-form');
});

// select-2 init
$('.select2-basic').select2();
$('.select2-multi-select').select2();
$(".select2-auto-tokenize").select2({
tags: true,
tokenSeparators: [',']
});

// floor-list
$('.property-plan-list-item').on('click', function (e) {
  var element = $(this).parent('.property-plan-list-item-wrapper');
  if (element.hasClass('show')) {
    element.removeClass('show');
    element.find('.property-thumb-list-wrapper').removeClass('show');
    element.find('.property-thumb-list-wrapper').slideUp(300, "swing");
  } else {
    element.addClass('show');
    element.children('.property-thumb-list-wrapper').slideDown(300, "swing");
    element.siblings('.property-plan-list-item-wrapper').children('.property-thumb-list-wrapper').slideUp(300, "swing");
    element.siblings('.property-plan-list-item-wrapper').removeClass('show');
    element.siblings('.property-plan-list-item-wrapper').find('.dashboard-list-item').removeClass('show');
    element.siblings('.property-plan-list-item-wrapper').find('.property-thumb-list-wrapper').slideUp(300, "swing");
  }
});

// password
$(document).ready(function() {
  $(".show_hide_password .show-pass").on('click', function(event) {
      event.preventDefault();
      if($(this).parent().find("input").attr("type") == "text"){
          $(this).parent().find("input").attr('type', 'password');
          $(this).find("i").addClass( "fa-eye-slash" );
          $(this).find("i").removeClass( "fa-eye" );
      }else if($(this).parent().find("input").attr("type") == "password"){
          $(this).parent().find("input").attr('type', 'text');
          $(this).find("i").removeClass( "fa-eye-slash" );
          $(this).find("i").addClass( "fa-eye" );
      }
  });
});

// chat
$('.card-header-user-area').on('click', function (e) {
  $(this).parent().find('.card-header-user-area').removeClass('active');
  $(this).addClass('active');
  $(".chat-wrapper").addClass("active")
});

})(jQuery);



function getAllCountries(hitUrl,targetElement = $(".country-select"),errorElement = $(".country-select").siblings(".select2")) {
    if(targetElement.length == 0) {
      return false;
    }
    var CSRF = $("meta[name=csrf-token]").attr("content");
    var data = {
        _token      : CSRF,
    };
    $.post(hitUrl,data,function() {
        // success
        $(errorElement).removeClass("is-invalid");
        $(targetElement).siblings(".invalid-feedback").remove();
    }).done(function(response){
        // Place States to States Field
        var options = "<option selected disabled>Select Country</option>";
        var selected_old_data = "";
        if($(targetElement).attr("data-old") != null) {
            selected_old_data = $(targetElement).attr("data-old");
        }
        $.each(response,function(index,item) {
            options += `<option value="${item.name}" data-id="${item.id}" data-mobile-code="${item.mobile_code}" data-currency-name="${item.currency_name}" data-currency-code="${item.currency_code}" data-currency-symbol="${item.currency_symbol}" ${selected_old_data == item.name ? "selected" : ""}>${item.name}</option>`;
        });

        allCountries = response;

        $(targetElement).html(options);
    }).fail(function(response) {
        var faildMessage = "Something went wrong! Please try again";
        var faildElement = `<span class="invalid-feedback" role="alert">
                                <strong>${faildMessage}</strong>
                            </span>`;
        $(errorElement).addClass("is-invalid");
        if($(targetElement).siblings(".invalid-feedback").length != 0) {
            $(targetElement).siblings(".invalid-feedback").text(faildMessage);
        }else {
            errorElement.after(faildElement);
        }
    });
  }
  // getAllCountries();

  /**
   * Function for reload the all countries that already loaded by using getAllCountries() function.
   * @param {string} targetElement
   * @param {string} errorElement
   * @returns
   */
  function reloadAllCountries(targetElement,errorElement = $(".country-select").siblings(".select2")) {
    if(allCountries == "" || allCountries == null) {
      // alert();
      return false;
    }
    var options = "<option selected disabled>Select Country</option>";
    var selected_old_data = "";
    if($(targetElement).attr("data-old") != null) {
      selected_old_data = $(targetElement).attr("data-old");
    }
    $.each(allCountries,function(index,item) {
      options += `<option value="${item.name}" data-id="${item.id}" data-currency-name="${item.currency_name}" data-currency-code="${item.currency_code}" data-currency-symbol="${item.currency_symbol}" ${selected_old_data == item.name ? "selected" : ""}>${item.name}</option>`;
    });
    $(targetElement).html(options);
  }


  function placePhoneCode(code) {
  if(code != undefined) {
      code = code.replace("+","");
      code = "+" + code;
      $("input.phone-code").val(code);
      $("div.phone-code").html(code);
  }
}



/**
 * Function for make ajax request for switcher
 * @param {HTML DOM} inputName
 * @param {AJAX URL} hitUrl
 * @param {URL METHOD} method
 */
function switcherAjax(hitUrl,method = "PUT") {
  $(document).on("click",".event-ready",function(event) {
    var inputName = $(this).parents(".switch-toggles").find("input").attr("name");
    if(inputName == undefined || inputName == "") {
      return false;
    }
    $(this).parents(".switch-toggles").find(".switch").removeClass("event-ready");
    var input = $(this).parents(".switch-toggles").find("input[name="+inputName+"]");
    var eventElement = $(this);
    if(input.length == 0) {
        alert("Input field not found.");
        $(this).parents(".switch-toggles").find(".switch").addClass("event-ready");
        $(this).find(".btn-ring").hide();
        return false;
    }
    var CSRF = $("head meta[name=csrf-token]").attr("content");
    var dataTarget = "";
    if(input.attr("data-target")) {
        dataTarget = input.attr("data-target");
    }
    var inputValue = input.val();
    var data = {
      _token: CSRF,
      _method: method,
      data_target: dataTarget,
      status: inputValue,
      input_name: inputName,
    };
    $.post(hitUrl,data,function(response) {
      throwMessage('success',response.message.success);
      // Remove Loading animation
    //   $(event.target).find(".btn-ring").hide();
    }).done(function(response){
      let redirect = response?.data?.redirect_url ?? false;
      if(redirect) {
        window.location.href = redirect;
      }
    //   $(eventElement).parents(".switch-toggles").find(".switch").addClass("event-ready");
    //   $(eventElement).parents(".switch-toggles.btn-load").toggleClass('active');
      var dataValue = $(eventElement).parents(".switch-toggles").find(".switch").last().attr("data-value");
      if($(eventElement).parents(".switch-toggles").hasClass("active")) {
        dataValue = $(eventElement).parents(".switch-toggles").find(".switch").first().attr("data-value");
        $(eventElement).parents(".switch-toggles").find(".switch").first().find(".btn-ring").hide();
      }
      $(eventElement).parents(".switch-toggles.btn-load").find("input").val(dataValue);
    //   $(eventElement).parents(".switch-toggles").find(".switch").find(".btn-ring").hide();
    }).fail(function(response) {
        var response = JSON.parse(response.responseText);
        throwMessage(response.type,response.message.error);
        $(eventElement).parents(".switch-toggles").find(".switch").addClass("event-ready");
        // $(eventElement).parents(".switch-toggles").find(".btn-ring").hide();
        return false;
    });
  });
}
