@extends('dashboard::layouts.master')

@section('title', __('View Message'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard.contact-us.index') }}">{{ __('Contact Us') }}</a></li>
    <li class="breadcrumb-item active">{{ __('View Message') }}</li>
@endsection

@section('content')
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">{{ __('View Message') }} #{{ $item->id }}</h5>
        <a href="{{ route('dashboard.contact-us.index') }}" class="btn btn-outline-secondary">{{ __('Back to List') }}</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th style="width: 200px;">{{ __('Message Type') }}</th>
                        <td>{{ $item->message_type ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Sender Name') }}</th>
                        <td>{{ $item->name }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Email') }}</th>
                        <td>{{ $item->email ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Phone') }}</th>
                        <td>{{ $item->phone ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Address') }}</th>
                        <td>{{ $item->message_address ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('City') }}</th>
                        <td>{{ $item->city?->name ?? '-' }}</td>
                    </tr>
                    @if($item->user)
                    <tr>
                        <th>{{ __('Registered User') }}</th>
                        <td>
                            <a href="{{ route('dashboard.users.edit', $item->user_id) }}" target="_blank">
                                {{ $item->user->name }}
                            </a>
                        </td>
                    </tr>
                    @endif
                    <tr>
                        <th>{{ __('Submission Date') }}</th>
                        <td>{{ $item->created_at->format('Y-m-d H:i:s') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Message') }}</th>
                        <td>
                            <div class="p-3 bg-light rounded border">
                                {{ $item->message }}
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
