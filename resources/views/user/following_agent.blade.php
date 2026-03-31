@extends('layouts.user')
@section('title', get_phrase('Agents'))
@section('user_layout')

<div class="ct_col_main">
    <h4 class="ct_title pb-24"> {{get_phrase('Following Agent')}} </h4>
    <div class="row">
        <div class="table-responsive following">
            <table class="table eTable eTable-2 table-icon">
              <!-- Table Head -->
              <thead>
                <tr>
                  <th scope="col"> {{get_phrase('Name')}} </th>
                  <th scope="col"> {{get_phrase('Phone')}} </th>
                  <th scope="col"> {{get_phrase('Email')}} </th>
                  <th scope="col"></th>
                </tr>
              </thead>
              <tbody>
                @foreach ($agents as $agent)
                @php
                    $agent = App\Models\User::where('id', $agent->agent_id)->first();
                @endphp    
                <tr>
                  <td>
                    <div class="dl_Agent_profile d-flex align-items-center g-12">
                      <div class="dl_Agent_img">
                        <img class="img-fluid" src="{{get_image('storage/user/'.$agent->image)}}">
                      </div>
                      <div class="dl_Agent_name">
                        <h4>{{$agent->name}}</h4>
                      </div>
                    </div>
                  </td>
                  <td>
                    <div class="dl_Agent_info d-flex align-items-center g-12">
                      <div class="icon wh-40 d-flex justify-content-center align-items-center border-round">
                        <svg class="svg-inline--fa fa-address-book" aria-hidden="true" focusable="false" data-prefix="far" data-icon="address-book" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg=""><path fill="currentColor" d="M272 288h-64C163.8 288 128 323.8 128 368C128 376.8 135.2 384 144 384h192c8.836 0 16-7.164 16-16C352 323.8 316.2 288 272 288zM240 256c35.35 0 64-28.65 64-64s-28.65-64-64-64c-35.34 0-64 28.65-64 64S204.7 256 240 256zM496 320H480v96h16c8.836 0 16-7.164 16-16v-64C512 327.2 504.8 320 496 320zM496 64H480v96h16C504.8 160 512 152.8 512 144v-64C512 71.16 504.8 64 496 64zM496 192H480v96h16C504.8 288 512 280.8 512 272v-64C512 199.2 504.8 192 496 192zM384 0H96C60.65 0 32 28.65 32 64v384c0 35.35 28.65 64 64 64h288c35.35 0 64-28.65 64-64V64C448 28.65 419.3 0 384 0zM400 448c0 8.836-7.164 16-16 16H96c-8.836 0-16-7.164-16-16V64c0-8.838 7.164-16 16-16h288c8.836 0 16 7.162 16 16V448z"></path></svg>
                      </div>
                      <p>{{$agent->phone}}</p>
                    </div>
                  </td>
                  <td>
                    <div class="dl_Agent_info d-flex align-items-center g-12">
                      <div class="icon wh-40 d-flex justify-content-center align-items-center border-round">
                        <svg class="svg-inline--fa fa-envelope" aria-hidden="true" focusable="false" data-prefix="far" data-icon="envelope" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg=""><path fill="currentColor" d="M0 128C0 92.65 28.65 64 64 64H448C483.3 64 512 92.65 512 128V384C512 419.3 483.3 448 448 448H64C28.65 448 0 419.3 0 384V128zM48 128V150.1L220.5 291.7C241.1 308.7 270.9 308.7 291.5 291.7L464 150.1V127.1C464 119.2 456.8 111.1 448 111.1H64C55.16 111.1 48 119.2 48 127.1L48 128zM48 212.2V384C48 392.8 55.16 400 64 400H448C456.8 400 464 392.8 464 384V212.2L322 328.8C283.6 360.3 228.4 360.3 189.1 328.8L48 212.2z"></path></svg>
                      </div>
                      <p> {{$agent->email}} </p>
                    </div>
                  </td>
                  <td>
                    <div class="dl_property_btn d-flex g-16">
                      <a href="{{route('agent-details', ['id'=>$agent->id,'slug'=>slugify($agent->name)])}}" class="eBtn viewDetails-btn"> {{get_phrase('Details')}} </a>
                      <a href="{{route('follow-agent',['id'=>$agent->id])}}" class="eBtn unfollow-btn"> {{get_phrase('Unfollow')}} </a>
                    </div>
                  </td>
                </tr>
                @endforeach
              </tbody>
            </table>
            @if(!count($agents))
              @include('admin.no_data_found')
            @endif
            {{$agents->links()}}
        </div>
    </div>
</div>

@endsection