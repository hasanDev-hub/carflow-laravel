@extends('layouts.user')
@section('title', get_phrase('Create Listing'))
@section('user_layout')
<span id="top"></span>
<style>
  #map {
    height: 400px;
    width: 100%;
  }
  /* For summernote override unordered and order list */
  .note-editable ul{
    list-style: disc !important;
    list-style-position: inside !important;
  }
  
  .note-editable ol {
    list-style: decimal !important;
    list-style-position: inside !important;
  }
  span.note-icon-caret{ 
      display:none;
  }
</style>
<div class="ct_col_main">               
    <div class="ct_listing-title d-flex justify-content-between align-item-center pb-24 mb-20">
        <h4 class="ct_title ">{{get_phrase('Create Listing')}}</h4>
        <div class="d-flex g-10 align-item-center">
            <a href="{{route('my-listings')}}" class="eBtn g-6"><i class="fa-solid fa-arrow-left-long"></i> {{get_phrase('Go Back')}} </a>
            <a href="javascript:void(0);" class="eBtn g-6">{{get_phrase('View on frontend')}} <i class="fa-solid fa-arrow-right-long"></i></a>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
              <div class="ct-list-head-tab">
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home-tab-pane" type="button" role="tab" aria-controls="home-tab-pane" aria-selected="true">{{get_phrase('Basic')}}</button>
                        </li>
                      
                        <li class="nav-item" role="presentation">
                        <button class="nav-link" id="address-tab" data-bs-toggle="tab" data-bs-target="#address-tab-pane" type="button" role="tab" aria-controls="address-tab-pane" aria-selected="false">{{get_phrase('Address')}}</button>
                        </li>
                      
                    </ul>
              </div> 
              <div class="ct-list-tab-body ct-list">
                <form action="{{route('post-listing')}}" method="post" enctype="multipart/form-data">
                  @csrf
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="home-tab-pane" role="tabpanel" aria-labelledby="home-tab" tabindex="0">
                             <!-- Basic Info -->
                            <div class="dl_column_item  pt-22">
                            <!-- Form -->
                            <div class="dl_column_form d-flex flex-column rg-22">
                                <!-- Name -->
                                <div class="row justify-content-between align-items-center">
                                   <label for="listing_title" class="col-lg-2 col-eForm-label">{{get_phrase('Listing Title')}}*</label>
                                    <div class="col-lg-10">
                                        <input type="text" name="listing_title" value="{{ old('listing_title') }}" placeholder="{{get_phrase('Write your title')}}" class="form-control eForm-control2" id="listing_title">
                                    </div>
                                </div>
                                <!-- Email -->
                                <div class="row justify-content-between align-items-center">
                                    <label for="sub_title" class="col-lg-2 col-eForm-label"> {{get_phrase('Sub Title')}}* </label>
                                    <div class=" col-lg-10">
                                        <input type="text" name="sub_title" value="{{ old('sub_title') }}" placeholder="{{get_phrase('Write your sub title')}}" class="form-control eForm-control2" id="sub_title">
                                    </div>
                                </div>
                                 <!-- Description -->
                                <div class="row justify-content-between align-items-start">
                                    <label for="description" class="col-lg-2 col-eForm-label">{{get_phrase('Description')}}*</label>
                                    <div class=" col-lg-10">
                                    <textarea class="form-control eForm-control2 h-auto" name="description" id="description" placeholder="Write here">{{ old('description') }}</textarea>
                                    </div>
                                </div>
                                <div class="row justify-content-between align-items-start">
                                    <div class="col-lg-6">
                                        <div class="row ">
                                            <label for="inputTextarea" class="col-lg-4 col-eForm-label">{{get_phrase('Brand')}}*</label>
                                            <div class="col-md-12 col-lg-8">
                                                <select name="brand" class="form-select nice-control">
                                                  <option value="">{{get_phrase('Select Brand')}}</option>
                                                  @foreach (App\Models\Listing_element::where('element_title', 'brand')->get() as $item)
                                                    <option value="{{$item->id}}" {{old('brand') == $item->element_name ? "selected" : ""}} >{{ucwords($item->element_name)}}</option>
                                                  @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="row ">
                                            <label for="inputTextarea" class="col-lg-4 col-eForm-label">{{get_phrase('Model')}}*</label>
                                            <div class="col-md-12 col-lg-8">
                                               <select name="model" class="form-select nice-control">
                                                <option value="">{{get_phrase('Select Model')}}</option>
                                                @foreach (App\Models\Listing_element::where('element_title', 'model')->get() as $item)
                                                  <option value="{{$item->id}}" {{old('model') == $item->element_name ? "selected" : ""}}>{{ucwords($item->element_name)}}</option>
                                                @endforeach
                                               </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row justify-content-between align-items-start">
                                    <div class="col-lg-6 col-md-12">
                                        <div class="row ">
                                            <label for="inputTextarea" class="col-lg-4 col-eForm-label">{{get_phrase('Year')}}*</label>
                                            <div class="col-md-12 col-lg-8">
                                                <select name="year" class="form-select nice-control">
                                                  <option value="">{{get_phrase('Select Year')}}</option>
                                                  @for($x = date('Y'); $x >= 1899; $x--)
                                                    <option value="{{$x}}" {{old('year') == $x ? "selected" : ""}}>{{$x}}</option>
                                                  @endfor
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-12">
                                        <div class="row ">
                                            <label for="inputTextarea" class="col-lg-4 col-eForm-label">{{get_phrase('Car Type')}}*</label>
                                            <div class="col-md-12 col-lg-8">
                                               <select name="car_type" class="form-select nice-control">
                                                <option value="">{{get_phrase('Select Car Type')}}</option>
                                                @foreach (App\Models\Listing_element::where('element_title', 'car_type')->get() as $item)
                                                  <option value="{{$item->id}}" {{old('car_type') == $item->element_name ? "selected" : ""}}>{{ucwords($item->element_name)}}</option>
                                                @endforeach
                                               </select>
                                            </div>
                                        </div>
                                    </div>
                                   
                                    
                                </div>
                                <div class="row justify-content-between align-items-start">
                                    <div class="col-lg-6 col-md-12">
                                        <div class="row ">
                                            <label for="inputTextarea" class="col-lg-4 col-eForm-label">{{get_phrase('Transmission')}}*</label>
                                            <div class="col-md-12 col-lg-8">
                                                <select name="transmission" class="form-select nice-control">
                                                  <option value="">{{get_phrase('Select Transmission')}}</option>
                                                  @foreach (App\Models\Listing_element::where('element_title', 'transmission')->get() as $item)
                                                    <option value="{{$item->id}}" {{old('transmission') == $item->element_name ? "selected" : ""}} >{{ucwords($item->element_name)}}</option>
                                                  @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-12">
                                        <div class="row ">
                                            <label for="inputTextarea" class="col-lg-4 col-eForm-label">{{get_phrase('Fuel Type')}}*</label>
                                            <div class="col-md-12 col-lg-8">
                                               <select name="fuel_type" class="form-select nice-control">
                                                <option value="">{{get_phrase('Select Fuel Type')}}</option>
                                                @foreach (App\Models\Listing_element::where('element_title', 'fuel_type')->get() as $item)
                                                    <option value="{{$item->id}}" {{old('fuel_type') == $item->element_name ? "selected" : ""}} >{{ucwords($item->element_name)}}</option>
                                                  @endforeach
                                               </select>
                                            </div>
                                        </div>
                                    </div>
                                   
                                    
                                </div>
                                <div class="row justify-content-between align-items-start">
                                    <div class="col-lg-6 col-md-12">
                                        <div class="row ">
                                            <label for="inputTextarea" class="col-lg-4 col-eForm-label">{{get_phrase('Engine Size')}}*</label>
                                            <div class="col-md-12 col-lg-8">
                                                <select name="engine_size" class="form-select nice-control">
                                                  <option value="">{{get_phrase('Select Engine Size')}}</option>
                                                  @foreach (App\Models\Listing_element::where('element_title', 'engine_size')->get() as $item)
                                                    <option value="{{$item->id}}" {{old('engine_size') == $item->element_name ? "selected" : ""}} >{{ucwords($item->element_name)}}</option>
                                                  @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-12">
                                        <div class="row ">
                                            <label for="inputTextarea" class="col-lg-4 col-eForm-label">{{get_phrase('Cylinder')}}*</label>
                                            <div class="col-md-12 col-lg-8">
                                               <select name="cylinder" class="form-select nice-control">
                                                <option value="">{{get_phrase('Select Culinder')}}</option>
                                                @foreach (App\Models\Listing_element::where('element_title', 'cylinder')->get() as $item)
                                                    <option value="{{$item->id}}" {{old('cylinder') == $item->element_name ? "selected" : ""}} >{{ucwords($item->element_name)}}</option>
                                                  @endforeach
                                               </select>
                                            </div>
                                        </div>
                                    </div>
                                   
                                    
                                </div>
                                <div class="row justify-content-between align-items-start">
                                    <div class="col-lg-6 col-md-12">
                                        <div class="row ">
                                            <label for="inputTextarea" class="col-lg-4 col-eForm-label">{{get_phrase('Interior Color')}}*</label>
                                            <div class="col-md-12 col-lg-8">
                                              <select name="interior_color" class="form-select nice-control">
                                                <option value="">{{get_phrase('Select Interior Color')}}</option>
                                                @foreach (App\Models\Listing_element::where('element_title', 'interior_color')->get() as $item)
                                                  <option value="{{$item->id}}" {{old('interior_color') == $item->element_name ? "selected" : ""}} >{{ucwords($item->element_name)}}</option>
                                                @endforeach
                                              </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-12">
                                        <div class="row ">
                                            <label for="inputTextarea" class="col-lg-4 col-eForm-label">{{get_phrase('Exterior Color')}}*</label>
                                            <div class="col-md-12 col-lg-8">
                                               <select name="exterior_color" class="form-select nice-control">
                                                <option value="">{{get_phrase('Select Exterior Color')}}</option>
                                                @foreach (App\Models\Listing_element::where('element_title', 'exterior_color')->get() as $item)
                                                    <option value="{{$item->id}}" {{old('exterior_color') == $item->element_name ? "selected" : ""}} >{{ucwords($item->element_name)}}</option>
                                                @endforeach
                                               </select>
                                            </div>
                                        </div>
                                    </div>
                                   
                                    
                                </div>
                                <div class="row justify-content-between align-items-start">
                                    <div class="col-lg-6 col-md-12">
                                        <div class="row ">
                                            <label for="inputTextarea" class="col-lg-4 col-eForm-label">{{get_phrase('Drive Train')}}*</label>
                                            <div class="col-md-12 col-lg-8">
                                              <select name="drive_train" class="form-select nice-control">
                                                <option value="">{{get_phrase('Select Drive Train')}}</option>
                                                @foreach (App\Models\Listing_element::where('element_title', 'drive_train')->get() as $item)
                                                  <option value="{{$item->id}}" {{old('drive_train') == $item->element_name ? "selected" : ""}} >{{ucwords($item->element_name)}}</option>
                                                @endforeach
                                              </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-12">
                                        <div class="row ">
                                            <label for="inputTextarea" class="col-lg-4 col-eForm-label">{{get_phrase('Trim')}}*</label>
                                            <div class="col-md-12 col-lg-8">
                                               <select name="trim" class="form-select nice-control">
                                                <option value="">{{get_phrase('Select Trim')}}</option>
                                                @foreach (App\Models\Listing_element::where('element_title', 'trim')->get() as $item)
                                                  <option value="{{$item->id}}" {{old('trim') == $item->element_name ? "selected" : ""}} >{{ucwords($item->element_name)}}</option>
                                                @endforeach
                                               </select>
                                            </div>
                                        </div>
                                    </div>
                                   
                                    
                                </div>
                                <div class="row justify-content-between align-items-start">
                                    <div class="col-lg-6 col-md-12">
                                        <div class="row ">
                                            <label for="inputTextarea" class="col-lg-4 col-eForm-label">{{get_phrase('Mileage')}}*</label>
                                            <div class="col-md-12 col-lg-8">
                                                <input type="text" name="mileage" value="{{ old('mileage') }}" placeholder="{{get_phrase('0 mile')}}" class="form-control eForm-control2" id="inputFullName">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-12">
                                        <div class="row ">
                                            <label for="inputTextarea" class="col-lg-4 col-eForm-label">{{get_phrase('VIN')}}*</label>
                                            <div class="col-md-12 col-lg-8">
                                                <input type="text" name="vin" value="{{old('vin')}}" placeholder="{{get_phrase('09843h473y328')}}" class="form-control eForm-control2" id="inputFullName">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row justify-content-between align-items-start">
                                    <div class="col-lg-6 ">
                                        <div class="row">
                                            <label for="inputTextarea" class="col-lg-4 col-eForm-label">{{get_phrase('Price')}}*</label>
                                            <div class=" col-md-12 col-lg-8">
                                                <input type="number" name="price" value="{{old('price')}}" placeholder="{{get_phrase('$ 51,543')}}" class="form-control eForm-control2" id="inputFullName">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="row ">
                                            <label for="inputTextarea" class="col-lg-4 col-eForm-label">{{get_phrase('Discounted Price')}}</label>
                                            <div class="col-md-12 col-lg-8">
                                                <input type="number" name="discount_price" value="{{old('discount_price')}}" placeholder="{{get_phrase('$ 51,543')}}" class="form-control eForm-control2" id="inputFullName">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row justify-content-between align-items-center">
                                    <label for="inputGender" class="col-lg-2 col-eForm-label"> {{get_phrase('Visiblity')}}* </label>
                                    <div class=" col-lg-10">
                                      <div class="dl-gender-wrap visibilty d-flex justify-content-between">
                                        <div class="gender-item">
                                          <div class="form-check">
                                            <input type="radio" name="status" value="1" class="form-check-input dl-radio" id="visible" {{old('visiblity') == 'visible' ? "checked" : "checked"}}><label for="visible" class="form-check-label">{{get_phrase('Visible')}}</label>
                                          </div>
                                        </div>
                                        <div class="gender-item">
                                          <div class="form-check">
                                            <input type="radio" name="status" value="0" class="form-check-input dl-radio" id="hidden" {{old('visiblity') == 'hidden' ? "checked" : ""}}><label for="hidden" class="form-check-label">{{get_phrase('Hidden')}}</label>
                                          </div>
                                        </div>
                                      </div>
                                    </div>
                                </div>
                                <div class="row justify-content-between align-items-center">
                                    <label for="inputGender" class="col-lg-2 col-eForm-label"> {{get_phrase('Condition')}}* </label>
                                    <div class=" col-lg-10">
                                      <div class="dl-gender-wrap visibilty d-flex justify-content-between">
                                        <div class="gender-item">
                                          <div class="form-check">
                                            <input type="radio" name="condition" class="form-check-input dl-radio" value="new" id="new" {{old('condition') == 'new' ? "checked" : "checked"}}><label for="new" class="form-check-label">{{get_phrase('New')}}</label>
                                          </div>
                                        </div>
                                        <div class="gender-item">
                                          <div class="form-check">
                                            <input type="radio" name="condition" value="used" class="form-check-input dl-radio" id="used" {{old('condition') == 'used' ? "checked" : ""}}><label for="used" class="form-check-label">{{get_phrase('Used')}}</label>
                                          </div>
                                        </div>
                                      </div>
                                    </div>
                                </div>
                                <div class="row justify-content-between align-items-center">
                                  <label for="inputFullName" class="col-sm-2 col-eForm-label">{{get_phrase('Latitude')}}*</label>
                                    <div class="col-sm-10 col-md-9 col-lg-10">
                                        <input type="text" name="latitude" id="latitude" value="{{old('latitude')}}" placeholder="Provide Latitude" class="form-control eForm-control2" id="inputFullName">
                                    </div>
                                </div>
                                <div class="row justify-content-between align-items-center">
                                  <label for="inputFullName" class="col-sm-2 col-eForm-label">{{get_phrase('Longitude')}}*</label>
                                    <div class="col-sm-10 col-md-9 col-lg-10">
                                        <input type="text" name="longitude" id="longitude" value="longitude" value="{{old('longitude')}}" placeholder="Provide Longitude" class="form-control eForm-control2" id="inputFullName">
                                    </div>
                                </div>
                                <div class="row justify-content-between align-items-start">
                                  <label for="inputTextarea" class="col-sm-2 col-eForm-label">{{get_phrase('Location')}}*</label>
                                  <div class="col-sm-10 col-md-9 col-lg-10">
                                      <link rel="stylesheet" href="{{asset('assets/css/leaflet.css')}}">
                                      <script src="{{asset('assets/js/leaflet.js')}}"></script>
                                      <div id="map"></div>
                                  </div>
                                </div>
                            </div>
                          </div>
                          
                          <a href="#top" class="eBtn basic-to-seo float-right mt-40"> {{get_phrase('Next')}} <i class="fa-solid fa-arrow-right-long"></i></a>
                        </div>
                        
                        <div class="tab-pane fade" id="address-tab-pane" role="tabpanel" aria-labelledby="address-tab" tabindex="0">
                          <!-- Basic Info -->
                          <div class="dl_column_item  pt-22">
                            <!-- Form -->
                              <div class="dl_column_form d-flex flex-column rg-22">
                                  
                                  <div class="row justify-content-between align-items-center">
                                    <label for="inputTextarea" class="col-lg-2 col-eForm-label">{{get_phrase('Country')}}*</label>
                                    <div class="col-sm-10 col-md-9 col-lg-10">
                                        <select name="country" id="country" onchange="countryWiseState(this.value)" class="form-select nice-control">
                                          <option value="">{{get_phrase('Select country')}}</option>
                                          @foreach (App\Models\Country::get() as $item)
                                            <option value="{{$item->id}}">{{$item->name}}</option>
                                          @endforeach
                                        </select>
                                    </div>
                                  </div>
                                  <div class="row justify-content-between align-items-center">
                                    <label for="inputTextarea" class="col-lg-2 col-eForm-label">{{get_phrase('State')}}*</label>
                                    <div class="col-sm-10 col-md-9 col-lg-10">
                                        <select name="state" id="state" class="form-control">
                                         
                                        </select>
                                    </div>
                                  </div>
                                  <div class="row justify-content-between align-items-center">
                                    <label for="inputTextarea" class="col-lg-2 col-eForm-label">{{get_phrase('City')}}*</label>
                                    <div class="col-sm-10 col-md-9 col-lg-10">
                                        <select name="city" id="city" class="form-control p-2">
                                            
                                        </select>
                                    </div>
                                  </div>
                                  <div class="row justify-content-between align-items-center">
                                    <label for="inputFullName" class="col-sm-2 col-eForm-label">{{get_phrase('Area')}}*</label>
                                      <div class="col-sm-10 col-md-9 col-lg-10">
                                          <input type="text" name="area" value="{{old('area')}}" placeholder="Write an area" class="form-control eForm-control2" id="inputFullName">
                                      </div>
                                  </div>
                                  <div class="row justify-content-between align-items-start">
                                      <label for="inputTextarea" class="col-sm-2 col-eForm-label">{{get_phrase('Address')}}*</label>
                                      <div class="col-sm-10 col-md-9 col-lg-10 h-auto">
                                      <textarea class="form-control eForm-control2" name="address" id="inputTextarea" placeholder="Write here">{{old('address')}}</textarea>
                                      </div>
                                  </div>
                                  <div class="row justify-content-between align-items-center">
                                    <label for="inputFullName" class="col-sm-2 col-eForm-label">{{get_phrase('Postal Code')}}*</label>
                                      <div class="col-sm-10 col-md-9 col-lg-10">
                                          <input type="text" name="postal_code" value="{{old('postal_code')}}" placeholder="Write a Postal Code" class="form-control eForm-control2" id="inputFullName">
                                      </div>
                                  </div>
                                 
                                </div>
                              </div>
                              <button type="submit" class="eBtn border-0 address-to-media float-right mt-40"> {{get_phrase('Create')}} </button>
                        </div>
                    </div>   
                    
                </form>
              </div>     
        </div>
    </div>
     
  </div>

  <!-- summernote js -->
