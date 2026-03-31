@extends('layouts.fontend')
@section('title', get_phrase('Regester'))
@section('fontend_layout')

<style>
    .text-red-600 {
        color: red;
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
                                <h3 class="title-form">{{get_phrase('Sign Up')}}</h3>
                                <p class="sign-text">{{get_phrase('Sign into your account to start using Carsell')}}</p>
                                <form action="{{ route('register') }}" method="POST" enctype="multipart/form-data" class="reply-box">
                                    @csrf
                                    <div class="signle-box">
                                        <h5>{{get_phrase('Name')}}</h5>
                                        <div class="contact-box">
                                           <input type="text" name="name" :value="old('name')" placeholder="your name" class="form-control">
                                           <x-input-error :messages="$errors->get('name')" class="mt-2" />
                                        </div>
                                     </div>
                                    <div class="signle-box">
                                        <h5> {{get_phrase('Email')}} </h5>
                                        <div class="contact-box">
                                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                                           <input type="email" name="email" placeholder="student@example.com" class="form-control">
                                        </div>
                                     </div>
                                    <div class="signle-box">
                                        <h5> {{get_phrase('Password')}} </h5>
                                        <div class="contact-box">
                                           <input type="password" name="password" placeholder="password" class="form-control">
                                           <x-input-error :messages="$errors->get('password')" class="mt-2" />
                                        </div>
                                     </div>
                                    <div class="signle-box">
                                        <h5> {{get_phrase('Confirm Password')}} </h5>
                                        <div class="contact-box">
                                           <input type="password" name="password_confirmation" placeholder="Confirm Password" class="form-control">
                                           <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                                        </div>
                                     </div>
                                     
                                     <button type="submit" class="eBtn">{{get_phrase('Sign Up')}}</button>
                                     <p class="subtitle-form">{{get_phrase('Do not have an account?')}} <a href="{{route('login')}}">{{get_phrase('Login')}}</a></p>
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