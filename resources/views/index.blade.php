@extends('layouts.fontend')
@section('title', get_phrase('Home'))
@section('fontend_layout')

<style>
    .bottom-text img {
        height: 12px;
        width: 16px;
        margin-right: 5px;
    }
    .single-box .form-select {
        border: none !important;
    }
    .accordion-button {
        background-color: transparent !important;
        text-align: start !important;
        padding: 0;
    }
    .nice-select .list {
        max-height: 200px !important;
        overflow: scroll;
    }
    .post-content h3 a {
        color: var(--secondery-color);
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 15px;
        -webkit-transition: .5s;
        transition: .5s;
    }
</style>
        
<!-- Header Area End  -->
<section class="banner-area" style="background-image: url({{get_image('storage/bannar/'.get_frontend_settings('bannar'))}});">
    <div class="container">
        <div class="row inner-col">
            <div class="col-lg-12">
                <div class="banner-content">
                    <h1> 
                        @php
                            $website_title = explode(' ', get_frontend_settings('website_title'));
                            foreach ($website_title as $key => $value) {
                                if ($key == 1 || $key == 2) {
                                    echo '<span>' . $value . '</span>';
                                } else {
                                    echo $value;
                                }
                                echo " ";
                            }
                        @endphp    
                    </h1>
                    <p> {{get_frontend_settings('website_hero_title')}} </p>
                </div>
                <div class="banner-bottom">
                    <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                          <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true"> {{get_phrase('All')}} </button>
                        </li>
                        <li class="nav-item" role="presentation">
                          <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">{{get_phrase('New')}}</button>
                        </li>
                        <li class="nav-item" role="presentation">
                          <button class="nav-link" id="pills-contact-tab" data-bs-toggle="pill" data-bs-target="#pills-contact" type="button" role="tab" aria-controls="pills-contact" aria-selected="false">{{get_phrase('Used')}}</button>
                        </li>
                      </ul>     
                      <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab" tabindex="0">
                            <form action="{{route('home-page-filter')}}" method="get" enctype="multipart/form-data" class="eNtry-form">
                                <input type="hidden" value="all" name="condition">
                                <div class="row">
                                    <div class="col-lg-3 col-md-6 col-sm-6">
                                        <div class="single-box">
                                            <p>{{get_phrase('Brand')}}</p>
                                            <select name="brand" class="form-select nice-control" >
                                                <option value="all"> {{get_phrase('Select brand')}} </option>
                                                @foreach ($brands as $brand)
                                                    <option value="{{$brand->id}}"> {{$brand->element_name}} </option>
                                                @endforeach
                                            </select>                                              
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-sm-6">
                                        <div class="single-box">
                                            <p> {{get_phrase('Model')}} </p>
                                            <select name="model" class="form-select nice-control" >
                                                <option value="all"> {{get_phrase('Select model')}} </option>
                                                @foreach ($models as $model)
                                                    <option value="{{$model->id}}"> {{$model->element_name}} </option>
                                                @endforeach
                                              </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-sm-6">
                                        <div class="single-box">
                                            <p> {{get_phrase('Year')}} </p>
                                            <select name="year" class="form-select nice-control" >
                                                <option value="all"> {{get_phrase('Select year')}} </option>
                                                @for($x = date('Y'); $x >= 1899; $x--)
                                                    <option value="{{$x}}">{{$x}}</option>
                                                @endfor
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 ban-col col-sm-6">
                                        <button type="submit" class="match-btn">
                                            <i class="fa-solid fa-magnifying-glass"></i>{{get_phrase('Show matches')}}</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab" tabindex="0">
                            <form action="{{route('home-page-filter')}}" method="get" enctype="multipart/form-data" class="eNtry-form">
                                <input type="hidden" value="new" name="condition">
                                <div class="row">
                                    <div class="col-lg-3 col-md-6 col-sm-6">
                                        <div class="single-box">
                                            <p>{{get_phrase('Brand')}}</p>
                                            <select name="brand" class="form-select nice-control" >
                                                <option value="all"> {{get_phrase('Select brand')}} </option>
                                                @foreach ($brands as $brand)
                                                    <option value="{{$brand->id}}"> {{$brand->element_name}} </option>
                                                @endforeach
                                            </select>                                              
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-sm-6">
                                        <div class="single-box">
                                            <p> {{get_phrase('Model')}} </p>
                                            <select name="model" class="form-select nice-control" >
                                                <option value="all"> {{get_phrase('Select model')}} </option>
                                                @foreach ($models as $model)
                                                    <option value="{{$model->id}}"> {{$model->element_name}} </option>
                                                @endforeach
                                              </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-sm-6">
                                        <div class="single-box">
                                            <p> {{get_phrase('Year')}} </p>
                                            <select name="year" class="form-select nice-control" >
                                                <option value="all"> {{get_phrase('Select year')}} </option>
                                                @for($x = date('Y'); $x >= 1899; $x--)
                                                    <option value="{{$x}}">{{$x}}</option>
                                                @endfor
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 ban-col col-sm-6">
                                        <button type="submit" class="match-btn">
                                            <i class="fa-solid fa-magnifying-glass"></i>{{get_phrase('Show matches')}}</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="tab-pane fade" id="pills-contact" role="tabpanel" aria-labelledby="pills-contact-tab" tabindex="0">
                            <form action="{{route('home-page-filter')}}" method="get" enctype="multipart/form-data" class="eNtry-form">
                                <input type="hidden" value="used" name="condition">
                                <div class="row">
                                    <div class="col-lg-3 col-md-6 col-sm-6">
                                        <div class="single-box">
                                            <p>{{get_phrase('Brand')}}</p>
                                            <select name="brand" class="form-select nice-control" >
                                                <option value="all"> {{get_phrase('Select brand')}} </option>
                                                @foreach ($brands as $brand)
                                                    <option value="{{$brand->id}}"> {{$brand->element_name}} </option>
                                                @endforeach
                                            </select>                                              
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-sm-6">
                                        <div class="single-box">
                                            <p> {{get_phrase('Model')}} </p>
                                            <select name="model" class="form-select nice-control" >
                                                <option value="all"> {{get_phrase('Select model')}} </option>
                                                @foreach ($models as $model)
                                                    <option value="{{$model->id}}"> {{$model->element_name}} </option>
                                                @endforeach
                                              </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-sm-6">
                                        <div class="single-box">
                                            <p> {{get_phrase('Year')}} </p>
                                            <select name="year" class="form-select nice-control" >
                                                <option value="all"> {{get_phrase('Select year')}} </option>
                                                @for($x = date('Y'); $x >= 1899; $x--)
                                                    <option value="{{$x}}">{{$x}}</option>
                                                @endfor
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 ban-col col-sm-6">
                                        <button type="submit" class="match-btn">
                                            <i class="fa-solid fa-magnifying-glass"></i>{{get_phrase('Show matches')}}</button>
                                    </div>
                                </div>
                            </form>
                      </div>
                                       
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Banner Area End Css -->
<!-- Grid View Area Css Start -->
<section class="h_grid_view">
    <div class="container pt-relative">
        <h3 class="gTitle"> {{get_phrase('Recently Added New Cars')}} </h3>
        <a href="{{route('home-page-filter',['condition'=>'new','brand'=>'all','model'=>'all', 'year'=>'all'])}}" class="see_title"> {{get_phrase('See All')}} </a>
        <div class="row mt-3 justify-content-center">
            @foreach ($recently_added_new_car as $listing)    
            <div class="col-lg-3 col-md-6 col-sm-6 mb-3">
                <div class="Ecard card">
                    <div class="card-head">
                        <div class="slider-image owl-carousel owl-theme">
                            @if($listing->car_image)
                                @foreach (json_decode($listing->car_image) as $image) 
                                    <img src="{{get_image('storage/listing_image/'.$image)}}" alt="...">
                                @endforeach
                            @else
                                <img src="{{get_image('storage/listing_image/')}}" alt="...">
                            @endif
                        </div>
                        <div class="heart-icon" id="wishlist-icon{{$listing->id}}" onclick="wishlist_toggle('{{route('toggle-wishlist',['id'=>$listing->id])}}', '{{$listing->id}}')">
                            @php
                                $wishlist = App\Models\Wishlist::where('user_id', user('id'))->where('listing_id', $listing->id)->first();
                            @endphp
                            @if(!$wishlist)
                            <svg width="16" height="14" viewBox="0 0 16 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M8.00065 2.66666L7.64065 3.01332C7.68729 3.06172 7.74321 3.10021 7.80507 3.1265C7.86692 3.15279 7.93344 3.16634 8.00065 3.16634C8.06786 3.16634 8.13438 3.15279 8.19624 3.1265C8.25809 3.10021 8.31401 3.06172 8.36065 3.01332L8.00065 2.66666ZM6.28465 11.2147C5.27398 10.418 4.16932 9.63999 3.29265 8.65332C2.43398 7.68532 1.83398 6.55599 1.83398 5.09132H0.833984C0.833984 6.86866 1.57398 8.22466 2.54532 9.31732C3.49865 10.3907 4.71465 11.2507 5.66532 12L6.28532 11.2147H6.28465ZM1.83398 5.09132C1.83398 3.65799 2.64398 2.45532 3.74998 1.94932C4.82465 1.45799 6.26865 1.58799 7.64065 3.01332L8.36065 2.32066C6.73398 0.629324 4.84332 0.349991 3.33398 1.03999C1.85798 1.71532 0.833984 3.28332 0.833984 5.09132H1.83398ZM5.66532 12C6.00732 12.2693 6.37398 12.556 6.74532 12.7733C7.11665 12.99 7.54065 13.1667 8.00065 13.1667V12.1667C7.79398 12.1667 7.55132 12.0867 7.24998 11.91C6.94798 11.734 6.63532 11.4913 6.28465 11.2147L5.66532 12ZM10.336 12C11.2867 11.25 12.5027 10.3913 13.456 9.31732C14.4273 8.22399 15.1673 6.86866 15.1673 5.09132H14.1673C14.1673 6.55599 13.5673 7.68532 12.7087 8.65332C11.832 9.63999 10.7273 10.418 9.71665 11.2147L10.336 12ZM15.1673 5.09132C15.1673 3.28332 14.144 1.71532 12.6673 1.03999C11.158 0.349991 9.26865 0.629324 7.64065 2.31999L8.36065 3.01332C9.73265 1.58866 11.1767 1.45799 12.2513 1.94932C13.3573 2.45532 14.1673 3.65732 14.1673 5.09132H15.1673ZM9.71665 11.2147C9.36598 11.4913 9.05332 11.734 8.75132 11.91C8.44998 12.086 8.20732 12.1667 8.00065 12.1667V13.1667C8.46065 13.1667 8.88465 12.99 9.25598 12.7733C9.62798 12.556 9.99398 12.2693 10.336 12L9.71665 11.2147Z" fill="#007EE5"/> 
                            </svg>
                            @else
                            <i class="fas fa-heart"></i>
                            @endif
                             
                            </div>
                        <div class="bottom-text">
                            <div class="d-flex align-items-center justify-content-center">
                                <img src="{{asset('fontend/assets/images/camera.png')}}" alt="..." width="50%">
                                <span>{{count(json_decode($listing->car_image)??array())}}</span>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <h3> {{$listing->title}} </h3>
                        <p> {{$listing->sub_title}} </p>
                        <ul class="d-flex align-items-center grid-bottom">
                            <li>
                                <img src="{{asset('fontend/assets/images/helicopter.png')}}" alt="..">
                                {{App\Models\Listing_element::where('id', $listing->engine_size)->first()->element_name;}}
                            </li>
                            <li>
                                <img src="{{asset('fontend/assets/images/time.png')}}" alt="...">
                                {{$listing->mileage}}
                            </li>
                            <li>
                                <img src="{{asset('fontend/assets/images/petrol.png')}}" alt="...">
                                {{App\Models\Listing_element::where('id', $listing->fuel_type)->first()->element_name;}}
                            </li>
                        </ul>
                        @if($listing->discount_price)
                         <del>{{currency($listing->price)}}</del>
                        @endif
                        <div class="card-bottom mt-2">
                            @if($listing->discount_price)
                                <span>{{currency($listing->discount_price)}}</span>
                            @else
                                <span>{{currency($listing->price)}}</span>
                            @endif
                            <a href="{{route('listing-details',['id'=>$listing->id,'slug'=>slugify($listing->title)])}}" class="stretched-link"> {{get_phrase('View details')}} <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
