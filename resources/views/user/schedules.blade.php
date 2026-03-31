@extends('layouts.user')
@section('title', get_phrase('Schedules'))
@section('user_layout')

<div class="ct_col_main">
    <div class="d-flex justify-content-between">
        <h4 class="ct_title pb-1"> {{get_phrase('Appointment Schedules')}} </h4>
        <a href="javascript:void(0);" onclick="show_ajax_modal('{{route('create-schedule')}}', '{{get_phrase('Create Schedule')}}')" class="btn btn-primary"> {{get_phrase('Create Schedules')}} </a>
    </div>

    <div class="table-responsive scrol-control mt-3">
        <table class="table eTable eTable-2 my-listing">
            <!-- Table Head -->
            <thead>
                <tr>
                    <th scope="col">{{get_phrase('#')}}</th>
                    <th scope="col">{{get_phrase('Start Time')}}</th>
                    <th scope="col">{{get_phrase('End Time')}}</th>
                    <th scope="col">{{get_phrase('Note')}}</th>
                    <th scope="col">{{get_phrase('Status')}}</th>
                    <th scope="col">{{get_phrase('Action')}}</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $i = 1;
                @endphp
                @foreach ($schedules as $schedule)     
                @php
                    $startTime = new DateTime($schedule->start_time);
                    $endTime = new DateTime($schedule->end_time);
                @endphp
                <tr>
                    <td>{{$i++}}</td>
                    <td>
                        <p class="text-start"><strong> {{get_phrase('Date')}} </strong> : {{$startTime->format("d M y")}} </p>
                        <p class="text-start"><strong> {{get_phrase('Time')}} </strong> : {{$startTime->format("h:i A")}} </p>
                    </td>
                    <td>
                        <p class="text-start"><strong> {{get_phrase('Date')}} </strong> : {{$endTime->format("d M y")}} </p>
                        <p class="text-start"><strong> {{get_phrase('Time')}} </strong> : {{$endTime->format("h:i A")}} </p>
                    </td>
                    <td>{{$schedule->note}} </td>
                    <td>{{ucwords($schedule->status)}} </td>
                    <td>
                        <div class="dropItem dropdown">
                            <button class="btn dropdown-toggle p-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                {{get_phrase('Action')}}
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="javascript:void(0)" onclick="show_ajax_modal('{{route('edit-schedule',['id'=>$schedule->id])}}', '{{get_phrase('Update Schedule')}}')">{{get_phrase('Edit Schedule')}}</a></li>
                                <li><a class="dropdown-item" href="{{route('change-status',['id'=>$schedule->id])}}">{{get_phrase('Chnage status')}}</a></li>
                                <li><a class="dropdown-item" onclick="ajax_delete_modal('{{route('remove-schedule',['id'=>$schedule->id])}}')" href="javascript:void(0);">{{get_phrase('Remove Schedule')}}</a></li>
                            </ul>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @if(!count($schedules))
            @include('admin.no_data_found')
        @endif
        {{$schedules->links()}}
    </div>
</div>

@endsection