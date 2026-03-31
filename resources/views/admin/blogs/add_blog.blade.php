@extends('layouts.admin') @section('title', 'title') @section('admin_layout')

<style type="text/css">
    .bootstrap-tagsinput .tag {
        margin-right: 2px;
        color: white !important;
        background-color: #0d6efd;
        padding: 0.2rem;
        border-radius: 5px;
    }
    /* For summernote override unordered and order list */
    .note-editable ul {
        list-style: disc !important;
        list-style-position: inside !important;
    }

    .note-editable ol {
        list-style: decimal !important;
        list-style-position: inside !important;
    }
    span.note-icon-caret {
        display: none;
    }
</style>

<div class="mainSection-title">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center flex-wrap gr-15">
                <div class="d-flex flex-column">
                    <h4>{{ get_phrase('Add Blog Form') }}</h4>
                    <ul class="d-flex align-items-center eBreadcrumb-2">
                        <li><a href="javascript:void(0)">{{ get_phrase('Home') }}</a></li>
                        <li><a href="javascript:void(0)">{{ get_phrase('Blogs') }}</a></li>
                        <li><a href="javascript:void(0)">{{ get_phrase('Create New Blog') }}</a></li>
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
                <form method="POST" enctype="multipart/form-data" class="d-block ajaxForm" action="{{ route('admin.blogs.create') }}">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 pb-3">
                            <div class="eForm-layouts">
                                <p class="column-title">{{ get_phrase('Create Blog') }}</p>
                                <div class="fpb-7">
                                    <label for="title" class="eForm-label">{{ get_phrase('Blog Title') }}</label>
                                    <input type="text" class="form-control eForm-control" id="title" name="title" required />
                                </div>
                                <div class="fpb-7">
                                    <label for="blog_category_id" class="eForm-label">{{ get_phrase('Blog Category') }}</label>
                                    <select name="blog_category_id" id="blog_category_id" class="form-select eForm-select eChoice-multiple-with-remove" required>
                                        <option value="">{{ get_phrase('Select a category') }}</option>
                                        @foreach($blog_categories as $blog_category)
                                        <option value="{{ $blog_category->id }}">{{ $blog_category->title }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="fpb-7">
                                    <label for="description" class="eForm-label">{{ get_phrase('Blog Description') }}</label>
                                    <textarea class="form-control eForm-control" id="description" name="description" rows="5" required></textarea>
                                </div>
                                <div class="fpb-7">
                                    <label for="keywords" class="eForm-label">{{ get_phrase('keywords') }}</label>
                                    <input type="text" class="form-control eForm-control" id="keywords" name="keywords" placeholder="Ex: keyword1, keyword2, keyword3" />
                                </div>
                                <div class="row fpb-7">
                                    <div class="col-sm-6">
                                        <label class="eForm-label" for="example-fileinput">{{ get_phrase('Blog Thumbnail') }}</label>
                                        <div class="eCard d-block text-center bg-light">
                                            <img src="{{ asset('assets/images/placeholder.jpg') }}" class="mx-4 my-5" width="200px" alt="..." />
                                            <div class="eCard-body">
                                                <input class="form-control eForm-control-file" id="formFileSm" type="file" name="thumbnail" id="thumbnail" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="fpb-7">
                                    <p class="column-title">{{ get_phrase('Do you want to mark it as popular') }}?</p>
                                    <div class="eCheckbox">
                                        <div class="form-check">
                                            <input class="form-check-label" type="checkbox" value="1" id="is_popular" name="is_popular" />
                                            <label class="form-check-label" for="is_popular">
                                                {{ get_phrase('Mark as popular') }}
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="fpb-7 pt-2">
                                    <button class="btn-form" type="submit">{{ get_phrase('Create') }}</button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 pb-3">
                            <div class="eForm-layouts">
                                <p class="column-title">{{ get_phrase('Seo Settings') }}</p>
                                <div class="fpb-7">
                                    <label for="meta_title" class="eForm-label">{{ get_phrase('Meta Title') }}</label>
                                    <input class="form-control eForm-control" id="meta_title" name="meta_title" type="text" placeholder="Meta Title" />
                                </div>
                                <div class="fpb-7">
                                    <label for="meta_keywords" class="eForm-label">{{ get_phrase('Meta Keywords') }}</label><br />
                                    <input type="text" class="form-control eForm-control" id="meta_keywords" name="meta_keywords" placeholder="Ex: keyword1, keyword2, keyword3" />
                                </div>
                                <div class="fpb-7">
                                    <label for="meta_description" class="eForm-label">{{ get_phrase('Meta Description') }}</label>
                                    <textarea class="form-control eForm-control" id="meta_description" name="meta_description" type="text" placeholder="Meta Description"></textarea>
                                </div>
                                <div class="fpb-7">
                                    <label for="og_title" class="eForm-label">{{ get_phrase('Og Title') }}</label>
                                    <input type="text" class="form-control eForm-control" data-role="tagsinput" id="og_title" name="og_title" />
                                </div>
                                <div class="fpb-7">
                                    <label for="canonical " class="eForm-label">{{ get_phrase(' Canonical Url') }}</label>
                                    <input type="text" class="form-control eForm-control" data-role="tagsinput" id="canonical " name="canonical" placeholder="{{get_phrase('https://example.com/dresses/cocktail?gclid=ABCD.')}}" />
                                </div>
                                <div class="fpb-7">
                                    <label for="og_description" class="eForm-label">{{ get_phrase('Og Description') }}</label>
                                    <textarea class="form-control eForm-control" id="og_description" name="og_description" type="text"></textarea>
                                </div>
                                <div class="fpb-7">
                                    <label for="og_image" class="eForm-label">{{ get_phrase('Og Image') }}</label>
                                    <input type="file" class="form-control eForm-control" id="og_image" name="og_image" />
                                </div>
                                <div class="fpb-7">
                                    <label for="json_ld" class="eForm-label">{{ get_phrase('Json Id') }}</label>
                                    <textarea class="form-control eForm-control" id="json_ld" name="json_ld" placeholder='<script src="https://cdn.jsdelivr.net/npm/json ld"></script>'></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!--Main Jquery-->
<script src="{{asset('assets/vendors/jquery/jquery-3.7.1.min.js')}}"></script>
<!-- summernote js -->
<script src="{{asset('assets/summernote/summernote-lite.min.js')}}"></script>
<script>
    "use strict";
    $('#description').summernote({
      placeholder: '{{get_phrase('Blog Description')}}',
      tabsize: 2,
      height: 145,
      toolbar: [
        ['style', ['style']],
        ['font', ['bold', 'underline', 'clear']],
        ['color', ['color']],
        ['para', ['ul', 'ol', 'paragraph']],
        ['table', ['table']],
        ['insert', ['link', 'picture', 'video']],
        ['view', ['fullscreen', 'codeview', 'help']]
      ]
    });

    $('.note-btn-group button').on('mousedown', function(){
        var value = $(this).parent().parent().parent().find('.note-editing-area textarea').val();
        console.log(value);
        var value = value.replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/=/g, '&equals;');
        $(this).parent().parent().parent().find('.note-editing-area textarea').val(value);
    });
    $('textarea.note-codable').on('blur', function(){
        var value = $(this).val();
        var value = value.replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/=/g, '&equals;');
        $(this).val(value);
    });

    $('.submit').on('click', function(){
        $('#privacy_policy').summernote('codeview.toggle');
        $('#refund_policy').summernote('codeview.toggle');
    });
</script>

@endsection