<!-- Grid View Area Css End -->
<!-- Grid View Area Css Start -->
<section class="h_grid_view mt-70">
    <div class="container pt-relative">
        <h3 class="gTitle"> {{get_phrase('Recently Added Used Cars')}} </h3>
        <a href="{{asset('home-page-filter?condition=used&brand=all&model=all&year=all')}}" class="see_title"> {{get_phrase('See All')}} </a>
        <div class="row mt-3 justify-content-center">
            @foreach ($recently_added_used_car as $listing)
            <div class="col-lg-3 col-md-6 col-sm-6 mb-3">
                <div class="Ecard card">
                    <div class="card-head">
                        <div class="slider-image owl-carousel owl-theme">
                            @if($listing->car_image)
                                @foreach (json_decode($listing->car_image??[]) as $image) 
                                    <img src="{{get_image('storage/listing_image/'.$image)}}" alt="...">
                                @endforeach
                            @else
                                <img src="{{get_image('storage/listing_image/')}}" alt="...">
                            @endif
                        </div>
                        <div class="heart-icon" id="wishlist-icon{{$listing->id}}" onclick="wishlist_toggle('{{route('toggle-wishlist',['id'=>$listing->id])}}', '{{$listing->id}}')">
                            @php
                                $wishlist = App\Models\Wishlist::where('user_id', user('id'))->where('listing_id', $listing->id)->first();
                            @endphp
                            @if(!$wishlist)
                            <svg width="16" height="14" viewBox="0 0 16 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M8.00065 2.66666L7.64065 3.01332C7.68729 3.06172 7.74321 3.10021 7.80507 3.1265C7.86692 3.15279 7.93344 3.16634 8.00065 3.16634C8.06786 3.16634 8.13438 3.15279 8.19624 3.1265C8.25809 3.10021 8.31401 3.06172 8.36065 3.01332L8.00065 2.66666ZM6.28465 11.2147C5.27398 10.418 4.16932 9.63999 3.29265 8.65332C2.43398 7.68532 1.83398 6.55599 1.83398 5.09132H0.833984C0.833984 6.86866 1.57398 8.22466 2.54532 9.31732C3.49865 10.3907 4.71465 11.2507 5.66532 12L6.28532 11.2147H6.28465ZM1.83398 5.09132C1.83398 3.65799 2.64398 2.45532 3.74998 1.94932C4.82465 1.45799 6.26865 1.58799 7.64065 3.01332L8.36065 2.32066C6.73398 0.629324 4.84332 0.349991 3.33398 1.03999C1.85798 1.71532 0.833984 3.28332 0.833984 5.09132H1.83398ZM5.66532 12C6.00732 12.2693 6.37398 12.556 6.74532 12.7733C7.11665 12.99 7.54065 13.1667 8.00065 13.1667V12.1667C7.79398 12.1667 7.55132 12.0867 7.24998 11.91C6.94798 11.734 6.63532 11.4913 6.28465 11.2147L5.66532 12ZM10.336 12C11.2867 11.25 12.5027 10.3913 13.456 9.31732C14.4273 8.22399 15.1673 6.86866 15.1673 5.09132H14.1673C14.1673 6.55599 13.5673 7.68532 12.7087 8.65332C11.832 9.63999 10.7273 10.418 9.71665 11.2147L10.336 12ZM15.1673 5.09132C15.1673 3.28332 14.144 1.71532 12.6673 1.03999C11.158 0.349991 9.26865 0.629324 7.64065 2.31999L8.36065 3.01332C9.73265 1.58866 11.1767 1.45799 12.2513 1.94932C13.3573 2.45532 14.1673 3.65732 14.1673 5.09132H15.1673ZM9.71665 11.2147C9.36598 11.4913 9.05332 11.734 8.75132 11.91C8.44998 12.086 8.20732 12.1667 8.00065 12.1667V13.1667C8.46065 13.1667 8.88465 12.99 9.25598 12.7733C9.62798 12.556 9.99398 12.2693 10.336 12L9.71665 11.2147Z" fill="#007EE5"/> 
                            </svg>
                            @else
                            <i class="fas fa-heart"></i>
                            @endif
                             
                            </div>
                        <div class="bottom-text">
                            <div class="d-flex align-items-center justify-content-center">
                                <img src="{{asset('fontend/assets/images/camera.png')}}" alt="..." width="50%">
                                <span>{{count(json_decode($listing->car_image)??array())}}</span>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <h3> {{$listing->title}} </h3>
                        <p> {{$listing->sub_title}} </p>
                        <ul class="d-flex align-items-center grid-bottom">
                            <li>
                                <img src="{{asset('fontend/assets/images/helicopter.png')}}" alt="..">
                                {{App\Models\Listing_element::where('id', $listing->engine_size)->first()->element_name;}}
                            </li>
                            <li>
                                <img src="{{asset('fontend/assets/images/time.png')}}" alt="...">
                                {{$listing->mileage}}
                            </li>
                            <li>
                                <img src="{{asset('fontend/assets/images/petrol.png')}}" alt="...">
                                {{App\Models\Listing_element::where('id', $listing->fuel_type)->first()->element_name;}}
                            </li>
                        </ul>
                        @if($listing->discount_price)
                         <del>{{currency($listing->price)}}</del>
                        @endif
                        <div class="card-bottom mt-2">
                            @if($listing->discount_price)
                                <span>{{currency($listing->discount_price)}}</span>
                            @else
                                <span>{{currency($listing->price)}}</span>
                            @endif
                            <a href="{{route('listing-details',['id'=>$listing->id,'slug'=>slugify($listing->title)])}}" class="stretched-link"> {{get_phrase('View details')}} <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
