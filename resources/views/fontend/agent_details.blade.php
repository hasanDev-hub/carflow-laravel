@extends('layouts.fontend')
@section('title', get_phrase('Agent Details'))
@section('fontend_layout')

<style>
    .bottom-text img {
        height: 12px;
        width: 16px;
        margin-right: 5px;
    }
    .us-image img{
        object-fit: cover;
        height: 50px;
        width: 50px;
    }
    .dropdown-item:focus, .dropdown-item:hover {
        color: #000!important;
        background-color: var(--primary-color);
        border-radius: 5px !important;
    }
    .report-text .dropdown-menu {
        --bs-dropdown-min-width: 10rem;
        --bs-dropdown-padding-y: 6px;
        background-color: #eee;
        padding-top: 10px;
        border-color: #eee;
    }
</style>

<!-- Agent Details Area Start -->
<section class="agent-details-area">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/">{{get_phrase('Home')}}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{get_phrase('Seller information')}}</li>
            </ol>
        </nav>
        <div class="row">
            <div class="col-lg-3">
                <div class="agent-image">
                    <img src="{{get_image('storage/user/'.$agent->image)}}" alt="...">
                </div>
            </div>
            <div class="col-lg-8">
                <div class="agent-details-right">
                    <h3> {{$agent->name}} </h3>
                    <p>{{$agent->bio}}</p>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="agent-social">
                    <ul class="ag-info d-flex align-item-center">
                        <li><a href="javascript:void(0)"><span><i class="fa-solid fa-phone"></i></span> <p>{{$agent->phone}}</p> </a></li>
                        <li><a href="javascript:void(0)"><span><svg width="20" height="18" viewBox="0 0 20 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M15 0.5H5C2 0.5 0 2 0 5.5V12.5C0 16 2 17.5 5 17.5H15C18 17.5 20 16 20 12.5V5.5C20 2 18 0.5 15 0.5ZM15.47 6.59L12.34 9.09C11.68 9.62 10.84 9.88 10 9.88C9.16 9.88 8.31 9.62 7.66 9.09L4.53 6.59C4.21 6.33 4.16 5.85 4.41 5.53C4.67 5.21 5.14 5.15 5.46 5.41L8.59 7.91C9.35 8.52 10.64 8.52 11.4 7.91L14.53 5.41C14.85 5.15 15.33 5.2 15.58 5.53C15.84 5.85 15.79 6.33 15.47 6.59Z" fill="#1E1E1E"/>
                            </svg>
                            </span> <p>{{$agent->email}}</p> </a></li>
                        <li><a href="javascript:void(0);"><span><svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M20.6191 8.45C19.5691 3.83 15.5391 1.75 11.9991 1.75C11.9991 1.75 11.9991 1.75 11.9891 1.75C8.45912 1.75 4.41912 3.82 3.36912 8.44C2.19912 13.6 5.35912 17.97 8.21912 20.72C9.27912 21.74 10.6391 22.25 11.9991 22.25C13.3591 22.25 14.7191 21.74 15.7691 20.72C18.6291 17.97 21.7891 13.61 20.6191 8.45ZM11.9991 13.46C10.2591 13.46 8.84912 12.05 8.84912 10.31C8.84912 8.57 10.2591 7.16 11.9991 7.16C13.7391 7.16 15.1491 8.57 15.1491 10.31C15.1491 12.05 13.7391 13.46 11.9991 13.46Z" fill="#1E1E1E"/>
                            </svg>
                            @php $address = json_decode($agent->address);@endphp
                            </span><p>{{$address->address_line.', '.$address->state.', '.$address->country}}</p></a>
                        </li>
                    </ul>
                    <ul class="agent-btn d-flex align-item-center">
                        <li><a href="mailto:{{$agent->email}}" class="eBtn mail">{{get_phrase('Send Mail')}}</a></li>
                        <li><a href="tel:{{$agent->phone}}" class="eBtn call">{{get_phrase('Call')}}</a></li>
                    </ul>
                </div>
            </div>
            
            <!-- Details  Area End  -->
            <section class="details-slide mt-60">
                <div class="container">
                    <div class="slide-head">
                        <h3 class="details_title bold"> {{get_phrase('More listings')}} </h3>
                        <a href="{{route('listings',['view'=>'grid'])}}" class="see-all"> {{get_phrase('View all')}} <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                    <div class="row">
                        @foreach ($listings as $listing)    
                        <div class="col-lg-3 col-md-6 col-sm-6 mb-3">
                            <div class="Ecard card">
                                <div class="card-head">
                                    <div class="slider-image owl-carousel owl-theme">
                                        @if(isset($listing->car_image) > 0)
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
                                        <del>{{currency($listing->discount_price)}}</del>
                                    @endif
                                    <div class="card-bottom mt-2">
                                        <span>{{currency($listing->price)}}</span>
                                        <a href="{{route('listing-details',['id'=>$listing->id,'slug'=>slugify($listing->title)])}}" class="stretched-link"> {{get_phrase('View details')}} <i class="fa-solid fa-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </section>
            
            <!-- Reply Box -->
            <div class="col-lg-12">
                <div class="reply-box">
                    <h3 class="details_title"> {{get_phrase('Contact this Agent')}} </h3>
                    <form action="{{route('contact-agent')}}" method="POST" class="eForm" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <input type="hidden" name="agent_id" value="{{$agent->id}}" required>
                            <div class="col-6 mb-20">
                                <label for="name" class="form-label eForm-label">{{get_phrase('Your name')}}</label>
                                <input type="text" class="form-control eForm-control" name="name" id="name" placeholder="{{get_phrase('Enter your full name')}}" required>
                            </div>
                            <div class="col-6 mb-20">
                                <label for="phone" class="form-label eForm-label"> {{get_phrase('Your Phone Number ( Optional )')}} </label>
                                <input type="text" name="phone" id="phone" class="form-control eForm-control" placeholder="{{get_phrase('(000)+7865785 998')}}" required>
                            </div>
                            <div class="col-6 mb-20">
                                <label for="subject" class="form-label eForm-label"> {{get_phrase('Your subject')}} </label>
                                <input type="subject" name="subject" class="form-control eForm-control" placeholder="{{get_phrase('Enter your subject')}}" required>
                            </div>
                          
                            <div class="col-12">
                                <label for="message" class="form-label eForm-label"> {{get_phrase('Message')}} </label>
                                <textarea class="form-control eForm-control" id="inputTextarea" placeholder="{{get_phrase('Type your keyword')}}" name="message" id="message" required></textarea>
                            </div>
                            <button type="submit" class="eBtn"> {{get_phrase('Submit Now')}} </a>
                        </div>
                    </form>
                </div>
            </div>
            <!-- Comment Area -->
            @php
                $reviews = App\Models\Review::where('agent_id', $agent->id)->where('review_id', 0)->get();
            @endphp
            <div class="col-lg-12">
                <div class="comment-head d-flex justify-content-between mt-50">
                    <h3 class="details_title mb-0"> {{get_phrase('Leave your review')}} </h3>
                    <div class="review-btn">
                        @if(user('id'))
                        <a href="javascript:void(0);" onclick="show_ajax_modal('{{route('review',['action'=>'create','agent_id'=>$agent->id, 'review_id'=>0])}}', '{{get_phrase('Write your review')}}')" class="eBtn"> {{get_phrase('Write Review')}} </a>
                        @endif
                    </div>
                </div>
                <div class="commentBody mb-5">
                    @foreach ($reviews as $review)    
                    <div class="comment-group mb-5">
                        <!-- Single Comment -->
                            @php
                                $user = App\Models\User::where('id', $review->user_id)->first();
                            @endphp
                            <div class="entry-comment">
                                <div class="us-image">
                                    <img src="{{asset('storage/user/'.$user->image)}}" alt="...">
                                </div>
                                <div class="us-text">
                                    <div class="d-flex">
                                            <h4> {{$user->name}} </h4>
                                            <ul class="d-flex align-items-center review-star">
                                                <li><span class="mb-0 ms-5">{{$review->star}}.0</span></li>
                                                <li class="{{$review->star >= 1? 'fill-star' : ''}}"><i class="fa-solid fa-star"></i></li>
                                                <li class="{{$review->star >= 2? 'fill-star' : ''}}"><i class="fa-solid fa-star"></i></li>
                                                <li class="{{$review->star >= 3? 'fill-star' : ''}}"><i class="fa-solid fa-star"></i></li>
                                                <li class="{{$review->star >= 4? 'fill-star' : ''}}"><i class="fa-solid fa-star"></i></li>
                                                <li class="{{$review->star >= 5? 'fill-star' : ''}}"><i class="fa-solid fa-star"></i></li>
                                            </ul>
                                        </div>
                                    <span> {{date('d M Y', strtotime($review->created_at))}} . <p>{{date('h:i A', strtotime($review->created_at))}}</p></span>
                                    <p class="Cdes-text"> {{$review->details}} </p>
                                    @if(user('id'))
                                    <a href="javascript:void(0)" onclick="show_ajax_modal('{{route('review',['action'=>'create','agent_id'=>$agent->id, 'review_id'=>$review->id])}}', '{{get_phrase('Review reply')}}')" class="eBtn"> {{get_phrase('Reply')}} </a>
                                    @endif
                                </div>
                                @if($review->user_id == user('id'))
                                <div class="report-text">
                                    <div class="dropdown">
                                        <button class="btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="fa-solid fa-ellipsis-vertical"></i>
                                        </button>
                                        <ul class="dropdown-menu">
                                          <li><a class="dropdown-item" onclick="show_ajax_modal('{{route('edit-review',['id'=>$review->id,'star'=>$review->star])}}', '{{get_phrase('Edit Review')}}')" href="javascript:void(0)">{{get_phrase('Edit review')}}</a></li>
                                        </ul>
                                    </div>
                                </div>
                                @endif
                            </div>
                        <!-- Single Comment -->
                            @php
                                $review_reply = App\Models\Review::where('agent_id', $agent->id)->where('review_id', $review->id)->get();
                            @endphp
                            @foreach ($review_reply as $item)
                            @php
                                $ruser = App\Models\User::where('id', $item->user_id)->first();
                            @endphp 
                            <div class="replyComment">
                                <div class="entry-comment">
                                    <div class="us-image">
                                        <img src="{{asset('storage/user/'.$ruser->image)}}" alt="...">
                                    </div>
                                    <div class="us-text">
                                        <h4> {{$ruser->name}} </h4>
                                        <span> {{date('d M Y', strtotime($item->created_at))}} . <p>{{date('h:i A', strtotime($item->created_at))}}</p></span>
                                        <p class="Cdes-text"> {{$item->details}} </p>
                                    </div>
                                    @if($item->user_id == user('id'))
                                    <div class="report-text">
                                        <div class="dropdown">
                                            <button class="btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="fa-solid fa-ellipsis-vertical"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                            <li><a class="dropdown-item text-dark" onclick="show_ajax_modal('{{route('edit-review',['id'=>$item->id,'star'=>$item->star])}}', '{{get_phrase('Edit Review')}}')" href="javascript:void(0)"> {{get_phrase('Edit review')}}</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            @endforeach
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Agent Details Area End -->
@include('user.model')

@endsection