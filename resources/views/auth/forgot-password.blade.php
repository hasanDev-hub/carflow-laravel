@extends('layouts.fontend')
@section('title', get_phrase('Forgot Password'))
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
            <div class="col-lg-5 pt-5">
                <div class="middle-element pt-5">
                    <div class="row">
                        <div class="col-12">
                            <div class="login-wrap tex-center">
                                <h3 class="title-form">{{get_phrase('Forgot Password')}}</h3>
                                <p class="sign-text">{{get_phrase('Reset your password and continue using carsell')}}</p>
                                <!-- Session Status -->
                                <div class="row pt-4">
                                    <x-auth-session-status class="text-success" :status="session('status')" />
                                </div>
                                <form action="{{ route('password.email') }}" method="POST" class="reply-box">
                                    @csrf
                                    <x-input-error :messages="$errors->get('email')" class="mt-2"/>
                                    <div class="signle-box">
                                        <h5> {{get_phrase('Email')}} </h5>
                                        <div class="contact-box">
                                           <input type="email" name="email" placeholder="{{get_phrase('user@example.com')}}" class="form-control">
                                        </div>
                                     </div>
                                     
                                     <button type="submit" class="eBtn"> {{get_phrase('Email Password Reset Link')}} </button>
                                    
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