<!-- Grid View Area Css End -->
<!-- Hero  Area Start  -->
<section class="hero-area" style="background-image: url({{get_image('storage/bannar/'.get_frontend_settings('video_image'))}})">
    <div class="container">
       <div class="row">
          <div class="col-lg-4 col-md-4 hero-icon-control">
             <div class="hero-icon">
                <a class="venobox" data-autoplay="true" data-vbtype="video" href="{{get_frontend_settings('feature_video_url')}}"><i class="fa-solid fa-play"></i></a>
             </div>
          </div>
          <div class="col-lg-8 col-md-8">
             <div class="hero-content">
                 <a class="bussines-btn "  href="jvascript:void(0)">{{ get_frontend_settings('feature_city_subtitle') }}</a>
                 <h4>{{ get_frontend_settings('feature_video_title') }}</h4>
                 <p>{{get_frontend_settings('feature_video_subtitle')}}</p>
                 <a class="read-more-btn" href="{{route('listings',['view'=>'grid'])}}">{{get_phrase('Read More')}}</a>
             </div>
          </div>
       </div>
    </div>
 </section>
 <!-- Hero  Area End   -->

<!-- Pricing Plan  Area Start   -->
<section class="pricing_plan mt-5 pt-4">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-intro mb-50">
                    <h3 class="gTitle">{{get_phrase('Pricing Plan for Becoming Agent')}}</h3>
                </div>
            </div>
        </div>
        <div class="row justify-content-center">
            @foreach ($packages as $package)
            <div class="col-lg-4 col-md-6 col-sm-6 col-12 mb-3">
                <div class="card packageBox">
                    <div class="card-head">
                        <span class="price_icon">
                            @if($package->icon_type == 1)
                            <svg viewBox="0 0 32 38" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M9.26815 37.1424L0.25662 13.5267C0.256271 13.4693 0.251891 13.4117 0.243517 13.3543C-0.155679 11.5151 0.237636 9.95007 1.43148 8.69069C1.75609 8.34859 2.17418 8.10516 2.54981 7.81641L23.2731 0.288628C23.3085 0.299009 23.3447 0.304553 23.3808 0.305122C24.9095 0.0920977 26.5913 1.86676 26.1032 3.69634C25.5602 5.72812 25.0873 7.78493 24.5726 9.82698C24.5179 10.0462 24.5633 10.1529 24.7464 10.2824C26.4964 11.4941 28.2362 12.7223 29.9856 13.9325C30.8599 14.5364 31.2605 15.3698 31.1938 16.4106C31.1272 17.4513 30.6191 18.1595 29.6747 18.5026C22.4627 21.1143 15.2532 23.7318 8.04618 26.3549L7.7134 26.4758L7.8694 26.8846C8.99868 29.844 10.1166 32.8066 11.2652 35.759C11.5533 36.5015 11.5384 37.1093 10.977 37.6118L10.5124 37.7806C10.2785 37.7894 10.0421 37.7355 9.82472 37.6241C9.60736 37.5126 9.416 37.347 9.26815 37.1424Z"
                                    fill="#007BFF" />
                            </svg> 
                            @elseif($package->icon_type == 2)
                            <svg width="33" height="26" viewBox="0 0 33 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M32.2388 5.20097L32.444 19.8006C32.3949 20.0541 32.3515 20.3084 32.2957 20.5604C31.6257 23.5679 29.0729 25.609 25.892 25.6701C24.0232 25.7063 22.1542 25.7201 20.2853 25.7451C16.0042 25.8023 11.7235 25.8877 7.44175 25.904C3.82701 25.9179 0.944267 23.1161 0.886595 19.5981C0.812865 15.0937 0.74956 10.5889 0.696679 6.08374C0.692461 5.83411 0.722469 5.58504 0.785908 5.34316C1.30349 3.4416 3.66842 2.79661 5.15169 4.16082C6.23617 5.15705 7.28976 6.18179 8.35799 7.1935C8.43561 7.26712 8.51811 7.33666 8.63235 7.4379C8.73117 7.32177 8.80392 7.22446 8.88917 7.13822C10.7221 5.30042 12.5554 3.46341 14.3889 1.62721C15.6248 0.388795 17.1611 0.369849 18.433 1.57311L24.1081 6.95631C24.1915 7.03547 24.2824 7.11454 24.3775 7.20077C24.4653 7.11932 24.5327 7.0574 24.5961 6.99393C25.6282 5.96136 26.6544 4.92324 27.6915 3.89622C28.4103 3.18415 29.2768 2.91164 30.2776 3.1696C31.2785 3.42756 31.9094 4.08626 32.1768 5.06693C32.193 5.11346 32.2138 5.15835 32.2388 5.20097Z" fill="#007BFF"/>
                            </svg>
                            @elseif($package->icon_type == 3)
                            <svg width="33" height="26" viewBox="0 0 33 31" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M32.2133 11.6225C31.9734 12.6241 31.5269 13.5675 30.901 14.3955C29.4141 16.35 27.9495 18.3204 26.4758 20.2844L19.8641 29.1001C18.1939 31.3271 15.0691 31.3416 13.3831 29.1331C9.5828 24.1457 5.78087 19.1593 1.97731 14.1741C1.42694 13.4554 1.0381 12.6318 0.836094 11.7568L9.04875 11.6957C9.57021 12.9843 10.0934 14.2782 10.6182 15.5774L15.3284 27.2559C15.663 28.0868 16.4156 28.4331 17.1588 28.1037C17.5504 27.9296 17.758 27.6137 17.9035 27.2352C18.8024 24.8942 19.7041 22.554 20.6085 20.2145C21.6806 17.4276 22.7548 14.6401 23.8313 11.852C23.8667 11.7598 23.9119 11.6699 23.9529 11.5648L32.2124 11.5033L32.2133 11.6225Z" fill="#007BFF"/>
                                <path d="M12.4112 0.155991C11.9547 1.36919 11.4993 2.58319 11.045 3.79797C10.4019 5.4879 9.75875 7.17543 9.12139 8.86692C9.0579 9.03615 8.98965 9.12143 8.78291 9.12217C6.19543 9.13423 3.60803 9.15668 1.02059 9.17434C0.938558 9.17495 0.861354 9.16432 0.76695 9.15703C0.913367 8.27242 1.26916 7.43322 1.80612 6.70596C2.98025 5.14804 4.16097 3.59327 5.37966 2.06701C6.20266 1.03397 7.32117 0.441802 8.647 0.238388C8.71629 0.223688 8.78463 0.20502 8.85167 0.18248L12.4112 0.155991Z" fill="#007BFF"/>
                                <path d="M23.8945 0.0707396C24.3368 0.183417 24.7887 0.26723 25.2181 0.414394C26.1231 0.722693 26.9135 1.28675 27.4885 2.03465C28.6835 3.56561 29.8714 5.10302 31.0523 6.64687C31.5745 7.32974 31.9419 8.11294 32.1303 8.94463L31.7808 8.94723C29.2746 8.96588 26.7683 8.98053 24.2622 9.00798C24.0226 9.00976 23.9114 8.95061 23.8227 8.72013C22.709 5.84173 21.5875 2.96713 20.458 0.0963135L23.8945 0.0707396Z" fill="#007BFF"/>
                                <path d="M17.6933 0.116847C17.7639 0.332263 17.8255 0.551745 17.9076 0.763877C18.939 3.40668 19.9715 6.04868 21.005 8.68987C21.0436 8.78876 21.0706 8.89253 21.1093 9.01301L11.8285 9.08207L15.2363 0.135132L17.6933 0.116847Z" fill="#007BFF"/>
                                <path d="M16.5484 23.2929L11.8584 11.6749L21.1285 11.6059C19.6221 15.5094 18.1195 19.4062 16.6207 23.2963L16.5484 23.2929Z" fill="#007BFF"/>
                            </svg>
                            @endif
                        </span>
                        <h4> {{$package->name}} </h4>
                        <p> {{$package->description}} </p>
                    </div>
                    <div class="card-body">
                        <div class="Eprice">
                            <h3> {{currency($package->price)}} </h3>
                            <p>/{{$package->interval}}</p>
                        </div>
                        <ul class="packageFeatures">
                            @foreach (json_decode($package->services) as $item)    
                            <li>
                                <svg width="23" height="21" viewBox="0 0 23 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M10.3296 20.7221L0.560238 12.1574L9.30906 15.3444L22.8701 0.975588L10.3296 20.7221Z" fill="#47CE85" />
                                </svg>
                                {{$item}}
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    @if($package->id == user('package') && check_subscription(user('id')) == 1)
                        <a href="javascript:void(0);" class="packageSubs_btn"> {{get_phrase('Active Subscription')}} </a>
                    @else
                        <a href="{{route('payment', ['id'=>$package->id])}}" class="packageSubs_btn"> {{get_phrase('Subscrib now')}} </a>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
