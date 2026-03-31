<form action="{{route('update-review',['id'=>$review->id])}}" method="post" enctype="multipart/form-data">
    @csrf
  <div class="row mb-3">
    <input type="hidden" name="user_id" value="{{$review->user_id}}">
    <input type="hidden" name="review_id" value="{{$review->review_id}}">
    <input type="hidden" name="agent_id" value="{{$review->agent_id}}">
      <div class="col-12 mb-20 {{$star == 0?"d-none":''}}">
          <label for="" class="form-label eForm-label"> {{get_phrase('Ratings')}} </label>
            <select class="form-control p-2" name="rating">
              <option value="0" {{$star == 0?'selected':''}}> {{get_phrase('Select rating')}} </option>
              <option value="1" {{$star == 1?'selected':''}}> {{get_phrase('1 Star')}} </option>
              <option value="2" {{$star == 2?'selected':''}}> {{get_phrase('2 Stars')}} </option>
              <option value="3" {{$star == 3?'selected':''}}> {{get_phrase('3 Stars')}} </option>
              <option value="4" {{$star == 4?'selected':''}}> {{get_phrase('4 Stars')}} </option>
              <option value="5" {{$star == 5?'selected':''}}> {{get_phrase('5 Stars')}} </option>
            </select>
      </div>
      <div class="col-12">
          <label for="" class="form-label eForm-label">{{get_phrase('Details')}}</label>
          <textarea class="form-control eForm-control" id="inputTextarea" name="details" placeholder="{{get_phrase('Write you rating details')}}">{{$review->details}}</textarea>
      </div>
      
  </div>
  <button type="submit" class="eBtn"> {{get_phrase('Submit')}} </button>
  
      
  </form>