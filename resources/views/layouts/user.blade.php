@extends('layouts.fontend')
@section('fontend_layout')

<!--  Start Breadcrumb  Section -->
<section class="breadcrumb-section"></section>
<!--   Breadcrumb  Section End-->
<!-- Customer Area Start  -->
<section class="ctArea">
    <div class="container">
        <div class="ct_section_wrap">
            <div class="row">
                <div class="col-lg-3">
                    <div class="ct_sideber_left">
                        <!-- Admin Info -->
                        <div class="user_info d-flex flex-column align-items-center">
                          <div class="user_img">
                            <img src="{{get_image('storage/user/'.user('image'))}}" alt="">
                          </div>
                          <div class="adminDetails d-flex flex-column align-items-center">
                            <h3 class="title">{{user('name')}}</h3>
                            <p class="info">{{user('email')}}</p>
                          </div>
                        </div>
                        <!-- Start Tab -->
                        <div class="ct_sidebar_tab d-flex flex-row flex-lg-column flex-wrap">
                          @if(user('role') == 2 && user('is_customer') == 1)
                          <div class="sidebar_customer_panel">
                            <h5 class="tab_title">{{get_phrase('My Customer Panel')}}</h5>
                            <div class="l_sidebarMenu">
                              <ul class="nav-links">
                                <!-- Sidebar menu -->
                                <li class="nav-links-li">
                                  <a href="{{route('wishlist')}}" class="nav-item d-flex justify-content-between align-items-center {{request()->is('customer/wishlist')?'active':''}}">
                                    <!-- Icon & Text -->
                                    <div class="icon-link d-flex align-items-center">
                                      <div class="sidebar_icon">
                                        <svg width="18" height="17" viewBox="0 0 18 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M12.4649 0.000142863C13.0328 0.000142863 13.5998 0.0797738 14.1389 0.259614C17.4607 1.33329 18.6577 4.95695 17.6578 8.12428C17.0908 9.74285 16.1638 11.22 14.9498 12.427C13.2119 14.1002 11.3048 15.5854 9.25192 16.8649L9.02692 17L8.79292 16.8559C6.73284 15.5854 4.81496 14.1002 3.06088 12.4181C1.8549 11.2111 0.927005 9.74285 0.351011 8.12428C-0.665978 4.95695 0.531009 1.33329 3.88887 0.240825C4.14987 0.151352 4.41897 0.0887211 4.68897 0.0538266H4.79696C5.04986 0.0171427 5.30096 0.000142863 5.55296 0.000142863H5.65196C6.21895 0.0171427 6.76794 0.115563 7.29984 0.295404H7.35294C7.38894 0.312404 7.41594 0.331193 7.43394 0.348193C7.63283 0.411719 7.82093 0.483297 8.00093 0.581717L8.34293 0.733821C8.42555 0.777636 8.51833 0.844589 8.59852 0.902451C8.64928 0.939108 8.695 0.972124 8.72992 0.993293C8.74459 1.00191 8.75953 1.01057 8.77456 1.0193C8.85178 1.06408 8.93215 1.11074 8.99992 1.1624C9.99981 0.402771 11.2139 -0.00880443 12.4649 0.000142863ZM14.8589 6.4422C15.2279 6.43236 15.5429 6.13799 15.5699 5.76131V5.65484C15.5969 4.40132 14.8328 3.26591 13.6709 2.82749C13.3019 2.70133 12.8969 2.89907 12.7619 3.27485C12.6359 3.65064 12.8339 4.06222 13.2119 4.19553C13.7888 4.41027 14.1749 4.97484 14.1749 5.60026V5.62799C14.1578 5.83289 14.2199 6.03062 14.3459 6.18273C14.4719 6.33483 14.6609 6.42341 14.8589 6.4422Z" fill="#7C7C7C"/>
                                            </svg>                                            
                                      </div>
                                      <span class="link_name">{{get_phrase('Wishlist')}}</span>
                                    </div>
                                    <!-- Notification -->
                                    <div class="nav-item-notify">
                                      <span>{{App\Models\Wishlist::where('user_id', user('id'))->get()->count()}}</span>
                                    </div>
                                  </a>
                                </li>
                                <li class="nav-links-li">
                                  <a href="{{route('appointments',['user'=>'customer'])}}" class="nav-item d-flex justify-content-between align-items-center {{request()->is('customer/appointments/customer')?'active':''}}">
                                    <!-- Icon & Text -->
                                    <div class="icon-link d-flex align-items-center">
                                      <div class="sidebar_icon">
                                        <svg class="svg-inline--fa fa-calendar-check" aria-hidden="true" focusable="false" data-prefix="far" data-icon="calendar-check" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg=""><path fill="currentColor" d="M216.1 408.1C207.6 418.3 192.4 418.3 183 408.1L119 344.1C109.7 335.6 109.7 320.4 119 311C128.4 301.7 143.6 301.7 152.1 311L200 358.1L295 263C304.4 253.7 319.6 253.7 328.1 263C338.3 272.4 338.3 287.6 328.1 296.1L216.1 408.1zM128 0C141.3 0 152 10.75 152 24V64H296V24C296 10.75 306.7 0 320 0C333.3 0 344 10.75 344 24V64H384C419.3 64 448 92.65 448 128V448C448 483.3 419.3 512 384 512H64C28.65 512 0 483.3 0 448V128C0 92.65 28.65 64 64 64H104V24C104 10.75 114.7 0 128 0zM400 192H48V448C48 456.8 55.16 464 64 464H384C392.8 464 400 456.8 400 448V192z"></path></svg>
                                      </div>
                                      <span class="link_name">{{get_phrase('Appointment')}}</span>
                                    </div>
                                     <!-- Notification -->
                                     <div class="nav-item-notify">
                                        <span>{{App\Models\Appointment::where('customer_id', user('id'))->get()->count()}}</span>
                                      </div>
                                  </a>
                                </li>

                                <li class="nav-links-li">
                                  <a href="{{route('customer-contact-list')}}" class="nav-item d-flex justify-content-between align-items-center {{request()->is('customer/customer-contact-list')?'active':''}}">
                                    <!-- Icon & Text -->
                                    <div class="icon-link d-flex align-items-center">
                                      <div class="sidebar_icon">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M17 21.25H7C3.35 21.25 1.25 19.15 1.25 15.5V8.5C1.25 4.85 3.35 2.75 7 2.75H17C20.65 2.75 22.75 4.85 22.75 8.5V15.5C22.75 19.15 20.65 21.25 17 21.25ZM7 4.25C4.14 4.25 2.75 5.64 2.75 8.5V15.5C2.75 18.36 4.14 19.75 7 19.75H17C19.86 19.75 21.25 18.36 21.25 15.5V8.5C21.25 5.64 19.86 4.25 17 4.25H7Z" fill="#292D32"/>
                                          <path d="M11.9998 12.87C11.1598 12.87 10.3098 12.61 9.65978 12.08L6.52978 9.57997C6.20978 9.31997 6.14978 8.84997 6.40978 8.52997C6.66978 8.20997 7.13978 8.14997 7.45978 8.40997L10.5898 10.91C11.3498 11.52 12.6398 11.52 13.3998 10.91L16.5298 8.40997C16.8498 8.14997 17.3298 8.19997 17.5798 8.52997C17.8398 8.84997 17.7898 9.32997 17.4598 9.57997L14.3298 12.08C13.6898 12.61 12.8398 12.87 11.9998 12.87Z" fill="#292D32"/>
                                          </svg>                                          
                                      </div>
                                      <span class="link_name">{{get_phrase('Contacts')}}</span>
                                    </div>
                                  </a>
                                </li>
                                <li class="nav-links-li">
                                  <a href="{{route('following-agents')}}" class="nav-item d-flex justify-content-between align-items-center {{request()->is('customer/following-agents')?'active':''}}">
                                    <!-- Icon & Text -->
                                    <div class="icon-link d-flex align-items-center">
                                      <div class="sidebar_icon">
                                        <svg class="svg-inline--fa fa-user-check" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="user-check" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" data-fa-i2svg=""><path fill="currentColor" d="M352 128c0 70.7-57.3 128-128 128s-128-57.3-128-128S153.3 0 224 0s128 57.3 128 128zM0 482.3C0 383.8 79.8 304 178.3 304h91.4C368.2 304 448 383.8 448 482.3c0 16.4-13.3 29.7-29.7 29.7H29.7C13.3 512 0 498.7 0 482.3zM625 177L497 305c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L591 143c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z"></path></svg>
                                      </div>
                                      <span class="link_name">{{get_phrase('Following Agent')}}</span>
                                    </div>
                                  </a>
                                </li>
                                @if(user('role') == 2 && user('is_customer') == 1 && user('is_agent') != 1)
                                <li class="nav-links-li">
                                  <a href="{{route('become-an-agent')}}" class="nav-item d-flex justify-content-between align-items-center {{request()->is('customer/become-an-agent')?'active':''}}">
                                    <!-- Icon & Text -->
                                    <div class="icon-link d-flex align-items-center">
                                      <div class="sidebar_icon">
                                        <svg class="svg-inline--fa fa-user-check" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="user-check" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" data-fa-i2svg=""><path fill="currentColor" d="M352 128c0 70.7-57.3 128-128 128s-128-57.3-128-128S153.3 0 224 0s128 57.3 128 128zM0 482.3C0 383.8 79.8 304 178.3 304h91.4C368.2 304 448 383.8 448 482.3c0 16.4-13.3 29.7-29.7 29.7H29.7C13.3 512 0 498.7 0 482.3zM625 177L497 305c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L591 143c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z"></path></svg>
                                      </div>
                                      <span class="link_name">{{get_phrase('Become an Agent')}}</span>
                                    </div>
                                  </a>
                                </li>
                                @endif
                              </ul>
                            </div>
                          </div>
                          @endif
                          @if(user('role') == 2 && user('is_customer') == 1 && user('is_agent') == 1)
                          <div class="sidebar_agent_panel">
                            <h5 class="tab_title">{{get_phrase('My Agent Panel')}}</h5>
                            <div class="l_sidebarMenu">
                              <ul class="nav-links">
                                <!-- Sidebar menu -->
                                <li class="nav-links-li">
                                  <a href="{{route('my-listings')}}" class="nav-item d-flex justify-content-between align-items-center {{request()->is('customer/my-listings')?'active':''}}">
                                    <!-- Icon & Text -->
                                    <div class="icon-link d-flex align-items-center">
                                      <div class="sidebar_icon">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M17.6201 9.62H12.3701C11.9601 9.62 11.6201 9.28 11.6201 8.87C11.6201 8.46 11.9601 8.12 12.3701 8.12H17.6201C18.0301 8.12 18.3701 8.46 18.3701 8.87C18.3701 9.28 18.0401 9.62 17.6201 9.62Z" fill="#292D32"/>
                                          <path d="M7.12006 10.38C6.93006 10.38 6.74006 10.31 6.59006 10.16L5.84006 9.41001C5.55006 9.12001 5.55006 8.64001 5.84006 8.35001C6.13006 8.06001 6.61006 8.06001 6.90006 8.35001L7.12006 8.57001L8.84006 6.85001C9.13006 6.56001 9.61006 6.56001 9.90006 6.85001C10.1901 7.14001 10.1901 7.62001 9.90006 7.91001L7.65006 10.16C7.51006 10.3 7.32006 10.38 7.12006 10.38Z" fill="#292D32"/>
                                          <path d="M17.6201 16.62H12.3701C11.9601 16.62 11.6201 16.28 11.6201 15.87C11.6201 15.46 11.9601 15.12 12.3701 15.12H17.6201C18.0301 15.12 18.3701 15.46 18.3701 15.87C18.3701 16.28 18.0401 16.62 17.6201 16.62Z" fill="#292D32"/>
                                          <path d="M7.12006 17.38C6.93006 17.38 6.74006 17.31 6.59006 17.16L5.84006 16.41C5.55006 16.12 5.55006 15.64 5.84006 15.35C6.13006 15.06 6.61006 15.06 6.90006 15.35L7.12006 15.57L8.84006 13.85C9.13006 13.56 9.61006 13.56 9.90006 13.85C10.1901 14.14 10.1901 14.62 9.90006 14.91L7.65006 17.16C7.51006 17.3 7.32006 17.38 7.12006 17.38Z" fill="#292D32"/>
                                          <path d="M15 22.75H9C3.57 22.75 1.25 20.43 1.25 15V9C1.25 3.57 3.57 1.25 9 1.25H15C20.43 1.25 22.75 3.57 22.75 9V15C22.75 20.43 20.43 22.75 15 22.75ZM9 2.75C4.39 2.75 2.75 4.39 2.75 9V15C2.75 19.61 4.39 21.25 9 21.25H15C19.61 21.25 21.25 19.61 21.25 15V9C21.25 4.39 19.61 2.75 15 2.75H9Z" fill="#292D32"/>
                                          </svg>
                                                                                    
                                      </div>
                                      <span class="link_name">{{get_phrase('My Listings')}}</span>
                                    </div>
                                  </a>
                                </li>
                                <li class="nav-links-li">
                                  <a href="{{route('create-listing')}}" class="nav-item d-flex justify-content-between align-items-center {{request()->is('customer/edit-listing*') || request()->is('customer/listing-filter*') || request()->is('customer/create-listing')?'active':''}}">
                                    <!-- Icon & Text -->
                                    <div class="icon-link d-flex align-items-center">
                                      <div class="sidebar_icon">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M17.6201 9.62H12.3701C11.9601 9.62 11.6201 9.28 11.6201 8.87C11.6201 8.46 11.9601 8.12 12.3701 8.12H17.6201C18.0301 8.12 18.3701 8.46 18.3701 8.87C18.3701 9.28 18.0401 9.62 17.6201 9.62Z" fill="#292D32"/>
                                          <path d="M7.12006 10.38C6.93006 10.38 6.74006 10.31 6.59006 10.16L5.84006 9.41001C5.55006 9.12001 5.55006 8.64001 5.84006 8.35001C6.13006 8.06001 6.61006 8.06001 6.90006 8.35001L7.12006 8.57001L8.84006 6.85001C9.13006 6.56001 9.61006 6.56001 9.90006 6.85001C10.1901 7.14001 10.1901 7.62001 9.90006 7.91001L7.65006 10.16C7.51006 10.3 7.32006 10.38 7.12006 10.38Z" fill="#292D32"/>
                                          <path d="M17.6201 16.62H12.3701C11.9601 16.62 11.6201 16.28 11.6201 15.87C11.6201 15.46 11.9601 15.12 12.3701 15.12H17.6201C18.0301 15.12 18.3701 15.46 18.3701 15.87C18.3701 16.28 18.0401 16.62 17.6201 16.62Z" fill="#292D32"/>
                                          <path d="M7.12006 17.38C6.93006 17.38 6.74006 17.31 6.59006 17.16L5.84006 16.41C5.55006 16.12 5.55006 15.64 5.84006 15.35C6.13006 15.06 6.61006 15.06 6.90006 15.35L7.12006 15.57L8.84006 13.85C9.13006 13.56 9.61006 13.56 9.90006 13.85C10.1901 14.14 10.1901 14.62 9.90006 14.91L7.65006 17.16C7.51006 17.3 7.32006 17.38 7.12006 17.38Z" fill="#292D32"/>
                                          <path d="M15 22.75H9C3.57 22.75 1.25 20.43 1.25 15V9C1.25 3.57 3.57 1.25 9 1.25H15C20.43 1.25 22.75 3.57 22.75 9V15C22.75 20.43 20.43 22.75 15 22.75ZM9 2.75C4.39 2.75 2.75 4.39 2.75 9V15C2.75 19.61 4.39 21.25 9 21.25H15C19.61 21.25 21.25 19.61 21.25 15V9C21.25 4.39 19.61 2.75 15 2.75H9Z" fill="#292D32"/>
                                          </svg>
                                      </div>
                                      <span class="link_name">{{get_phrase('Create Listings')}}</span>
                                    </div>
                                  </a>
                                </li>
                                <li class="nav-links-li">
                                  <a href="{{route('schedules')}}" class="nav-item d-flex justify-content-between align-items-center {{request()->is('customer/schedules')?'active':''}}">
                                    <!-- Icon & Text -->
                                    <div class="icon-link d-flex align-items-center">
                                      <div class="sidebar_icon">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M16.3799 22.75H3.23993C2.28993 22.75 1.40993 22.31 0.839932 21.54C0.259932 20.76 0.0899403 19.78 0.37994 18.85L4.58993 5.31995C4.96993 4.05995 6.12995 3.19995 7.44995 3.19995H19.7499C20.9599 3.19995 22.0499 3.92004 22.5099 5.04004C22.7599 5.62004 22.8099 6.28005 22.6599 6.93005L19.2899 20.46C18.9699 21.81 17.7699 22.75 16.3799 22.75ZM7.45993 4.70996C6.80993 4.70996 6.21993 5.14002 6.02993 5.77002L1.81994 19.3C1.67994 19.77 1.75993 20.26 2.05993 20.66C2.33993 21.04 2.77994 21.26 3.24994 21.26H16.3899C17.08 21.26 17.6799 20.79 17.8399 20.12L21.2099 6.57996C21.2899 6.24996 21.2699 5.92 21.1399 5.63C20.9 5.06 20.3699 4.69995 19.7599 4.69995H7.45993V4.70996Z" fill="#292D32"/>
                                          <path d="M20.78 22.75H16C15.59 22.75 15.25 22.41 15.25 22C15.25 21.59 15.59 21.25 16 21.25H20.78C21.19 21.25 21.57 21.08 21.85 20.78C22.13 20.48 22.27 20.08 22.24 19.67L21.25 6.05002C21.22 5.64002 21.53 5.27997 21.94 5.24997C22.35 5.22997 22.71 5.52991 22.74 5.93991L23.73 19.56C23.79 20.38 23.5 21.2 22.94 21.8C22.39 22.41 21.6 22.75 20.78 22.75Z" fill="#292D32"/>
                                          <path d="M9.67977 7.12996C9.61977 7.12996 9.55977 7.11994 9.49977 7.10994C9.09977 7.00994 8.84979 6.6099 8.94979 6.1999L9.98976 1.87996C10.0898 1.47996 10.4898 1.22991 10.8998 1.32991C11.2998 1.42991 11.5498 1.82994 11.4498 2.23994L10.4098 6.56001C10.3298 6.90001 10.0198 7.12996 9.67977 7.12996Z" fill="#292D32"/>
                                          <path d="M16.3799 7.13999C16.3299 7.13999 16.2699 7.13997 16.2199 7.11997C15.8199 7.02997 15.56 6.62995 15.64 6.22995L16.5799 1.88999C16.6699 1.47999 17.0699 1.23003 17.4699 1.31003C17.8699 1.39003 18.1299 1.79992 18.0499 2.19992L17.1099 6.54001C17.0399 6.90001 16.7299 7.13999 16.3799 7.13999Z" fill="#292D32"/>
                                          <path d="M15.7002 12.75H7.7002C7.2902 12.75 6.9502 12.41 6.9502 12C6.9502 11.59 7.2902 11.25 7.7002 11.25H15.7002C16.1102 11.25 16.4502 11.59 16.4502 12C16.4502 12.41 16.1102 12.75 15.7002 12.75Z" fill="#292D32"/>
                                          <path d="M14.7002 16.75H6.7002C6.2902 16.75 5.9502 16.41 5.9502 16C5.9502 15.59 6.2902 15.25 6.7002 15.25H14.7002C15.1102 15.25 15.4502 15.59 15.4502 16C15.4502 16.41 15.1102 16.75 14.7002 16.75Z" fill="#292D32"/>
                                          </svg>                                          
                                      </div>
                                      <span class="link_name">{{get_phrase('Schedule')}}</span>
                                    </div>
                                  </a>
                                </li>
                                <li class="nav-links-li">
                                  <a href="{{route('agent-contact-list')}}" class="nav-item d-flex justify-content-between align-items-center {{request()->is('customer/agent-contact-list')?'active':''}}">
                                    <!-- Icon & Text -->
                                    <div class="icon-link d-flex align-items-center">
                                      <div class="sidebar_icon">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M17 21.25H7C3.35 21.25 1.25 19.15 1.25 15.5V8.5C1.25 4.85 3.35 2.75 7 2.75H17C20.65 2.75 22.75 4.85 22.75 8.5V15.5C22.75 19.15 20.65 21.25 17 21.25ZM7 4.25C4.14 4.25 2.75 5.64 2.75 8.5V15.5C2.75 18.36 4.14 19.75 7 19.75H17C19.86 19.75 21.25 18.36 21.25 15.5V8.5C21.25 5.64 19.86 4.25 17 4.25H7Z" fill="#292D32"/>
                                          <path d="M11.9998 12.87C11.1598 12.87 10.3098 12.61 9.65978 12.08L6.52978 9.57997C6.20978 9.31997 6.14978 8.84997 6.40978 8.52997C6.66978 8.20997 7.13978 8.14997 7.45978 8.40997L10.5898 10.91C11.3498 11.52 12.6398 11.52 13.3998 10.91L16.5298 8.40997C16.8498 8.14997 17.3298 8.19997 17.5798 8.52997C17.8398 8.84997 17.7898 9.32997 17.4598 9.57997L14.3298 12.08C13.6898 12.61 12.8398 12.87 11.9998 12.87Z" fill="#292D32"/>
                                          </svg>                                          
                                      </div>
                                      <span class="link_name">{{get_phrase('Contacts')}}</span>
                                    </div>
                                  </a>
                                </li>
                                <li class="nav-links-li">
                                  <a href="{{route('appointments',['user'=>'agent'])}}" class="nav-item d-flex justify-content-between align-items-center {{request()->is('customer/appointments/agent')?'active':''}}">
                                    <!-- Icon & Text -->
                                    <div class="icon-link d-flex align-items-center">
                                      <div class="sidebar_icon">
                                        <svg class="svg-inline--fa fa-calendar-check" aria-hidden="true" focusable="false" data-prefix="far" data-icon="calendar-check" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg=""><path fill="currentColor" d="M216.1 408.1C207.6 418.3 192.4 418.3 183 408.1L119 344.1C109.7 335.6 109.7 320.4 119 311C128.4 301.7 143.6 301.7 152.1 311L200 358.1L295 263C304.4 253.7 319.6 253.7 328.1 263C338.3 272.4 338.3 287.6 328.1 296.1L216.1 408.1zM128 0C141.3 0 152 10.75 152 24V64H296V24C296 10.75 306.7 0 320 0C333.3 0 344 10.75 344 24V64H384C419.3 64 448 92.65 448 128V448C448 483.3 419.3 512 384 512H64C28.65 512 0 483.3 0 448V128C0 92.65 28.65 64 64 64H104V24C104 10.75 114.7 0 128 0zM400 192H48V448C48 456.8 55.16 464 64 464H384C392.8 464 400 456.8 400 448V192z"></path></svg>
                                      </div>
                                      <span class="link_name">{{get_phrase('Appointment')}}</span>
                                    </div>
                                     <!-- Notification -->
                                     <div class="nav-item-notify">
                                      <span>{{App\Models\Appointment::where('agent_id', user('id'))->get()->count()}}</span>
                                      </div>
                                  </a>
                                </li>
                                <li class="nav-links-li">
                                  <a href="{{route('customer.subscription')}}" class="nav-item d-flex justify-content-between align-items-center {{request()->is('customer/subscription')?'active':''}}">
                                    <!-- Icon & Text -->
                                    <div class="icon-link d-flex align-items-center">
                                      <div class="sidebar_icon">
                                        <svg class="svg-inline--fa fa-user-check" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="user-check" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" data-fa-i2svg=""><path fill="currentColor" d="M352 128c0 70.7-57.3 128-128 128s-128-57.3-128-128S153.3 0 224 0s128 57.3 128 128zM0 482.3C0 383.8 79.8 304 178.3 304h91.4C368.2 304 448 383.8 448 482.3c0 16.4-13.3 29.7-29.7 29.7H29.7C13.3 512 0 498.7 0 482.3zM625 177L497 305c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L591 143c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z"></path></svg>
                                      </div>
                                      <span class="link_name"> {{get_phrase('Subscription')}} </span>
                                    </div>
                                  </a>
                                </li>
                              </ul>
                            </div>
                          </div>
                          @endif
                          <div class="sidebar_agent_panel">
                            <div class="l_sidebarMenu">
                              <ul class="nav-links">
                                <!-- Sidebar menu -->
                                <li class="nav-links-li">
                                  <a href="{{route('customer/account')}}" class="nav-item {{request()->is('customer/account')?'active':''}} d-flex justify-content-between align-items-center">
                                    <!-- Icon & Text -->
                                    <div class="icon-link d-flex align-items-center">
                                      <div class="sidebar_icon">
                                        <svg class="svg-inline--fa fa-id-badge" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="id-badge" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512" data-fa-i2svg=""><path fill="currentColor" d="M64 0C28.7 0 0 28.7 0 64V448c0 35.3 28.7 64 64 64H320c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64H64zm96 320h64c44.2 0 80 35.8 80 80c0 8.8-7.2 16-16 16H96c-8.8 0-16-7.2-16-16c0-44.2 35.8-80 80-80zm96-96c0 35.3-28.7 64-64 64s-64-28.7-64-64s28.7-64 64-64s64 28.7 64 64zM144 64h96c8.8 0 16 7.2 16 16s-7.2 16-16 16H144c-8.8 0-16-7.2-16-16s7.2-16 16-16z"></path></svg>
                                      </div>
                                      <span class="link_name">{{get_phrase('Account')}}</span>
                                    </div>
                                  </a>
                                </li>
                              </ul>
                            </div>
                          </div>
                        </div>
                        <a href="{{route('logout')}}" class="sidebarLogoutBtn">
                          <svg class="svg-inline--fa fa-arrow-right-from-bracket" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="arrow-right-from-bracket" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" data-fa-i2svg=""><path fill="currentColor" d="M534.6 278.6c12.5-12.5 12.5-32.8 0-45.3l-128-128c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L434.7 224 224 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l210.7 0-73.4 73.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0l128-128zM192 96c17.7 0 32-14.3 32-32s-14.3-32-32-32l-64 0c-53 0-96 43-96 96l0 256c0 53 43 96 96 96l64 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l-64 0c-17.7 0-32-14.3-32-32l0-256c0-17.7 14.3-32 32-32l64 0z"></path></svg>
                          <span> {{get_phrase('Logout')}} </span>
                        </a>
                      </div>
                </div>
                <div class="col-lg-9">
                  <div class="">
                     <div class="row">
                        @if ($errors->any())
                          <script src="{{asset('assets/js/toastr.min.js')}}"></script>
                          @foreach ($errors->all() as $error)
                          <script>
                            "use strict";
                            toastr.error('{{$error}}');
                          </script>
                          @endforeach
                        @endif
                        <div class="col-lg-12">
                            @yield('user_layout')
                        </div>
                   </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Customer Area End  -->
@include('user.model');
@endsection