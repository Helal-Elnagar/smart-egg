@extends('landing::layout')

@section('title', $title ?? 'من نحن')

@section('content')

 <section class="breadcrumb-sec">
        <div class="container">
            <ol class="breadcrumb">
                <li class="item-home">
                    <a class="bread-link " href="{{ route('landing.home') }}">الرئيسية </a>
                </li>
                <li class="active">
                    <span class="bread-current"> من نحن </span>
                </li>
            </ol>
        </div>
    </section>


  <section class="page-about-sec page-general-sec">
        <div class="container">
            <h3 class="page-sec-head">من نحن</h3>
            @if(isset($content))
                <div class="page-sec-para">{!! $content !!}</div>
            @else
                <p class="page-sec-para">لا توجد بيانات حالياً.</p>
            @endif
        </div>
    </section>
       @include('landing::partials.download')
       @include('landing::partials.contact')

@endsection
