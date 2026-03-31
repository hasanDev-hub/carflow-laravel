<div class="l_sidebar-items">
    <div class=" wiget-items l-search-area">
         <h6 class="widget-titles">Search</h6>
         <form action="{{route('search-blog')}}" method="get">
            <button type="submit" ><svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M15.2232 16C15.0567 15.9001 14.8969 15.787 14.7503 15.6605C13.7181 14.6419 12.6925 13.6166 11.6736 12.5913C11.6336 12.5514 11.6003 12.5048 11.567 12.4582C8.57679 14.9548 4.13475 14.5553 1.63736 11.566C-0.85338 8.58345 -0.460457 4.13618 2.52976 1.63958C5.51331 -0.857013 9.96201 -0.457558 12.4594 2.5317C14.6438 5.14813 14.6438 8.94961 12.4594 11.566C12.5127 11.5993 12.5593 11.6393 12.6059 11.6792C13.6249 12.6978 14.6438 13.7231 15.6627 14.7417C15.7893 14.8882 15.9025 15.048 16.0024 15.2144V15.494C15.9158 15.727 15.736 15.9068 15.5029 15.9933H15.2232V16ZM1.29771 7.01891C1.28439 10.1879 3.84838 12.7711 7.01841 12.7844C10.1884 12.7977 12.7724 10.2345 12.7857 7.06552C12.7991 3.8965 10.2417 1.31336 7.06503 1.30005C3.895 1.28673 1.31103 3.8499 1.29105 7.01891" fill="white"/>
                </svg>
                </button>
            <input id="search" name="search" type="text" placeholder="search here" class="form-control">
         </form>
    </div>
    <div class="wiget-items recent-posts-entry">
        <h6 class="widget-titles">{{get_phrase('Related Post')}}</h6>
        @php $blogs = App\Models\Blog::where('status', 1)->get(); @endphp
        @foreach ($blogs as $key => $blog)
        @php if($key == 4){ break; } @endphp
        <div class="widget-post-bx">
            <div class="widget-posts clearfix">
                <div class="ttr-post-media"> <img src="{{get_image('storage/blogs/'.$blog->thumbnail)}}" width="95" height="94" alt=""> </div>
                <div class="ttr-post-info">
                    <div class="ttr-post-header">
                        <h6 class="post-titles"><a href="{{route('blog-details',['id'=>$blog->id])}}">{{$blog->title}}</a></h6>
                    </div>
                    <ul class="media-posts">
                        <li><a href="javascript:void(0);"><i class="fa-regular fa-calendar-days"></i>{{$blog->created_at->format('d F y') }}</a></li>
                    </ul>
                </div>
            </div>
        </div>                       
        @endforeach
      
    </div>
    <div class="wiget-items categories">
        <h6 class="widget-titles"> {{get_phrase('Categories')}} </h6>
        <ul>
            @foreach ($blog_category as $category)
            <li>
                <a href="{{route('blog-category',['id'=>$category->id, 'name'=>slugify($category->title)])}}">
                    <p> {{$category->title}} </p>
                    <span>({{App\Models\Blog::where('blog_category_id', $category->id)->get()->count()??0}})</span>
                </a>
            </li>
            @endforeach
        </ul>
    </div>
    <div class="wiget-items  tags-area">
        <h6 class="widget-titles">Tag</h6>
        <ul>
            @foreach ($blogs as $key => $blog)
                @php
                    if($key == 5){
                        break;
                    }
                    $tag = explode(',', $blog->keywords);
                    $tag = array_unique($tag); 
                @endphp
                @foreach ($tag as $tag)
                    <li><a href="javascript:void(0);">{{$tag}}</a></li>
                @endforeach
            @endforeach
        </ul>
    </div>
</div>