@extends('layouts.admin')
@section('title', user('name'))
@section('admin_layout')

    <!--Main Jquery-->
    <script src="{{asset('assets/vendors/jquery/jquery-3.6.0.min.js')}}"></script>
<!-- Toastr CSS (make sure this is included) -->

    <div class="eCard">
        <div class="eCard-body">
            <h4 class="eCard-title"> {{get_phrase('Update Your Profile Information')}} </h4>
            @include('admin.profile.partials.update-profile-information-form')
        </div>
    </div>

    <div class="eCard">
        <div class="eCard-body">
            <h4 class="eCard-title"> {{get_phrase('Update Your Password')}} </h4>
            @include('admin.profile.partials.update-password-form')
        </div>
    </div>

@endsection
