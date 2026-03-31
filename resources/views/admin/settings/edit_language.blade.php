<!-- Start actor add from -->
<div class="modal-body">
  <form action="{{route('update/language', ['name'=>$language->name])}}" method="POST" enctype="multipart/form-data">
      @csrf
      <div class="mb-3">
          <div class="form-group">
              <label class="eForm-label"> {{ get_phrase("Name")}} </label> <sup>*</sup>
              <input type="text" name="name" class="eForm-control form-control" value="{{ucwords($language->name)}}" required />
          </div>
      </div>
      <button type="submit" class="btn btn-primary py-2 px-4">{{ get_phrase('save')}}</button>
  </form>
</div>
<!-- End actor add from -->
