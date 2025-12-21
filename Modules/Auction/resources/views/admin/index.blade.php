@extends('dashboard::layouts.master')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3>{{ __('Auctions') }}</h3>
        </div>
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Organization</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($auctions as $auction)
                        <tr>
                            <td>{{ $auction->id }}</td>
                            <td>{{ $auction->organization?->name ?? $auction->organization?->full_name }}</td>
                            <td>{{ $auction->status->label() }}</td>
                            <td>
                                <a href="{{ route('admin.auctions.show', $auction->id) }}" class="btn btn-sm btn-primary">{{ __('Show') }}</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $auctions->links() }}
        </div>
    </div>
@endsection
