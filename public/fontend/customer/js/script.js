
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

  const tooltipTriggerList = document.querySelectorAll(
    '[data-bs-toggle="tooltip"]'
  );
  const tooltipList = [...tooltipTriggerList].map(
    (tooltipTriggerEl) => new bootstrap.Tooltip(tooltipTriggerEl)
  );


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



	$('.nice-control').niceSelect();
	$('#summernote').summernote({
    tabsize: 2,
      height: 120,
      
    });


});

