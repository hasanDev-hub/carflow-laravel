@extends('layouts.fontend')
@section('title', get_phrase('Blog details'))
@section('fontend_layout')

<!-- Blog Grid Area Start  -->
<div class="blog-grid-area sec-margin">
    <div class="container">
        <nav aria-label="breadcrumb ">
            <ol class="breadcrumb mt-0">
                <li class="breadcrumb-item"><a href="javascript:voie(0)">{{get_phrase('Home')}}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{get_phrase('Blog')}}</li>
                <li class="breadcrumb-item active" aria-current="page">{{slugify($blog->title)}}</li>
            </ol>
        </nav>
       <div class="row">
         <div class="col-lg-8">
           <div class="row">
            <div class="col-lg-12">
                <div class="blog-details-con">
                    <div class="l-blog-img">
                      <img class="img-fluid" src="{{get_image('storage/blogs/'.$blog->thumbnail)}}" alt="image">
                    </div>
                    <div class="l-blog-text">
                      <h4> {{$blog->title}} </h4>
                      <div class="l-meta-top">
                          <ul>
                            <li class="d-flex align-items-center"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="16.97" viewBox="0 0 20 16.97">
                                <g id="Group" transform="translate(0.75 0.75)">
                                  <path id="Vector" d="M12.26,3.09a2.052,2.052,0,0,1-1.76-1L9.85,1A2.052,2.052,0,0,0,8.09,0H2.06A2.057,2.057,0,0,0,0,2.06V5.47c0,.114,0-.1,0,.02v7.55a2.411,2.411,0,0,0,2.41,2.41H16.09a2.411,2.411,0,0,0,2.41-2.41V5.49a2.409,2.409,0,0,0-2.41-2.4Z" fill="none" stroke="#69696a" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" stroke-dasharray="0 0"/>
                                  <path id="Vector-2" data-name="Vector" d="M0,0V9.97a2.411,2.411,0,0,0,2.41,2.41H16.09A2.411,2.411,0,0,0,18.5,9.97V2.42A2.413,2.413,0,0,0,16.09,0Z" transform="translate(0 3.09)" fill="none" stroke="#69696a" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" stroke-dasharray="0 0"/>
                                </g>
                                </svg>
                                {{App\Models\Blogcategory::where('id', $blog->blog_category_id)->first()->title}}
                            </li>
                            <li class="d-flex align-items-center"><i class="fa-regular fa-user"></i>
                              {{App\Models\User::where('id', $blog->user_id)->first()->name}}
                            </li>
                            <li class="d-flex align-items-center"><svg id="Calendar" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                                <path id="Vector" d="M24,0V24H0V0Z" fill="none"/>
                                <g id="Group" transform="translate(2.75 2.75)">
                                  <g id="Group-2" data-name="Group">
                                    <path id="Vector-2" data-name="Vector" d="M0,2.06V0" transform="translate(4.11)" fill="none" stroke="#69696a" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" stroke-dasharray="0 0"/>
                                    <path id="Vector-3" data-name="Vector" d="M0,2.06V0" transform="translate(14.39)" fill="none" stroke="#69696a" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" stroke-dasharray="0 0"/>
                                    <g id="Group-3" data-name="Group" transform="translate(0 1.03)">
                                      <path id="Vector-4" data-name="Vector" d="M3.2,0A3.2,3.2,0,0,0,0,3.2V14.28a3.2,3.2,0,0,0,3.2,3.2H15.31a3.2,3.2,0,0,0,3.2-3.2V3.2A3.212,3.212,0,0,0,15.3,0Z" fill="none" stroke="#69696a" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" stroke-dasharray="0 0"/>
                                      <path id="Vector-5" data-name="Vector" d="M0,0H18.5" transform="translate(0 4.12)" fill="none" stroke="#69696a" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" stroke-dasharray="0 0"/>
                                    </g>
                                  </g>
                                  <g id="Group-4" data-name="Group" transform="translate(14.25 7.25)">
                                    <path id="Vector-6" data-name="Vector" d="M1,2A1,1,0,1,1,2,1,1,1,0,0,1,1,2Z" fill="#69696a"/>
                                  </g>
                                  <g id="Group-5" data-name="Group" transform="translate(10.25 7.25)">
                                    <path id="Vector-7" data-name="Vector" d="M1,2A1,1,0,1,1,2,1,1,1,0,0,1,1,2Z" fill="#69696a"/>
                                  </g>
                                  <g id="Group-6" data-name="Group" transform="translate(6.25 7.25)">
                                    <path id="Vector-8" data-name="Vector" d="M1,2A1,1,0,1,1,2,1,1,1,0,0,1,1,2Z" fill="#69696a"/>
                                  </g>
                                  <g id="Group-7" data-name="Group" transform="translate(2.25 7.25)">
                                    <path id="Vector-9" data-name="Vector" d="M1,2A1,1,0,1,1,2,1,1,1,0,0,1,1,2Z" fill="#69696a"/>
                                  </g>
                                  <g id="Group-8" data-name="Group" transform="translate(14.25 10.74)">
                                    <path id="Vector-10" data-name="Vector" d="M1,2A1,1,0,1,1,2,1,1,1,0,0,1,1,2Z" fill="#69696a"/>
                                  </g>
                                  <g id="Group-9" data-name="Group" transform="translate(10.25 10.74)">
                                    <path id="Vector-11" data-name="Vector" d="M1,2A1,1,0,1,1,2,1,1,1,0,0,1,1,2Z" fill="#69696a"/>
                                  </g>
                                  <g id="Group-10" data-name="Group" transform="translate(6.25 10.74)">
                                    <path id="Vector-12" data-name="Vector" d="M1,2A1,1,0,1,1,2,1,1,1,0,0,1,1,2Z" fill="#69696a"/>
                                  </g>
                                  <g id="Group-11" data-name="Group" transform="translate(2.25 10.74)">
                                    <path id="Vector-13" data-name="Vector" d="M1,2A1,1,0,1,1,2,1,1,1,0,0,1,1,2Z" fill="#69696a"/>
                                  </g>
                                  <g id="Group-12" data-name="Group" transform="translate(10.25 14.22)">
                                    <path id="Vector-14" data-name="Vector" d="M1,2A1,1,0,1,1,2,1,1,1,0,0,1,1,2Z" fill="#69696a"/>
                                  </g>
                                  <g id="Group-13" data-name="Group" transform="translate(6.25 14.22)">
                                    <path id="Vector-15" data-name="Vector" d="M1,2A1,1,0,1,1,2,1,1,1,0,0,1,1,2Z" fill="#69696a"/>
                                  </g>
                                  <g id="Group-14" data-name="Group" transform="translate(2.25 14.22)">
                                    <path id="Vector-16" data-name="Vector" d="M1,2A1,1,0,1,1,2,1,1,1,0,0,1,1,2Z" fill="#69696a"/>
                                  </g>
                                </g>
                              </svg>
                               <time datetime="2020-01-01"> {{$blog->created_at->format('d F y') }} </time></li>
                          </ul>
                        </div>
                        <p class="small-text">
                          {!!$blog->description!!}
                        </p> 
                      
                        <ul class="social-shares d-flex mt-5">
                          <li>{{get_phrase('Share On')}} :</li>
                          <li>
                              <a href="javascript:void(0);" onclick="shareOnFacebook()" title="{{ get_phrase('Click to share this post on Facebook') }}">
                                  <i class="fa-brands fa-facebook-f"></i>
                              </a>
                          </li>
                        
                          <!-- Instagram Share Link -->
                          <li>
                            <a href="javascript:void(0);" onclick="shareOnInstagram()" title="{{ get_phrase('Click to share this post on Instagram') }}">
                                <i class="fa-brands fa-instagram"></i>
                            </a>
                          </li>

                          <!-- Twitter Share Link -->
                          <li>
                            <a href="javascript:void(0);" onclick="shareOnTwitter()" title="{{ get_phrase('Click to share this post on Twitter') }}">
                                <i class="fa-brands fa-twitter"></i>
                            </a>
                          </li>

                          <!-- LinkedIn Share Link -->
                          <li>
                            <a href="javascript:void(0);" onclick="shareOnLinkedIn()" title="{{ get_phrase('Click to share this post on Linkedin') }}">
                                <i class="fa-brands fa-linkedin-in"></i>
                            </a>
                          </li>
                        </ul>
                    </div>
                </div>
              </div>
           </div>
         </div>
         <div class="col-lg-4">
            @include('fontend.blog_sidebar')
         </div>
       </div>
    </div>
</div>
<!-- Blog Grid  Area End  -->

<script>
  "use strict";
    function shareOnFacebook() {
        var currentURL = window.location.href;
        var facebookShareLink = 'https://www.facebook.com/sharer/sharer.php?u=' + encodeURIComponent(currentURL) + '&display=popup';
        window.open(facebookShareLink, 'Share on Facebook', 'width=600,height=400');
    }
    function shareOnInstagram() {
        var currentURL = encodeURIComponent(window.location.href);
        window.open('https://www.instagram.com/?url=' + currentURL, 'Share on Instagram', 'width=600,height=400');
    }

    function shareOnTwitter() {
        var currentURL = encodeURIComponent(window.location.href);
        window.open('http://twitter.com/share?url=' + currentURL, 'Share on Twitter', 'width=600,height=400');
    }

    function shareOnLinkedIn() {
        var currentURL = encodeURIComponent(window.location.href);
        window.open('http://www.linkedin.com/shareArticle?mini=true&url=' + currentURL, 'Share on LinkedIn', 'width=600,height=400');
    }
</script>

@endsection

