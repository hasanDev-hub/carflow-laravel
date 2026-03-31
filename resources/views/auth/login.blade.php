@extends('layouts.fontend')
@section('title', get_phrase('Login'))
@section('fontend_layout')

<style>
    .space-y-1 {
        padding: 15px;
        background-color: #FFF3CD;
        color: #000;
        margin-bottom: 15px !important;
        border-radius: 10px;
    }
</style>

<!-- Sign In Area Start -->
<section class="signIn">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-7 p-0">
                <div class="sign-left">
                    <img src="{{asset('fontend/assets/images/sign.png')}}" alt="...">
                </div>
            </div>
            <div class="col-lg-5">
                <div class="middle-element">
                    <div class="row">
                        <div class="col-12">
                            <div class="login-wrap tex-center">
                                <h3 class="title-form"> {{get_phrase('Login')}} </h3>
                                <p class="sign-text"> {{get_phrase('Sign into your account to start using Carsell')}} </p>
                                <form action="{{ route('login') }}" method="POST" class="reply-box">
                                    @csrf
                                    <x-input-error :messages="$errors->get('email')" class="mt-2"/>
                                    <div class="signle-box">
                                        <h5> {{get_phrase('Email')}} </h5>
                                        <div class="contact-box">
                                           <input type="email" name="email" id="email" placeholder="{{get_phrase('user@example.com')}}" class="form-control">
                                        </div>
                                     </div>
                                    <div class="signle-box">
                                        <h5>{{get_phrase('Password')}}</h5>
                                        <div class="contact-box">
                                           <input type="password" name="password" id="password" placeholder="{{get_phrase('password')}}" class="form-control">
                                        </div>
                                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                                     </div>
                                     <script src="{{asset('assets/js/api.js')}}" async defer></script>
                                     <div class="g-recaptcha {{get_settings('recaptcha_status')==0?'d-none':''}}" data-sitekey="{{get_settings('recaptcha_sitekey')}}"></div>                                     
                                     <div class="login-check-box">
                                        <div class="form-check">
                                            <input class="form-check-input"  name="remember" type="checkbox" value="" id="flexCheck">
                                            <label class="form-check-label" for="flexCheck"> {{get_phrase('Remember me')}} </label>
                                          </div>  
                                          @if (Route::has('password.request'))
                                            <a href="{{ route('password.request') }}"> {{get_phrase('Forgot password?')}} </a>                            
                                          @endif
                                     </div>
                                     <button type="submit" class="eBtn"> {{get_phrase('Login')}} </button>
                                     <p class="subtitle-form">{{get_phrase('Do not have an account?')}} <a href="{{route('register')}}"> {{get_phrase('Sign up')}} </a></p>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Sign In Area End -->

@endsection