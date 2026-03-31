<style>
.weekly-schedule .form-check {
    padding-right: 20px;
    padding-bottom: 15px;
}
.weekly-schedule {
    margin-top: 10px;
}
</style>
<form action="{{route('schedule-post')}}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="form-group">
        <label for="start_time" class="form-label"> {{get_phrase('Start Time')}} </label>
        <input type="datetime-local" id="start_time" class="form-control" name="start_time" required>
    </div>
    <div class="form-group mt-2">
        <label for="end_time" class="form-label"> {{get_phrase('End Time')}} </label>
        <input type="datetime-local" id="end_time" class="form-control" name="end_time" required>
    </div>
    <div class="form-group my-2">
        <label for="end_time" class="form-label"> {{get_phrase('Weekly Schedule')}} </label>
        <div class="d-flex flex-wrap weekly-schedule">
            <div class="form-check ">
                <input class="form-check-input" name="days[]" type="checkbox" value="sunday" id="sunday" @checked(true)>
                <label class="form-check-label" for="sunday">
                    {{get_phrase('Sunday')}}
                </label>
            </div>
            <div class="form-check ">
                <input class="form-check-input" name="days[]" type="checkbox" value="monday" id="monday">
                <label class="form-check-label" for="monday">
                    {{get_phrase('Monday')}}
                </label>
            </div>
            <div class="form-check ">
                <input class="form-check-input" name="days[]" type="checkbox" value="tuesday" id="tuesday">
                <label class="form-check-label" for="tuesday">
                    {{get_phrase('Tuesday')}}
                </label>
            </div>
            <div class="form-check ">
                <input class="form-check-input" name="days[]" type="checkbox" value="wednesday" id="wednesday">
                <label class="form-check-label" for="wednesday">
                    {{get_phrase('Wednesday')}}
                </label>
            </div>
            <div class="form-check ">
                <input class="form-check-input" name="days[]" type="checkbox" value="thrsday" id="thursday">
                <label class="form-check-label" for="thursday">
                    {{get_phrase('Thursday')}}
                </label>
            </div>
            <div class="form-check ">
                <input class="form-check-input" name="days[]" type="checkbox" value="friday" id="friday">
                <label class="form-check-label" for="friday">
                    {{get_phrase('Friday')}}
                </label>
            </div>
            <div class="form-check ">
                <input class="form-check-input" name="days[]" type="checkbox" value="saturday" id="saturday">
                <label class="form-check-label" for="saturday">
                    {{get_phrase('Saturday')}}
                </label>
            </div>
        </div>
    </div>
    <div class="form-group mt-2">
        <label for="note" class="form-label"> {{get_phrase('Note')}} </label>
        <textarea type="text" class="form-control" name="note" id="note" rows="1" cols="10" placeholder="{{get_phrase('Write your Note')}}"></textarea>
    </div>
    <div class="form-group mt-2">
        <label for="status" class="form-label"> {{get_phrase('Status')}} </label>
        <select name="status" id="status" class="form-control">
            <option value="active"> {{get_phrase('Active')}} </option>
            <option value="deactivate"> {{get_phrase('Deactive')}} </option>
        </select>
    </div>
    <div class="form-group">
        <button type="submit" class="btn btn-primary mt-3"> {{get_phrase('Create')}} </button>
    </div>
</form>