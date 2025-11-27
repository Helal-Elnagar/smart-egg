@extends('dashboard::layouts.master')
@section('title', 'عرض المدينة')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('dashboard.cities.index') }}">المدن</a></li><li class="breadcrumb-item active">عرض</li>@endsection
@section('content')
<div class="card"><div class="card-header d-flex justify-content-between align-items-center"><h5 class="mb-0">عرض المدينة #{{ $item->id }}</h5><a href="{{ route('dashboard.cities.index') }}" class="btn btn-outline-secondary">عودة للقائمة</a></div>
<div class="card-body"><div class="table-responsive"><table class="table"><tr><th style="width:180px">Name</th><td>{{ $item->name }}</td></tr>
</table></div></div></div>
@endsection