<form action="{{route('post-update-element',['id'=>$details->id, 'param1'=>$details->element_title])}}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="form-row mt-4">
        <div class="fpb-7">
            <label for="interior_color" class="eForm-label">{{get_phrase('Element value')}}</label>
            <input type="text" class="form-control eForm-control" id="interior_color" name="element_name" value="{{$details->element_name}}" required />
        </div>
    </div>
    <div class="fpb-7 pt-2">
        <button class="btn-form" type="submit">{{ get_phrase('Update') }}</button>
    </div>
</form>