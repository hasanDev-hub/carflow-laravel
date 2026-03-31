@extends('layouts.admin') @section('title', get_phrase("Web setting")) @section('admin_layout')

<div class="mainSection-title">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center flex-wrap gr-15">
                <div class="d-flex flex-column">
                    <h4>{{ get_phrase('Website Settings') }}</h4>
                    <ul class="d-flex align-items-center eBreadcrumb-2">
                        <li><a href="javascript:void(0);">{{ get_phrase('Home') }}</a></li>
                        <li><a href="javascript:void(0);">{{ get_phrase('Settings') }}</a></li>
                        <li><a href="javascript:void(0);">{{ get_phrase('Website Settings') }}</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="eSection-wrap">
            <div class="eMain">
                <div class="row">
                    <div class="col-md-8 pb-3">
                        <div class="eForm-layouts">
                            <p class="column-title">{{ get_phrase('FRONTEND SETTINGS') }}</p>
                            <form method="POST" enctype="multipart/form-data" class="d-block ajaxForm" action="{{ route('admin.website.update') }}">
                                @csrf
                                <div class="fpb-7">
                                    <label for="website_hero_title" class="eForm-label">{{ get_phrase('Website Hero Subtitle') }}</label>
                                    <input type="text" class="form-control eForm-control" value="{{ get_frontend_settings('website_hero_title'); }}" id="website_hero_title" name="website_hero_title" required />
                                </div>
                                <div class="fpb-7">
                                    <label for="website_title" class="eForm-label">{{ get_phrase('Website Title') }}</label>
                                    <input type="text" class="form-control eForm-control" value="{{ get_frontend_settings('website_title'); }}" id="website_title" name="website_title" required />
                                </div>

                                <div class="fpb-7">
                                    <label for="real_estate_subtitle" class="eForm-label">{{ get_phrase('Contact us page Subtitle') }}</label>
                                    <input type="text" class="form-control eForm-control" value="{{ get_frontend_settings('real_estate_subtitle') }}" id="real_estate_subtitle" name="real_estate_subtitle" required />
                                </div>

                                <div class="fpb-7">
                                    <label for="feature_city_subtitle" class="eForm-label">{{ get_phrase('Feature video Sub Title') }}</label>
                                    <input type="text" class="form-control eForm-control" value="{{ get_frontend_settings('feature_city_subtitle') }}" id="feature_city_subtitle" name="feature_city_subtitle" required />
                                </div>
                                <div class="fpb-7">
                                    <label for="feature_video_title" class="eForm-label">{{ get_phrase('Feature Video Title') }}</label>

                                    <input type="text" class="form-control eForm-control" value="{{ get_frontend_settings('feature_video_title') }}" id="feature_video_title" name="feature_video_title" required />
                                </div>
                                <div class="fpb-7">
                                    <label for="feature_video_subtitle" class="eForm-label">{{ get_phrase('Feature Video Subtitle') }}</label>
                                    <input type="text" class="form-control eForm-control" value="{{ get_frontend_settings('feature_video_subtitle') }}" id="feature_video_subtitle" name="feature_video_subtitle" required />
                                </div>

                                <div class="fpb-7">
                                    <label for="feature_video_url" class="eForm-label">{{ get_phrase('Feature Video Url') }}</label>
                                    <input type="text" class="form-control eForm-control" value="{{ get_frontend_settings('feature_video_url') }}" id="feature_video_url" name="feature_video_url" placeholder="{{get_phrase("E.g:
                                    https://www.youtube.com/watch?v=oBtf8Yglw2w")}}">
                                </div>

                                <div class="fpb-7">
                                    <label for="footer_description" class="eForm-label">{{ get_phrase('Footer Description') }}</label>
                                    <textarea class="form-control eForm-control" cols="30" rows="3"  name="footer_description"> {{ get_frontend_settings('footer_description') }} </textarea>
                                </div>
                                <div class="fpb-7">
                                    <label for="directory_title" class="eForm-label">{{ get_phrase('Copyright Note') }}</label>
                                    <input type="text" class="form-control eForm-control" value="{{ get_frontend_settings('directory_title') }}" id="directory_title" name="directory_title" required />
                                </div>

                                <div class="fpb-7">
                                    <label for="facebook_link" class="eForm-label">{{ get_phrase('Facebook') }}</label>
                                    <input type="text" class="form-control eForm-control" id="facebook_link" name="facebook_link" value="{{ get_frontend_settings('facebook_link') }}" placeholder="Enter facebook link" />
                                </div>

                                <div class="fpb-7">
                                    <label for="twitter_link" class="eForm-label">{{ get_phrase('Twitter') }}</label>
                                    <input type="text" class="form-control eForm-control" id="twitter_link" name="twitter_link" value="{{ get_frontend_settings('twitter_link') }}" placeholder="Enter twitter link" />
                                </div>

                                <div class="fpb-7">
                                    <label for="linkedin_link" class="eForm-label">{{ get_phrase('Linkedin') }}</label>
                                    <input type="text" class="form-control eForm-control" id="linkedin_link" name="linkedin_link" value="{{ get_frontend_settings('linkedin_link') }}" placeholder="Enter linkedin link" />
                                </div>

                                <div class="fpb-7">
                                    <label for="instagram_link" class="eForm-label">{{ get_phrase('Instagram') }}</label>
                                    <input type="text" class="form-control eForm-control" id="instagram_link" name="instagram_link" value="{{ get_frontend_settings('instagram_link') }}" placeholder="Enter instagram link" />
                                </div>

                                <div class="fpb-7 pt-2">
                                    <button type="submit" class="btn-form">{{ get_phrase('Submit') }}</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="col-12">
    <div class="eSection-wrap">
        <div class="eMain">
            <form action="{{route('admin.website_logo.add')}}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-lg-3">
                        <div class="eForm-file">
                            <p class="column-title">{{ get_phrase('Admin Navigation logo') }}</p>
                            <div class="form-group mt-3 blog-img-show logo_imgs log_card">
                                <div class="card text-center">
                                    <img id="light_logo" class="img-fluied" src="{{get_image('storage/logo/'.get_frontend_settings('light_logo'))}}" alt="img" name="light_logo" />
                                    <div class="card-body pt-0">
                                        <p class="p_text">{{get_phrase('(85 x 160)')}}</p>
                                        <input type="file" id="light_logo" class="form-control eForm-control" name="light_logo" />
                                        <input type="hidden" name="old_light_logo" value="{{get_frontend_settings('light_logo')}}" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="eForm-file">
                            <p class="column-title">{{ get_phrase('Header logo') }}</p>
                            <div class="form-group mt-3 blog-img-show logo_imgs log_card">
                                <div class="card text-center">
                                    <img id="light_logo" class="img-fluied" src="{{get_image('storage/logo/'.get_frontend_settings('dark_logo'))}}" alt="img" name="dark_logo" />

                                    <div class="card-body pt-0">
                                        <p class="p_text">{{get_phrase('(85 x 160)')}}</p>
                                        <input type="file" id="dark_logo" class="form-control eForm-control" name="dark_logo" />
                                        <input type="hidden" name="old_dark_logo" value="{{get_frontend_settings('dark_logo')}}" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="eForm-file">
                            <p class="column-title">{{ get_phrase('Favicon') }}</p>
                            <div class="form-group mt-3 blog-img-show logo_imgs log_card">
                                <div class="card text-center">
                                    <img id="favicon" class="img-fluied" src="{{get_image('storage/logo/'.get_frontend_settings('favicon'))}}" alt="img" name="favicon" />

                                    <div class="card-body pt-0">
                                        <p class="p_text">{{get_phrase('(80 x 80)')}}</p>
                                        <input type="file" id="favicon" class="form-control eForm-control" name="favicon" />
                                        <input type="hidden" name="old_favicon" value="{{get_frontend_settings('favicon')}}" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="eForm-file">
                            <p class="column-title">{{ get_phrase('Footer logo') }}</p>
                            <div class="form-group mt-3 blog-img-show logo_imgs log_card">
                                <div class="card text-center">
                                    <img id="footer_logo" class="img-fluied" src="{{get_image('storage/logo/'.get_frontend_settings('footer_logo'))}}" alt="img" name="footer_logo" />

                                    <div class="card-body pt-0">
                                        <p class="p_text">{{get_phrase('(85 x 160)')}}</p>
                                        <input type="file" id="footer_logo" class="form-control eForm-control" name="footer_logo" />
                                        <input type="hidden" name="old_footer_logo" value="{{get_frontend_settings('footer_logo')}}" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn-form mt-3">{{get_phrase('Update')}}</button>
            </form>
        </div>
    </div>
