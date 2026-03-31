<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> {{get_phrase('Car listing')}} </title>
    
   <!-- Bootstrap Css -->
   <link rel="stylesheet" href="{{asset('fontend/assets/css/bootstrap.min.css')}}">
   <!-- Jquery Ui Css -->
   <link rel="stylesheet" href="{{asset('fontend/assets/css/jquery-ui.css')}}">
   <!-- Font Awasome Css -->
   <link rel="stylesheet" href="{{asset('fontend/assets/css/all.min.css')}}">
   <!-- Owl Carousel -->
   <link rel="stylesheet" href="{{asset('fontend/assets/css/owl.carousel.min.css')}}">
   <link rel="stylesheet" href="{{asset('fontend/assets/css/owl.theme.default.min.css')}}">
   <!-- Slick Slider Css -->
   <link rel="stylesheet" href="{{asset('fontend/assets/css/slick.css')}}">
   <link rel="stylesheet" href="{{asset('fontend/assets/css/slick-theme.css')}}">
   <!-- toastr css -->
   <link rel="stylesheet" href="http://cdn.bootcss.com/toastr.js/latest/css/toastr.min.css">
   <!-- Main Css -->
   <link rel="stylesheet" href="{{asset('fontend/assets/css/style.css')}}">
   <link rel="stylesheet" href="{{asset('fontend/global/css/style.css')}}">
   <link rel="stylesheet" href="{{asset('fontend/assets/css/responsive.css')}}">
</head>

  <body class="pt-5">
    <div class="main_content paymentContent">
      <div class="paymentHeader d-flex justify-content-between align-items-center">
        <h5 class="title">{{get_phrase('Order summary')}}</h5>
        <a href="{{$payment_details['cancel_url']}}" class="btn-close"></a>
      </div>
      @include('payment.payment_gateway')
    </div>
   
    <script src="{{asset('fontend/assets/js/jquery-3.7.1.min.js')}}"></script>
    <script src="{{asset('fontend/assets/js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{asset('fontend/assets/js/popper.min.js')}}"></script>
    <script src="{{asset('fontend/assets/js/all.min.js')}}"></script>
    <script src="{{asset('fontend/assets/js/owl.carousel.min.js')}}"></script>
    <!-- Slick Slider Js -->
    <script src="{{asset('fontend/assets/js/slick.min.js')}}"></script>
    <!-- toastr js -->
    <script src="http://cdn.bootcss.com/toastr.js/latest/js/toastr.min.js"></script>
    <!--Custom Script-->
    {!! Toastr::message() !!}
    <!-- Jquery Ui Js -->
    <script src="{{asset('fontend/assets/js/jquery-ui.min.js')}}"></script>
    <script src="{{asset('fontend/assets/js/price_range_script.js')}}"></script>
    <script src="{{asset('fontend/assets/js/script.js')}}"></script>
  </body>
</html>