@extends('layouts.fontend')
@section('title', get_phrase('Listings'))
@section('fontend_layout')

<style>
    .flex.items-center.justify-between{
        width: 100%;
    }
    .flex.items-center.justify-between .hidden {
        display: flex;
        justify-content: space-between;
        width: 100%;
        margin: 30px 0;
    }
    .bottom-text img {
        height: 12px;
        width: 16px;
        margin-right: 5px;
    }
    .active svg path {
        fill: #fff !important;
    }
    .view-title .relative {
        display: none;
    }
    .view-title p {
        font-size: 14px;
        color: var(--front-color);
        margin-bottom: 10px;
    }
    .view-title .hidden {
        margin: 0 !important;
    }
    .Ecard .card-body h3 {
        font-size: 20px;
        font-weight: 700;
        color: #1E1E1E;
        margin-bottom: 12px;
    }
    .left_list .bottom-text {
        width: 63px;
        right: 10px;
    }
    .Ecard .card-body ul {
        padding-left: 0 !important;
        justify-content: space-between !important;
    }
    .wishlist-icon {
        position: relative;
        z-index: 999;
    }
</style>

    <!-- Grid View Area Start  -->
    <div class="grid-view-area mb-4">
        <div class="container item-search">

            @include('fontend.listing_header')
              
            <div class="row">
                <div class="col-lg-3">
                    @include('fontend.listing_sidebar')
                </div>
                <div class="col-lg-9">
                    <div class="row">
                        @foreach ($listings as $listing)
                        <div class="col-lg-12 mb-3 Ecard card w-100" >
                            <div class="row list_con ">
                                <div class="col-lg-4 col-md-4 col-sm-12 left_list">
                                    <div class="card-head ">
                                        <div class="slider-image list_image  owl-carousel owl-theme">
                                            @if($listing->car_image)
                                            @foreach (json_decode($listing->car_image) as $image) 
                                                <img src="{{get_image('storage/listing_image/'.$image)}}" alt="...">
                                            @endforeach
                                            @else
                                                <img src="{{get_image('storage/listing_image/')}}" alt="...">
                                            @endif
                                        </div>
                                        <div class="bottom-text">
                                            <div class="d-flex align-items-center justify-content-center">
                                                <img src="{{asset('fontend/assets/images/camera.png')}}" alt="..." width="50%">
                                                <span>{{count(json_decode($listing->car_image)??array())}}</span>
                                            </div>
                                        </div>
                                    </div>
                            </div>
                            <div class="col-lg-8 col-md-8 col-sm-12 right_list">
                                <div class="card-body list_body">
                                     <div class="list_view_head">
                                        <div class="entry_lists">
                                            <h3> {{$listing->title}} </h3>
                                            <p> {{$listing->sub_title}} </p>
                                         </div>
                                         <div class="link_list">
                                            
                                            <a class="wishlist-icon" href="javascript:void(0)" onclick="wishlist_toggle('{{route('toggle-wishlist',['id'=>$listing->id])}}', '{{$listing->id}}')" id="wishlist-icon{{$listing->id}}">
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
                                            </a>

                                         </div>
                                     </div>
                                    <div class="list_litter">
                                        <ul class="d-flex align-items-center ">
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
                                        <div class="card-bottom flex-column">
                                            @if($listing->discount_price)
                                                <span>{{currency($listing->discount_price)}}</span>
                                                <del>{{currency($listing->price)}}</del>
                                            @else
                                                <span>{{currency($listing->price)}}</span>
                                            @endif
                                            
                                        </div>
                                    </div>
                                    <ul class="list_bottom">
                                        <li>{{App\Models\Listing_element::where('id', $listing->model)->first()->element_name}}</li>
                                        <li>{{ucwords($listing->condition)}}</li>
                                        <li>{{App\Models\Listing_element::where('id', $listing->car_type)->first()->element_name}}</li>
                                        <a href="{{route('listing-details',['id'=>$listing->id,'slug'=>slugify($listing->title)])}}" class="stretched-link"> {{get_phrase('View details')}} <i class="fa-solid fa-arrow-right"></i></a>
                                    </ul>
                                </div>
                            </div>
                          </div>      
                        </div>
                        @endforeach
                    </div>
                    <div class="listing-pagination">
                        {{$listings->links()}}
                    </div>
                </div>
            </div>
        </div>
    </div>
   <!-- Grid View Area End  -->

@endsection