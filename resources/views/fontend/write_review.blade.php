<form action="{{route('post-rating')}}" method="post" enctype="multipart/form-data">
  @csrf
<div class="row mb-3">
  <input type="hidden" name="review_id" value="{{$review_id}}">
  <input type="hidden" name="agent_id" value="{{$agent_id}}">
    <div class="col-12 mb-20 {{$review_id != 0?"d-none":''}}">
        <label for="" class="form-label eForm-label"> {{get_phrase('Ratings')}} </label>
          <select class="form-control p-2" name="rating">
            <option value="0"> {{get_phrase('Select rating')}} </option>
            <option value="1"> {{get_phrase('1 Star')}} </option>
            <option value="2"> {{get_phrase('2 Stars')}} </option>
            <option value="3"> {{get_phrase('3 Stars')}} </option>
            <option value="4"> {{get_phrase('4 Stars')}} </option>
            <option value="5"> {{get_phrase('5 Stars')}} </option>
          </select>
    </div>
    <div class="col-12">
        <label for="" class="form-label eForm-label">{{get_phrase('Details')}}</label>
        <textarea class="form-control eForm-control" id="inputTextarea" name="details" placeholder="{{get_phrase('Write you rating details')}}"></textarea>
    </div>
    
</div>
<button type="submit" class="eBtn"> {{get_phrase('Submit')}} </button>

    
</form>