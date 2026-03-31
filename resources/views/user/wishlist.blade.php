@extends('layouts.user')
@section('title', get_phrase('Wishlist'))
@section('user_layout')

<style>
    .table-responsive {
    overflow-x: clip;
    -webkit-overflow-scrolling: touch;
}
</style>

<div class="ct_col_main">
    <h4 class="ct_title pb-1">Wishlist</h4>
    <!-- Table -->
    <div class="table-responsive">
        <table class="table eTable eTable-2 ctwishlist">
        <!-- Table Head -->
        <thead>
            <tr>
            <th scope="col">{{get_phrase('Image')}}</th>
            <th scope="col">{{get_phrase('Brand')}}</th>
            <th scope="col">{{get_phrase('Year')}}</th>
            <th scope="col">{{get_phrase('Condition')}}</th>
            <th scope="col">{{get_phrase('Price')}}</th>
            <th scope="col">{{get_phrase('Action')}}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($wishlists as $wishlist)     
            @php
                $listing = App\Models\Listing::where('id', $wishlist->listing_id)->first();
                $listing_image = $listing->car_image?json_decode($listing->car_image)[0]:''
            @endphp
            <tr>
                <td>
                    <div class="dl_thumb_img">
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
                    <a href="javascript:void(0)" class="tRemoveIcon" onclick="ajax_delete_modal('{{route('delete-wishlist',['id'=>$wishlist->id])}}')">
                    <span data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Delete Listing">
                        <svg class="svg-inline--fa fa-trash-can" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="trash-can" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg=""><path fill="currentColor" d="M135.2 17.7C140.6 6.8 151.7 0 163.8 0H284.2c12.1 0 23.2 6.8 28.6 17.7L320 32h96c17.7 0 32 14.3 32 32s-14.3 32-32 32H32C14.3 96 0 81.7 0 64S14.3 32 32 32h96l7.2-14.3zM32 128H416V448c0 35.3-28.7 64-64 64H96c-35.3 0-64-28.7-64-64V128zm96 64c-8.8 0-16 7.2-16 16V432c0 8.8 7.2 16 16 16s16-7.2 16-16V208c0-8.8-7.2-16-16-16zm96 0c-8.8 0-16 7.2-16 16V432c0 8.8 7.2 16 16 16s16-7.2 16-16V208c0-8.8-7.2-16-16-16zm96 0c-8.8 0-16 7.2-16 16V432c0 8.8 7.2 16 16 16s16-7.2 16-16V208c0-8.8-7.2-16-16-16z"></path></svg>
                    </span>
                    </a>
                </td>
            </tr>
            @endforeach
            
            

        </tbody>
    </table>
    @if(!count($wishlists))
        @include('admin.no_data_found')
    @endif
    {{$wishlists->links()}}
    </div>
</div>


@endsection