</div>
<div class="col-12">
    <div class="eSection-wrap">
        <div class="eMain row">
            <div class="col-md-4 pb-3">
                <p class="column-title">{{ get_phrase('Banner Image') }}</p>
                <div class="eForm-file">
                    <form action="{{route('admin.website_bannar.add')}}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group mt-3 blog-img-show">
                            <div class="card text-center">
                                <img id="preview" class="img-fluied" src="{{get_image('storage/bannar/'. get_frontend_settings('bannar'))}}" name="bannar_image" />

                                <div class="card-body">
                                    <label for="banner" class="form-label">
                                        <span>{{get_phrase('Choose a banner')}} </span>
                                        <p>{{get_phrase('(2000 x 500)')}}</p>
                                    </label>
                                    <input type="file" onchange="showPreview(event);" id="banner" class="form-control d-none" name="bannar_image" />
                                    <input type="hidden" name="old_bannar_image" value="{{get_frontend_settings('bannar')}}" />
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn-form mt-3">{{get_phrase('update')}}</button>
                    </form>
                </div>
            </div>
            <div class="col-md-4 pb-3">
                <p class="column-title">{{ get_phrase('Promo Image') }}</p>
                <div class="eForm-file">
                    <form action="{{route('admin.video_image')}}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group mt-3 blog-img-show">
                            <div class="card text-center">
                                <img id="preview-1" class="img-fluied" src="{{get_image('storage/bannar/'. get_frontend_settings('video_image'))}}" name="video_image" />

                                <div class="card-body">
                                    <label for="banners" class="form-label">
                                        <span>{{get_phrase('Choose a Video Image')}} </span>
                                        <p>{{get_phrase('(2000 x 500)')}}</p>
                                    </label>
                                    <input type="file" onchange="showPreviews(event);" id="banners" class="form-control d-none" name="video_image" />
                                    <input type="hidden" name="old_video_image" value="{{get_frontend_settings('video_image')}}" />
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn-form mt-3">{{get_phrase('update')}}</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .brand-add-icon label {
        border: 3px dotted #181c32;
        border-radius: 10px;
        width: 100%;
        cursor: pointer;
        padding: 28px;
    }
    .brands {
        position: relative;
    }
    .brand-delte {
        position: absolute;
        top: 10px;
        right: 20px;
    }
