@extends('layouts.fontend')
@section('title', get_phrase('Blogs'))
@section('fontend_layout')

<style>
    .page-title {
        font-size: 32px;
        font-weight: 700;
        margin-bottom: 30px;
        color: #000;
    }
    .breadcrumb {
        margin: 10px 0;
        align-items: center;
    }
</style>

<!-- Blog Grid Area Start  -->
<div class="blog-grid-area sec-margin">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mt-0">
                <li class="breadcrumb-item"><a href="javascript:void(0);">{{get_phrase("Home")}}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{get_phrase('Blogs')}}</li>
            </ol>
            <h4 class="page-title"> {{get_phrase('Our Lates Blogs')}} </h4>
        </nav>
       <div class="row">
         <div class="col-lg-8">
            <div class="row">
                @foreach ($blogs as $blog)
                <div class="col-lg-6 col-md-6 mb-20">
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
              <!-- Pagination Area -->
           <div class="pagination-items">
              {{$blogs->links('pagination::bootstrap-5')}}
           </div>
         </div>
         <div class="col-lg-4">
            @include('fontend.blog_sidebar')
         </div>
       </div>
    </div>
</div>
<!-- Blog Grid  Area End  -->


@endsection