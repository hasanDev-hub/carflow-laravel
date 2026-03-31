<!DOCTYPE html>
<html lang="en">
  <head>
    <title> {{get_phrase('Admin')}} | @yield('title') </title>
    <!-- all the meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta content="" name="description" />
    <meta content="" name="author" />
    <link rel="shortcut icon" href="{{asset('storage/logo/'.get_frontend_settings('favicon'))}}" />
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" type="text/css" href="{{asset('assets/vendors/bootstrap-5.1.3/css/bootstrap.min.css')}}"/>
    <!--Custom css-->
    <link rel="stylesheet" type="text/css" href="{{asset('assets/css/swiper-bundle.min.css')}}"/>
    <link rel="stylesheet" type="text/css" href="{{asset('assets/css/custom.css')}}" />
    <!-- Datepicker css -->
    <link rel="stylesheet" href="{{asset('assets/css/daterangepicker.css')}}" />
    <!-- Select2 css -->
    <link rel="stylesheet" href="{{asset('assets/css/select2.min.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/css/nice-select.min.css') }}" />
    <!-- toastr css -->
    <link rel="stylesheet" href="{{asset('assets/css/toastr.min.css')}}">
    <!-- bootstrap icon -->
    <link rel="stylesheet" type="text/css" href="{{asset('assets/vendors/bootstrap-icons-1.8.1/bootstrap-icons.css')}}"/>
    <link rel="stylesheet" type="text/css" href="{{asset('assets/css/style.css')}}" />
    <!--Main Jquery-->
    <script src="{{asset('assets/vendors/jquery/jquery-3.7.1.min.js')}}"></script>
    <!-- summernote css -->
    <link href="{{asset('assets/summernote/summernote-lite.min.css')}}" rel="stylesheet">


  </head>

  <body>
    <div class="sidebar">
      <div class="logo-details">
        <div class="img_wrapper d-block">
          @if(file_exists('public/storage/logo/'.get_frontend_settings('light_logo')))
              <img src="{{asset('storage/logo/'.get_frontend_settings('light_logo'))}}" alt="" width="50%">
          @else
              <img src="{{asset('storage/image/logo.png')}}" alt="" width="50%">
          @endif
        </div>
      </div>
      <div class="closeIcon">
        <span> {{get_phrase('close')}} </span>
      </div>
      <ul class="nav-links">
        <!-- sidebar title -->
        <li>
            <a href="{{route('admin/dashboard')}}" class="{{request()->is('admin/dashboard')?'active':''}}">
                <div class="sidebar_icon">
                  <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M22 8.52V3.98C22 2.57 21.36 2 19.77 2H15.73C14.14 2 13.5 2.57 13.5 3.98V8.51C13.5 9.93 14.14 10.49 15.73 10.49H19.77C21.36 10.5 22 9.93 22 8.52Z" fill="#fff"/>
                    <path d="M22 19.77V15.73C22 14.14 21.36 13.5 19.77 13.5H15.73C14.14 13.5 13.5 14.14 13.5 15.73V19.77C13.5 21.36 14.14 22 15.73 22H19.77C21.36 22 22 21.36 22 19.77Z" fill="#fff"/>
                    <path d="M10.5 8.52V3.98C10.5 2.57 9.86 2 8.27 2H4.23C2.64 2 2 2.57 2 3.98V8.51C2 9.93 2.64 10.49 4.23 10.49H8.27C9.86 10.5 10.5 9.93 10.5 8.52Z" fill="#fff"/>
                    <path d="M10.5 19.77V15.73C10.5 14.14 9.86 13.5 8.27 13.5H4.23C2.64 13.5 2 14.14 2 15.73V19.77C2 21.36 2.64 22 4.23 22H8.27C9.86 22 10.5 21.36 10.5 19.77Z" fill="#fff"/>
                    </svg>
                </div>
                <span class="link_name"> {{get_phrase('Dashboard')}} </span>
            </a>
            <ul class="sub-menu blank">
                <li><a class="link_name" href="javascript:void(0);"> {{get_phrase('Dashboard')}} </a></li>
            </ul>
        </li>

        <!-- listing type -->
        <li>
          <a href="{{route('admin.listing.type')}}" class="{{request()->is('admin/listing-element')?'active':''}}">
              <div class="sidebar_icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M15.5 13.15H13.33C11.55 13.15 10.1 11.71 10.1 9.92V7.75C10.1 7.34 9.77 7 9.35 7H6.18C3.87 7 2 8.5 2 11.18V17.82C2 20.5 3.87 22 6.18 22H12.07C14.38 22 16.25 20.5 16.25 17.82V13.9C16.25 13.48 15.91 13.15 15.5 13.15Z" fill="#fff"/>
                  <path d="M17.82 2H15.85H14.76H11.93C9.67001 2 7.84001 3.44 7.76001 6.01C7.82001 6.01 7.87001 6 7.93001 6H10.76H11.85H13.82C16.13 6 18 7.5 18 10.18V12.15V14.86V16.83C18 16.89 17.99 16.94 17.99 16.99C20.22 16.92 22 15.44 22 12.83V10.86V8.15V6.18C22 3.5 20.13 2 17.82 2Z" fill="#fff"/>
                  <path d="M11.98 7.15C11.67 6.84 11.14 7.05 11.14 7.48V10.1C11.14 11.2 12.07 12.1 13.21 12.1C13.92 12.11 14.91 12.11 15.76 12.11C16.19 12.11 16.41 11.61 16.11 11.31C15.02 10.22 13.08 8.27 11.98 7.15Z" fill="#fff"/>
                  </svg>
                  
              </div>
              <span class="link_name"> {{get_phrase('Listing Element')}} </span>
          </a>
          <ul class="sub-menu blank">
              <li><a class="link_name" href="javascript:void(0);"> {{get_phrase('Listing Type')}} </a></li>
          </ul>
        </li>
        <!-- listing type -->
        <li>
          <a href="{{route('admin.listings')}}" class="{{request()->is('admin/listings')?'active':''}}">
              <div class="sidebar_icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M15.8001 2.21C15.3901 1.8 14.6801 2.08 14.6801 2.65V6.14C14.6801 7.6 15.9201 8.81 17.4301 8.81C18.3801 8.82 19.7001 8.82 20.8301 8.82C21.4001 8.82 21.7001 8.15 21.3001 7.75C19.8601 6.3 17.2801 3.69 15.8001 2.21Z" fill="#fff"/>
                  <path d="M20.5 10.19H17.61C15.24 10.19 13.31 8.26 13.31 5.89V3C13.31 2.45 12.86 2 12.31 2H8.07C4.99 2 2.5 4 2.5 7.57V16.43C2.5 20 4.99 22 8.07 22H15.93C19.01 22 21.5 20 21.5 16.43V11.19C21.5 10.64 21.05 10.19 20.5 10.19ZM11.5 17.75H7.5C7.09 17.75 6.75 17.41 6.75 17C6.75 16.59 7.09 16.25 7.5 16.25H11.5C11.91 16.25 12.25 16.59 12.25 17C12.25 17.41 11.91 17.75 11.5 17.75ZM13.5 13.75H7.5C7.09 13.75 6.75 13.41 6.75 13C6.75 12.59 7.09 12.25 7.5 12.25H13.5C13.91 12.25 14.25 12.59 14.25 13C14.25 13.41 13.91 13.75 13.5 13.75Z" fill="#fff"/>
                  </svg>
              </div>
              <span class="link_name"> {{get_phrase('Listings')}} </span>
          </a>
          <ul class="sub-menu blank">
              <li><a class="link_name" href="javascript:void(0);"> {{get_phrase('Listings')}} </a></li>
          </ul>
        </li>
        <!-- state and city -->
        <li>
          <a href="{{route('admin.cities')}}" class="{{request()->is('admin/cities*')?'active':''}}">
              <div class="sidebar_icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M10.51 11.22L8.31 2.39C8.26 2.16 8.05 2 7.81 2C4.6 2 2 4.6 2 7.81V13.51C2 13.85 2.33 14.1 2.66 14L10.16 11.83C10.42 11.76 10.58 11.49 10.51 11.22Z" fill="#fff"/>
                  <path d="M11.12 13.68C11.05 13.4 10.76 13.23 10.48 13.31L2.37 15.67C2.15 15.74 2 15.94 2 16.17V16.19C2 19.4 4.6 22 7.81 22H12.53C12.86 22 13.11 21.69 13.03 21.36L11.12 13.68Z" fill="#fff"/>
                  <path d="M16.19 2H10.44C10.11 2 9.85995 2.31 9.93995 2.64L14.68 21.61C14.74 21.84 14.94 22 15.18 22H16.18C19.4 22 22 19.4 22 16.19V7.81C22 4.6 19.4 2 16.19 2Z" fill="#fff"/>
                  </svg>
              </div>
              <span class="link_name"> {{get_phrase('State & Cities')}} </span>
          </a>
          <ul class="sub-menu blank">
              <li><a class="link_name" href="javascript:void(0);"> {{get_phrase('State & Cities')}} </a></li>
          </ul>
        </li>

        <li class="nav-links-li">
          <div class="iocn-link">
            <a href="javascript:void(0);" class="{{request()->is('admin/agent*')||request()->is('admin/customer*')?'active':''}}">
              <div class="sidebar_icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M9 2C6.38 2 4.25 4.13 4.25 6.75C4.25 9.32 6.26 11.4 8.88 11.49C8.96 11.48 9.04 11.48 9.1 11.49C9.12 11.49 9.13 11.49 9.15 11.49C9.16 11.49 9.16 11.49 9.17 11.49C11.73 11.4 13.74 9.32 13.75 6.75C13.75 4.13 11.62 2 9 2Z" fill="#fff"/>
                  <path d="M14.08 14.15C11.29 12.29 6.73996 12.29 3.92996 14.15C2.65996 15 1.95996 16.15 1.95996 17.38C1.95996 18.61 2.65996 19.75 3.91996 20.59C5.31996 21.53 7.15996 22 8.99996 22C10.84 22 12.68 21.53 14.08 20.59C15.34 19.74 16.04 18.6 16.04 17.36C16.03 16.13 15.34 14.99 14.08 14.15Z" fill="#fff"/>
                  <path d="M19.99 7.34C20.15 9.28 18.77 10.98 16.86 11.21C16.85 11.21 16.85 11.21 16.84 11.21H16.81C16.75 11.21 16.69 11.21 16.64 11.23C15.67 11.28 14.78 10.97 14.11 10.4C15.14 9.48 15.73 8.1 15.61 6.6C15.54 5.79 15.26 5.05 14.84 4.42C15.22 4.23 15.66 4.11 16.11 4.07C18.07 3.9 19.82 5.36 19.99 7.34Z" fill="#fff"/>
                  <path d="M21.99 16.59C21.91 17.56 21.29 18.4 20.25 18.97C19.25 19.52 17.99 19.78 16.74 19.75C17.46 19.1 17.88 18.29 17.96 17.43C18.06 16.19 17.47 15 16.29 14.05C15.62 13.52 14.84 13.1 13.99 12.79C16.2 12.15 18.98 12.58 20.69 13.96C21.61 14.7 22.08 15.63 21.99 16.59Z" fill="#fff"/>
                  </svg>
                  
              </div>
              <span class="link_name"> {{get_phrase('Users')}} </span>
            </a>
            <span class="arrow">
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="4.743"
                height="7.773"
                viewBox="0 0 4.743 7.773"
              >
                <path
                  id="navigate_before_FILL0_wght600_GRAD0_opsz24"
                  d="M1.466.247,4.5,3.277a.793.793,0,0,1,.189.288.92.92,0,0,1,0,.643A.793.793,0,0,1,4.5,4.5l-3.03,3.03a.828.828,0,0,1-.609.247.828.828,0,0,1-.609-.247.875.875,0,0,1,0-1.219L2.668,3.886.247,1.466A.828.828,0,0,1,0,.856.828.828,0,0,1,.247.247.828.828,0,0,1,.856,0,.828.828,0,0,1,1.466.247Z"
                  fill="#fff"
                  opacity="1"
                />
              </svg>
            </span>
          </div>
          <ul class="sub-menu {{request()->is('admin/agent*')||request()->is('admin/customer*')?'d-block':''}}">
            <li><a class="link_name" href="javascript:void(0);"> {{get_phrase('Users')}} </a></li>
            <li class="{{request()->is('admin/agent')?'active-sub':''}}"><a href="{{route('admin.agent_list')}}"> {{get_phrase('Agent')}} </a></li>
            <li class="{{request()->is('admin/customer')?'active-sub':''}}"><a href="{{route('admin.customer_list')}}"> {{get_phrase('Customer')}} </a></li>
          </ul>
        </li>

        <li>
          <a href="{{route('admin.package')}}" class="{{request()->is('admin/package')?'active':''}}">
              <div class="sidebar_icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M20.21 7.82L12.51 12.28C12.2 12.46 11.81 12.46 11.49 12.28L3.78997 7.82C3.23997 7.5 3.09997 6.75 3.51997 6.28C3.80997 5.95 4.13997 5.68 4.48997 5.49L9.90997 2.49C11.07 1.84 12.95 1.84 14.11 2.49L19.53 5.49C19.88 5.68 20.21 5.96 20.5 6.28C20.9 6.75 20.76 7.5 20.21 7.82Z" fill="#fff"/>
                  <path d="M11.43 14.14V20.96C11.43 21.72 10.66 22.22 9.97998 21.89C7.91998 20.88 4.44998 18.99 4.44998 18.99C3.22998 18.3 2.22998 16.56 2.22998 15.13V9.97C2.22998 9.18 3.05998 8.68 3.73998 9.07L10.93 13.24C11.23 13.43 11.43 13.77 11.43 14.14Z" fill="#fff"/>
                  <path d="M12.5699 14.14V20.96C12.5699 21.72 13.3399 22.22 14.0199 21.89C16.0799 20.88 19.5499 18.99 19.5499 18.99C20.7699 18.3 21.7699 16.56 21.7699 15.13V9.97C21.7699 9.18 20.9399 8.68 20.2599 9.07L13.0699 13.24C12.7699 13.43 12.5699 13.77 12.5699 14.14Z" fill="#fff"/>
                  </svg>
                  
              </div>
              <span class="link_name"> {{get_phrase('Package')}} </span>
          </a>
          <ul class="sub-menu blank">
              <li><a class="link_name" href="javascript:void(0);"> {{get_phrase('Package')}} </a></li>
          </ul>
        </li>
        <li>
          <a href="{{route('admin.contact')}}" class="{{request()->is('admin/contact')?'active':''}}">
              <div class="sidebar_icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M12 2C9.38 2 7.25 4.13 7.25 6.75C7.25 9.32 9.26 11.4 11.88 11.49C11.96 11.48 12.04 11.48 12.1 11.49C12.12 11.49 12.13 11.49 12.15 11.49C12.16 11.49 12.16 11.49 12.17 11.49C14.73 11.4 16.74 9.32 16.75 6.75C16.75 4.13 14.62 2 12 2Z" fill="#fff"/>
                  <path d="M17.08 14.15C14.29 12.29 9.73996 12.29 6.92996 14.15C5.65996 15 4.95996 16.15 4.95996 17.38C4.95996 18.61 5.65996 19.75 6.91996 20.59C8.31996 21.53 10.16 22 12 22C13.84 22 15.68 21.53 17.08 20.59C18.34 19.74 19.04 18.6 19.04 17.36C19.03 16.13 18.34 14.99 17.08 14.15Z" fill="#fff"/>
                  </svg>
              </div>
              <span class="link_name"> {{get_phrase('Contact')}} </span>
          </a>
          <ul class="sub-menu blank">
              <li><a class="link_name" href="javascript:void(0);"> {{get_phrase('Contact')}} </a></li>
          </ul>
        </li>

        <li class="nav-links-li">
          <div class="iocn-link">
            <a href="javascript:void(0);" class="{{request()->is('admin/blogs*')||request()->is('admin/blog_category/list')?'active':''}}">
              <div class="sidebar_icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M14.9299 2.5V8.4C14.9299 8.84 14.4099 9.06 14.0899 8.77L12.3399 7.16C12.1499 6.98 11.8499 6.98 11.6599 7.16L9.90995 8.76C9.58995 9.06 9.06995 8.83 9.06995 8.4V2.5C9.06995 2.22 9.28995 2 9.56995 2H14.4299C14.7099 2 14.9299 2.22 14.9299 2.5Z" fill="#fff"/>
                  <path d="M16.98 2.05999C16.69 2.01999 16.43 2.26999 16.43 2.55999V8.57999C16.43 9.33999 15.98 10.03 15.28 10.34C14.58 10.64 13.77 10.51 13.21 9.98999L12.34 9.18999C12.15 9.00999 11.86 9.00999 11.66 9.18999L10.79 9.98999C10.43 10.33 9.96 10.5 9.49 10.5C9.23 10.5 8.97 10.45 8.72 10.34C8.02 10.03 7.57 9.33999 7.57 8.57999V2.55999C7.57 2.26999 7.31 2.01999 7.02 2.05999C4.22 2.40999 3 4.29999 3 6.99999V17C3 20 4.5 22 8 22H16C19.5 22 21 20 21 17V6.99999C21 4.29999 19.78 2.40999 16.98 2.05999ZM17.5 18.75H9C8.59 18.75 8.25 18.41 8.25 18C8.25 17.59 8.59 17.25 9 17.25H17.5C17.91 17.25 18.25 17.59 18.25 18C18.25 18.41 17.91 18.75 17.5 18.75ZM17.5 14.75H13.25C12.84 14.75 12.5 14.41 12.5 14C12.5 13.59 12.84 13.25 13.25 13.25H17.5C17.91 13.25 18.25 13.59 18.25 14C18.25 14.41 17.91 14.75 17.5 14.75Z" fill="#fff"/>
                  </svg>
              </div>
              <span class="link_name"> {{get_phrase('Blogs')}} </span>
            </a>
            <span class="arrow">
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="4.743"
                height="7.773"
                viewBox="0 0 4.743 7.773"
              >
                <path
                  id="navigate_before_FILL0_wght600_GRAD0_opsz24"
                  d="M1.466.247,4.5,3.277a.793.793,0,0,1,.189.288.92.92,0,0,1,0,.643A.793.793,0,0,1,4.5,4.5l-3.03,3.03a.828.828,0,0,1-.609.247.828.828,0,0,1-.609-.247.875.875,0,0,1,0-1.219L2.668,3.886.247,1.466A.828.828,0,0,1,0,.856.828.828,0,0,1,.247.247.828.828,0,0,1,.856,0,.828.828,0,0,1,1.466.247Z"
                  fill="#fff"
                  opacity="1"
                />
              </svg>
            </span>
          </div>
          <ul class="sub-menu {{request()->is('admin/blogs*')||request()->is('admin/blog_category/list')?'d-block':''}}">
            <li><a class="link_name" href="javascript:void(0);"> {{get_phrase('Blogs')}} </a></li>
            <li class="{{request()->is('admin/blogs')?'active-sub':''}}"><a href="{{route('admin.blogs')}}"> {{get_phrase('All Blogs')}} </a></li>
            <li class="{{request()->is('admin/blogs/create')?'active-sub':''}}"><a href="{{route('admin.create.blogs')}}"> {{get_phrase('Create New Blog')}} </a></li>
            <li class="{{request()->is('admin/blog_category/list')?'active-sub':''}}"><a href="{{route('admin.blog_Category.list')}}"> {{get_phrase('Blog Category')}} </a></li>
          </ul>
        </li>

        <li>
          <a href="{{route('profile.edit')}}" class="{{request()->is('admin/profile')?'active':''}}">
              <div class="sidebar_icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M22 12C22 6.49 17.51 2 12 2C6.49 2 2 6.49 2 12C2 14.9 3.25 17.51 5.23 19.34C5.23 19.35 5.23 19.35 5.22 19.36C5.32 19.46 5.44 19.54 5.54 19.63C5.6 19.68 5.65 19.73 5.71 19.77C5.89 19.92 6.09 20.06 6.28 20.2C6.35 20.25 6.41 20.29 6.48 20.34C6.67 20.47 6.87 20.59 7.08 20.7C7.15 20.74 7.23 20.79 7.3 20.83C7.5 20.94 7.71 21.04 7.93 21.13C8.01 21.17 8.09 21.21 8.17 21.24C8.39 21.33 8.61 21.41 8.83 21.48C8.91 21.51 8.99 21.54 9.07 21.56C9.31 21.63 9.55 21.69 9.79 21.75C9.86 21.77 9.93 21.79 10.01 21.8C10.29 21.86 10.57 21.9 10.86 21.93C10.9 21.93 10.94 21.94 10.98 21.95C11.32 21.98 11.66 22 12 22C12.34 22 12.68 21.98 13.01 21.95C13.05 21.95 13.09 21.94 13.13 21.93C13.42 21.9 13.7 21.86 13.98 21.8C14.05 21.79 14.12 21.76 14.2 21.75C14.44 21.69 14.69 21.64 14.92 21.56C15 21.53 15.08 21.5 15.16 21.48C15.38 21.4 15.61 21.33 15.82 21.24C15.9 21.21 15.98 21.17 16.06 21.13C16.27 21.04 16.48 20.94 16.69 20.83C16.77 20.79 16.84 20.74 16.91 20.7C17.11 20.58 17.31 20.47 17.51 20.34C17.58 20.3 17.64 20.25 17.71 20.2C17.91 20.06 18.1 19.92 18.28 19.77C18.34 19.72 18.39 19.67 18.45 19.63C18.56 19.54 18.67 19.45 18.77 19.36C18.77 19.35 18.77 19.35 18.76 19.34C20.75 17.51 22 14.9 22 12ZM16.94 16.97C14.23 15.15 9.79 15.15 7.06 16.97C6.62 17.26 6.26 17.6 5.96 17.97C4.44 16.43 3.5 14.32 3.5 12C3.5 7.31 7.31 3.5 12 3.5C16.69 3.5 20.5 7.31 20.5 12C20.5 14.32 19.56 16.43 18.04 17.97C17.75 17.6 17.38 17.26 16.94 16.97Z" fill="#fff"/>
                  <path d="M12 6.92999C9.93 6.92999 8.25 8.60999 8.25 10.68C8.25 12.71 9.84 14.36 11.95 14.42C11.98 14.42 12.02 14.42 12.04 14.42C12.06 14.42 12.09 14.42 12.11 14.42C12.12 14.42 12.13 14.42 12.13 14.42C14.15 14.35 15.74 12.71 15.75 10.68C15.75 8.60999 14.07 6.92999 12 6.92999Z" fill="#fff"/>
                  </svg>
              </div>
              <span class="link_name"> {{get_phrase('My Profile')}} </span>
          </a>
          <ul class="sub-menu blank">
              <li><a class="link_name" href="javascript:void(0);"> {{get_phrase('My Profile')}} </a></li>
          </ul>
        </li>
        <li class="nav-links-li">
          <div class="iocn-link">
            <a href="javascript:void(0);" class="{{request()->is('admin/settings*')||request()->is('admin/settings/smtp')||request()->is('admin/settings/system')||request()->is('admin/language')||request()->is('admin/payment/settings')||request()->is('admin/contact/settings')?'active':''}}">
              <div class="sidebar_icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M20.1 9.22C18.29 9.22 17.55 7.94 18.45 6.37C18.97 5.46 18.66 4.3 17.75 3.78L16.02 2.79C15.23 2.32 14.21 2.6 13.74 3.39L13.63 3.58C12.73 5.15 11.25 5.15 10.34 3.58L10.23 3.39C9.78 2.6 8.76 2.32 7.97 2.79L6.24 3.78C5.33 4.3 5.02 5.47 5.54 6.38C6.45 7.94 5.71 9.22 3.9 9.22C2.86 9.22 2 10.07 2 11.12V12.88C2 13.92 2.85 14.78 3.9 14.78C5.71 14.78 6.45 16.06 5.54 17.63C5.02 18.54 5.33 19.7 6.24 20.22L7.97 21.21C8.76 21.68 9.78 21.4 10.25 20.61L10.36 20.42C11.26 18.85 12.74 18.85 13.65 20.42L13.76 20.61C14.23 21.4 15.25 21.68 16.04 21.21L17.77 20.22C18.68 19.7 18.99 18.53 18.47 17.63C17.56 16.06 18.3 14.78 20.11 14.78C21.15 14.78 22.01 13.93 22.01 12.88V11.12C22 10.08 21.15 9.22 20.1 9.22ZM12 15.25C10.21 15.25 8.75 13.79 8.75 12C8.75 10.21 10.21 8.75 12 8.75C13.79 8.75 15.25 10.21 15.25 12C15.25 13.79 13.79 15.25 12 15.25Z" fill="#fff"/>
                  </svg>
              </div>
              <span class="link_name"> {{get_phrase('Settings')}} </span>
            </a>
            <span class="arrow">
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="4.743"
                height="7.773"
                viewBox="0 0 4.743 7.773"
              >
                <path
                  id="navigate_before_FILL0_wght600_GRAD0_opsz24"
                  d="M1.466.247,4.5,3.277a.793.793,0,0,1,.189.288.92.92,0,0,1,0,.643A.793.793,0,0,1,4.5,4.5l-3.03,3.03a.828.828,0,0,1-.609.247.828.828,0,0,1-.609-.247.875.875,0,0,1,0-1.219L2.668,3.886.247,1.466A.828.828,0,0,1,0,.856.828.828,0,0,1,.247.247.828.828,0,0,1,.856,0,.828.828,0,0,1,1.466.247Z"
                  fill="#fff"
                  opacity="1"
                />
              </svg>
                
            </span>
          </div>
          <ul class="sub-menu {{request()->is('admin/settings*')||request()->is('admin/settings/smtp')||request()->is('admin/settings/system')||request()->is('admin/contact/settings')||request()->is('admin/language')||request()->is('admin/payment/settings')?'d-block':''}}">
            <li><a class="link_name" href="javascript:void(0);"> {{get_phrase('Settings')}} </a></li>
            <li class="{{request()->is('admin/settings/system')?'active-sub':''}}"><a href="{{route('admin.system_settings')}}"> {{get_phrase('System Settings')}} </a></li>
            <li class="{{request()->is('admin/settings/website')?'active-sub':''}}"><a href="{{route('admin.website_settings')}}"> {{get_phrase('Webstie Settings')}} </a></li>
            <li class="{{request()->is('admin/settings/seo*')?'active-sub':''}}"><a href="{{route('admin.seo_settings')}}"> {{get_phrase('SEO Settings')}} </a></li>
            <li class="{{request()->is('admin/language')?'active-sub':''}}"><a href="{{route('admin/language')}}"> {{get_phrase('Language Settings') }} </a></li>
            <li class="{{request()->is('admin/settings/smtp')?'active-sub':''}}"><a href="{{route('admin.smtp_settings')}}"> {{get_phrase('SMTP Settings')}} </a></li>

            <li class="{{request()->is('admin/payment/settings')?'active-sub':''}}"><a href="{{route('admin.payment_settings')}}"> {{get_phrase('Payment Settings')}} </a></li>
            
            <li class="{{request()->is('admin/contact/settings')?'active-sub':''}}"><a href="{{route('admin.contact.settings')}}"> {{get_phrase('Contact Settings')}} </a></li>
            <li class="{{request()->is('admin/settings/faq')?'active-sub':''}}"><a href="{{route('admin.faq_views')}}"> {{get_phrase('Manage FAQ')}} </a></li>
          </ul>
        </li>

      </ul>
    </div>



    <section class="home-section">
      <div class="home-content">
        <div class="home-header">
          <div class="row w-100 justify-content-between align-items-center">
            <div class="col-auto">
              <div class="sidebar_menu_icon">
                <div class="menuList">
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="15"
                    height="12"
                    viewBox="0 0 15 12"
                  >
                    <path
                      id="Union_5"
                      data-name="Union 5"
                      d="M-2188.5,52.5v-2h15v2Zm0-5v-2h15v2Zm0-5v-2h15v2Z"
                      transform="translate(2188.5 -40.5)"
                      fill="#6e6f78"
                    />
                    
                  </svg>
                </div>
              </div>
            </div>
            <div class="col d-xl-block d-none">
              <a href="{{route('home')}}" class="btn" target="_blank"> {{get_phrase('Visit Webstie')}} </a>
            </div>
            <div class="col-auto">
              <div class="header-menu">
                <ul>
        
                 
                  <li class="user-profile">
                    <div class="btn-group">
                      <button
                        class="btn btn-secondary dropdown-toggle"
                        type="button"
                        id="defaultDropdown"
                        data-bs-toggle="dropdown"
                        data-bs-auto-close="true"
                        aria-expanded="false"
                      >
                        <div class="">
                          <img src="{{get_image('storage/profile/'.user('image'))}}" height="42px" />
                        </div>
                        <div class="px-2 text-start">
                          <span class="user-name"> {{user('name')}} </span>
                          <span class="user-title"> {{get_phrase('Superadmin')}} </span>
                        </div>
                      </button>
                      <ul
                        class="dropdown-menu dropdown-menu-end eDropdown-menu"
                        aria-labelledby="defaultDropdown"
                      >
                        <li class="user-profile user-profile-inner">
                          <button
                            class="btn w-100 d-flex align-items-center"
                            type="button"
                          >
                            <div class="">
                              <img
                                class="radious-5px"
                                src="{{get_image('storage/profile/'.user('image'))}}"
                                height="42px"
                              />
                            </div>
                            <div class="px-2 text-start">
                              <span class="user-name">{{user('name')}}</span>
                              <span class="user-title">{{get_phrase('Superadmin')}}</span>
                            </div>
                          </button>
                        </li>
                        <li>
                          <a class="dropdown-item" href="{{asset('admin/profile')}}">
                            <span>
                              <svg
                                xmlns="http://www.w3.org/2000/svg"
                                width="13.275"
                                height="14.944"
                                viewBox="0 0 13.275 14.944"
                              >
                                <g
                                  id="user_icon"
                                  data-name="user icon"
                                  transform="translate(-1368.531 -147.15)"
                                >
                                  <g
                                    id="Ellipse_1"
                                    data-name="Ellipse 1"
                                    transform="translate(1370.609 147.15)"
                                    fill="none"
                                    stroke="#181c32"
                                    stroke-width="2"
                                  >
                                    <ellipse
                                      cx="4.576"
                                      cy="4.435"
                                      rx="4.576"
                                      ry="4.435"
                                      stroke="none"
                                    />
                                    <ellipse
                                      cx="4.576"
                                      cy="4.435"
                                      rx="3.576"
                                      ry="3.435"
                                      fill="none"
                                    />
                                  </g>
                                  <path
                                    id="Path_41"
                                    data-name="Path 41"
                                    d="M1485.186,311.087a5.818,5.818,0,0,1,5.856-4.283,5.534,5.534,0,0,1,5.466,4.283"
                                    transform="translate(-115.686 -149.241)"
                                    fill="none"
                                    stroke="#181c32"
                                    stroke-width="2"
                                  />
                                </g>
                              </svg>
                            </span>
                            {{get_phrase('My Account')}}
                          </a>
                        </li>
                       
                        <li>
                          <a class="dropdown-item" href="{{route('admin.system_settings')}}">
                            <span>
                              <svg
                                xmlns="http://www.w3.org/2000/svg"
                                width="14.602"
                                height="14.636"
                                viewBox="0 0 14.602 14.636"
                              >
                                <g
                                  id="Setting_icon"
                                  data-name="Setting icon"
                                  transform="translate(-215.957 -39.599)"
                                >
                                  <path
                                    id="Path_387"
                                    data-name="Path 387"
                                    d="M8.332,3.961a1.254,1.254,0,0,1,2.439,0,1.254,1.254,0,0,0,1.873.778,1.257,1.257,0,0,1,1.725,1.73,1.259,1.259,0,0,0,.775,1.877,1.259,1.259,0,0,1,0,2.445,1.259,1.259,0,0,0-.776,1.878,1.257,1.257,0,0,1-1.725,1.73,1.254,1.254,0,0,0-1.872.777,1.254,1.254,0,0,1-2.439,0A1.254,1.254,0,0,0,6.459,14.4a1.257,1.257,0,0,1-1.725-1.73,1.259,1.259,0,0,0-.775-1.877,1.259,1.259,0,0,1,0-2.445,1.259,1.259,0,0,0,.776-1.878A1.257,1.257,0,0,1,6.46,4.738a1.254,1.254,0,0,0,1.872-.777Z"
                                    transform="translate(213.707 37.349)"
                                    fill="none"
                                    stroke="#181c32"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.5"
                                  />
                                  <circle
                                    id="Ellipse_2"
                                    data-name="Ellipse 2"
                                    cx="1.689"
                                    cy="1.689"
                                    r="1.689"
                                    transform="translate(221.57 45.415)"
                                    fill="none"
                                    stroke="#181c32"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.5"
                                  />
                                </g>
                              </svg>
                            </span>
                            {{get_phrase('Settings')}}
                          </a>
                        </li>
                        
                        <!-- Logout Button -->
                        <li>
                          <a class="btn eLogut_btn" href="{{route('logout')}}">
                            <span>
                              <svg
                                xmlns="http://www.w3.org/2000/svg"
                                width="14.046"
                                height="12.29"
                                viewBox="0 0 14.046 12.29"
                              >
                                <path
                                  id="Logout"
                                  d="M4.389,42.535H2.634a.878.878,0,0,1-.878-.878V34.634a.878.878,0,0,1,.878-.878H4.389a.878.878,0,0,0,0-1.756H2.634A2.634,2.634,0,0,0,0,34.634v7.023A2.634,2.634,0,0,0,2.634,44.29H4.389a.878.878,0,1,0,0-1.756Zm9.4-5.009-3.512-3.512a.878.878,0,0,0-1.241,1.241l2.015,2.012H5.267a.878.878,0,0,0,0,1.756H11.05L9.037,41.036a.878.878,0,1,0,1.241,1.241l3.512-3.512A.879.879,0,0,0,13.788,37.525Z"
                                  transform="translate(0 -32)"
                                  fill="#fff"
                                />
                              </svg>
                            </span>
                            {{get_phrase('Log out')}}
                          </a>
                        </li>
                      </ul>
                    </div>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </div>
        <div class="main_content">

          @if ($errors->any())
              <div class="alert alert-danger">
                  <ul>
                      @foreach ($errors->all() as $error)
                          <li>{{ $error }}</li>
                      @endforeach
                  </ul>
              </div>
          @endif
          
            @yield('admin_layout')

          <!-- Start Footer -->
          <div class="copyright-text">
            <p>{{get_frontend_settings('directory_title')}}</p>
          </div>
          <!-- End Footer -->
        </div>
      </div>
    </section>

    @include('admin.modal')

    <!--Bootstrap bundle with popper-->
    <script src="{{asset('assets/vendors/bootstrap-5.1.3/js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{asset('assets/js/swiper-bundle.min.js')}}"></script>
    <!-- Datepicker js -->
    <script src="{{asset('assets/js/moment.min.js')}}"></script>
    <script src="{{asset('assets/js/daterangepicker.min.js')}}"></script>
    <!-- Select2 js -->
    <script src="{{asset('assets/js/select2.min.js')}}"></script>
    <script src="{{asset('assets/js/jquery.nice-select.min.js') }}"></script>
    <!-- toastr js -->
    <script src="{{asset('assets/js/toastr.min.js')}}"></script>
    {!! Toastr::message() !!}
    <!--Custom Script-->
    <script src="{{asset('assets/js/script.js')}}"></script>
  </body>
</html>
