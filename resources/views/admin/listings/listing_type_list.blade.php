@extends('layouts.admin') @section('title', get_phrase('Listing Material')) @section('admin_layout') 
@php 
    $model = App\Models\Listing_element::where('element_title', 'model')->get(); 
    $car_type = App\Models\Listing_element::where('element_title', 'car_type')->get(); 
    $fuel_type = App\Models\Listing_element::where('element_title', 'fuel_type')->get(); 
    $transmission = App\Models\Listing_element::where('element_title', 'transmission')->get(); 
    $brand = App\Models\Listing_element::where('element_title', 'brand')->get(); 
    $cylinder = App\Models\Listing_element::where('element_title', 'cylinder')->get(); 
    $interior_color = App\Models\Listing_element::where('element_title', 'interior_color')->get(); 
    $exterior_color = App\Models\Listing_element::where('element_title', 'exterior_color')->get(); 
    $drive_train = App\Models\Listing_element::where('element_title', 'drive_train')->get(); 
    $trim = App\Models\Listing_element::where('element_title', 'trim')->get(); 
    $engine_size = App\Models\Listing_element::where('element_title', 'engine_size')->get(); 
@endphp

<style>
    .listing_btn {
        display: flex;
        justify-content: center;
        align-items: center;
        min-width: 127px;
        height: 42px;
        padding: 9px 18px;
        border: 1px solid transparent;
        border-radius: 5px;
        background-color: #00a3ff;
        font-size: 13px;
        font-weight: 500;
        color: #fff;
        transition: all 0.3s;
    }
    .listing_btn:hover {
        background-color: #fff;
        color: #00a3ff;
        border-color: #00a3ff;
    }
    .list-count,
    .list-count span {
        color: #000 !important;
        font-weight: 500;
    }
    .before-disable li button::before,
    .tab-content .active::before {
        display: none;
    }
    .modal-title {
        font-size: 18px !important;
        line-height: 0;
    }
</style>

