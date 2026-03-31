@extends('layouts.user')
@section('title', get_phrase('Contact List'))
@section('user_layout')

<div class="ct_col_main">
  <div class="d-flex justify-content-between">
      <h4 class="ct_title pb-1"> {{get_phrase('Contact List')}} </h4>
  </div>

  <div class="table-responsive scrol-control mt-3">
      <table class="table eTable eTable-2 my-listing">
          <!-- Table Head -->
          <thead>
              <tr>
                  <th scope="col">{{get_phrase('#')}}</th>
                  <th scope="col">{{get_phrase('Customer Name')}}</th>
                  <th scope="col">{{get_phrase('Message')}}</th>
                  <th scope="col">{{get_phrase('Action')}}</th>
              </tr>
          </thead>
          <tbody>
              @php
                  $i = 1;
              @endphp
              @foreach ($contact_lists as $contact_list)     
             
              <tr>
                <td>{{$i++}}</td>
                <td>{{App\Models\User::where('id', $contact_list->user_id)->first()->name;}}</td>
                <td>{{$contact_list->message}}</td>
                <td>
                    <div class="dropItem dropdown">
                        <button class="btn dropdown-toggle p-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            {{get_phrase('Action')}}
                          </button>
                          <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="javascript:void(0)" onclick="show_ajax_modal('{{route('contact-reply',['client_id'=>$contact_list->user_id])}}','{{get_phrase('Message Reply')}}')">{{get_phrase('Reply')}}</a></li>
                           
                            <li><a class="dropdown-item" onclick="ajax_delete_modal('{{route('remove-contact', ['id'=>$contact_list->id])}}')" href="javascript:void(0);">{{get_phrase('Remove contact')}}</a></li>
                          </ul>
                      </div>
                </td>
              </tr>
              @endforeach
          </tbody>
      </table>
      @if(!count($contact_lists))
          @include('admin.no_data_found')
      @endif
      {{$contact_lists->links()}}
  </div>

</div>
@endsection