
  // sticky header
  $(window).scroll(function(){
	if($(document).scrollTop() < 1){
		$('.fixed-header').removeClass('active-header');
	}
	 else if($(document).scrollTop() > 300){
		$('.fixed-header').addClass('active-header');
	}
	 else{
		$('.fixed-header').addClass('fixed');
	}
  });  

$('document').ready(function(){
	$(".toggle-icon").click(function(){
        $(".menu-items").addClass("open");
        $(this).hide();
        $(".crose-icon").show();
      })
      $(".crose-icon").click(function(){
          $(".menu-items").removeClass("open");
          $(this).hide();
          $(".toggle-icon").show();
      })

	//   Map View
	$('.view_map').click(function(){
		$('.entry-map').slideToggle();
		$(this).toggleClass('bg-color');
	});

	// Search Icon Box
	$('.small-show').click(function(){
		$('.small-search').toggleClass('active');
	});
	$('.brand-group').owlCarousel({
		loop:true,
		autoplay:true,
		margin:10,
		dots:false,
		nav:false,
		responsive:{
			0:{
				items:1
			},
			576:{
				items:2
			},
			767:{
				items:3
			},
			992:{
				items:4
			},
			1140:{
				items:6
			},
			1200:{
				items:6
			}
		}
	})
	$('.slider-image').owlCarousel({
		loop:true,
		autoplay:true,
		margin:10,
		nav:true,
		responsive:{
			0:{
				items:1
			},
			600:{
				items:1
			},
			1000:{
				items:1
			}
		}
	})
	// Details Image Slider
	$('.motion-image-group').owlCarousel({
		loop:true,
		autoplay:true,
		margin:10,
		dots:false,
		nav:true,
        navText:['<i class="fa-solid fa-chevron-left"></i>','<i class="fa-solid fa-chevron-right"></i>'],
		responsive:{
			0:{
				items:1
			},
			600:{
				items:1
			},
			1000:{
				items:1
			}
		}
	})
	$('.small-image-group').owlCarousel({
		loop:true,
		autoplay:true,
		margin:7,
		dots:false,
		nav:true,
        navText:['<i class="fa-solid fa-chevron-left"></i>','<i class="fa-solid fa-chevron-right"></i>'],
		responsive:{
			0:{
				items:2
			},
			576:{
				items:3
			},
			767:{
				items:5
			},
			992:{
				items:8
			}
		}
	})


	  // Flat Datepiker
	  $("#flat").flatpickr({
        enableTime: true,
        dateFormat: "F, d Y h:i K",
       
    });


	$('.nice-control').niceSelect();
	// Venobox
	$('.venobox').venobox();


});

// $(window).scroll(function() {
//     var elem = '#flat';
//     var bottom_of_element = Math.floor($(elem).offset().top + $(elem).outerHeight());
// 	//var bottom_of_screen = Math.floor($(window).scrollTop() + window.innerHeight + 1500); //1200 t
//     $('.flatpickr-calendar').css('top', bottom_of_element+'px')
//     console.log(bottom_of_element);
// });



  // Testimonials Carousel Slick
  $(".testimonials-carousel").slick({
	infinite: true,
	slidesToShow: 3,
	slidesToScroll: 1,
	centerMode: false,
	centerPadding: "10px",
	arrows: false,
	dots: true,
	// autoplay: true,
	responsive: [
	{
		breakpoint: 1000,
		settings: {
		slidesToShow: 5,
		},
	},
	{
		breakpoint: 992,
		settings: {
		centerMode: false,
		slidesToShow: 2,
		},
	},
	{
		breakpoint: 768,
		settings: {
		centerMode: false,
		slidesToShow: 1,
		},
	},
	{
		breakpoint: 376,
		settings: {
		centerMode: false,
		slidesToShow: 1,
		},
	},
	],
});

// $("#price-slider2").slider({
//     range: true,
//     orientation: "horizontal",
//     min: 0,
//     max: 100,
//     values: [0, 100],
//     step: 1,

//   slide: function (event, ui) {
// 	// Call the onchange event and submit the form
// 	clearTimeout(submitTimeout);
// 	// Set a new timeout to submit the form after 500 milliseconds
// 	submitTimeout = setTimeout(function() {
// 		document.getElementById('listing_filter').submit();
// 	}, 2000);
//     if (ui.values[0] == ui.values[1]) {
//       return false;
//     }
    
//     $("#min_price2").val(ui.values[0]);
//     $("#max_price2").val(ui.values[1]);
//   }
// });