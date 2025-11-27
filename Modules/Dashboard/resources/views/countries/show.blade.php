@extends('dashboard::layouts.master')
@section('title', 'عرض الدولة')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('dashboard.countries.index') }}">الدول</a></li><li class="breadcrumb-item active">عرض</li>@endsection
@section('content')
<div class="card"><div class="card-header d-flex justify-content-between align-items-center"><h5 class="mb-0">عرض الدولة #{{ $item->id }}</h5><a href="{{ route('dashboard.countries.index') }}" class="btn btn-outline-secondary">عودة للقائمة</a></div>
<div class="card-body"><div class="table-responsive"><table class="table"><tr><th style="width:180px">Name</th><td>{{ $item->name }}</td></tr>
<tr><th style="width:180px">Key</th><td>{{ $item->key }}</td></tr>
<tr><th style="width:180px">Currency</th><td>{{ $item->currency }}</td></tr>
<tr><th style="width:180px">Currency code</th><td>{{ $item->currency_code }}</td></tr>
<tr><th style="width:180px">Iso2</th><td>{{ $item->iso2 }}</td></tr>
<tr><th style="width:180px">Iso3</th><td>{{ $item->iso3 }}</td></tr>
<tr><th style="width:180px">Flag</th><td>{{ $item->flag }}</td></tr>
</table></div></div></div>
@endsection