(function ($) {
	$(document).ready(function () {
		"use strict";


		// SANDWICH MENU
		$('.sandwich-btn').on('click', function (e) {
			$(this).toggleClass("open");
			$(".sandwich-menu").toggleClass("open");
		});


		// SEARCH BOX
		$('.search-btn').on('click', function (e) {
			$(".search-box").addClass("open");
		});

		$('.close-btn').on('click', function (e) {
			$(".search-box").removeClass("open");
		});


		// MASONRY
		var $container = $('.masonry');
		$container.masonry({
			itemSelector: '.masonry li'
		});


		// TOOLTIP
		$('[data-toggle="tooltip"]').tooltip()


		// PARALLAX
		$.stellar({
			horizontalScrolling: false,
			verticalOffset: 0,
			responsive: true
		});


		// ODOMETER
		$(".odometer").each(function () {
			$(this).html($(this).data('count'));
		});


		// COUNTER
		if ($('#counter').length) {
			varWaypoint = new Waypoint({
				element: document.getElementById('counter'),
				handler: function (direction) {
					odometer.innerHTML = "126";
					odometer2.innerHTML = "647";
					odometer3.innerHTML = "99";
				},
				offset: '60%'
			})
		}


		// SLIDER
		var swiper = new Swiper('.swiper-container', {
			pagination: {
				el: '.swiper-custom-pagination',
				clickable: true,
				renderBullet: function (index, className) {
					var name = $('.swiper-slide').eq(index).data('text');
					return '<span class="' + className + '"><i>' + '0' + (index + 1) + '</i>' + name + '</span>';
				},
			},
			navigation: {
				nextEl: '.swiper-button-next',
				prevEl: '.swiper-button-prev',
			},
			autoplay: {
				delay: 5000,
				disableOnInteraction: false,
			},
			speed: 700,
			parallax: true,
			loop: true,
		});


		// TESTIMONIALS
		var swiper = new Swiper('.swiper-testimonials', {
			slidesPerView: 1,
			spaceBetween: 0,
			loop: true,
			autoplay: {
				delay: 5000,
				disableOnInteraction: false,
			},
			navigation: {
				nextEl: '.swiper-button-next',
				prevEl: '.swiper-button-prev',
			},
		});


		// CAROUSEL
		var swiper = new Swiper('.swiper-carousel', {
			slidesPerView: 3,
			spaceBetween: 30,
			loop: true,
			autoplay: {
				delay: 5000,
				disableOnInteraction: false,
			},
			navigation: {
				nextEl: '.swiper-button-next',
				prevEl: '.swiper-button-prev',
			},
			breakpoints: {
				1024: {
					slidesPerView: 3,
					spaceBetween: 30,
				},
				768: {
					slidesPerView: 2,
					spaceBetween: 30,
				},
				640: {
					slidesPerView: 1,
					spaceBetween: 20,
				},
				320: {
					slidesPerView: 1,
					spaceBetween: 10,
				}
			}
		});


		// DATA BACKGROUND IMAGE
		var pageSection = $(".bg-image");
		pageSection.each(function (indx) {
			if ($(this).attr("data-background")) {
				$(this).css("background-image", "url(" + $(this).data("background") + ")");
			}
		});


		// FANCYBOX
		$('[data-fancybox]').fancybox({
			transitionEffect: "zoom-in-out",
			animationEffect: "zoom-in-out",
			buttons: [
				"zoom",
				"slideShow",
				"fullScreen",
				"thumbs",
				"close"
			]
		});


	});
	// END DOCUMENT READY


	// STICKY HEADER
	$(window).on("scroll", function () {
		var lastScrollTop = 40;
		var scrollTop = $(this).scrollTop();
		if (scrollTop > lastScrollTop) {
			$('.header').addClass('sticky');
			$('.navbar-brand img').attr('src', 'images/ACE-Logo.png');
		} else {
			$('.header').removeClass('sticky');
			$('.navbar-brand img').attr('src', 'images/ACE-Logo.png');
		}
	});



	// WOW ANIMATION
	var wow = new WOW({
		animateClass: 'animated',
		offset: 50
	});
	wow.init();


	// MASONRY
	$(window).on('load', function () {
		var $container = $('.masonry');
		$container.masonry({
			itemSelector: '.masonry li'
		});
	});

	// SCROLLUP
	$(window).scroll(function () {
		if ($(this).scrollTop() > 400) {
			$('.scrollup').fadeIn();
		} else {
			$('.scrollup').fadeOut();
		}
	});

	$('.scrollup').click(function () {
		$("html, body").animate({
			scrollTop: 0
		}, 600);
		return false;
	});



})(jQuery);