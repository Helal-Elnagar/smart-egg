
@extends('landing::layout')

@section('title', 'الحفلة')

@section('content')
  <div data-bs-spy="scroll" data-bs-target="#navbar-example">
    <!-- preloader -->
    <div class="preloader-container">
      <div class="preloader"></div>
    </div>
    <!-- End preloader -->

    <!-- main -->
             @include('landing::partials.main')

    <!-- end of main -->

    <!-- Start About -->
           @include('landing::partials.about')
    <!-- End About -->

    <!-- Start features -->
              @include('landing::partials.features')

    <!-- End features -->

    <!-- Start app-screens -->
           @include('landing::partials.screens')

    <!-- End app-screens -->

    <!-- Start Clients Reviews -->
             @include('landing::partials.reviews')

    <!-- End Clients Reviews -->

    <!-- start faq -->
          @include('landing::partials.faq')

    <!-- End faq -->

    <!-- Start download app -->
       @include('landing::partials.download')

    <!-- End download app -->

    <!-- Start contact -->
       @include('landing::partials.contact')

    <!-- End contact -->

    <!-- to top button  -->
    <button class="toTop">
      <i class="fa-light toTop-icon fa-arrow-up"></i>
    </button>
    <!-- end of to top button -->
  </div>
@endsection
