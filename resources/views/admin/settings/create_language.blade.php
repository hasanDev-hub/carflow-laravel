<!-- Start actor add from -->
<div class="modal-body">
  <form action="{{ route('store/language')}}" method="POST" enctype="multipart/form-data">
      @csrf
      <div class="mb-3">
          <div class="form-group">
              <label class="eForm-label"> {{get_phrase("Language Name")}} </label> <sup>*</sup>
              <input type="text" name="name" class="eForm-control form-control" placeholder="{{get_phrase('Ex: English')}}" required />
          </div>
      </div>
      <button type="submit" class="btn btn-primary py-2 px-4">{{ get_phrase('Save')}}</button>
  </form>
</div>
<!-- End actor add from -->