@extends('layouts.admin')
@section('title', get_phrase('Customer List'))
@section('admin_layout')
<div class="mainSection-title">
    <div class="row">
      <div class="col-12">
        <div
          class="d-flex justify-content-between align-items-center flex-wrap gr-15"
        >
          <div class="d-flex flex-column">
            <h4>{{ get_phrase('Customer') }}</h4>
            <ul class="d-flex align-items-center eBreadcrumb-2">
              <li><a href="javascript:void(0);">{{ get_phrase('Home') }}</a></li>
              <li><a href="javascript:void(0);">{{ get_phrase('Users') }}</a></li>
              <li><a href="javascript:void(0);">{{ get_phrase('Customer') }}</a></li>
            </ul>
          </div>
          <div class="export-btn-area">
            <a href="javascript:;" class="export_btn" onclick="rightModal('{{ route('admin.customer.open_modal') }}', 'Create Customer')">{{ get_phrase('Create Customer') }}</a>
          </div>
        </div>
      </div>
    </div>
</div>
<!-- Start Admin area -->
<div class="row">
  <div class="col-12">
    <div class="eSection-wrap-2">

      <div class="search-filter-area d-flex justify-content-md-between justify-content-center align-items-center flex-wrap gr-15">
        <form action="{{ route('admin.customer_list') }}">
          <div class="search-input d-flex justify-content-start align-items-center" >
            <span>
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16">
                <path
                  id="Search_icon"
                  data-name="Search icon"
                  d="M2,7A4.951,4.951,0,0,1,7,2a4.951,4.951,0,0,1,5,5,4.951,4.951,0,0,1-5,5A4.951,4.951,0,0,1,2,7Zm12.3,8.7a.99.99,0,0,0,1.4-1.4l-3.1-3.1A6.847,6.847,0,0,0,14,7,6.957,6.957,0,0,0,7,0,6.957,6.957,0,0,0,0,7a6.957,6.957,0,0,0,7,7,6.847,6.847,0,0,0,4.2-1.4Z"
                  fill="#797c8b"
                />
              </svg>
            </span>
            <input type="text" id="search" name="search" value="{{ $search }}" placeholder="Search user" class="form-control" />
          </div>
        </form>
        
      </div>

      @if(count($customers) > 0)
      <!-- Table -->
      <div class="table-responsive">
        <table class="table eTable eTable-2">
          <thead>
            <tr>
              <th scope="col">#</th>
              <th scope="col">{{ get_phrase('Name') }}</th>
              <th scope="col">{{ get_phrase('Email') }}</th>
              <th scope="col">{{ get_phrase('User Info') }}</th>
              <th scope="col">{{ get_phrase('Oprions') }}</th>
            </tr>
          </thead>
          <tbody>
              @foreach($customers as $customer)

                <tr>
                  <th scope="row">
                    <p class="row-number">{{ $loop->index + 1 }}</p>
                  </th>
                  <td>
                    <div class="dAdmin_profile d-flex align-items-center min-w-200px admin">
                      <div class="dAdmin_profile_img">
                        <img class="img-fluid" width="50" height="50" src="{{get_image('storage/user/'.$customer->image)}}"/>
                      </div>
                      <div class="dAdmin_profile_name">
                        <h4>{{ $customer->name }}</h4>
                        @if($customer->archive==1)
                          <p><span class="eBadge ebg-success ebadge_control">{{ get_phrase('Active') }}</span></p>
                        @else
                          <p><span class="eBadge ebg-danger ebadge_control">{{ get_phrase('Deactive') }}</span></p>
                        @endif
                      </div>
                    </div>
                  </td>
                  <td>
                    <div class="dAdmin_info_name min-w-250px">
                      <p>{{ $customer->email }}</p>
                    </div>
                  </td>
                  <td>
                    <div class="dAdmin_info_name min-w-250px">
                      <p><span>{{ get_phrase('Phone') }}:-</span> {{ $customer->phone }}</p>
                      <p>
                        @php $address = json_decode($customer->address);@endphp
                        <span>{{ get_phrase('Address') }}: </span> <span>{{$address->address_line.', '.$address->state. ', ' .$address->country}}</span>
                      </p>

                    </div>
                  </td>
                  <td>
                    <div class="adminTable-action">
                      <button
                        type="button"
                        class="eBtn eBtn-black dropdown-toggle table-action-btn-2"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                      >
                        {{ get_phrase('Actions') }}
                      </button>
                      <ul
                        class="dropdown-menu dropdown-menu-end eDropdown-menu-2 eDropdown-table-action"
                      >
                          <li>
                          <a class="dropdown-item" href="javascript:;" onclick="rightModal('{{ route('admin.customer.open_edit_modal', ['id' => $customer->id]) }}', '{{ get_phrase('Edit Customer') }}')">{{ get_phrase('Edit') }}</a>
                        </li>
                        <li>
                          <a class="dropdown-item" href="javascript:;" onclick="confirmModal('{{ route('admin.customer.delete', ['id' => $customer->id]) }}', 'undefined');">{{ get_phrase('Delete') }}</a>
                        </li>
                        @if($customer['archive'] == '0')
                        <li>
                          <a class="dropdown-item" href="javascript:;" onclick="confirmModal('{{ route('admin.customer.activeUser', ['id' => $customer->id]) }}', 'undefined');">{{ get_phrase('Active') }}</a>
                        </li>
                        @else
                        <li>
                          <a class="dropdown-item" href="javascript:;" onclick="confirmModal('{{ route('admin.customer.archive', ['id' => $customer->id]) }}', 'undefined');">{{ get_phrase(' Deactive') }}</a>
                        </li>
                        @endif
                        
                        <li>
                          <a class="dropdown-item" href="javascript:;" onclick="confirmModal('{{ route('admin.customer.to.agent', ['id' => $customer->id]) }}', 'undefined');">{{ get_phrase('Make Agent') }}</a>
                        </li>
                      </ul>
                    </div>
                  </td>
                </tr>
              @endforeach
          </tbody>
        </table>

        <div class="admin-tInfo-pagi d-flex justify-content-md-between justify-content-center align-items-center flex-wrap gr-15">
          <p class="admin-tInfo">{{ get_phrase('Showing').' 1 - '.count($customers).' '.get_phrase('from').' '.$customers->total().' '.get_phrase('data') }}</p>
          <div class="admin-pagi">
            {!! $customers->appends(request()->all())->links('pagination::bootstrap-4') !!}
          </div>
        </div>

      </div>
      @else
      <div class="row">
        <div class="col-12">
          <div class="eSection-wrap">
            @include('admin.no_data_found')
          </div>
        </div>
      </div>
      @endif
    </div>
  </div>
</div>
<!-- End Admin area -->



<script>
  "use strict";

  function printableDiv(printableAreaDivId) {
    var printContents = document.getElementById(printableAreaDivId).innerHTML;
    var originalContents = document.body.innerHTML;

    document.body.innerHTML = printContents;

    window.print();

    document.body.innerHTML = originalContents;
  }

</script>

@endsection
