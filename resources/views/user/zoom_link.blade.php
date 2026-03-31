@if ($page == 'agent')
<form action="{{route('zoom-link-post',['id'=>$id])}}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="form-group">
        <input type="text" name="link" value="{{$appointment->zoom_meeting_link}}"  class="form-control eForm-control2" id="inputFullName" required>
    </div>
    <div class="modal-footer">
      <button type="submit" class="eBtn">{{get_phrase('Save')}}</button>
    </div>
</form>
@elseif($page == 'view')
    @if($appointment->zoom_meeting_link)
        @php
            $schedule = App\Models\Schedule::where('id', $appointment->schedule_id)->first();
            $startTime = new DateTime($schedule->start_time);
            $endTime = new DateTime($schedule->end_time);
        @endphp
        <div class="text-center">
            <div class="row align-items-center justify-content-center py-3">
                <div class="col-sm-5">
                    <p class="text-start"><strong> {{get_phrase('Start Time')}} </strong> : {{$startTime->format("h:i A")}} </p>
                </div>
                <div class="col-sm-2">
                    {{get_phrase('--- to ---')}}
                </div>
                <div class="col-sm-5">
                    <p class="text-start"><strong> {{get_phrase('End Time')}} </strong> : {{$endTime->format("h:i A")}} </p>
                </div>
            </div>
            <a href="{{$appointment->zoom_meeting_link}}" target="_blank" class="eBtn text-center mt-3">{{get_phrase('Join Now')}}</a>
        </div>
    @else
    <div class="text-center">
        <p>{{get_phrase('No Meeting link Yet!')}}</p>
    </div>
    @endif
@endif