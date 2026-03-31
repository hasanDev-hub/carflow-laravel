@extends('layouts.admin') @section('title', 'kdsfjkd') @section('admin_layout')
<div class="mainSection-title">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center flex-wrap gr-15">
                <div class="d-flex flex-column">
                    <h4>{{ get_phrase('Contact List') }}</h4>
                    <ul class="d-flex align-items-center eBreadcrumb-2">
                        <li><a href="javascript:void(0)">{{ get_phrase('Home') }}</a></li>
                        <li><a href="javascript:void(0)">{{ get_phrase('Contact List') }}</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="eSection-wrap">
            @if(count($contacts) > 0)
            <table class="table eTable">
                <thead>
                    <th>#</th>
                    <th>{{ get_phrase('Name') }}</th>
                    <th>{{ get_phrase('Email') }}</th>
                    <th>{{ get_phrase('Phone') }}</th>
                    <th>{{ get_phrase('Company') }}</th>
                    <th>{{ get_phrase('Massage') }}</th>
                    <th class="text-end">{{ get_phrase('Action') }}</th>
                </thead>
                <tbody>
                    @foreach($contacts as $contact)
                    <tr>
                        <td>{{ $loop->index + 1 }}</td>
                        <td><strong>{{ $contact->name }}</strong></td>
                        <td>{{ $contact->email }}</td>
                        <td>{{ $contact->phone }}</td>
                        <td>{{ $contact->company }}</td>
                        <td>{{ $contact->massage }}</td>
                        <td class="text-start">
                            <div class="adminTable-action">
                                <button type="button" class="eBtn eBtn-black dropdown-toggle table-action-btn-2" data-bs-toggle="dropdown" aria-expanded="false">
                                    {{ get_phrase('Actions') }}
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end eDropdown-menu-2 eDropdown-table-action">
                                    <li>
                                        <a class="dropdown-item" href="javascript:;" onclick="confirmModal('{{ route('admin.delete.contact',['id'=> $contact->id ]) }}', 'undefined')">{{ get_phrase('Delete') }}</a>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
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
@endsection