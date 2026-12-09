// JavaScript Document


$(function () {
  $(window).on("scroll", function () {
    mvHeight = $("#main").height();
    if ($(window).scrollTop() > mvHeight) {
      $("header").addClass("bg");
    } else {
      $("header").removeClass("bg");
    }
  });
  
  $('#menuBtn').click(function () {
    if($('#menu').hasClass('active')){
      $(this).removeClass('active');
      $('#menu').removeClass('active');
      $('header').removeClass('active');
    }else{
      $(this).addClass('active');
      $('#menu').addClass('active');
      $('header').addClass('active');
    }
  });

  
  if($('#fixedArea').length){
    $('#fixedArea .yes').click(function () {
      $('#fixedArea').fadeOut(200);
      $.cookie('ageCheck30', 'on', { expires: 30, path: '/' });
      $('body').removeClass('noScroll');
    });
    if ($.cookie('ageCheck30') !== 'on') {
      $('#fixedArea').fadeIn(0).css('display', 'flex');
      $('body').addClass('noScroll');
    } else {
      $('#fixedArea').fadeOut(200);
      $('body').removeClass('noScroll');
    }
  }
  
  $('a[href^="#"]').click(function () {
    const speed = 400;
    let hedH = $('header').innerHeight();
    let href = $(this).attr("href");
    let target = $(href == "#" || href == "" ? "html" : href);
    let position = target.offset().top;
    $("body,html").animate({ scrollTop: position - hedH - 20 }, speed, "swing");
    return false;
  });
  
  
     $('#menu .inner li span').click(function(){
			$(this).toggleClass('active');
			$(this).next('ul').slideToggle();
		});
  
  
});

$(window).on('scroll load', function(){
	$('#linkArea .col3,#linkArea .inner ul,#store').each(function(){
		var elemPos = $(this).offset().top;
		var scroll = $(window).scrollTop();
		var windowHeight = $(window).height();
		var w = $(window).width();
		var x = 768;
		if (w <= x) {
			if (scroll > elemPos - windowHeight + 150){
				$(this).addClass('fade');
			}
		} else {
			if (scroll > elemPos - windowHeight + 200){
				$(this).addClass('fade');
			}
		}
	});
});

$(function () {
  const iframe_short = document.querySelector("#short");
  const iframe_long = document.querySelector("#long");
  const player_short = new Vimeo.Player(iframe_short);
  const player_long = new Vimeo.Player(iframe_long);

  $(".modal-movie-btn").click(function () {
    $("body").addClass("modal-hidden");
    $(".modal-movie").fadeIn(400).css("display", "flex");
  });
  $(".modal-movie-bg,.modal-movie-close").click(function () {
    $("body").removeClass("modal-hidden");
    $(".modal-movie").fadeOut(400);
    player_short.pause();
    player_long.pause();
  });

  $(".modal-movie-tab button").on("click", function () {
    const index = $(".modal-movie-tab button").index(this);
    $(".modal-movie-tab button").removeClass("active");
    $(this).addClass("active");
    $(".modal-movie-tab-content-box").hide();
    $(".modal-movie-tab-content-box").eq(index).fadeIn();
    player_short.pause();
    player_long.pause();
  });
});