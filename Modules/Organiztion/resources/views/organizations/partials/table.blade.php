@php
  $headers = [
    ['label' => '', 'key' => 'select', 'sortable' => false],
    ['label' => '#', 'key' => 'id', 'sortable' => true],
    ['label' => __('Full Name'), 'key' => 'full_name', 'sortable' => true],
    ['label' => __('Mobile Number'), 'key' => 'mobile_number', 'sortable' => true],
    ['label' => __('Email'), 'key' => 'email', 'sortable' => true],
    ['label' => __('Account Type'), 'key' => 'account_type', 'sortable' => true],
    ['label' => __('Status'), 'key' => 'account_status', 'sortable' => true],
    ['label' => __('Verified'), 'key' => 'otp_verified', 'sortable' => true],
    ['label' => __('Active'), 'key' => 'is_active', 'sortable' => true],
    ['label' => __('Actions'), 'key' => 'actions', 'sortable' => false],
  ];
@endphp

<div class="table-responsive">
    <table class="table table-striped table-hover align-middle mb-0" id="organizations-table">
        <thead>
            <tr>
                @foreach($headers as $h)
                    <th scope="col" data-key="{{ $h['key'] }}" data-sortable="{{ $h['sortable'] ? 1 : 0 }}" class="{{ $h['key'] === 'actions' ? 'text-center' : '' }}">
                        <div class="d-flex align-items-center gap-2 {{ $h['key'] === 'actions' ? 'justify-content-center' : '' }}">
                            @if($h['key'] === 'select')
                                <input type="checkbox" id="select-all" />
                            @else
                                <span>{{ $h['label'] }}</span>
                            @endif
                            @if($h['sortable'])
                                <span class="text-nowrap">
                                    <a href="#" class="text-secondary sort-asc" title="@lang('Sort Ascending')"><i class="bi bi-arrow-up"></i></a>
                                    <a href="#" class="text-secondary sort-desc" title="@lang('Sort Descending')"><i class="bi bi-arrow-down"></i></a>
                                </span>
                            @endif
                        </div>
                    </th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse($items as $item)
                <tr>
                    <td><input type="checkbox" class="row-select" value="{{ $item->id }}" /></td>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->full_name }}</td>
                    <td>{{ $item->mobile_number }}</td>
                    <td>{{ $item->email }}</td>
                    <td>
                        @php $typeMap = ['government'=>__('Government'),'institution'=>__('Institution'),'factory'=>__('Factory'),'company'=>__('Company'),'hospital'=>__('Hospital')]; @endphp
                        {{ $typeMap[$item->account_type] ?? $item->account_type }}
                    </td>
                    <td>
                        @php $statusMap = ['pending'=>__('Pending Review'),'reviewed'=>__('Reviewed'),'approved'=>__('Approved'),'rejected'=>__('Rejected')]; @endphp
                        <span class="badge text-bg-secondary text-capitalize">{{ $statusMap[$item->account_status] ?? $item->account_status }}</span>
                    </td>
                    <td>
                        @if($item->otp_verified)
                            <span class="badge text-bg-success">{{ __('Yes') }}</span>
                        @else
                            <span class="badge text-bg-warning">{{ __('No') }}</span>
                        @endif
                    </td>
                    <td>
                        {!! toggleBooleanView($item, route('dashboard.model.toggle', ['model' => 'Organization', 'id' => $item->id, 'field' => 'is_active', 'module' => 'Organiztion\\App']), 'is_active', 1) !!}
                    </td>
                    <td class="text-center">
                        <div class="btn-group" role="group">
                            <a href="{{ route('dashboard.organizations.show', $item->id) }}" class="btn btn-sm btn-outline-secondary" title="{{ __('View') }}">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('dashboard.organizations.edit', $item->id) }}" class="btn btn-sm btn-outline-primary" title="{{ __('Edit') }}">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <button type="button" class="btn btn-sm btn-outline-danger delete-one-btn" data-id="{{ $item->id }}" title="{{ __('Delete') }}">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($headers) }}" class="text-center text-muted">{{ __('No Data Available') }}</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<x-dashboard::pagination :items="$items" />
