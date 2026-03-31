@extends('layouts.fontend')
@section('title', get_phrase('Reset Password'))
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
                <div class="middle-element mt-5">
                    <div class="row">
                        <div class="col-12">
                            <div class="login-wrap tex-center">
                                <h3 class="title-form">{{get_phrase('Reset Password')}}</h3>
                                <p class="sign-text"> {{get_phrase('Confirm new password and continue using carsale')}} </p>
                                <form action="{{ route('password.store') }}" method="POST" class="reply-box">
                                    @csrf
                                      <!-- Password Reset Token -->
                                    <input type="hidden" name="token" value="{{ $request->route('token') }}">
                                    <x-input-error :messages="$errors->get('email')" class="mt-2"/>
                                    <div class="signle-box">
                                        <h5> {{get_phrase('Email')}} </h5>
                                        <div class="contact-box">
                                           <input type="email" name="email" placeholder="{{get_phrase('user@example.com')}}" class="form-control">
                                        </div>
                                     </div>
                                    <div class="signle-box">
                                        <h5>{{get_phrase('Password')}}</h5>
                                        <div class="contact-box">
                                           <input type="password" name="password" placeholder="{{get_phrase('Password')}}" class="form-control">
                                        </div>
                                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                                     </div>
                                    <div class="signle-box">
                                        <h5>{{get_phrase('Password Confirmation')}}</h5>
                                        <div class="contact-box">
                                           <input type="password_confirmation" name="password_confirmation" placeholder="{{get_phrase('Password confirmation')}}" class="form-control">
                                        </div>
                                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                                     </div>
                                     
                                     <button type="submit" class="eBtn">{{get_phrase('Reset Password')}}</button>
                                    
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
