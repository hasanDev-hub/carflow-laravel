@extends('layouts.user')
@section('title', get_phrase('Update Listing'))
@section('user_layout')
<span id="top"></span>
<style>
  #map {
    height: 400px;
    width: 100%;
  }
  .modal {
    z-index: 9999;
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
        <h4 class="ct_title ">{{get_phrase('Update Listing')}}</h4>
        <div class="d-flex g-10 align-item-center">
            <a href="{{route('my-listings')}}" class="eBtn g-6"><i class="fa-solid fa-arrow-left-long"></i> {{get_phrase('Go Back')}} </a>
            <a href="{{route('listing-details',['id'=>$listing->id,'slug'=>slugify($listing->title)])}}" class="eBtn g-6">{{get_phrase('View on frontend')}} <i class="fa-solid fa-arrow-right-long"></i></a>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
              <div class="ct-list-head-tab">
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                        <button class="nav-link {{session('param')??'active'}} {{session('param') == 'basic'?'active':''}}" id="home-tab" data-bs-toggle="tab" data-bs-target="#home-tab-pane" type="button" role="tab" aria-controls="home-tab-pane" aria-selected="true">{{get_phrase('Basic')}}</button>
                        </li>
                        <li class="nav-item" role="presentation">
                        <button class="nav-link {{session('param') == 'feature'?'active':''}}" id="feature-tab" data-bs-toggle="tab" data-bs-target="#feature-tab-pane" type="button" role="tab" aria-controls="feature-tab-pane" aria-selected="false">{{get_phrase('Feature')}}</button>
                        </li>
                        <li class="nav-item" role="presentation">
                        <button class="nav-link {{session('param') == 'specification'?'active':''}}" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact-tab-pane" type="button" role="tab" aria-controls="contact-tab-pane" aria-selected="false">{{get_phrase('Specification')}}</button>
                        </li>
                        <li class="nav-item" role="presentation">
                        <button class="nav-link" id="seo-tab" data-bs-toggle="tab" data-bs-target="#seo-tab-pane" type="button" role="tab" aria-controls="seo-tab-pane" aria-selected="false">{{get_phrase('SEO')}}</button>
                        </li>
                        <li class="nav-item" role="presentation">
                        <button class="nav-link" id="media-tab" data-bs-toggle="tab" data-bs-target="#media-tab-pane" type="button" role="tab" aria-controls="media-tab-pane" aria-selected="false">{{get_phrase('Media')}}</button>
                        </li>
                        <li class="nav-item" role="presentation">
                        <button class="nav-link" id="address-tab" data-bs-toggle="tab" data-bs-target="#address-tab-pane" type="button" role="tab" aria-controls="address-tab-pane" aria-selected="false">{{get_phrase('Address')}}</button>
                        </li>
                    </ul>
              </div> 
              <div class="ct-list-tab-body ct-list">
                <form action="{{route('update-listing', ['id'=>$listing->id])}}" method="post" enctype="multipart/form-data">
                  @csrf
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show {{session('param')??'active'}} {{session('param') == 'basic'?'active':''}}" id="home-tab-pane" role="tabpanel" aria-labelledby="home-tab" tabindex="0">
                             <!-- Basic Info -->
                            <div class="dl_column_item  pt-22">
                            <!-- Form -->
                            <div class="dl_column_form d-flex flex-column rg-22">
                                <!-- Name -->
                                <div class="row justify-content-between align-items-center">
                                   <label for="listing_title" class="col-lg-2 col-eForm-label">{{get_phrase('Listing Title')}}*</label>
                                    <div class="col-lg-10">
                                        <input type="text" name="listing_title" value="{{$listing->title}}" class="form-control eForm-control2" id="listing_title">
                                    </div>
                                </div>
                                <!-- Email -->
                                <div class="row justify-content-between align-items-center">
                                    <label for="sub_title" class="col-lg-2 col-eForm-label"> {{get_phrase('Sub Title')}}* </label>
                                    <div class=" col-lg-10">
                                        <input type="text" name="sub_title" value="{{$listing->sub_title}}" class="form-control eForm-control2" id="sub_title">
                                    </div>
                                </div>
                                 <!-- Description -->
                                <div class="row justify-content-between align-items-start">
                                    <label for="description" class="col-lg-2 col-eForm-label">{{get_phrase('Description')}}*</label>
                                    <div class=" col-lg-10">
                                    <textarea class="form-control eForm-control2 h-auto" name="description" id="description">{{ $listing->description }}</textarea>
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
                                                    <option value="{{$item->id}}" {{$listing->brand == $item->id ? "selected" : ""}} >{{ucwords($item->element_name)}}</option>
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
                                                  <option value="{{$item->id}}" {{$listing->model == $item->id ? "selected" : ""}}>{{ucwords($item->element_name)}}</option>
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
                                                    <option value="{{$x}}" {{$listing->year == $x ? "selected" : ""}}>{{$x}}</option>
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
                                                  <option value="{{$item->id}}" {{$listing->car_type == $item->id ? "selected" : ""}}>{{ucwords($item->element_name)}}</option>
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
                                                    <option value="{{$item->id}}" {{$listing->transmission == $item->id ? "selected" : ""}} >{{ucwords($item->element_name)}}</option>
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
                                                    <option value="{{$item->id}}" {{$listing->fuel_type == $item->id ? "selected" : ""}} >{{ucwords($item->element_name)}}</option>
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
                                                    <option value="{{$item->id}}" {{$listing->engine_size == $item->id ? "selected" : ""}} >{{ucwords($item->element_name)}}</option>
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
                                                    <option value="{{$item->id}}" {{$listing->cylinder == $item->id ? "selected" : ""}} >{{ucwords($item->element_name)}}</option>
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
                                                  <option value="{{$item->id}}" {{$listing->interior_color == $item->id ? "selected" : ""}} >{{ucwords($item->element_name)}}</option>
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
                                                    <option value="{{$item->id}}" {{$listing->exterior_color == $item->id ? "selected" : ""}} >{{ucwords($item->element_name)}}</option>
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
                                                  <option value="{{$item->id}}" {{$listing->drive_train == $item->id ? "selected" : ""}} >{{ucwords($item->element_name)}}</option>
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
                                                  <option value="{{$item->id}}" {{$listing->trim == $item->id ? "selected" : ""}} >{{ucwords($item->element_name)}}</option>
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
                                                <input type="text" name="mileage" value="{{ $listing->mileage }}" placeholder="{{get_phrase('0 mile')}}" class="form-control eForm-control2" id="inputFullName">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-12">
                                        <div class="row ">
                                            <label for="inputTextarea" class="col-lg-4 col-eForm-label">{{get_phrase('VIN')}}*</label>
                                            <div class="col-md-12 col-lg-8">
                                                <input type="text" name="vin" value="{{$listing->vin}}" placeholder="{{get_phrase('09843h473y328')}}" class="form-control eForm-control2" id="inputFullName">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row justify-content-between align-items-start">
                                    <div class="col-lg-6 ">
                                        <div class="row">
                                            <label for="inputTextarea" class="col-lg-4 col-eForm-label">{{get_phrase('Price')}}*</label>
                                            <div class=" col-md-12 col-lg-8">
                                                <input type="number" name="price" value="{{$listing->price}}" placeholder="{{get_phrase('$ 51,543')}}" class="form-control eForm-control2" id="inputFullName">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="row ">
                                            <label for="inputTextarea" class="col-lg-4 col-eForm-label">{{get_phrase('Discounted Price')}}</label>
                                            <div class="col-md-12 col-lg-8">
                                                <input type="number" name="discount_price" value="{{$listing->discount_price}}" placeholder="{{get_phrase('$ 51,543')}}" class="form-control eForm-control2" id="inputFullName">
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
                                            <input type="radio" name="status" value="1" class="form-check-input dl-radio" id="visible" {{$listing->status == 1 ? "checked" : "checked"}}><label for="visible" class="form-check-label">{{get_phrase('Visible')}}</label>
                                          </div>
                                        </div>
                                        <div class="gender-item">
                                          <div class="form-check">
                                            <input type="radio" name="status" value="0" class="form-check-input dl-radio" id="hidden" {{$listing->status == 0 ? "checked" : ""}}><label for="hidden" class="form-check-label">{{get_phrase('Hidden')}}</label>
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
                                            <input type="radio" name="condition" class="form-check-input dl-radio" value="new" id="new" {{$listing->condition == 'new' ? "checked" : "checked"}}><label for="new" class="form-check-label">{{get_phrase('New')}}</label>
                                          </div>
                                        </div>
                                        <div class="gender-item">
                                          <div class="form-check">
                                            <input type="radio" name="condition" value="used" class="form-check-input dl-radio" id="used" {{$listing->condition == 'used' ? "checked" : ""}}><label for="used" class="form-check-label">{{get_phrase('Used')}}</label>
                                          </div>
                                        </div>
                                      </div>
                                    </div>
                                </div>

                                <div class="row justify-content-between align-items-center">
                                  <label for="inputFullName" class="col-sm-2 col-eForm-label">{{get_phrase('Latitude')}}*</label>
                                    <div class="col-sm-10 col-md-9 col-lg-10">
                                        <input type="text" name="latitude" id="latitude" value="{{$listing->latitude}}" placeholder="{{get_phrase('Provide Latitude')}}" class="form-control eForm-control2" id="inputFullName">
                                    </div>
                                </div>
                                <div class="row justify-content-between align-items-center">
                                  <label for="inputFullName" class="col-sm-2 col-eForm-label">{{get_phrase('Longitude')}}*</label>
                                    <div class="col-sm-10 col-md-9 col-lg-10">
                                        <input type="text" name="longitude" id="longitude" value="{{$listing->longitude}}" placeholder="{{get_phrase('Provide Longitude')}}" class="form-control eForm-control2" id="inputFullName">
                                    </div>
                                </div>
                                <div class="row justify-content-between align-items-start">
                                  <label for="inputTextarea" class="col-sm-2 col-eForm-label">{{get_phrase('Location')}}*</label>
                                  <div class="col-sm-10 col-md-9 col-lg-10">
                                    <link rel="stylesheet" href="{{asset('assets/css/leaflet.css')}}">
                                    <script src="{{asset('assets/js/leaflet.js')}}"></script>
                                    <div id="map" class="rounded"></div>
                                  </div>
                                </div>
                            </div>
                          </div>
                          
                          <a href="#top" class="eBtn basic-to-feature float-right mt-40"> {{get_phrase('Next')}} <i class="fa-solid fa-arrow-right-long"></i></a>
                        </div>
                        <div class="tab-pane fade show {{session('param') == 'feature'?'active':''}}" id="feature-tab-pane" role="tabpanel" aria-labelledby="feature-tab" tabindex="0">
                           <div class="dl_column_item">
                            <!-- Modal Head -->
                               <div class="ct-modal-head">
                                  <button type="button" class="eBtn" onclick="show_ajax_modal('{{route('add-feature',['id'=>$listing->id])}}','{{get_phrase('Add Feature')}}')"> {{get_phrase('Add Feature')}} </button>
                               </div>
                               <!-- Feature Body -->
                                <div class="ct-feature-entry">
                                  <div class="accordion" id="accordionExample">
                                    @foreach ($features as $key => $feature)    
                                      <div class="accordion-item border-0">
                                        <h2 class="accordion-header mb-0">
                                          <button class="accordion-button {{session('param2') == 'collapse'.$feature->id || !session('param2') && $key == 0 ? '':'collapsed'}}" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{$feature->id}}" aria-expanded="true" aria-controls="collapse{{$key}}">
                                            <p>{{$feature->feature}}</p>
                                          </button>
                                        </h2>
                                        <div class="accor-icon">
                                          <ul>
                                            <li>
                                              <a href="javascript:void(0);" class="color-e" onclick="show_ajax_modal('{{route('edit-feature',['id'=>$feature->id])}}','{{get_phrase('Update Feature')}}')">
                                              <i class="fa-solid fa-pen"></i></a>
                                            </li>
                                            <li>
                                              <a href="javascript:void(0);" class="color-d" onclick="ajax_delete_modal('{{route('delete-feature',['id'=>$feature->id,'param1'=>'delete'])}}')"><i class="fa-solid fa-trash"></i></a>
                                            </li>
                                            <li>
                                              <a href="javascript:void(0);" class="color-p" onclick="show_ajax_modal('{{route('sub-feature',['id'=>$feature->id, 'listing_id'=>$listing->id])}}','{{get_phrase('Add Sub Feature')}}')"><i class="fa-solid fa-plus"></i></a>
                                            </li>
                                          </ul>
                                        </div>

                                        <div id="collapse{{$feature->id}}" class="accordion-collapse collapse {{!session('param2') && $key == 0 ? 'show':''}} {{(session('param2') == 'collapse'.$feature->id)?'show':''}}" data-bs-parent="#accordionExample">
                                          <div class="accordion-body">
                                            @php
                                                $sub_feature = App\Models\Listing_feature::where('feature_id', $feature->id);
                                            @endphp
                                            @foreach ($sub_feature->get() as $item)    
                                            <div class="accor-bFeature mb-2">
                                              <div class="ac-items mb-20" id="ac-items">
                                                <input type="text" readonly id="sub-delete" value="{{$item->feature}}" class="form-control eForm-control2" id="inputFullName">
                                                  <label for="#sub-delete" class="form-label" onclick="ajax_delete_modal('{{route('delete-feature',['id'=>$item->id,'param1'=>'delete'])}}')"><i class="fa-solid fa-trash"></i></label>
                                              </div>
                                            </div>
                                            @endforeach
                                            
                                          </div>
                                        </div>
                                      </div>
                                    @endforeach
              
                                  </div>
                                </div>
                               <!-- Feature Body -->
                               <a href="#top" class="eBtn float-right feature-to-contact mt-20"> {{get_phrase('Next')}} <i class="fa-solid fa-arrow-right-long"></i></a>
                           </div>
                        </div>
                        <div class="tab-pane fade show {{session('param') == 'specification'?'active':''}}" id="contact-tab-pane" role="tabpanel" aria-labelledby="contact-tab" tabindex="0">
                          <div class="dl_column_item">
                            <!-- Modal Head -->
                               <div class="ct-modal-head">
                                  <button type="button" class="eBtn" onclick="show_ajax_modal('{{route('add-specification',['id'=>$listing->id])}}','{{get_phrase('Add Specification')}}')"> {{get_phrase('Add Specification')}} </button>
                               </div>
                               <!-- Specification Body -->
                                <div class="ct-feature-entry">
                                  <div class="accordion" id="saccordionExample">
                                    @foreach ($specifications as $key => $specification)
                                    <div class="accordion-item border-0">
                                      <h2 class="accordion-header mb-0">
                                        <button class="accordion-button {{session('param3') == 'scollapse'.$specification->id || !session('param3') && $key == 0 ? '':'collapsed'}}" type="button" data-bs-toggle="collapse" data-bs-target="#scollapse{{$specification->id}}" aria-expanded="true" aria-controls="scollapse{{$specification->id}}">
                                          <p>{{$specification->specification}}</p>
                                        </button>
                                      </h2>

                                      <div class="accor-icon">
                                        <ul>
                                          <li>
                                            <a href="javascript:void(0);" class="color-e" onclick="show_ajax_modal('{{route('edit-specification',['id'=>$specification->id])}}','{{get_phrase('Update Specification')}}')"><i class="fa-solid fa-pen"></i></a>
                                          </li>
                                          <li>
                                            <a href="javascript:void(0);" class="color-d" onclick="ajax_delete_modal('{{route('delete-specification',['id'=>$specification->id,'param1'=>'delete'])}}')"><i class="fa-solid fa-trash"></i></a>
                                          </li>
                                          <li>
                                            <a href="javascript:void(0)" class="color-p" onclick="show_ajax_modal('{{route('sub-specification',['id'=>$specification->id, 'listing_id'=>$listing->id])}}','{{get_phrase('Add Sub Specification')}}')"><i class="fa-solid fa-plus"></i> </a>
                                          </li>
                                        </ul>
                                      </div>

                                      <div id="scollapse{{$specification->id}}" class="accordion-collapse collapse {{!session('param3') && $key == 0 ? 'show':''}} {{(session('param3') == 'scollapse'.$specification->id)?'show':''}}" data-bs-parent="#saccordionExample">
                                        <div class="accordion-body">
                                          @php
                                            $sub_specification = App\Models\Listing_specification::where('specification_id', $specification->id);
                                          @endphp
                                          @foreach ($sub_specification->get() as $sub_item)  
                                          <div class="accor-bFeature">
                                              <div class=" ac-items mb-20 specification" id="ac-items">
                                                  <div class="specification-item mb-3">
                                                    @foreach (json_decode($sub_item->specification) as $item)    
                                                      <input type="text" id="inputContainer" placeholder="{{$item}}" readonly class="form-control eForm-control2">
                                                    @endforeach
                                                  </div>
                                                  <label for="#sub-delete" class="form-label" onclick="ajax_delete_modal('{{route('delete-specification',['id'=>$sub_item->id,'param1'=>'delete'])}}')"><i class="fa-solid fa-trash"></i></label>
                                              </div>
                                          </div>
                                          @endforeach
                                        </div>
                                      </div>
                                    </div>
                                    @endforeach              
                                  </div>
                                </div>
                               <!-- Specification Body -->
                               <a href="#top" class="eBtn float-right contact-to-seo mt-20"> {{get_phrase('Next')}} <i class="fa-solid fa-arrow-right-long"></i></a>
                           </div>
                        </div>
                        <div class="tab-pane fade" id="seo-tab-pane" role="tabpanel" aria-labelledby="seo-tab" tabindex="0">
                          <!-- Basic Info -->
                          <div class="dl_column_item  pt-22">
                            <!-- Form -->
                              <div class="dl_column_form d-flex flex-column rg-22">
                                  <div class="row justify-content-between align-items-center">
                                    <label for="inputFullName" class="col-sm-2 col-eForm-label">{{get_phrase('Meta Title')}}</label>
                                      <div class="col-sm-10 col-md-9 col-lg-10">
                                          <input type="text" name="meta_title" value="{{old('meta_title')??$listing->meta_title}}" placeholder="{{get_phrase('Meta Title')}}" class="form-control eForm-control2" id="inputFullName">
                                      </div>
                                  </div>
                                  <div class="row justify-content-between align-items-center">
                                      <label for="inputEmail" class="col-sm-2 col-eForm-label">{{get_phrase('Meta Keywords')}}</label>
                                      <div class="col-sm-10 col-md-9 col-lg-10">
                                          <input type="text" name="meta_keyword" value="{{old('meta_keyword')??$listing->meta_keyword}}" placeholder="{{get_phrase('new car, AWD, 2023')}}" class="form-control eForm-control2" id="inputEmail">
                                      </div>
                                  </div>
                                  <div class="row justify-content-between align-items-start">
                                      <label for="inputTextarea" class="col-sm-2 col-eForm-label">{{get_phrase('Meta Description')}}</label>
                                      <div class="col-sm-10 col-md-9 col-lg-10">
                                      <textarea class="form-control eForm-control2" name="meta_description" id="inputTextarea" placeholder="{{get_phrase('Write here')}}">{{old('meta_description')??$listing->meta_description}}</textarea>
                                      </div>
                                  </div>
                                  <div class="row justify-content-between align-items-center">
                                    <label for="inputFullName" class="col-sm-2 col-eForm-label">{{get_phrase('Og Title')}}</label>
                                      <div class="col-sm-10 col-md-9 col-lg-10">
                                          <input type="text" name="og_title" value="{{old('og_title')??$listing->og_title}}" placeholder="{{get_phrase('2023 C300e AMG Line Night Ed Premium Plus')}}" class="form-control eForm-control2" id="inputFullName">
                                      </div>
                                  </div>
                                  <div class="row justify-content-between align-items-center">
                                    <label for="inputFullName" class="col-sm-2 col-eForm-label">{{get_phrase('Canonical Url')}}</label>
                                      <div class="col-sm-10 col-md-9 col-lg-10">
                                          <input type="text" name="canonical_url" value="{{old('canonical_url')??$listing->canonical_url}}" placeholder="{{get_phrase('demo.creativeitem.com/carsell/agent/newcars/listing/edit/16')}}" class="form-control eForm-control2" id="inputFullName">
                                      </div>
                                  </div>
                                  <div class="row justify-content-between align-items-start">
                                    <label for="inputTextarea" class="col-sm-2 col-eForm-label">{{get_phrase('Og Description')}}</label>
                                    <div class="col-sm-10 col-md-9 col-lg-10">
                                    <textarea class="form-control eForm-control2" name="og_description" id="inputTextarea" placeholder="{{get_phrase('Write here')}}">{{old('og_description')??$listing->og_description}}</textarea>
                                    </div>
                                </div>
                               
                                <div class="row justify-content-between align-items-center">
                                  <label for="inputFullName" class="col-sm-2 col-eForm-label">{{get_phrase('Json Id')}}</label>
                                    <div class="col-sm-10 col-md-9 col-lg-10">
                                        <input type="text" name="json_id" value="{{old('json_id')??$listing->json_id}}" placeholder="{{get_phrase("<script src='https://cdn.jsdelivr.net/npm/json ld'></script>")}}" class="form-control eForm-control2" id="inputFullName">
                                    </div>
                                </div>
                                <div class="row justify-content-between align-items-start">
                                  <label class="col-sm-2 col-eForm-label">{{get_phrase('Og Image')}}</label>
                                  <div class="col-sm-6"><input class="form-control form-control-lg" id="formFileSm" type="file" name="og_image"></div>
                                  <div class="col-sm-4">
                                    <img src="{{asset('storage/og_image/'.$listing->og_image)}}" width="100px" class="rounded" alt="">
                                  </div>
                                  </div>
                              </div>
                            </div>
                              <a href="#top" class="eBtn seo-to-media float-right mt-40"> {{get_phrase('Next')}} <i class="fa-solid fa-arrow-right-long"></i></a>
                        </div>
                        <div class="tab-pane fade" id="media-tab-pane" role="tabpanel" aria-labelledby="media-tab" tabindex="0">
                          <div class="media">
                           <div class="row justify-content-between">
                             <div class="col-sm-2 pe-0">
                               <p class="col-eForm-label media-pt-28">
                                 {{get_phrase('Property Photo')}}
                               </p>
                             </div>
                             <div class="col-sm-10">
                                <ul class="previous-media" id="car-listing-images">
                                  @if(isset($listing->car_image))
                                  @foreach (json_decode($listing->car_image) as $image)    
                                  <li class="uploaded-image">
                                    <img src="{{asset('storage/listing_image/'.$image)}}"
                                      alt="" />
                                    <button type="button" onclick="listing_image_delete('{{ route('listing-image-delete',['id'=>$listing->id,'image'=>$image]) }}')" class="pre-delete-image">
                                      <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                  </li>
                                  @endforeach
                                  @endif
                               </ul>
                             </div>
                           </div>

                           <div class="row justify-content-between">
                             <div class="col-sm-2 pe-0">
                               <p class="col-eForm-label media-pt-28">
                                 {{get_phrase('Upload Photo')}}
                               </p>
                             </div>
                             <div class="col-sm-10">
                               <div class="dl-photoUploader">
                                 <div class="input-images">
                                    <label for="listing-image">
                                      <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M5.38948 7.98403H4.45648C2.42148 7.98403 0.771484 9.63403 0.771484 11.669L0.771484 16.544C0.771484 18.578 2.42148 20.228 4.45648 20.228H15.5865C17.6215 20.228 19.2715 18.578 19.2715 16.544V11.659C19.2715 9.63003 17.6265 7.98403 15.5975 7.98403L14.6545 7.98403" stroke="#9194A0" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M10.0215 1.19044V13.2314" stroke="#9194A0" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M7.10645 4.11865L10.0214 1.19065L12.9374 4.11865" stroke="#9194A0" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                      </svg>
                                     <p>{{get_phrase('Click to upload SVG, PNG, JPG or GIF ( max. 500 x 700px)')}}</p>
                                    </label>
                                    <input type="file" id="listing-image" accept="image/*" name="car_image[]" class="d-none" multiple>
                                 </div>
                               </div>
                               <ul class="previous-media mt-2" id="listing-image-preview"></ul>
                               
                             </div>
                           </div>
                           <div class="row justify-content-between mt-5">
                            <ul class="video_control d-flex mb-3">
                              <li class="link">
                                  <div class="form-check">
                                      <input class="form-check-input me-1" type="radio" name="flexRadioDefault" value="link" id="flexRadioDefault2" {{$listing->video_link?'checked':''}}>
                                      <label class="form-check-label me-3" for="flexRadioDefault2">
                                          {{get_phrase('Choose video link')}}
                                      </label>
                                  </div>
                              </li>
                              <li>{{get_phrase('---OR---')}}</li>
                              <li class="file">
                                  <div class="form-check">
                                      <input class="form-check-input me-1" type="radio" name="flexRadioDefault" value="file" {{$listing->video_link?'':'checked'}} id="flexRadioDefault1"  >
                                      <label class="form-check-label me-3" for="flexRadioDefault1"> {{get_phrase('Choose video file')}}
                                      </label>
                                  </div>
                              </li>
                            </ul>
                           </div>
                                <div class="video-link {{$listing->video_link?'':'d-none'}}">
                                  <div class="row justify-content-between">
                                    <div class=" mb-20">
                                        <div class="row justify-content-between">
                                            <div class="col-sm-2 pt-10">
                                                <label for="singleVideoLink" class="col-eForm-label">{{get_phrase('Video Link')}}</label>
                                            </div>
                                            <div class="col-sm-10">
                                                <div class="oneVideo-link">
                                                <input type="text" id="singleVideoLink" name="video_link" value="{{$listing->video_link}}" class="form-control eForm-control2"  placeholder="{{get_phrase('https://youtube.com')}}" />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                  </div>
                                </div>
                                <div class="video-file {{$listing->video_link?'d-none':''}}">
                                  <div class="row justify-content-between">
                                    <div class="col-sm-2 pe-0">
                                      <p class="col-eForm-label media-pt-28">
                                        {{get_phrase('Car Video')}}
                                      </p>
                                    </div>
                                    <div class="col-sm-10">
                                      <video autoplay="" muted="" src="{{ asset('storage/promo_video/' . $listing->video_file) }}" width="100px" class="rounded"></video>
                                    </div>
                                  </div>

                                  <div class="row justify-content-between">
                                    <div class="col-sm-2 pe-0">
                                      <p class="col-eForm-label media-pt-28">
                                        {{get_phrase('Upload Video')}}
                                      </p>
                                    </div>
                                    <div class="col-sm-10">
                                      <div class="dl-photoUploader">
                                        <div class="input-images">
                                           <label for="file">
                                             <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                               <path d="M5.38948 7.98403H4.45648C2.42148 7.98403 0.771484 9.63403 0.771484 11.669L0.771484 16.544C0.771484 18.578 2.42148 20.228 4.45648 20.228H15.5865C17.6215 20.228 19.2715 18.578 19.2715 16.544V11.659C19.2715 9.63003 17.6265 7.98403 15.5975 7.98403L14.6545 7.98403" stroke="#9194A0" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                               <path d="M10.0215 1.19044V13.2314" stroke="#9194A0" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                               <path d="M7.10645 4.11865L10.0214 1.19065L12.9374 4.11865" stroke="#9194A0" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                             </svg>
                                            <p>{{get_phrase('Click to upload promo video')}}</p>
                                           </label>
                                           <input type="file" id="file" name="video_file" accept="video/*" class="d-none">
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                          </div>
                            <a href="javascript:void(0);" class="eBtn float-right media-to-address mt-40"> {{get_phrase('Next')}} <i class="fa-solid fa-arrow-right-long"></i></a>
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
                                            <option value="{{$item->id}}" {{$listing->country == $item->id ? 'selected':''}}>{{$item->name}}</option>
                                          @endforeach
                                        </select>
                                    </div>
                                  </div>
                                  <div class="row justify-content-between align-items-center">
                                    <label for="inputTextarea" class="col-lg-2 col-eForm-label">{{get_phrase('State')}}*</label>
                                    <div class="col-sm-10 col-md-9 col-lg-10">
                                      @php
                                          $state = App\Models\State::where('id', $listing->state)->first();
                                      @endphp
                                        <select name="state" id="state" class="form-control">
                                          <option value="{{$state->id}}">{{$state->title}}</option>
                                        </select>
                                    </div>
                                  </div>
                                  <div class="row justify-content-between align-items-center">
                                    <label for="inputTextarea" class="col-lg-2 col-eForm-label">{{get_phrase('City')}}*</label>
                                    <div class="col-sm-10 col-md-9 col-lg-10">
                                      @php
                                          $city = App\Models\City::where('id', $listing->city)->first();
                                      @endphp
                                        <select name="city" id="city" class="form-control p-2">
                                          <option value="{{$city->id}}">{{$city->title}}</option>
                                        </select>
                                    </div>
                                  </div>
                                  <div class="row justify-content-between align-items-center">
                                    <label for="inputFullName" class="col-sm-2 col-eForm-label">{{get_phrase('Area')}}*</label>
                                      <div class="col-sm-10 col-md-9 col-lg-10">
                                          <input type="text" name="area" value="{{old('area')??$listing->area}}" placeholder="{{get_phrase('Write an area')}}" class="form-control eForm-control2" id="inputFullName">
                                      </div>
                                  </div>
                                  <div class="row justify-content-between align-items-start">
                                      <label for="inputTextarea" class="col-sm-2 col-eForm-label">{{get_phrase('Address')}}*</label>
                                      <div class="col-sm-10 col-md-9 col-lg-10 h-auto">
                                      <textarea class="form-control eForm-control2" name="address" id="inputTextarea" placeholder="Write here">{{old('address')??$listing->address}}</textarea>
                                      </div>
                                  </div>
                                  <div class="row justify-content-between align-items-center">
                                    <label for="inputFullName" class="col-sm-2 col-eForm-label">{{get_phrase('Postal Code')}}*</label>
                                      <div class="col-sm-10 col-md-9 col-lg-10">
                                          <input type="text" name="postal_code" value="{{old('postal_code')??$listing->postal_code}}" placeholder="{{get_phrase('Write a Postal Code')}}" class="form-control eForm-control2" id="inputFullName">
                                      </div>
                                  </div>
                                </div>
                              </div>
                              <button type="submit" class="eBtn border-0 address-to-media float-right mt-40"> {{get_phrase('Update')}} </button>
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

    $('#listing-image').on('change', function(e) {
        var files = e.target.files;
        $('#listing-image-preview').html('');
        for (var i = 0; i < files.length; i++) {
            var file = files[i];
            if (file.type.match('image.*')) {
                var reader = new FileReader();
                reader.readAsDataURL(file);
                reader.onload = function(e) {
                    $('#listing-image-preview').append('<li class="uploaded-image">\
                                   <img\
                                     src="'+e.target.result+'"\
                                     alt=""\
                                   />\
                                  </li>');
                };
            } else {
                console.error('File is not an image:', file.name);
            }
        }
    });

    $(".basic-to-feature").on('click', function(){
      $("#feature-tab").trigger('click');
    });
    $(".feature-to-contact").on('click', function(){
      $("#contact-tab").trigger('click');
    });
    $(".contact-to-seo").on('click', function(){
      $("#seo-tab").trigger('click');
    });
    $(".seo-to-media").on('click', function(){
      $("#media-tab").trigger('click');
    });
    $(".media-to-address").on('click', function(){
      $("#address-tab").trigger('click');
    });
    // Agent Panel Video link 
    $(".link").on('click', function() {
        $(".video-link").removeClass("hide");
        $(".video-link").removeClass("d-none");
        $(".video-file").addClass("hide");
        $(".video-file").addClass("d-none");
    });

    $(".file").on('click', function() {
        $(".video-file").removeClass("hide");
        $(".video-file").removeClass("d-none");
        $(".video-file").addClass("show");
        $(".video-link").addClass("hide");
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

    function listing_image_delete(url){
      $.ajax({
          url: url,
          success: function(response){
            $('#car-listing-images').load(location.href + ' #car-listing-images');
          }
      });
    }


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