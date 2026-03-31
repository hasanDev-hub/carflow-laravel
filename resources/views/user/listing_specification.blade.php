@if($page == 'add')
<form action="{{route('create-specification')}}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="form-group">
        <input type="text" name="specification" placeholder="{{get_phrase('Enter your text')}}"  class="form-control eForm-control2" id="inputFullName" required>
        <input type="hidden" name="id" value="{{$id}}">
    </div>
    <div class="modal-footer">
        <button type="submit" class="eBtn">{{get_phrase('Save')}}</button>
    </div>
</form>
@elseif($page == 'update')
<form action="{{route('update-specification',['id'=>$specification_id])}}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="form-group">
        <input type="text" name="specification" value="{{$specification->specification}}" class="form-control eForm-control2" id="inputFullName" required>
    </div>
    <div class="modal-footer">
        <button type="submit" class="eBtn">{{get_phrase('Update')}}</button>
    </div>
</form>
@elseif($page == 'delete')
<div class="icon icon-confirm">
    <svg class="svg-inline--fa fa-exclamation" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="exclamation" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 128 512" data-fa-i2svg=""><path fill="currentColor" d="M96 64c0-17.7-14.3-32-32-32S32 46.3 32 64V320c0 17.7 14.3 32 32 32s32-14.3 32-32V64zM64 480c22.1 0 40-17.9 40-40s-17.9-40-40-40s-40 17.9-40 40s17.9 40 40 40z"></path></svg>
</div>
<p class="title">{{get_phrase('Are you sure?')}}</p>
<p class="focus-text">{{get_phrase("You won't able to revert this!")}}</p>
<div class="confirmBtn">
    <button type="button" class="eBtn eBtn-red" data-bs-dismiss="modal">{{get_phrase('Cancel')}}</button>
    <a type="button" href="{{route('delete-specification',['id'=>$delete_id,'param1'=>'delete'])}}" class="eBtn eBtn-green"> {{get_phrase('Yes')}} </a>
</div>
@elseif($page == 'sub_specification')
<form action="{{route('create-sub-specification',['id'=>$specification_id])}}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="form-group mb-3">
        <input type="text" name="title" placeholder="{{get_phrase('Enter your title')}}"  class="form-control eForm-control2" id="inputFullName" required>
    </div>
    <div class="form-group">
        <input type="text" name="value" placeholder="{{get_phrase('Enter your value')}}"  class="form-control eForm-control2" id="inputFullName" required>
    </div>
    <input type="hidden" name="listing_id" value="{{$listing_id}}">
    <div class="modal-footer">
        <button type="submit" class="eBtn">{{get_phrase('Save')}}</button>
    </div>
</form>
@endif