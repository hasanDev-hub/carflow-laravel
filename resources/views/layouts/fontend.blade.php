<!DOCTYPE html>
<html lang="en">
<head>
    @include('fontend/site_meta')
    
    <link rel="shortcut icon" href="{{asset('storage/logo/'.get_frontend_settings('favicon'))}}" />
   <!-- Bootstrap Css -->
   <link rel="stylesheet" href="{{asset('fontend/assets/css/bootstrap.min.css')}}">
   <!-- Jquery Ui Css -->
   <link rel="stylesheet" href="{{asset('fontend/assets/css/jquery-ui.css')}}">
   <!-- nice select css -->
   <link rel="stylesheet" href="{{asset('fontend/assets/css/nice-select.css')}}">
   <!-- Font Awasome Css -->
   <link rel="stylesheet" href="{{asset('fontend/assets/css/all.min.css')}}">
   <!-- Owl Carousel -->
   <link rel="stylesheet" href="{{asset('fontend/assets/css/owl.carousel.min.css')}}">
   <link rel="stylesheet" href="{{asset('fontend/assets/css/owl.theme.default.min.css')}}">
   <!-- Slick Slider Css -->
   <link rel="stylesheet" href="{{asset('fontend/assets/css/slick.css')}}">
   <link rel="stylesheet" href="{{asset('fontend/assets/css/slick-theme.css')}}">     
    <!-- Flatipiker Css -->
    <link rel="stylesheet" href="{{asset('fontend/assets/css/flatpickr.min.css')}}">
    <link rel="stylesheet" href="{{asset('fontend/assets/css/dark.css')}}">
    <!-- Venobox Css -->
    <link rel="stylesheet" href="{{asset('fontend/assets/css/venobox.min.css')}}">
    <!-- toastr css -->
    <link rel="stylesheet" href="{{asset('assets/css/toastr.min.css')}}">
    <!-- Main Css -->
    <link rel="stylesheet" href="{{asset('fontend/assets/css/style.css')}}">
    <link rel="stylesheet" href="{{asset('fontend/global/css/style.css')}}">
    <link rel="stylesheet" href="{{asset('fontend/customer/css/style.css')}}">
    <link rel="stylesheet" href="{{asset('fontend/assets/css/responsive.css')}}">
    <script src="{{asset('fontend/assets/js/jquery-3.7.1.min.js')}}"></script>
    <!-- summernote css -->
    <link href="{{asset('assets/summernote/summernote-lite.min.css')}}" rel="stylesheet">

</head>
<body>
     <!-- Header Area Start -->
     <header class="header-area fixed-header">
        <div class="container">
            <div class="row">
                <div class="col-lg-2 col-md-6 col-sm-6 col-6">
                    <a href="{{route('home')}}" class="logo">
                        @if(file_exists('public/storage/logo/'.get_frontend_settings('dark_logo')))
                            <img src="{{asset('storage/logo/'.get_frontend_settings('dark_logo'))}}" alt="....">
                        @else
                            <img src="{{asset('storage/image/logo.png')}}" alt="" width="50%">
                        @endif
                    </a>
                </div>
                <div class="col-lg-9 menu-items">
                    <nav class="navbar">
                        <ul class="header-menu d-flex align-item-center">
                            <li><a href="{{route('home')}}"> {{get_phrase('Home')}} </a></li>
                            <li><a href="{{route('listings-filter',['view'=>'grid','condition'=>'new'])}}">{{get_phrase('New cars')}}</a></li>
                            <li><a href="{{route('listings-filter',['view'=>'grid','condition'=>'used'])}}">{{get_phrase('Used cars')}}</a></li>
                            <li><a href="{{route('listings',['view'=>'grid'])}}"> {{get_phrase('Listing')}} </a></li>
                            <li><a href="{{route('pricing')}}">{{get_phrase('Pricing')}}</a></li>
                            <li><a href="{{route('blogs')}}">{{get_phrase('Blog')}}</a></li>
                            <li><a href="{{route('contact')}}">{{get_phrase('Contact')}}</a></li>
                        </ul>
                    </nav>
                </div>
                <div class="col-lg-1 col-md-6 col-sm-6 col-6">
                    <div class="header-right">
                        @if(user('id'))
                            <!-- User Profile Start -->
                                <div class="user-profile">
                                    <button class="us-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    @php $image_folder = user('role') == 1?'profile':'user'; @endphp
                                    <img src="{{get_image('storage/'.$image_folder.'/'.user('image'))}}" alt="user-img">
                                </button>
                                <ul class="dropdown-menu dropmenu-end">
                                    <li><a class="dropdown-item" href="{{route('customer/account')}}"><i class="fa-solid fa-user"></i> {{get_phrase('Profile')}} </a></li>
                                    <li><a class="dropdown-item" href="{{route('logout')}}"><i class="fa-solid fa-arrow-right-from-bracket"></i>  {{get_phrase('Logout')}} </a></li>
                                </ul>
                          <!-- User Profile End -->
                            
                        @else
                            <a href="{{route('login')}}" class="eBtn"> {{get_phrase('Login')}} </a>
                            @endif
                            <span class="toggle-icon"><i class="fa-solid fa-bars"></i></span>
                            <span class="crose-icon"><i class="fa-solid fa-xmark"></i></span>
                    </div>
                </div>
            </div>
        </div>
    </header>