</style>

<div class="col-12">
    <div class="eSection-wrap">
        <div class="eMain row">
            <p class="column-title">{{ get_phrase('Brand Logos') }}</p>
            @foreach (json_decode(get_frontend_settings('brand_logo')) as $key => $logo)
            <div class="col-sm-2 mb-3 brands" id="brand{{$key}}">
                <img src="{{get_image('storage/brand/'.$logo)}}" class="rounded" alt="" width="100%" height="100%" />
                <button class="brand-delte btn btn-danger" onclick="delete_logo('{{$logo}}','{{$key}}')">
                    <svg xmlns="http://www.w3.org/2000/svg" height="16" width="14" viewBox="0 0 448 512" fill="#fff">
                        <path
                            d="M32 464a48 48 0 0 0 48 48h288a48 48 0 0 0 48-48V128H32zm272-256a16 16 0 0 1 32 0v224a16 16 0 0 1 -32 0zm-96 0a16 16 0 0 1 32 0v224a16 16 0 0 1 -32 0zm-96 0a16 16 0 0 1 32 0v224a16 16 0 0 1 -32 0zM432 32H312l-9.4-18.7A24 24 0 0 0 281.1 0H166.8a23.7 23.7 0 0 0 -21.4 13.3L136 32H16A16 16 0 0 0 0 48v32a16 16 0 0 0 16 16h416a16 16 0 0 0 16-16V48a16 16 0 0 0 -16-16z"
                        />
                    </svg>
                </button>
            </div>
            @endforeach
            <div class="col-sm-2 mb-3">
                <div class="brand-add-icon w-100">
                    <form action="{{route('brand-logo')}}" id="brand-post" method="post" enctype="multipart/form-data">
                        @csrf
                        <label for="brand-add-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-100" height="40" width="40" viewBox="0 0 448 512" fill="#181C32">
                                <path
                                    d="M416 208H272V64c0-17.7-14.3-32-32-32h-32c-17.7 0-32 14.3-32 32v144H32c-17.7 0-32 14.3-32 32v32c0 17.7 14.3 32 32 32h144v144c0 17.7 14.3 32 32 32h32c17.7 0 32-14.3 32-32V304h144c17.7 0 32-14.3 32-32v-32c0-17.7-14.3-32-32-32z"
                                />
                            </svg>
                        </label>
                        <input type="file" class="d-none" name="brand[]" onchange="brand_icon()" id="brand-add-icon" multiple />
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    "Use strict";
    function showPreview(event){
        if(event.target.files.length > 0){
          var src = URL.createObjectURL(event.target.files[0]);
          var preview = document.getElementById("preview");
          preview.src = src;
          preview.style.display = "block";
        }
      }
    function showPreviews(event){
        if(event.target.files.length > 0){
          var src = URL.createObjectURL(event.target.files[0]);
          var preview = document.getElementById("preview-1");
          preview.src = src;
          preview.style.display = "block";
        }
      }

      function brand_icon(){
        $("#brand-post").submit()
      }

      function delete_logo(logo, key){
        var url = '{{route('delete-logo')}}';
        $.ajax({
            url: url,
            data: {logo:logo},
            success: function(result){
                $("#brand"+key).remove()
                console.log(result)
            }
        });
      }
</script>

@endsection