<!-- Pricing Plan  Area End   -->

 <!-- Blog Area Start  -->
 <section class="blog-area">
    <div class="container">
        <h3 class="gTitle">{{get_phrase('Latest Blog Posts')}}</h3>
        <div class="row justify-content-center">
            @foreach ($blogs as $blog)
            <div class="col-lg-4 col-md-6 mb-20">
                <!-- Blog Start -->
                <div class="post-item h-100">
                    <div class="post-image">
                        <a href="{{route('blog-details',['id'=>$blog->id])}}"><img src="{{get_image('storage/blogs/'.$blog->thumbnail)}}" alt="...."></a>
                        <div class="post-meta">
                        <ul>
                            <li><svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g clip-path="url(#clip0_164_1319)">
                                    <path d="M15.5299 1.87337H14.7383V1.08171C14.7383 0.871743 14.6549 0.670379 14.5064 0.521913C14.3579 0.373447 14.1566 0.290039 13.9466 0.290039C13.7367 0.290039 13.5353 0.373447 13.3868 0.521913C13.2384 0.670379 13.1549 0.871743 13.1549 1.08171V1.87337H6.82161V1.08171C6.82161 0.871743 6.73821 0.670379 6.58974 0.521913C6.44127 0.373447 6.23991 0.290039 6.02995 0.290039C5.81998 0.290039 5.61862 0.373447 5.47016 0.521913C5.32169 0.670379 5.23828 0.871743 5.23828 1.08171V1.87337H4.44661C3.39719 1.87463 2.3911 2.29207 1.64904 3.03413C0.906979 3.77619 0.489538 4.78228 0.488281 5.83171L0.488281 15.3317C0.489538 16.3811 0.906979 17.3872 1.64904 18.1293C2.3911 18.8713 3.39719 19.2888 4.44661 19.29H15.5299C16.5794 19.2888 17.5855 18.8713 18.3275 18.1293C19.0696 17.3872 19.487 16.3811 19.4883 15.3317V5.83171C19.487 4.78228 19.0696 3.77619 18.3275 3.03413C17.5855 2.29207 16.5794 1.87463 15.5299 1.87337ZM2.07161 5.83171C2.07161 5.20182 2.32184 4.59773 2.76724 4.15233C3.21264 3.70693 3.81673 3.45671 4.44661 3.45671H15.5299C16.1598 3.45671 16.7639 3.70693 17.2093 4.15233C17.6547 4.59773 17.9049 5.20182 17.9049 5.83171V6.62337H2.07161V5.83171ZM15.5299 17.7067H4.44661C3.81673 17.7067 3.21264 17.4565 2.76724 17.0111C2.32184 16.5657 2.07161 15.9616 2.07161 15.3317V8.20671H17.9049V15.3317C17.9049 15.9616 17.6547 16.5657 17.2093 17.0111C16.7639 17.4565 16.1598 17.7067 15.5299 17.7067Z" fill="#9098A4"></path>
                                    <path d="M9.98828 13.3525C10.6441 13.3525 11.1758 12.8209 11.1758 12.165C11.1758 11.5092 10.6441 10.9775 9.98828 10.9775C9.33244 10.9775 8.80078 11.5092 8.80078 12.165C8.80078 12.8209 9.33244 13.3525 9.98828 13.3525Z" fill="#9098A4"></path>
                                    <path d="M6.03027 13.3525C6.68611 13.3525 7.21777 12.8209 7.21777 12.165C7.21777 11.5092 6.68611 10.9775 6.03027 10.9775C5.37444 10.9775 4.84277 11.5092 4.84277 12.165C4.84277 12.8209 5.37444 13.3525 6.03027 13.3525Z" fill="#9098A4"></path>
                                    <path d="M13.9463 13.3525C14.6021 13.3525 15.1338 12.8209 15.1338 12.165C15.1338 11.5092 14.6021 10.9775 13.9463 10.9775C13.2905 10.9775 12.7588 11.5092 12.7588 12.165C12.7588 12.8209 13.2905 13.3525 13.9463 13.3525Z" fill="#9098A4"></path>
                                </g>
                                <defs>
                                    <clipPath id="clip0_164_1319">
                                        <rect width="19" height="19" fill="white" transform="translate(0.488281 0.290039)"></rect>
                                    </clipPath>
                                </defs>
                            </svg>{{$blog->created_at->format('d F y') }}</li>
                            <li><i class="fa-regular fa-user"></i>by<span>&nbsp; {{App\Models\User::where('id', $blog->user_id)->first()->name}} </span></li>
                        </ul>
                        </div>
                    </div>
                    <div class="post-content">
                        <h3><a href="{{route('blog-details',['id'=>$blog->id])}}"> {{$blog->title}} </p>
                    </div>
                    <div class="blog-bottom">
                        <a href="{{route('blog-details',['id'=>$blog->id])}}" class="read-more">Read More<i class="fa-solid fa-arrow-right-long"></i></a>
                    </div>
                </div>
                <!-- Blog End -->
            </div>
            @endforeach
        </div>
    </div>
 </section>
 <!-- Blog Area End -->
 <!-- Brand  Area Start -->
 <section class="brand-area">
    <div class="container">
        <h3 class="gTitle">{{get_phrase('Explore our premium brands')}}</h3>
        <div class="row">
            <div class="col-lg-12">
                <div class="brand-group owl-carousel owl-theme">
                    @foreach (json_decode(get_frontend_settings('brand_logo')) as $logo)    
                    <div class="single-brand">
                        <img src="{{asset('storage/brand/'.$logo)}}" alt="....">
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
 </section>
 <!-- Brand Area End -->
 <!-- Faq   Area Start    -->
 <section class="faq-area">
    <div class="container">
       <div class="row">
          <div class="section-intro">
             <h4> {{get_phrase('Frequently Asked Questions.')}} </h4>
          </div>
            <div class="col-lg-12">
                <div class="accordion_antry">
                    <div class="accordion" id="accordionExample">
                        @foreach ($faq as $key => $item)
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingOne{{$key}}">
                               <button class="accordion-button {{$key==0?'':'collapsed'}}" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne{{$key}}" aria-expanded="true" aria-controls="collapseOne">{{$item->title}}</button>
                            </h2>
                            <div id="collapseOne{{$key}}" class="accordion-collapse collapse {{$key==0?'show':''}}" aria-labelledby="headingOne{{$key}}" data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    <p>{{$item->description}}</p>
                                </div>
                            </div>
                        </div>                    
                        @endforeach
                    </div>
               </div>    
            </div>
       </div>
    </div>
</section>
<!-- FAQ  Area End   -->

        
@endsection
