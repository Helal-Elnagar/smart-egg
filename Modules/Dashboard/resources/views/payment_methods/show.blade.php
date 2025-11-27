@extends('dashboard::layouts.master')

@section('title', __('payment_methods.view_payment_method', ['id' => $item->id]))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard.payment_methods.index') }}">{{ __('Payment Methods') }}</a></li>
    <li class="breadcrumb-item active">{{ __('payment_methods.show') }}</li>
@endsection

@section('content')
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">{{ __('payment_methods.view_payment_method', ['id' => $item->id]) }}</h5>
            <div>
                <a href="{{ route('dashboard.payment_methods.edit', $item->id) }}" class="btn btn-primary">
                    <i class="bi bi-pencil me-1"></i> {{ __('Edit') }}
                </a>
                <a href="{{ route('dashboard.payment_methods.index') }}" class="btn btn-outline-secondary">
                    {{ __('Back') }}
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <tbody>
                        <tr>
                            <th style="width: 180px">{{ __('Name') }}</th>
                            <td>{{ $item->name }}</td>
                        </tr>
                        <tr>
                            <th>{{ __('Status') }}</th>
                            <td>
                                @if($item->is_active)
                                    <span class="badge bg-success">{{ __('payment_methods.active') }}</span>
                                @else
                                    <span class="badge bg-danger">{{ __('payment_methods.inactive') }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>{{ __('Image') }}</th>
                            <td>
                                @if($item->image_url)
                                    <img src="{{ $item->image_url }}" alt="{{ $item->name }}" 
                                         style="max-width: 300px; max-height: 300px; object-fit: contain;" 
                                         class="img-thumbnail">
                                @else
                                    <span class="text-muted">لا توجد صورة</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>{{ __('payment_methods.created_at') }}</th>
                            <td>{{ $item->created_at->format('Y-m-d H:i:s') }}</td>
                        </tr>
                        <tr>
                            <th>تاريخ التحديث</th>
                            <td>{{ $item->updated_at->format('Y-m-d H:i:s') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
