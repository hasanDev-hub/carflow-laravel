@extends('layouts.user')
@section('title', get_phrase('My Listings'))
@section('user_layout')

<style>
  .dropdown-toggle {
    padding: 10px !important;
  }
</style>

<div class="ct_col_main">
    <h4 class="ct_title pb-1 mb-24">{{get_phrase('My Listings')}}</h4>
    <div class="row align-items-center border-bottom pb-3">
        <div class="col-lg-7">
          <form action="{{route('listing-filter')}}" method="get">
            <div class="ct-listing-left d-flex align-item-center">
                <!-- Single Entry -->
                <div class="single-entry">
                    <select name="brand" class="form-select nice-control">
                        <option value="all"> {{get_phrase('Brand')}} </option>
                        @foreach (App\Models\Listing_element::where('element_title','brand')->get() as $item) 
                          <option value="{{$item->id}}">{{$item->element_name}}</option>
                        @endforeach
                    </select>
                </div>
                <!-- Single Entry -->
                <div class="single-entry">
                    <select name="model" class="form-select nice-control">
                        <option value="all"> {{get_phrase('Model')}} </option>
                        @foreach (App\Models\Listing_element::where('element_title','model')->get() as $item)
                          <option value="{{$item->id}}">{{$item->element_name}}</option>
                        @endforeach
                    </select>
                </div>
                <!-- Single Entry -->
                <div class="single-entry">
                    <select name="visibility" class="form-select nice-control">
                      <option value="all">{{get_phrase('Visibility')}}</option>
                      <option value="1">{{get_phrase('Visible')}}</option>
                      <option value="0">{{get_phrase('Hidden')}}</option>
                    </select>
                </div>
                <!-- Single Entry -->
                <!-- Single Entry -->
                <div class="single-entry">
                    <button type="submit" class="eBtn border-0">{{get_phrase('filter')}}</button>
                </div>
                <!-- Single Entry -->
              </div>
            </form>
        </div>
        <div class="col-lg-5">
            <div class="ct-listing-right">
                <a href="{{route('create-listing')}}" class="eBtn"><svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M11 5.99976L1 5.99976" stroke="white" stroke-linecap="round"/>
                    <path d="M6.00033 11L6.00033 1" stroke="white" stroke-linecap="round"/>
                    </svg>
                    {{get_phrase('My Listing')}}</a>
            </div>
        </div>
    </div>
    <!-- Table -->
    <div class="table-responsive scrol-control">
      <table class="table eTable eTable-2 my-listing">
        <!-- Table Head -->
        <thead>
          <tr>
            <th scope="col">{{get_phrase('Image')}}</th>
            <th scope="col">{{get_phrase('Brand')}}</th>
            <th scope="col">{{get_phrase('Year')}}</th>
            <th scope="col">{{get_phrase('Condition')}}</th>
            <th scope="col">{{get_phrase('Price')}}</th>
            <th scope="col">{{get_phrase('Status')}}</th>
            <th scope="col">{{get_phrase('Action')}}</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($listings as $listing)    
            <tr>
              <td>
                <div class="dl_thumb_img">
                  @php
                  if($listing->car_image){
                    if(count(json_decode($listing->car_image)) > 0){
                      $listing_image = $listing->car_image?json_decode($listing->car_image)[0]:'';
                    }else{
                      $listing_image = '';
                    }
                  }else{
                    $listing_image = $listing->car_image?json_decode($listing->car_image)[0]:'';
                  }
                  @endphp
                  <a href="{{route('listing-details',['id'=>$listing->id,'slug'=>slugify($listing->title)])}}">
                    <img class="img-fluid" src="{{get_image('storage/listing_image/'.$listing_image)}}" width="100px">
                  </a>
                </div>
              </td>
              <td>
                <div class="dl_property_id">
                  <p>{{App\Models\Listing_element::where('id', $listing->brand)->first()->element_name;}}</p>
                </div>
              </td>
              <td>
                <div class="dl_property_price">
                  <p>{{$listing->year}}</p>
                </div>
              </td>
              <td>
                <div class="dl_property_type">
                  <p>{{ucwords($listing->condition)}}</p>
                </div>
              </td>
              <td>
                <div class="dl_property_price">
                  <p>{{currency($listing->price)}}</p>
                </div>
              </td>
              <td>
                <div class="dl_property_status">
                  @if ($listing->status == 0)    
                    <button type="button" class="status_pending text-dark">{{get_phrase('Hidden')}}</button>
                  @else
                    <button type="button" class="status_visible">{{get_phrase('Visible')}}</button>
                  @endif
                </div>
              </td>
              <td>
                <div class="dropItem dropdown">
                  <button class="btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                      {{get_phrase('Action')}}
                    </button>
                    <ul class="dropdown-menu">
                      <li><a class="dropdown-item" href="{{route('edit-listing',['id'=>$listing->id])}}">{{get_phrase('Edit Listing')}}</a></li>
                      @if($listing->status == 0)
                        <li><a class="dropdown-item" href="{{route('listing-active',['id'=>$listing->id,'action'=>'active'])}}">{{get_phrase('Visible Listing')}}</a></li>
                      @else
                        <li><a class="dropdown-item" href="{{route('listing-active',['id'=>$listing->id,'action'=>'hide'])}}">{{get_phrase('Hide Listing')}}</a></li>
                      @endif
                      <li><a class="dropdown-item" onclick="ajax_delete_modal('{{route('remove-listing',['id'=>$listing->id])}}')" href="javascript:void(0);">{{get_phrase('Remove Listing')}}</a></li>
                    </ul>
                  
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
        
      </table>
      @if(!count($listings))
        @include('admin.no_data_found')
      @endif
      {{$listings->links()}}
    </div>
</div>

@endsection