@extends('layouts.admin') @section('title', get_phrase('Listings')) @section('admin_layout')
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
                                {{ get_phrase('Listings') }}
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

<style>
    .relative svg {
        width: 30px;
        height: 15px;
    }
    .relative .relative {
        margin-right: 5px;
        border-radius: 5px;
    }
    .flex.justify-between.flex-1 {
        display: none;
    }
    .table-responsive nav {
        margin-top: 30px;
        margin-bottom: 30px;
    }
    .table-responsive nav .hidden {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    [aria-current="page"] span {
        background-color: #007ee5 !important;
        color: #fff;
        border: 1px solid #007ee5 !important;
    }
    .table-responsive {
        overflow-x: auto !important;
    }
</style>

<div class="row justify-content-center">
    <div class="col-12">
        <div class="eSection-wrap">
            @if(count($listings) > 0)
            <!-- Table -->
            <div class="table-responsive">
                <table class="table eTable eTable-2">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">{{ get_phrase('Lising Image') }}</th>
                            <th scope="col">{{ get_phrase('Title') }}</th>
                            <th scope="col">{{ get_phrase('Location') }}</th>
                            <th scope="col">{{ get_phrase('Status') }}</th>
                            <th scope="col">{{ get_phrase('Action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($listings as $listing) @php $createdAt = $listing->created_at; $date = new DateTime($createdAt); $formattedDate = $date->format('D, d-M-Y'); @endphp
                        <tr>
                            <td scope="row">
                                <p class="row-number">{{ $loop->index + 1 }}</p>
                            </td>
                            <td>
                                @php $listing_image = $listing->car_image?json_decode($listing->car_image)[0]:'' @endphp
                                <img class="img-fluid rounded" src="{{get_image('storage/listing_image/'.$listing_image)}}" width="100px" />
                            </td>
                            <td>
                                <div class="dAdmin_profile d-flex align-items-center">
                                    <div class="dAdmin_profile_name">
                                        <h4>{{ ucfirst($listing->title) }}</h4>
                                        <p>{{ App\Models\User::where('id', $listing->user_id)->first()->name }}</p>
                                        <p>{{ $formattedDate }}</p>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="dAdmin_info_name">
                                    <p>{{ $listing->area }}</p>
                                </div>
                            </td>
                            <td>
                                <div class="dAdmin_info_name">
                                    <?php if ($listing->status != 1): ?>
                                    <span class="eBadge ebg-danger">{{ get_phrase("Hidden") }}</span>
                                    <?php else: ?>
                                    <span class="eBadge ebg-success">{{ get_phrase("Visible") }}</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <div class="adminTable-action">
                                    <button type="button" class="eBtn eBtn-black dropdown-toggle table-action-btn-2" data-bs-toggle="dropdown" aria-expanded="false">{{ get_phrase('Actions') }}</button>
                                    <ul class="dropdown-menu dropdown-menu-end eDropdown-menu-2 eDropdown-table-action">
                                        <li>
                                            <a class="dropdown-item" href="{{route('listing-details',['id'=>$listing->id,'slug'=>slugify($listing->title)])}}" target="_blank">{{ get_phrase('View On Frontend') }}</a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="javascript:;" onclick="largeModal('{{route('admin-contact-agent',['id'=>$listing->user_id])}}', '{{get_phrase('Contact agent')}}')">
                                                {{ get_phrase('Contact agent') }}
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                {{$listings->links()}}
            </div>
            @else @include('admin.no_data_found') @endif
        </div>
    </div>
</div>
@endsection