<script src="{{asset('assets/summernote/summernote-lite.min.js')}}"></script>
<script>
    "use strict";
    $('#description').summernote({
      placeholder: '{{get_phrase('Listing Description')}}',
      tabsize: 2,
      height: 145,
      toolbar: [
        ['style', ['style']],
        ['font', ['bold', 'underline', 'clear']],
        ['color', ['color']],
        ['para', ['ul', 'ol', 'paragraph']],
        ['table', ['table']],
        ['insert', ['link', 'picture', 'video']],
        ['view', ['fullscreen', 'codeview', 'help']]
      ]
    });    
    
    $('.note-btn-group button').on('mousedown', function(){
        var value = $(this).parent().parent().parent().find('.note-editing-area textarea').val();
        console.log(value);
        var value = value.replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/=/g, '&equals;');
        $(this).parent().parent().parent().find('.note-editing-area textarea').val(value);
    });
    $('textarea.note-codable').on('blur', function(){
        var value = $(this).val();
        var value = value.replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/=/g, '&equals;');
        $(this).val(value);
    });

    $('.submit').on('click', function(){
        $('#privacy_policy').summernote('codeview.toggle');
        $('#refund_policy').summernote('codeview.toggle');
    });

    $(".basic-to-seo").on('click', function(){
      $("#address-tab").trigger('click');
    });

    
    function countryWiseState(countryid) {
        let url = "{{ route('countryWiseState', ['id' => ":countryid"]) }}";
        url = url.replace(":countryid", countryid);
        $.ajax({
            url: url,
            success: function(response){
                $('#state').html(response);
                console.log(response);
                stateWiseCity(countryid);
            }
        });
    }


    function stateWiseCity(countryid) {

    let url = "{{ route('stateWiseCity', ['id' => ":countryid"]) }}";
    url = url.replace(":countryid", countryid);
    $.ajax({
        url: url,
        success: function(response){
            $('#city').html(response);
        }
    });
    }
</script>
<script type="text/javascript">
  var map = L.map('map').setView([40.706486, -74.014700], 13);
    L.tileLayer('http://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      gestureHandling: true
    }).addTo(map);

    var popup = L.popup();
    map.on('click', onMapClick);
    function onMapClick(e) {
      popup.setLatLng(e.latlng).setContent("Your selected " + e.latlng.toString()).openOn(map);
      var lat_lan_string =  e.latlng.toString();
      var lat_lan_string_arr = lat_lan_string.split(", ");
      var lat_string_arr = lat_lan_string_arr[0].split('LatLng(');
      var lan_string_arr = lat_lan_string_arr[1].split(')');
      var lat = lat_string_arr[1];
      var lan = lan_string_arr[0];
      $('#latitude').val(lat);
      $('#longitude').val(lan);
    }
</script>

@endsection