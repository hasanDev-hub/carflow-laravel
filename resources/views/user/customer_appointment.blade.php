@extends('layouts.user')
@section('title', get_phrase('Appointment'))
@section('user_layout')

<div class="ct_col_main">
    <h4 class="ct_title pb-24"> {{get_phrase('Appoinments')}} </h4>
    <!-- Table -->
    <div class="table-responsive">
      <table class="table eTable eTable-2">
        <!-- Table Head -->
        <thead>
          <tr>
            <th scope="col"> {{get_phrase('Time')}} </th>
            <th scope="col"> {{get_phrase('Agent')}} </th>
            <th scope="col"> {{get_phrase('Car Details')}} </th>
            <th scope="col"> {{get_phrase('Days')}} </th>
            <th scope="col"> {{get_phrase('Address')}} </th>
          </tr>
        </thead>
          <tbody>
            @foreach ($appointments as $appointment)
            @php
                $startTime = new DateTime($appointment->date);
                $listing = App\Models\Listing::where('id', $appointment->listing_id)->first();
                $agent = App\Models\User::where('id', $appointment->agent_id)->first();
            @endphp  
            <tr>
              <td>
                <div class="dl_property_time d-flex flex-column g-8 align-items-center">
                  <p>{{$startTime->format("d M y")}}</p>
                  <span class="eBadge">{{$startTime->format("h:i A")}}</span>
                </div>
              </td>
              <td>
                <div class="dl_property_id">
                  <p> {{$agent->name}} </p>
                </div>
              </td>
              <td>
                <div class="dl_property_type d-flex flex-column align-items-center g-8">
                  <p>{{$listing->title}}</p>
                  <span class="eBadge">{{ucwords($listing->condition)}}</span>
                </div>
              </td>
              <td>
                <div class="text-center">
                  <p>{{ucwords($appointment->day)}}</p>
                </div>
              </td>
              <td>
                <div class="tableIcons d-flex flex-wrap g-8">
                  <div class="tRemoveIcon" data-bs-toggle="modal" data-bs-target="#dlPhoneModal">
                    <a href="tel:{{$agent->phone}}" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="{{get_phrase('Phone Number')}}">
                      <svg class="svg-inline--fa fa-phone" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="phone" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg=""><path fill="currentColor" d="M164.9 24.6c-7.7-18.6-28-28.5-47.4-23.2l-88 24C12.1 30.2 0 46 0 64C0 311.4 200.6 512 448 512c18 0 33.8-12.1 38.6-29.5l24-88c5.3-19.4-4.6-39.7-23.2-47.4l-96-40c-16.3-6.8-35.2-2.1-46.3 11.6L304.7 368C234.3 334.7 177.3 277.7 144 207.3L193.3 167c13.7-11.2 18.4-30 11.6-46.3l-40-96z"></path></svg>
                    </a>
                  </div>
                  <div class="tRemoveIcon" data-bs-toggle="modal" data-bs-target="#dlEmailModal">
                    <a href="mailto:{{$agent->email}}" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="{{get_phrase('Email Address')}}">
                      <svg class="svg-inline--fa fa-envelope" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="envelope" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg=""><path fill="currentColor" d="M48 64C21.5 64 0 85.5 0 112c0 15.1 7.1 29.3 19.2 38.4L236.8 313.6c11.4 8.5 27 8.5 38.4 0L492.8 150.4c12.1-9.1 19.2-23.3 19.2-38.4c0-26.5-21.5-48-48-48H48zM0 176V384c0 35.3 28.7 64 64 64H448c35.3 0 64-28.7 64-64V176L294.4 339.2c-22.8 17.1-54 17.1-76.8 0L0 176z"></path></svg></a>
                  </div>
                  <div class="tRemoveIcon" data-bs-toggle="modal" data-bs-target="#confirmSweetAlerts">
                    <a href="{{route('listing-details',['id'=>$listing->id,'slug'=>slugify($listing->title)])}}"  data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="{{get_phrase('View listing')}}" target="_blank">
                      <svg width="12" height="14" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8.794 0C10.8533 0 12 1.18667 12 3.22V10.1067C12 12.1733 10.8533 13.3333 8.794 13.3333H3.20667C1.18 13.3333 0 12.1733 0 10.1067V3.22C0 1.18667 1.18 0 3.20667 0H8.794ZM3.38667 9.16C3.18667 9.14 2.99333 9.23333 2.88667 9.40667C2.78 9.57333 2.78 9.79333 2.88667 9.96667C2.99333 10.1333 3.18667 10.2333 3.38667 10.2067H8.61333C8.87933 10.18 9.08 9.95267 9.08 9.68667C9.08 9.41333 8.87933 9.18667 8.61333 9.16H3.38667ZM8.61333 6.11933H3.38667C3.09933 6.11933 2.86667 6.35333 2.86667 6.64C2.86667 6.92667 3.09933 7.16 3.38667 7.16H8.61333C8.9 7.16 9.13333 6.92667 9.13333 6.64C9.13333 6.35333 8.9 6.11933 8.61333 6.11933ZM5.37933 3.1H3.38667V3.10667C3.09933 3.10667 2.86667 3.34 2.86667 3.62667C2.86667 3.91333 3.09933 4.14667 3.38667 4.14667H5.37933C5.66667 4.14667 5.9 3.91333 5.9 3.61933C5.9 3.33333 5.66667 3.1 5.37933 3.1Z" fill="#909090"/>
                        </svg>
                      </a>
                  </div>
                  @if($appointment->type == 'zoom')
                  <div class="tRemoveIcon" data-bs-toggle="modal" data-bs-target="#delete">
                    <a href="javascript:void(0)" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="{{get_phrase('Join meeting')}}" onclick="show_ajax_modal('{{route('zoom-link',['id'=>$appointment->id,'page'=>'view'])}}','{{get_phrase('Zoom Link')}}')">
                      <svg class="svg-inline--fa fa-video" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="video" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" data-fa-i2svg=""><path fill="currentColor" d="M0 128C0 92.7 28.7 64 64 64H320c35.3 0 64 28.7 64 64V384c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V128zM559.1 99.8c10.4 5.6 16.9 16.4 16.9 28.2V384c0 11.8-6.5 22.6-16.9 28.2s-23 5-32.9-1.6l-96-64L416 337.1V320 192 174.9l14.2-9.5 96-64c9.8-6.5 22.4-7.2 32.9-1.6z"></path></svg>  
                    </a>
                  </div>
                  @endif
                  <div class="tRemoveIcon" data-bs-toggle="modal" data-bs-target="#delete">
                    <a href="jacascript:void()" onclick="ajax_delete_modal('{{route('delete-appointment',['id'=>$appointment->id])}}')">
                      <svg class="svg-inline--fa fa-trash-can" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="trash-can" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg=""><path fill="currentColor" d="M135.2 17.7C140.6 6.8 151.7 0 163.8 0H284.2c12.1 0 23.2 6.8 28.6 17.7L320 32h96c17.7 0 32 14.3 32 32s-14.3 32-32 32H32C14.3 96 0 81.7 0 64S14.3 32 32 32h96l7.2-14.3zM32 128H416V448c0 35.3-28.7 64-64 64H96c-35.3 0-64-28.7-64-64V128zm96 64c-8.8 0-16 7.2-16 16V432c0 8.8 7.2 16 16 16s16-7.2 16-16V208c0-8.8-7.2-16-16-16zm96 0c-8.8 0-16 7.2-16 16V432c0 8.8 7.2 16 16 16s16-7.2 16-16V208c0-8.8-7.2-16-16-16zm96 0c-8.8 0-16 7.2-16 16V432c0 8.8 7.2 16 16 16s16-7.2 16-16V208c0-8.8-7.2-16-16-16z"></path></svg></a>
                  </div>
                </div>
              </td>
            </tr>
            @endforeach
          </tbody>
      </table>
      @if(!count($appointments))
          @include('admin.no_data_found')
      @endif
      {{$appointments->links()}}
    </div>
</div>

@endsection