@extends('layouts.user')
@section('title', get_phrase('Account'))
@section('user_layout')
  <div class="dl_column_content d-flex flex-column rg-30">
    <!-- Basic Info -->
    <div class="dl_column_item  boxShadow-06 pt-22 px-30 pb-30">
        <h4 class="ct_title border-bottom pb-24 mb-20">Account</h4>
      <!-- Form -->
      <form action="{{route('profile-update',['param1'=>'information'])}}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="dl_column_form d-flex flex-column rg-22">
          <!-- Name -->
          <div class="row justify-content-between align-items-center">
            <label for="inputFullName" class="col-sm-2 col-eForm-label">{{get_phrase('Full name')}}</label>
            <div class="col-sm-10 col-md-9 col-lg-10">
              <input type="text" name="name" value="{{user('name')}}" class="form-control eForm-control2" id="inputFullName">
            </div>
          </div>
          <!-- Email -->
          <div class="row justify-content-between align-items-center">
            <label for="inputEmail" class="col-sm-2 col-eForm-label">{{get_phrase('Email')}}</label>
            <div class="col-sm-10 col-md-9 col-lg-10">
              <input type="email" name="email" value="{{user('email')}}" class="form-control eForm-control2" id="inputEmail">
            </div>
          </div>
          <!-- Phone -->
          <div class="row justify-content-between align-items-center">
            <label for="inputPhone" class="col-sm-2 col-eForm-label">{{get_phrase('Phone')}}</label>
            <div class="col-sm-10 col-md-9 col-lg-10">
              <input type="number" name="phone" value="{{user('phone')}}" class="form-control eForm-control2" id="inputPhone">
              @error('phone') <ul> <li class="font-14 text-danger font-600">{{ $message }}</li> </ul> @enderror
            </div>
          </div>
          <!-- Facebook -->
          <div class="row justify-content-between align-items-center">
            <label for="inputFacebook" class="col-sm-2 col-eForm-label">{{get_phrase('Facebook')}}</label>
            <div class="col-sm-10 col-md-9 col-lg-10">
              <input type="text" name="facebook" value="{{user('facebook')}}" class="form-control eForm-control2" id="inputFacebook">
              @error('facebook') <ul> <li class="font-14 text-danger font-600">{{ $message }}</li> </ul> @enderror
            </div>
          </div>
          <!-- Twitter -->
          <div class="row justify-content-between align-items-center">
            <label for="inputTwitter" class="col-sm-2 col-eForm-label">{{get_phrase('Twitter')}}</label>
            <div class="col-sm-10 col-md-9 col-lg-10">
              <input type="text" name="twitter" value="{{user('twitter')}}" class="form-control eForm-control2" id="inputTwitter">
              @error('twitter') <ul> <li class="font-14 text-danger font-600">{{ $message }}</li> </ul> @enderror
            </div>
          </div>
          <!-- Linkedin -->
          <div class="row justify-content-between align-items-center">
            <label for="inputLinkedin" class="col-sm-2 col-eForm-label">{{get_phrase('Linkedin')}}</label>
            <div class="col-sm-10 col-md-9 col-lg-10">
              <input type="text" name="linkedin" value="{{user('linkedin')}}" class="form-control eForm-control2" id="inputLinkedin">
              @error('linkedin') <ul> <li class="font-14 text-danger font-600">{{ $message }}</li> </ul> @enderror
            </div>
          </div>
          <!-- Gender -->
          <div class="row justify-content-between align-items-center">
            <label for="inputGender" class="col-sm-2 col-eForm-label">{{get_phrase('Gender')}}</label>
            <div class="col-sm-10 col-md-9 col-lg-10">
              <div class="dl-gender-wrap d-flex justify-content-between">
                <div class="gender-item">
                  <div class="form-check">
                    <input type="radio" name="gender" value="male" class="form-check-input dl-radio" id="male" {{(user('gender') == 'male')?'checked':''}}>
                    <label for="male" class="form-check-label">{{get_phrase('Male')}}</label>
                  </div>
                </div>
                <div class="gender-item">
                  <div class="form-check">
                    <input type="radio" name="gender" value="female" class="form-check-input dl-radio" id="female" {{(user('gender') == 'female')?'checked':''}}>
                    <label for="female" class="form-check-label">{{get_phrase('Female')}}</label>
                  </div>
                </div>
                <div class="gender-item">
                  <div class="form-check">
                    <input type="radio" class="form-check-input dl-radio" name="gender" value="other" id="other" {{(user('gender') == 'other')?'checked':''}}>
                    <label for="other" class="form-check-label">{{get_phrase('Other')}}</label>
                  </div>
                </div>
              </div>
              @error('gender') <ul> <li class="font-14 text-danger font-600">{{ $message }}</li> </ul> @enderror
            </div>
          </div>
          <!-- Bio -->
          <div class="row justify-content-between align-items-start">
            <label for="inputTextarea" class="col-sm-2 col-eForm-label">Bio</label>
            <div class="col-sm-10 col-md-9 col-lg-10">
              <textarea class="form-control eForm-control2" id="inputTextarea" name="bio">{{user('bio')}}</textarea>
              @error('bio') <ul> <li class="font-14 text-danger font-600">{{ $message }}</li> </ul> @enderror
            </div>
          </div>
          <!-- Profile -->
          <div class="row justify-content-between align-items-start">
              <label class="col-sm-2 col-eForm-label">{{get_phrase('image file')}}</label>
              <div class="col-sm-10">
                <input class="form-control form-control-lg" name="image" id="formFileSm" type="file">
              </div>
            </div>
        </div>
        <!-- Button -->
        <div class="dl_form_btn d-flex justify-content-end g-20 pt-40">
          <button type="submit" class="eBtn saveChanges-btn border-0">{{get_phrase('Save Changes')}}</button>
        </div>
      </form>
    </div>
    <!-- Address -->
    <div class="dl_column_item pt-22 px-30 pb-30 boxShadow-06 bg-white">
      <!-- Title -->
      <div class="tableTitle-1">
        <h4  class="ct_title border-bottom pb-24 mb-20 f-16">{{get_phrase('Address')}}</h4>
      </div>
      <!-- Form -->
      <form action="{{route('profile-update',['param1'=>'address'])}}" method="post" enctype="multipart/form-data">
        @csrf
        @php
            $address = json_decode(user('address'));
        @endphp
        <div class="dl_column_form address d-flex flex-column rg-22">
          <!-- Location -->
          <div class="row justify-content-between align-items-center">
            <label for="countries" class="col-sm-2 col-eForm-label">{{get_phrase('Location')}}</label>
            <div class="col-sm-10 col-md-9 col-lg-10">
              <select id="countries" name="country" class="form-select nice-control" tabindex="-1" aria-hidden="true" data-select2-id="select2-data-countries">
                @php
                    $countries = App\Models\Country::get();
                @endphp
                @foreach ($countries as $country)
                <option value="{{$country->name}}" data-capital="Kabul" data-select2-id="select2-data-235-q2so" {{($address->country??0 == $country->name)?'selected':''}}>
                  {{$country->name}}
                </option>
                @endforeach
              </select>
            </div>
            @error('country') <ul> <li class="font-14 text-danger font-600">{{ $message }}</li> </ul> @enderror
          </div>
          <!-- State -->
          <div class="row justify-content-between align-items-center">
            <label for="inputState" class="col-sm-2 col-eForm-label">{{get_phrase('State')}}</label>
            <div class="col-sm-10 col-md-9 col-lg-10">
              <input type="text" name="state" value="{{$address->state??''}}" class="form-control eForm-control2" id="inputState">
              @error('state') <ul> <li class="font-14 text-danger font-600">{{ $message }}</li> </ul> @enderror
            </div>
          </div>
          <!-- Address line -->
          <div class="row justify-content-between align-items-center">
            <label for="inputAddressLine" class="col-sm-2 col-eForm-label"> {{get_phrase('Address line')}} </label>
            <div class="col-sm-10 col-md-9 col-lg-10">
              <input type="text" name="address_line" value="{{$address->address_line??''}}" class="form-control eForm-control2" id="inputAddressLine">
              @error('address_line') <ul> <li class="font-14 text-danger font-600">{{ $message }}</li> </ul> @enderror
            </div>
          </div>
          <!-- Zip code -->
          <div class="row justify-content-between align-items-center">
            <label for="inputZipCode" class="col-sm-2 col-eForm-label">{{get_phrase('Zip Code')}}</label>
            <div class="col-sm-10 col-md-9 col-lg-10">
              <input type="text" name="zip_code" class="form-control eForm-control2" value="{{$address->zip_code??''}}" id="inputZipCode">
              @error('zip_code') <ul> <li class="font-14 text-danger font-600">{{ $message }}</li> </ul> @enderror
            </div>
          </div>
        </div>
        <!-- Button -->
        <div class="dl_form_btn d-flex justify-content-end g-20 pt-40">
          <button type="submit" class="eBtn saveChanges-btn border-0">{{get_phrase('Save Changes')}}</button>
        </div>
      </form>
    </div>
    <!-- Password -->
    <div class="dl_column_item pt-22 px-30 pb-30 boxShadow-06 bg-white">
      <!-- Title -->
      <div class="tableTitle-1">
        <h4 class="ct_title border-bottom pb-24 mb-20 f-16"> {{get_phrase('Password')}} </h4>
      </div>
      <!-- Form -->
      <form action="{{route('profile-update',['param1'=>'password'])}}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="dl_column_form d-flex flex-column rg-22">
          <!-- Old Password -->
          <div class="row justify-content-between align-items-center">
            <label for="inputOldPassword" class="col-sm-2 col-eForm-label">{{get_phrase('Old Password')}}</label>
            <div class="col-sm-10 col-md-9 col-lg-10">
              <input type="password" name="old_password" placeholder="********" class="form-control eForm-control2 eForm-password" id="inputOldPassword">
              @error('old_password') <ul> <li class="font-14 text-danger font-600">{{ $message }}</li> </ul> @enderror
            </div>
          </div>
          <!-- New Password -->
          <div class="row justify-content-between align-items-center">
            <label for="inputNewPassword" class="col-sm-2 col-eForm-label">{{get_phrase('New Password')}}</label>
            <div class="col-sm-10 col-md-9 col-lg-10">
              <input type="password" name="new_password" placeholder="********" class="form-control eForm-control2 eForm-password" id="inputNewPassword">
              @error('new_password') <ul> <li class="font-14 text-danger font-600">{{ $message }}</li> </ul> @enderror
            </div>
          </div>
        </div>
        <!-- Button -->
        <div class="dl_form_btn d-flex justify-content-end g-20 pt-40">
          <button type="submit" class="eBtn saveChanges-btn border-0">{{get_phrase('Save Changes')}}</button>
        </div>
      </form>
    </div>
    
  </div>
@endsection