<div class="mainSection-title">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center flex-wrap gr-15">
                <div class="d-flex flex-column">
                    <h4>
                        {{ get_phrase('Directories') }}
                    </h4>
                    <ul class="d-flex align-items-center eBreadcrumb-2">
                        <li>
                            <a href="javascript:void(0)">
                                {{ get_phrase('Home') }}
                            </a>
                        </li>
                        <li>
                            <a href="javascript:void(0)">
                                {{ get_phrase('Listing Material') }}
                            </a>
                        </li>
                        <li>
                            <a href="javascript:void(0)">
                                {{ get_phrase('All Directories') }}
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-12">
        <div class="eSection-wrap">
            <ul class="nav nav-tabs before-disable eNav-Tabs-custom" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button
                        class="nav-link {{session('param')??'active'}} {{session('param') == 'model'?'active':''}}"
                        id="model-tab"
                        data-bs-toggle="tab"
                        data-bs-target="#model-table"
                        type="button"
                        role="tab"
                        aria-controls="model-table"
                        aria-selected="false"
                    >
                        {{ get_phrase('Model') }} <span></span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button
                        class="nav-link {{session('param') == 'car_type'?'active':''}}"
                        id="car-type-tab"
                        data-bs-toggle="tab"
                        data-bs-target="#car-type-table"
                        type="button"
                        role="tab"
                        aria-controls="car-type-table"
                        aria-selected="false"
                    >
                        {{ get_phrase('Car Type') }} <span></span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button
                        class="nav-link {{session('param') == 'fuel_type'?'active':''}}"
                        id="fuel-type-tab"
                        data-bs-toggle="tab"
                        data-bs-target="#fuel-type-table"
                        type="button"
                        role="tab"
                        aria-controls="fuel-type-table"
                        aria-selected="false"
                    >
                        {{ get_phrase('Fuel Type') }} <span></span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button
                        class="nav-link {{session('param') == 'transmission'?'active':''}}"
                        id="transmission-tab"
                        data-bs-toggle="tab"
                        data-bs-target="#transmission-table"
                        type="button"
                        role="tab"
                        aria-controls="transmission-table"
                        aria-selected="false"
                    >
                        {{ get_phrase('Transmission') }} <span></span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{session('param') == 'brand'?'active':''}}" id="brand-tab" data-bs-toggle="tab" data-bs-target="#brand-table" type="button" role="tab" aria-controls="brand-table" aria-selected="false">
                        {{ get_phrase('Brand');}} <span></span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button
                        class="nav-link {{session('param') == 'cylinder'?'active':''}}"
                        id="cylinder-tab"
                        data-bs-toggle="tab"
                        data-bs-target="#cylinder-table"
                        type="button"
                        role="tab"
                        aria-controls="cylinder-table"
                        aria-selected="false"
                    >
                        {{ get_phrase('Cylinder');}} <span></span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button
                        class="nav-link {{session('param') == 'interior_color'?'active':''}}"
                        id="interior-color-tab"
                        data-bs-toggle="tab"
                        data-bs-target="#interior-color-table"
                        type="button"
                        role="tab"
                        aria-controls="interior-color-table"
                        aria-selected="false"
                    >
                        {{ get_phrase('Interior Color');}} <span></span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button
                        class="nav-link {{session('param') == 'exterior_color'?'active':''}}"
                        id="exterior-color-tab"
                        data-bs-toggle="tab"
                        data-bs-target="#exterior-color-table"
                        type="button"
                        role="tab"
                        aria-controls="exterior-color-table"
                        aria-selected="false"
                    >
                        {{ get_phrase('Exterior Color');}} <span></span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button
                        class="nav-link {{session('param') == 'drive_train'?'active':''}}"
                        id="drive-train-tab"
                        data-bs-toggle="tab"
                        data-bs-target="#drive-train-table"
                        type="button"
                        role="tab"
                        aria-controls="drive-train-table"
                        aria-selected="false"
                    >
                        {{ get_phrase('Drive Train');}} <span></span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{session('param') == 'trim'?'active':''}}" id="trim-tab" data-bs-toggle="tab" data-bs-target="#trim-table" type="button" role="tab" aria-controls="trim-table" aria-selected="false">
                        {{ get_phrase('Trim');}} <span></span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button
                        class="nav-link {{session('param') == 'engine_size'?'active':''}}"
                        id="engine_size-tab"
                        data-bs-toggle="tab"
                        data-bs-target="#engine_size-table"
                        type="button"
                        role="tab"
                        aria-controls="engine_size-table"
                        aria-selected="false"
                    >
                        {{ get_phrase('Engine Size');}} <span></span>
                    </button>
                </li>
            </ul>

            <div class="tab-content pb-2" id="nav-tabContent">
                <div class="tab-pane fade show {{session('param')??'active'}} {{session('param') == 'model'?'active':''}}" id="model-table" role="tabpanel" aria-labelledby="model-tab">
                    <div class="d-flex justify-content-between align-items-center">
                        <p class="list-count">{{ get_phrase('Total model') }}: <span> {{count($model)}} </span></p>
                        <div class="export-btn-area">
                            <a href="javascript:void(0);" class="listing_btn" data-bs-toggle="modal" data-bs-target="#car-model-modal"> {{get_phrase('Add Model')}} </a>
                        </div>
                    </div>

                    <div class="eForm-layouts table-responsive-wrap w-50 m-auto">
                        <div class="table-responsive">
                            @if(count($model) > 0)
                            <table class="table eTable eTable-2">
                                <thead>
                                    <tr>
                                        <th scope="col"></th>
                                        <th scope="col">
                                            {{ get_phrase('Name') }}
                                        </th>
                                        <th scope="col" class="text-end">
                                            {{ get_phrase('Options') }}
                                        </th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @php $i = 1; @endphp @foreach($model as $item)
                                    <tr>
                                        <td scope="row">
                                            <div class="dAdmin_profile d-flex align-items-center">
                                                <div class="dAdmin_profile_name">
                                                    <p class="row-number">{{$i++}}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="dAdmin_profile d-flex align-items-center min-w-200px">
                                                <div class="dAdmin_profile_name">
                                                    <h4>{{$item->element_name}}</h4>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="dAdmin_info_name min-w-200px">
                                                <div class="adminTable-action">
                                                    <button type="button" class="eBtn eBtn-black dropdown-toggle table-action-btn-2" data-bs-toggle="dropdown" aria-expanded="false">
                                                        {{get_phrase('Action')}}
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end eDropdown-menu-2 eDropdown-table-action">
                                                        <li>
                                                            <a class="dropdown-item" href="javascript:;" onclick="rightModal('{{ route('admin.Editelement',['id'=> $item->id ]) }}', ' {{ get_phrase('Update car type'); }} ')">
                                                                {{get_phrase('Edit')}}
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item" href="javascript:;" onclick="confirmModal('{{ route('admin.deleteElement',['id'=> $item->id,'param1'=>'model']) }}', 'undefined')">
                                                                {{get_phrase('Delete')}}
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                @else @include('admin.no_data_found') @endif
                            </table>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade show {{session('param') == 'fuel_type'?'active':''}}" id="fuel-type-table" role="tabpanel" aria-labelledby="fuel-type-tab">
                    <div class="d-flex justify-content-between align-items-center">
                        <p class="list-count">{{ get_phrase('Total Fuel Types') }}: <span> {{count($fuel_type)}} </span></p>
                        <div class="export-btn-area">
                            <a href="javascript:void(0);" class="listing_btn" data-bs-toggle="modal" data-bs-target="#fuel-type-modal"> {{get_phrase('Add Fuel Type')}} </a>
                        </div>
                    </div>

                    <div class="eForm-layouts table-responsive-wrap w-50 m-auto">
                        <div class="table-responsive">
                            @if(count($fuel_type) > 0)
                            <table class="table eTable eTable-2">
                                <thead>
                                    <tr>
                                        <th scope="col"></th>
                                        <th scope="col">
                                            {{ get_phrase('Name') }}
                                        </th>
                                        <th scope="col" class="text-end">
                                            {{ get_phrase('Options') }}
                                        </th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @php $i = 1; @endphp @foreach($fuel_type as $item)
                                    <tr>
                                        <td scope="row">
                                            <div class="dAdmin_profile d-flex align-items-center">
                                                <div class="dAdmin_profile_name">
                                                    <p class="row-number">{{$i++}}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="dAdmin_profile d-flex align-items-center min-w-200px">
                                                <div class="dAdmin_profile_name">
                                                    <h4>{{$item->element_name}}</h4>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="dAdmin_info_name min-w-200px">
                                                <div class="adminTable-action">
                                                    <button type="button" class="eBtn eBtn-black dropdown-toggle table-action-btn-2" data-bs-toggle="dropdown" aria-expanded="false">
                                                        {{get_phrase('Action')}}
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end eDropdown-menu-2 eDropdown-table-action">
                                                        <li>
                                                            <a class="dropdown-item" href="javascript:;" onclick="rightModal('{{ route('admin.Editelement',['id'=> $item->id ]) }}', ' {{ get_phrase('Update car type'); }} ')">
                                                                {{get_phrase('Edit')}}
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item" href="javascript:;" onclick="confirmModal('{{ route('admin.deleteElement',['id'=> $item->id,'param1'=>'fuel_type']) }}', 'undefined')">
                                                                {{get_phrase('Delete')}}
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                @else @include('admin.no_data_found') @endif
                            </table>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade show {{session('param') == 'car_type'?'active':''}}" id="car-type-table" role="tabpanel" aria-labelledby="car-type-tab">
                    <div class="d-flex justify-content-between align-items-center">
                        <p class="list-count">{{ get_phrase('Total Types') }}: <span> {{count($car_type)}} </span></p>
                        <div class="export-btn-area">
                            <a href="javascript:void(0);" class="listing_btn" data-bs-toggle="modal" data-bs-target="#car-type-modal"> {{get_phrase('Add Type')}} </a>
                        </div>
                    </div>

                    <div class="eForm-layouts table-responsive-wrap w-50 m-auto">
                        <div class="table-responsive">
                            @if(count($car_type) > 0)
                            <table class="table eTable eTable-2">
                                <thead>
                                    <tr>
                                        <th scope="col"></th>
                                        <th scope="col">
                                            {{ get_phrase('Name') }}
                                        </th>
                                        <th scope="col" class="text-end">
                                            {{ get_phrase('Options') }}
                                        </th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @php $i = 1; @endphp @foreach($car_type as $item)
                                    <tr>
                                        <td scope="row">
                                            <div class="dAdmin_profile d-flex align-items-center">
                                                <div class="dAdmin_profile_name">
                                                    <p class="row-number">{{$i++}}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="dAdmin_profile d-flex align-items-center min-w-200px">
                                                <div class="dAdmin_profile_name">
                                                    <h4>{{$item->element_name}}</h4>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="dAdmin_info_name min-w-200px">
                                                <div class="adminTable-action">
                                                    <button type="button" class="eBtn eBtn-black dropdown-toggle table-action-btn-2" data-bs-toggle="dropdown" aria-expanded="false">
                                                        {{get_phrase('Action')}}
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end eDropdown-menu-2 eDropdown-table-action">
                                                        <li>
                                                            <a class="dropdown-item" href="javascript:;" onclick="rightModal('{{ route('admin.Editelement',['id'=> $item->id ]) }}', ' {{ get_phrase('Update car type'); }} ')">
                                                                {{get_phrase('Edit')}}
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item" href="javascript:;" onclick="confirmModal('{{ route('admin.deleteElement',['id'=> $item->id,'param1'=>'car_type']) }}', 'undefined')">
                                                                {{get_phrase('Delete')}}
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                @else @include('admin.no_data_found') @endif
                            </table>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade show {{session('param') == 'transmission'?'active':''}}" id="transmission-table" role="tabpanel" aria-labelledby="transmission-tab">
                    <div class="d-flex justify-content-between align-items-center">
                        <p class="list-count">{{ get_phrase('Total Transmission') }}: <span> {{count($transmission)}} </span></p>
                        <div class="export-btn-area">
                            <a href="javascript:void(0);" class="listing_btn" data-bs-toggle="modal" data-bs-target="#transmission-modal"> {{get_phrase('Add Transmission')}} </a>
                        </div>
                    </div>

                    <div class="eForm-layouts table-responsive-wrap w-50 m-auto">
                        <div class="table-responsive">
                            @if(count($transmission) > 0)
                            <table class="table eTable eTable-2">
                                <thead>
                                    <tr>
                                        <th scope="col"></th>
                                        <th scope="col">
                                            {{ get_phrase('Name') }}
                                        </th>
                                        <th scope="col" class="text-end">
                                            {{ get_phrase('Options') }}
                                        </th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @php $i = 1; @endphp @foreach($transmission as $item)
                                    <tr>
                                        <td scope="row">
                                            <div class="dAdmin_profile d-flex align-items-center">
                                                <div class="dAdmin_profile_name">
                                                    <p class="row-number">{{$i++}}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="dAdmin_profile d-flex align-items-center min-w-200px">
                                                <div class="dAdmin_profile_name">
                                                    <h4>{{$item->element_name}}</h4>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="dAdmin_info_name min-w-200px">
                                                <div class="adminTable-action">
                                                    <button type="button" class="eBtn eBtn-black dropdown-toggle table-action-btn-2" data-bs-toggle="dropdown" aria-expanded="false">
                                                        {{get_phrase('Action')}}
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end eDropdown-menu-2 eDropdown-table-action">
                                                        <li>
                                                            <a class="dropdown-item" href="javascript:;" onclick="rightModal('{{ route('admin.Editelement',['id'=> $item->id ]) }}', ' {{ get_phrase('Update car type'); }} ')">
                                                                {{get_phrase('Edit')}}
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item" href="javascript:;" onclick="confirmModal('{{ route('admin.deleteElement',['id'=> $item->id,'param1'=>'transmission']) }}', 'undefined')">
                                                                {{get_phrase('Delete')}}
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                @else @include('admin.no_data_found') @endif
                            </table>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade show {{session('param') == 'brand'?'active':''}}" id="brand-table" role="tabpanel" aria-labelledby="brand-tab">
                    <div class="d-flex justify-content-between align-items-center">
                        <p class="list-count">{{ get_phrase('Total Brand') }}: <span> {{count($brand)}} </span></p>
                        <div class="export-btn-area">
                            <a href="javascript:;" class="listing_btn" data-bs-toggle="modal" data-bs-target="#brand-modal"> {{get_phrase('Add Brand')}} </a>
                        </div>
                    </div>

                    <div class="eForm-layouts table-responsive-wrap w-50 m-auto">
                        <div class="table-responsive">
                            @if(count($brand) > 0)
                            <table class="table eTable eTable-2">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">
                                            {{ get_phrase('Name') }}
                                        </th>
                                        <th scope="col" class="text-end">
                                            {{ get_phrase('Options') }}
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $i = 1; @endphp @foreach($brand as $item)
                                    <tr>
                                        <td scope="row">
                                            <div class="dAdmin_profile d-flex align-items-center">
                                                <div class="dAdmin_profile_name">
                                                    <p class="row-number">{{$i++}}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="dAdmin_profile d-flex align-items-center min-w-200px">
                                                <div class="dAdmin_profile_name">
                                                    <h4>{{$item->element_name}}</h4>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="dAdmin_info_name min-w-200px">
                                                <div class="adminTable-action">
                                                    <button type="button" class="eBtn eBtn-black dropdown-toggle table-action-btn-2" data-bs-toggle="dropdown" aria-expanded="false">
                                                        {{get_phrase('Action')}}
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end eDropdown-menu-2 eDropdown-table-action">
                                                        <li>
                                                            <a class="dropdown-item" href="javascript:;" onclick="rightModal('{{ route('admin.Editelement',['id'=> $item->id ]) }}', ' {{ get_phrase('Update Brand'); }} ')">
                                                                {{get_phrase('Edit')}}
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item" href="javascript:;" onclick="confirmModal('{{ route('admin.deleteElement',['id'=> $item->id,'param1'=>'brand']) }}', 'undefined')">
                                                                {{get_phrase('Delete')}}
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            @else @include('admin.no_data_found') @endif
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade show {{session('param') == 'cylinder'?'active':''}}" id="cylinder-table" role="tabpanel" aria-labelledby="cylinder-tab">
                    <div class="d-flex justify-content-between align-items-center">
                        <p class="list-count">{{ get_phrase('Total Cylinder') }}: <span> {{count($cylinder)}} </span></p>
                        <div class="export-btn-area">
                            <a href="javascript:;" class="listing_btn" data-bs-toggle="modal" data-bs-target="#cylinder-modal"> {{get_phrase('Add Cylinder')}} </a>
                        </div>
                    </div>

                    <div class="eForm-layouts table-responsive-wrap w-50 m-auto">
                        <div class="table-responsive">
                            @if(count($cylinder) > 0)
                            <table class="table eTable eTable-2">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">
                                            {{ get_phrase('Name') }}
                                        </th>

                                        <th scope="col" class="text-end">
                                            {{ get_phrase('Options') }}
                                        </th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @php $i = 1; @endphp @foreach($cylinder as $item)
                                    <tr>
                                        <td scope="row">
                                            <div class="dAdmin_profile d-flex align-items-center">
                                                <div class="dAdmin_profile_name">
                                                    <p class="row-number">{{$i++}}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="dAdmin_profile d-flex align-items-center min-w-200px">
                                                <div class="dAdmin_profile_name">
                                                    <h4>{{$item->element_name}}</h4>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="dAdmin_info_name min-w-200px">
                                                <div class="adminTable-action">
                                                    <button type="button" class="eBtn eBtn-black dropdown-toggle table-action-btn-2" data-bs-toggle="dropdown" aria-expanded="false">
                                                        {{get_phrase('Action')}}
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end eDropdown-menu-2 eDropdown-table-action">
                                                        <li>
                                                            <a class="dropdown-item" href="javascript:;" onclick="rightModal('{{ route('admin.Editelement',['id'=> $item->id ]) }}', ' {{ get_phrase('Update cylinder'); }} ')">
                                                                {{get_phrase('Edit')}}
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item" href="javascript:;" onclick="confirmModal('{{ route('admin.deleteElement',['id'=> $item->id,'param1'=>'cylinder']) }}', 'undefined')">
                                                                {{get_phrase('Delete')}}
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            @else @include('admin.no_data_found') @endif
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade show {{session('param') == 'interior_color'?'active':''}}" id="interior-color-table" role="tabpanel" aria-labelledby="interior-color-tab">
                    <div class="d-flex justify-content-between align-items-center">
                        <p class="list-count">{{ get_phrase('Total Interior Color') }}: <span> {{count($interior_color)}} </span></p>
                        <div class="export-btn-area">
                            <a href="javascript:;" data-bs-toggle="modal" data-bs-target="#interior_color-modal" class="listing_btn"> {{get_phrase('Add Interior Color')}} </a>
                        </div>
                    </div>

                    <div class="eForm-layouts table-responsive-wrap w-50 m-auto">
                        <div class="table-responsive">
                            @if(count($interior_color) > 0)
                            <table class="table eTable eTable-2">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>

                                        <th scope="col">
                                            {{ get_phrase('Name') }}
                                        </th>

                                        <th scope="col" class="text-end">
                                            {{ get_phrase('Options') }}
                                        </th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @php $i = 1; @endphp @foreach($interior_color as $item)
                                    <tr>
                                        <td scope="row">
                                            <div class="dAdmin_profile d-flex align-items-center">
                                                <div class="dAdmin_profile_name">
                                                    <p class="row-number">{{$i++}}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="dAdmin_profile d-flex align-items-center min-w-200px">
                                                <div class="dAdmin_profile_name">
                                                    <h4>{{$item->element_name}}</h4>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="dAdmin_info_name min-w-200px">
                                                <div class="adminTable-action">
                                                    <button type="button" class="eBtn eBtn-black dropdown-toggle table-action-btn-2" data-bs-toggle="dropdown" aria-expanded="false">
                                                        {{get_phrase('Action')}}
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end eDropdown-menu-2 eDropdown-table-action">
                                                        <li>
                                                            <a class="dropdown-item" href="javascript:;" onclick="rightModal('{{ route('admin.Editelement',['id'=> $item->id ]) }}', ' {{ get_phrase('Update interior color'); }} ')">
                                                                {{get_phrase('Edit')}}
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item" href="javascript:;" onclick="confirmModal('{{ route('admin.deleteElement',['id'=> $item->id,'param1'=>'interior_color']) }}', 'undefined')">
                                                                {{get_phrase('Delete')}}
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            @else @include('admin.no_data_found') @endif
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade show {{session('param') == 'exterior_color'?'active':''}}" id="exterior-color-table" role="tabpanel" aria-labelledby="exterior-color-tab">
                    <div class="d-flex justify-content-between align-items-center">
                        <p class="list-count">{{ get_phrase('Total Exterior Color') }}: <span> {{count($exterior_color)}} </span></p>
                        <div class="export-btn-area">
                            <a href="javascript:;" class="listing_btn" data-bs-toggle="modal" data-bs-target="#exterior_color-modal"> {{get_phrase('Add Exterior Color')}} </a>
                        </div>
                    </div>

                    <div class="eForm-layouts table-responsive-wrap w-50 m-auto">
                        <div class="table-responsive">
                            @if(count($exterior_color) > 0)
                            <table class="table eTable eTable-2">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>

                                        <th scope="col">
                                            {{ get_phrase('Name') }}
                                        </th>

                                        <th scope="col" class="text-end">
                                            {{ get_phrase('Options') }}
                                        </th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @php $i = 1; @endphp @foreach($exterior_color as $item)
                                    <tr>
                                        <td scope="row">
                                            <div class="dAdmin_profile d-flex align-items-center">
                                                <div class="dAdmin_profile_name">
                                                    <p class="row-number">{{$i++}}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="dAdmin_profile d-flex align-items-center min-w-200px">
                                                <div class="dAdmin_profile_name">
                                                    <h4>{{$item->element_name}}</h4>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="dAdmin_info_name min-w-200px">
                                                <div class="adminTable-action">
                                                    <button type="button" class="eBtn eBtn-black dropdown-toggle table-action-btn-2" data-bs-toggle="dropdown" aria-expanded="false">
                                                        {{get_phrase('Action')}}
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end eDropdown-menu-2 eDropdown-table-action">
                                                        <li>
                                                            <a class="dropdown-item" href="javascript:;" onclick="rightModal('{{ route('admin.Editelement',['id'=> $item->id ]) }}', ' {{ get_phrase('Update exterior color'); }} ')">
                                                                {{get_phrase('Edit')}}
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item" href="javascript:;" onclick="confirmModal('{{ route('admin.deleteElement',['id'=> $item->id,'param1'=>'exterior_color']) }}', 'undefined')">
                                                                {{get_phrase('Delete')}}
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            @else @include('admin.no_data_found') @endif
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade show {{session('param') == 'drive_train'?'active':''}}" id="drive-train-table" role="tabpanel" aria-labelledby="drive-train-tab">
                    <div class="d-flex justify-content-between align-items-center">
                        <p class="list-count">{{ get_phrase('Total Drive Train') }}: <span> {{count($drive_train)}} </span></p>
                        <div class="export-btn-area">
                            <a href="javascript:;" class="listing_btn" data-bs-toggle="modal" data-bs-target="#drive_train-modal"> {{get_phrase('Add Drive Train')}} </a>
                        </div>
                    </div>

                    <div class="eForm-layouts table-responsive-wrap w-50 m-auto">
                        <div class="table-responsive">
                            @if(count($drive_train) > 0)
                            <table class="table eTable eTable-2">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>

                                        <th scope="col">
                                            {{ get_phrase('Name') }}
                                        </th>
                                        <th scope="col" class="text-end">
                                            {{ get_phrase('Options') }}
                                        </th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @php $i = 1; @endphp @foreach($drive_train as $item)
                                    <tr>
                                        <td scope="row">
                                            <div class="dAdmin_profile d-flex align-items-center">
                                                <div class="dAdmin_profile_name">
                                                    <p class="row-number">{{$i++}}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="dAdmin_profile d-flex align-items-center min-w-200px">
                                                <div class="dAdmin_profile_name">
                                                    <h4>{{$item->element_name}}</h4>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="dAdmin_info_name min-w-200px">
                                                <div class="adminTable-action">
                                                    <button type="button" class="eBtn eBtn-black dropdown-toggle table-action-btn-2" data-bs-toggle="dropdown" aria-expanded="false">
                                                        {{get_phrase('Action')}}
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end eDropdown-menu-2 eDropdown-table-action">
                                                        <li>
                                                            <a class="dropdown-item" href="javascript:;" onclick="rightModal('{{ route('admin.Editelement',['id'=> $item->id ]) }}', ' {{ get_phrase('Update drive train'); }} ')">
                                                                {{get_phrase('Edit')}}
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item" href="javascript:;" onclick="confirmModal('{{ route('admin.deleteElement',['id'=> $item->id,'param1'=>'drive_train']) }}', 'undefined')">
                                                                {{get_phrase('Delete')}}
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            @else @include('admin.no_data_found') @endif
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade show {{session('param') == 'trim'?'active':''}}" id="trim-table" role="tabpanel" aria-labelledby="trim-tab">
                    <div class="d-flex justify-content-between align-items-center">
                        <p class="list-count">{{ get_phrase('Total Trim') }}: <span> {{count($trim)}} </span></p>
                        <div class="export-btn-area">
                            <a href="javascript:;" class="listing_btn" data-bs-toggle="modal" data-bs-target="#trim-modal"> {{get_phrase('Add Trim')}} </a>
                        </div>
                    </div>

                    <div class="eForm-layouts table-responsive-wrap w-50 m-auto">
                        <div class="table-responsive">
                            @if(count($trim) > 0)
                            <table class="table eTable eTable-2">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>

                                        <th scope="col">
                                            {{ get_phrase('Name') }}
                                        </th>
                                        <th scope="col" class="text-end">
                                            {{ get_phrase('Options') }}
                                        </th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @php $i = 1; @endphp @foreach($trim as $item)
                                    <tr>
                                        <td scope="row">
                                            <div class="dAdmin_profile d-flex align-items-center">
                                                <div class="dAdmin_profile_name">
                                                    <p class="row-number">{{$i++}}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="dAdmin_profile d-flex align-items-center min-w-200px">
                                                <div class="dAdmin_profile_name">
                                                    <h4>{{$item->element_name}}</h4>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="dAdmin_info_name min-w-200px">
                                                <div class="adminTable-action">
                                                    <button type="button" class="eBtn eBtn-black dropdown-toggle table-action-btn-2" data-bs-toggle="dropdown" aria-expanded="false">
                                                        {{get_phrase('Action')}}
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end eDropdown-menu-2 eDropdown-table-action">
                                                        <li>
                                                            <a class="dropdown-item" href="javascript:;" onclick="rightModal('{{ route('admin.Editelement',['id'=> $item->id ]) }}', ' {{ get_phrase('Update trim'); }} ')">
                                                                {{get_phrase('Edit')}}
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item" href="javascript:;" onclick="confirmModal('{{ route('admin.deleteElement',['id'=> $item->id,'param1'=>'trim']) }}', 'undefined')">
                                                                {{get_phrase('Delete')}}
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            @else @include('admin.no_data_found') @endif
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade show {{session('param') == 'engine_size'?'active':''}}" id="engine_size-table" role="tabpanel" aria-labelledby="engine_size-tab">
                    <div class="d-flex justify-content-between align-items-center">
                        <p class="list-count">{{ get_phrase('Total Engine Size') }}: <span> {{count($engine_size)}} </span></p>
                        <div class="export-btn-area">
                            <a href="javascript:;" class="listing_btn" data-bs-toggle="modal" data-bs-target="#engine_size-modal"> {{get_phrase('Add Engine Size')}} </a>
                        </div>
                    </div>

                    <div class="eForm-layouts table-responsive-wrap w-50 m-auto">
                        <div class="table-responsive">
                            @if(count($engine_size) > 0)
                            <table class="table eTable eTable-2">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>

                                        <th scope="col">
                                            {{ get_phrase('Name') }}
                                        </th>
                                        <th scope="col" class="text-end">
                                            {{ get_phrase('Options') }}
                                        </th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @php $i = 1; @endphp @foreach($engine_size as $item)
                                    <tr>
                                        <td scope="row">
                                            <div class="dAdmin_profile d-flex align-items-center">
                                                <div class="dAdmin_profile_name">
                                                    <p class="row-number">{{$i++}}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="dAdmin_profile d-flex align-items-center min-w-200px">
                                                <div class="dAdmin_profile_name">
                                                    <h4>{{$item->element_name}}</h4>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="dAdmin_info_name min-w-200px">
                                                <div class="adminTable-action">
                                                    <button type="button" class="eBtn eBtn-black dropdown-toggle table-action-btn-2" data-bs-toggle="dropdown" aria-expanded="false">
                                                        {{get_phrase('Action')}}
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end eDropdown-menu-2 eDropdown-table-action">
                                                        <li>
                                                            <a class="dropdown-item" href="javascript:;" onclick="rightModal('{{ route('admin.Editelement',['id'=> $item->id ]) }}', ' {{ get_phrase('Update engine_size'); }} ')">
                                                                {{get_phrase('Edit')}}
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item" href="javascript:;" onclick="confirmModal('{{ route('admin.deleteElement',['id'=> $item->id,'param1'=>'engine_size']) }}', 'undefined')">
                                                                {{get_phrase('Delete')}}
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            @else @include('admin.no_data_found') @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- add car model modal -->
<div class="modal fade" id="car-model-modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">{{get_phrase('Add Car Model')}}</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{route('post-listing-element',['param1'=>'model'])}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="form-row">
                        <div class="fpb-7">
                            <label for="car-type" class="eForm-label">{{ get_phrase('Car Model') }}</label>
                            <input type="text" class="form-control eForm-control" id="car-type" name="model" placeholder="{{get_phrase('Enter model')}}" required />
                        </div>
                    </div>
                    <div class="fpb-7 pt-2">
                        <button class="btn-form" type="submit">{{ get_phrase('Save') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- add car type modal -->
<div class="modal fade" id="car-type-modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">{{get_phrase('Add Car Type')}}</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{route('post-listing-element',['param1'=>'car_type'])}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="form-row">
                        <div class="fpb-7">
                            <label for="car-type" class="eForm-label">{{ get_phrase('Car Type') }}</label>
                            <input type="text" class="form-control eForm-control" id="car-type" name="car_type" placeholder="{{get_phrase('Enter Type')}}" required />
                        </div>
                    </div>
                    <div class="fpb-7 pt-2">
                        <button class="btn-form" type="submit">{{ get_phrase('Save') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- add fuel type modal -->
<div class="modal fade" id="fuel-type-modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">{{get_phrase('Add Fuel Type')}}</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{route('post-listing-element',['param1'=>'fuel_type'])}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="form-row">
                        <div class="fpb-7">
                            <label for="fuel-type" class="eForm-label">{{ get_phrase('Fuel Type') }}</label>
                            <input type="text" class="form-control eForm-control" id="fuel-type" name="fuel_type" placeholder="{{get_phrase('Enter Fuel Type')}}" required />
                        </div>
                    </div>
                    <div class="fpb-7 pt-2">
                        <button class="btn-form" type="submit">{{ get_phrase('Save') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- add transmission modal -->
<div class="modal fade" id="transmission-modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">{{get_phrase('Add Transmission')}}</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{route('post-listing-element',['param1'=>'transmission'])}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="form-row">
                        <div class="fpb-7">
                            <label for="transmission-type" class="eForm-label">{{ get_phrase('Transmission') }}</label>
                            <input type="text" class="form-control eForm-control" id="transmission-type" name="transmission" placeholder="{{get_phrase('Enter transmission')}}" required />
                        </div>
                    </div>
                    <div class="fpb-7 pt-2">
                        <button class="btn-form" type="submit">{{ get_phrase('Save') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- add Car Brand modal -->
<div class="modal fade" id="brand-modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">{{get_phrase('Add Brand')}}</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{route('post-listing-element',['param1'=>'brand'])}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="form-row">
                        <div class="fpb-7">
                            <label for="brand-name" class="eForm-label">{{ get_phrase('Brand Name') }}</label>
                            <input type="text" class="form-control eForm-control" id="brand-name" name="brand" placeholder="{{get_phrase('Enter Name')}}" required />
                        </div>
                    </div>
                    <div class="fpb-7 pt-2">
                        <button class="btn-form" type="submit">{{ get_phrase('Save') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- add cylinder modal -->
<div class="modal fade" id="cylinder-modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">{{get_phrase('Add Cylinder')}}</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{route('post-listing-element',['param1'=>'cylinder'])}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="form-row">
                        <div class="fpb-7">
                            <label for="cylinder-name" class="eForm-label">{{ get_phrase('Cylinder') }}</label>
                            <input type="text" class="form-control eForm-control" id="cylinder-name" name="cylinder" placeholder="{{get_phrase('Enter cylinder')}}" required />
                        </div>
                    </div>
                    <div class="fpb-7 pt-2">
                        <button class="btn-form" type="submit">{{ get_phrase('Save') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- add interior_color modal -->
<div class="modal fade" id="interior_color-modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">{{get_phrase('Add Interior Color')}}</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{route('post-listing-element',['param1'=>'interior_color'])}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="form-row">
                        <div class="fpb-7">
                            <label for="interior_color" class="eForm-label">{{ get_phrase('Interior Color') }}</label>
                            <input type="text" class="form-control eForm-control" id="interior_color" name="interior_color" placeholder="{{get_phrase('Enter interior color')}}" required />
                        </div>
                    </div>
                    <div class="fpb-7 pt-2">
                        <button class="btn-form" type="submit">{{ get_phrase('Save') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- add exterior color modal -->
<div class="modal fade" id="exterior_color-modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">{{get_phrase('Add Exterior Color')}}</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{route('post-listing-element',['param1'=>'exterior_color'])}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="form-row">
                        <div class="fpb-7">
                            <label for="exterior_color" class="eForm-label">{{ get_phrase('Exterior Color') }}</label>
                            <input type="text" class="form-control eForm-control" id="exterior_color" name="exterior_color" placeholder="{{get_phrase('Enter exterior color')}}" required />
                        </div>
                    </div>
                    <div class="fpb-7 pt-2">
                        <button class="btn-form" type="submit">{{ get_phrase('Save') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- add drive train modal -->
<div class="modal fade" id="drive_train-modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">{{get_phrase('Add Drive Train')}}</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{route('post-listing-element',['param1'=>'drive_train'])}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="form-row">
                        <div class="fpb-7">
                            <label for="drive_train" class="eForm-label">{{ get_phrase('Drive Train') }}</label>
                            <input type="text" class="form-control eForm-control" id="drive_train" name="drive_train" placeholder="{{get_phrase('Enter Drive Train')}}" required />
                        </div>
                    </div>
                    <div class="fpb-7 pt-2">
                        <button class="btn-form" type="submit">{{ get_phrase('Save') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- add trim modal -->
<div class="modal fade" id="trim-modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">{{get_phrase('Add Trim')}}</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{route('post-listing-element',['param1'=>'trim'])}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="form-row">
                        <div class="fpb-7">
                            <label for="trim" class="eForm-label">{{ get_phrase('Trim') }}</label>
                            <input type="text" class="form-control eForm-control" id="trim" name="trim" placeholder="{{get_phrase('Enter trim')}}" required />
                        </div>
                    </div>
                    <div class="fpb-7 pt-2">
                        <button class="btn-form" type="submit">{{ get_phrase('Save') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- add engine_size modal -->
<div class="modal fade" id="engine_size-modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">{{get_phrase('Add Engine Size')}}</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{route('post-listing-element',['param1'=>'engine_size'])}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="form-row">
                        <div class="fpb-7">
                            <label for="engine_size" class="eForm-label">{{ get_phrase('Engine Size') }}</label>
                            <input type="text" class="form-control eForm-control" id="engine_size" name="engine_size" placeholder="{{get_phrase('Enter Size')}}" required />
                        </div>
                    </div>
                    <div class="fpb-7 pt-2">
                        <button class="btn-form" type="submit">{{ get_phrase('Save') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
