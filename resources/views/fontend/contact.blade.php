@extends('layouts.fontend')
@section('title', get_phrase('Contact Us'))
@section('fontend_layout')

<style>
    .contact-title {
        text-align: left;
    }
    .contact-title p {
        margin-left: 0;
    }
    .send-message-box h3{
        text-align: left;
    }
</style>

<!-- Contact Us Area Start  -->
<section class="contactUs-area">
    <div class="container">
        <div class="contact-title">
            <h3> {{get_phrase('Contact us')}} </h3>
            <p>{{ get_frontend_settings('real_estate_subtitle') }}</p>
        </div>
        <div class="row">
           <div class="col-lg-4 col-md-6 col-sm-6 mb-3">
              <div class="contact-icon-box text-center">
                 <i class="fa-solid fa-phone"></i>
                 <div class="icon-content">
                    <p> <a href="tel:{{get_settings('phone')}}"> {{get_settings('phone')}} </a> </p>
                 </div>
              </div>
           </div>
           <div class="col-lg-4 col-md-6 col-sm-6 mb-3">
              <div class="contact-icon-box text-center">
                <i class="fa-solid fa-envelope"></i>
                 <div class="icon-content">
                    <p><a href="mailto:{{get_settings('system_email')}}"> {{get_settings('system_email')}} </a></p>
                 </div>
              </div>
           </div>
           <div class="col-lg-4 col-md-6 col-sm-6 mb-3">
              <div class="contact-icon-box text-center">
                <i class="fa-solid fa-location-dot"></i>
                 <div class="icon-content">
                    <p> {{get_settings('address')}} </p>
                 </div>
              </div>
           </div>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="send-message-box">
                    <h3> {{get_phrase('Send a message')}} </h3>
                    <form action="{{route('contact-massage')}}" method="POST">
                        @csrf
                        <div class="group-form">
                            <div class="mb-33">
                                <input type="text" class="form-control" placeholder="{{get_phrase('Name*')}}" name="name" required>
                            </div>
                            <div class="mb-33">
                                <input type="email" class="form-control" placeholder="{{get_phrase('Email*')}}" name="email" required>
                            </div>
                        </div>
                        <div class="group-form">
                            <div class="mb-33">
                                <input type="text" class="form-control" placeholder="{{get_phrase('Phone number*')}}" name="phone" required>
                            </div>
                            <div class="mb-33">
                                <input type="text" class="form-control" placeholder="{{get_phrase('company*')}}" name="company" required>
                            </div>
                        </div>
                        <div class="mb-33">
                            <textarea name="massage" class="form-control" id="" cols="30" rows="10" placeholder="{{get_phrase('Write Your Message*')}}" required></textarea>
                        </div>
                        <div class="mb-33">
                            <div class="form-check d-flex">
                              <input class="form-check-input" type="checkbox" name="accept_policy" value="1" id="check" required>
                              <label class="form-check-label" for="check">{{get_phrase('I am bound by the terms of the service I accept Privacy Policy.')}}</label>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success"> {{get_phrase('Send Message')}} </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Contact Us Area End  -->

@endsection