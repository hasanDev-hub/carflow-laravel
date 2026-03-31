<meta charset="UTF-8">
@php
    $route_name = Route::currentRouteName();
    if($route_name == 'home'){
        $data = App\Models\SeoMetaTag::where('url', '/')->first();
    }elseif($route_name == 'listings-filter' || $route_name == 'listings' || $route_name == 'home-page-filter'){
        $data = App\Models\SeoMetaTag::where('url', 'real-estate/listings')->first();
    }elseif($route_name == 'blogs'){
        $data = App\Models\SeoMetaTag::where('url', 'blog')->first();
    }elseif($route_name == 'password.request'){
        $data = App\Models\SeoMetaTag::where('url', 'forget-password')->first();
    }elseif($route_name == 'listing-details' || $route_name == 'blog-details'){
        if(isset($listing->id)){
            $seo_details = $listing;
        }else{
            $seo_details = $blog;
        }
    }else{
        $data = App\Models\SeoMetaTag::where('url', $route_name)->first();
    }
@endphp
@if(isset($seo_details) && $seo_details)
    <title> {{get_phrase('User')}} | {{$seo_details->meta_title}} </title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{$seo_details->meta_description}}">
    <meta name="keywords" content="{{$seo_details->meta_keyword??$seo_details->meta_keywords}}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="canonical" href="{{$seo_details->canonical_url??$seo_details->canonical}}">
    <meta name="robots" content="index, follow">
    {!! $seo_details->json_id??$seo_details->json_ld !!}
    <meta property="og:title" content="{{$seo_details->og_title}}">
    <meta property="og:description" content="{{$seo_details->og_description}}">
    <meta property="og:image" content="{{asset('storage/seo/'.$seo_details->og_image)}}">
@elseif($data)
    <title> {{get_phrase('User')}} | {{$data->title}} </title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{$data->description}}">
    <meta name="keywords" content="{{$data->keywords}}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="canonical" href="{{$data->canonical}}">
    <meta name="robots" content="index, follow">
    {!! $data->json_ld !!}
    <meta property="og:title" content="{{$data->og_title}}">
    <meta property="og:description" content="{{$data->og_description}}">
    <meta property="og:image" content="{{asset('storage/seo/'.$data->og_image)}}">
@endif

