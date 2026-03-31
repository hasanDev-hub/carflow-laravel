@extends('layouts.admin')
@section('title', get_phrase('System setting'))
@section('admin_layout')
<div class="mainSection-title">
    <div class="row">
        <div class="col-12">
            <div
              class="d-flex justify-content-between align-items-center flex-wrap gr-15"
            >
                <div class="d-flex flex-column">
                    <h4>{{ get_phrase('System Settings') }}</h4>
                    <ul class="d-flex align-items-center eBreadcrumb-2">
                        <li><a href="javascript:void(0);">{{ get_phrase('Home') }}</a></li>
                        <li><a href="javascript:void(0);">{{ get_phrase('Settings') }}</a></li>
                        <li><a href="javascript:void(0);">{{ get_phrase('System Settings') }}</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-7">
        <div class="eSection-wrap">
            <div class="eMain">
                <div class="row">
                    <div class="col-md-11 pb-3">
                        <div class="eForm-layouts">
                            <p class="column-title">{{ get_phrase('SYSTEM SETTINGS') }}</p>
                            <form method="POST" enctype="multipart/form-data" class="d-block ajaxForm" action="{{ route('admin.system.update') }}">
                                @csrf 
                                
                                <div class="fpb-7">
                                    <label for="system_title" class="eForm-label">{{ get_phrase('System Title') }}</label>
                                    <input type="text" class="form-control eForm-control" value="{{ get_settings('system_title') }}" id="system_title" name = "system_title" required>
                                </div>
                            
                                <div class="fpb-7">
                                    <label for="system_email" class="eForm-label">{{  get_phrase('System Email') }}</label>
                                    <input type="text" class="form-control eForm-control" value="{{ get_settings('system_email') }}" id="system_email" name = "system_email" required>
                                </div>
                                <div class="fpb-7">
                                    <label for="address" class="eForm-label">{{ get_phrase('Address') }}</label>
                                    <textarea class="form-control eForm-control" id="address" name = "address" rows="5" required>{{  get_settings('address') }}</textarea>
                                </div>

                                <div class="fpb-7">
                                    <label for="phone" class="eForm-label">{{ get_phrase('Phone') }}</label>
                                    <input type="number" class="form-control eForm-control" value="{{ get_settings('phone') }}" id="phone" name = "phone" required>
                                </div>

                                <div class="fpd-7">
                                    <label for="language" class="eForm-label">
                                        {{ get_phrase('System language') }}
                                    </label>
                                    <select name="language" id="language" class="form-select eForm-select eChoice-multiple-with-remove"  required>
                                        <option value="">
                                            {{ get_phrase('Select a system language') }}
                                        </option>

                                        @foreach (App\Models\Language::select('name')->groupBy('name')->get(); as $language)
                                        <option value="{{ $language->name }}" @if(get_settings('language')==$language->name) {{ 'selected' }} @endif>
                                            {{  get_phrase(ucfirst($language->name )) }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>

                              
                                    <label for="country_id" class="eForm-label">
                                        {{ get_phrase('Country') }}
                                    </label>
                                    <select name="country_id" id="country_id" class="form-select eForm-select eChoice-multiple-with-remove"  required>
                                        <option value="">
                                            {{ get_phrase('Select a Country') }}
                                        </option>

                                        @foreach ($countries as $country)
                                        <option value="{{ $country->id }}" @if(get_settings('country_id')==$country->id) {{ 'selected' }} @endif>
                                            {{  get_phrase(ucfirst($country->name )) }}
                                        </option>
                                        @endforeach
                                    </select>
                                <div class="row fmb-7 mt-2 justify-content-between align-items-center">
                                    <label for="timezone" class=" eForm-label">
                                        {{ get_phrase('Time zone') }}
                                    </label>
                                    <div class="col-md-10 w-100">
                                        <select name="timezone" id="timezone" class="form-select eForm-select eChoice-multiple-with-remove" required>
                                            <option value="">
                                                {{ get_phrase('Select a Time zone') }}
                                            </option>

                                            @foreach ($timezones as $timezone)
                                            <option value="{{ $timezone }}" @if(get_settings('timezone')==$timezone) {{ 'selected' }} @endif>
                                                {{ get_phrase(ucfirst($timezone )) }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="fpb-7 mt-2">
                                    <label for="purchase_code" class="eForm-label">{{ get_phrase('Purchase Code') }}</label>
                                    <input type="text" class="form-control eForm-control" value="{{ get_settings('purchase_code') }}" id="purchase_code" name = "purchase_code" required>
                                </div>

                                <div class="fpb-7">
                                    <label for="newsleter_footer_text" class="eForm-label">{{ get_phrase('Footer Newsleter Title') }}</label>
                                    <input type="text" class="form-control eForm-control" value="{{ get_settings('newsleter_footer_text') }}" id="newsleter_footer_text" name = "newsleter_footer_text" required>
                                </div>
                                <div class="fpb-7">
                                    <label for="newsleter_short_text" class="eForm-label">{{ get_phrase('Footer Newsleter Short Description') }}</label>
                                    <input type="text" class="form-control eForm-control" value="{{ get_settings('newsleter_short_text') }}" id="newsleter_short_text" name = "newsleter_short_text" required>
                                </div>

                                <label for="verification" class="eForm-label">
                                        {{ get_phrase('Email Verification') }}
                                    </label>
                                    <select name="signup_email_verification" id="verification" class="form-select eForm-select eChoice-multiple-with-remove"  required>
                                        <option value="">{{get_phrase('Select email verfication')}} </option>
                                        <option value="1" @if(get_settings('signup_email_verification') == 1) selected @endif>
                                            {{ get_phrase('Enable') }}
                                        </option>
                                        <option value="0" @if(get_settings('signup_email_verification') == 0) selected @endif>
                                            {{ get_phrase('Disable') }}
                                        </option>  
                                    </select>

                                <div class="fpb-7">
                                    <label for="footer_text" class="eForm-label">{{ get_phrase('Footer Text') }}</label>
                                    <input type="text" class="form-control eForm-control" value="{{ get_settings('footer_text') }}" id="footer_text" name = "footer_text" required>
                                </div>
                                <div class="fpb-7">
                                    <label for="footer_link" class="eForm-label">{{ get_phrase('Footer Link') }}</label>
                                    <input type="text" class="form-control eForm-control" value="{{ get_settings('footer_link') }}" id="footer_link" name = "footer_link" required>
                                </div>
                                <div class="fpb-7">
                                    <label for="map_access_token" class="eForm-label">{{ get_phrase('Map access token') }}</label>
                                    <input type="text" class="form-control eForm-control" value="{{ get_settings('map_access_token') }}" id="map_access_token" name = "map_access_token" required>
                                </div>
                                <div class="fpb-7">
                                    <label for="max_zoom_level" class="eForm-label">{{ get_phrase('Max zoom level') }}</label>
                                    <input type="text" class="form-control eForm-control" value="{{ get_settings('max_zoom_level') }}" id="max_zoom_level" name = "max_zoom_level" required>
                                </div>
                                <div class="fpb-7">
                                    <label for="default_location" class="eForm-label">{{ get_phrase('Default location') }}</label>
                                    <input type="text" class="form-control eForm-control" value="{{ get_settings('default_location') }}" id="default_location" name = "default_location" required>
                                </div>
                                 <div class="fpb-7 pt-2">
                                    <button type="submit" class="btn-form">{{ get_phrase('Submit') }}</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-5">
        <div class="eSection-wrap">
            <div class="eMain">
                <div class="row">
                    <!-- products update code will be here -->
                </div>
            </div>
        </div>
    </div>
</div>

 
<div class="col-12">
    <div class="eSection-wrap">
        <div class="eMain">
            <div class="row">
                <div class="col-md-12 pb-3">
                    <p class="column-title">{{ get_phrase('Recapcha Settings') }}</p>
                    <div class="eForm-file">
                        <form method="POST" enctype="multipart/form-data" class="d-block ajaxForm" action="{{ route('admin.system.update') }}">
                            @csrf 
                            <div class="row">

                                <div class="eRadios">
                                    <div class="form-check">
                                      <input class="form-check-input" type="radio" name="recaptcha_status" id="recaptcha_status" value="1" @if(get_settings('recaptcha_status')==1) checked @endif />
                                      <label class="form-check-label" for="recaptcha_status">
                                        {{ get_phrase('Active') }}
                                      </label>
                                    </div>

                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="recaptcha_status" id="recaptcha_status" value="0"  @if(get_settings('recaptcha_status')==0) checked @endif/>
                                        <label class="form-check-label" for="recaptcha_status">
                                            {{ get_phrase('In Active') }}
                                        </label>
                                      </div>



                                  </div>

                                <div class="fpb-7">
                                    <label for="recaptcha_sitekey" class="eForm-label">{{ get_phrase('Site Key') }}</label>
                                    <input type="text" class="form-control eForm-control" value="{{ get_settings('recaptcha_sitekey') }}" id="recaptcha_sitekey" name = "recaptcha_sitekey" required>
                                </div>

                                <div class="fpb-7">
                                    <label for="recaptcha_secretkey" class="eForm-label">{{ get_phrase('Secrect Key') }}</label>
                                    <input type="text" class="form-control eForm-control" value="{{ get_settings('recaptcha_secretkey') }}" id="recaptcha_secretkey" name = "recaptcha_secretkey" required>
                                </div>

                            </div>
                            <button type="submit" class="btn-form">{{ get_phrase('Update recapcha') }}</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



@endsection

@section('js')
<script>
    "use strict";
    
     if($('.tagify').height()){
    	$('.tagify').tagify();
    }
</script>
@endsection