<!-- Header Area End  -->
<style>
    .fa-heart {
        color: #007EE5;
        margin: 6px;
    }
</style>

@yield('fontend_layout')



<script>
    "use strict";
    function wishlist_toggle(url, id){
        $.ajax({
            url: url,
            type: "Get",
            headers: {'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')},
            success: function(result){
                if(result == 1){
                    $("#wishlist-icon"+id).html('<i class="fas fa-heart"></i>')
                }else{
                    $("#wishlist-icon"+id).html('<i class="far fa-heart"></i>')
                }
            }
        });
    }

    function message_load(url){
        $.ajax({
            url: url,
            success: function(result){
                $(".ct_col_main").html(result)
            }
        });
    }
  
</script>

<!-- Footer  Area Start   -->
<footer class="footer-area mt-0">
    <!-- Footer Top Content Start -->
        <div class="footer-content">
            <div class="container">
                <div class="row mb-70">
                    <div class="col-lg-8 col-md-6 wow fadeInUp" data-wow-duration="1000ms" data-wow-delay="400ms">
                        <div class="newslater-text single-footer">
                            <h3 class="mb-3 f-24"> {{get_settings('newsleter_footer_text')}} </h3>
                            <p> {{get_settings('newsleter_short_text')}} </p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-duration="1000ms" data-wow-delay="500ms">
                       <form action="{{route('subscribe')}}" class="newslater-form" method="POST" enctype="multipart/form-data">
                        @csrf
                            <input type="email" placeholder="{{get_phrase('Enter your email Address')}}" class="form-control" id="subscribe_email" name="email" required>
                            <button class="n_btn" type="submit">{{get_phrase('Subscribe')}}</button>
                        </form>
                    </div>
                </div>
                <div class="row flex-column-reverse flex-sm-row mt-50">
                      <div class="col-lg-4 col-md-6 col-sm-6 col-12 wow fadeInUp" data-wow-duration="1000ms" data-wow-delay="400ms">
                          <!-- Footer Logo Start -->
                        <div class="single-footer">
                        
                            <a href="{{route('home')}}">
                                @if(file_exists('public/storage/logo/'.get_frontend_settings('footer_logo')))
                                    <img src="{{asset('storage/logo/'.get_frontend_settings('footer_logo'))}}" alt="" width="50%">
                                @else
                                    <img src="{{asset('storage/image/logo.png')}}" alt="" width="50%">
                                @endif
                            </a>
                            <!-- Footer Logo End -->
                            <p class="des">{{get_frontend_settings('footer_description')}}</p>
                        </div>
                         <!-- End Footer Link Column -->
                      </div>
                    <div class="col-lg-2 col-md-6 col-sm-6 col-12 wow fadeInUp" data-wow-duration="1000ms" data-wow-delay="550ms">
                        <div class="single-footer">
                            <h3> {{get_phrase('Model')}} </h3>
                                <ul class="footer-menu-link">
                                   @foreach (App\Models\Listing_element::where('element_title', 'brand')->limit(4)->get() as $item)    
                                   <li>
                                       <a href="{{asset('home-page-filter?condition=all&brand='.$item->id.'&model=all&year=all')}}"> {{$item->element_name}} </a>
                                   </li>
                                   @endforeach
                                </ul>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-6 col-sm-6 col-12 wow fadeInUp" data-wow-duration="1000ms" data-wow-delay="600ms">
                        <div class="single-footer">
                            <h3> {{get_phrase('Car Type')}} </h3>
                                 <ul class="footer-menu-link">
                                    @foreach (App\Models\Listing_element::where('element_title', 'car_type')->limit(4)->get() as $item)    
                                   <li>
                                       <a href="{{asset('listing-filter?view=grid&location=&condition=new&car_type='.$item->id)}}"> {{$item->element_name}} </a>
                                   </li>
                                   @endforeach
                                 </ul>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-6 col-sm-6 col-12 wow fadeInUp" data-wow-duration="1000ms" data-wow-delay="470ms">
                        <div class="single-footer">
                            <h3> {{get_phrase('Quick Links')}} </h3>
                                 <ul class="footer-menu-link">
                                    <li>
                                        <a href="{{route('listings-filter',['view'=>'grid','condition'=>'new'])}}"> {{get_phrase('New Cars')}} </a>
                                    </li>
                                    <li>
                                        <a href="{{route('listings-filter',['view'=>'grid','condition'=>'used'])}}"> {{get_phrase('Used Cars')}} </a>
                                    </li>
                                    <li>
                                        <a href="{{route('pricing')}}"> {{get_phrase('Pricing')}} </a>
                                    </li>
                                    <li>
                                        <a href="{{route('contact')}}"> {{get_phrase('Contact us')}} </a>
                                    </li>
                                 </ul>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-6 col-sm-6 col-12 wow fadeInUp" data-wow-duration="1000ms" data-wow-delay="700ms">
                        <div class="single-footer">
                            <h3> {{get_phrase('Contact Us')}} </h3>
                            <ul class="contact ">
                                <li><a href="mailto:{{get_settings('system_email')}}"><i class="fa-solid fa-envelope"></i> 
                                <span>{{get_settings('system_email')}}</span>
                                </a></li>
                                <li><a href="tel:{{get_settings('phone')}}" class="contact-num"><i class="fa-solid fa-phone"></i> 
                                <span>{{get_settings('phone')}}</span>
                               </a></li>
                            </ul>
                             
                        </div>
                    </div>
                    <!-- End Footer Link Column -->
               </div>
        </div>  
    
    
        <!-- Footer Top Content End -->
        <!-- Footer Bottom  Content Area Start -->
        <div class="footer-bottom-content">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 col-md-12">
                        <div class="copyright-text text-left">
                            <p>{{get_frontend_settings('directory_title')}}</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-12">
                        <div class="social-link f-social-links">
                            <ul>
                                <li><a href="{{ get_frontend_settings('facebook_link') }}" target="_blank"><i class="fa-brands fa-facebook-f"></i></a></li>
                                <li><a href="{{ get_frontend_settings('twitter_link') }}" target="_blank"><i class="fa-brands fa-twitter"></i></a></li>
                                <li><a href="{{ get_frontend_settings('linkedin_link') }}" target="_blank"><i class="fa-brands fa-linkedin-in"></i></a></li>
                                <li><a href="{{ get_frontend_settings('instagram_link') }}" target="_blank"><i class="fa-brands fa-instagram"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Footer Content Bottom Area End -->
    </footer>
    <!--  Footer Area End   -->


    <script src="{{asset('fontend/assets/js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{asset('fontend/assets/js/popper.min.js')}}"></script>
    <script src="{{asset('fontend/assets/js/all.min.js')}}"></script>
    <script src="{{asset('fontend/assets/js/owl.carousel.min.js')}}"></script>
    <script src="{{asset('fontend/assets/js/slick.min.js')}}"></script>
    <script src="{{asset('fontend/assets/js/flatpickr.js')}}"></script>
    <script src="{{asset('fontend/assets/js/venobox.min.js')}}"></script>
    <script src="{{asset('fontend/assets/js/jquery.nice-select.min.js')}}"></script>
    <script src="{{asset('fontend/assets/js/jquery-ui.min.js')}}"></script>
    <script src="{{asset('fontend/assets/js/price_range_script.js')}}"></script>
    <script src="{{asset('fontend/assets/js/script.js')}}"></script>
    <!-- toastr js -->
    <script src="{{asset('assets/js/toastr.min.js')}}"></script>
    {!! Toastr::message() !!}
       
</body>
</html>