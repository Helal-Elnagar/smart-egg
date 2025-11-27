@extends('landing::layout')

@section('title', $title ?? 'الشروط والأحكام')

@section('content')

 <section class="breadcrumb-sec">
        <div class="container">
            <ol class="breadcrumb">
                <li class="item-home">
                    <a class="bread-link " href="{{ route('landing.home') }}">الرئيسية </a>
                </li>
                <li class="active">
                    <span class="bread-current"> الشروط والأحكام </span>
                </li>
            </ol>
        </div>
    </section>

    <section class="page-terms-sec page-general-sec">
    <div class="container">
        <h3 class="page-sec-head wow  animate__fadeInDown animate__animated">الشروط والأحكام </h3>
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
