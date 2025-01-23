@extends('front.layout')
@section('content')

  <!--Page Header Start-->
  <section class="page-header clearfix" style="background-image: url({{ asset('') }}front/assets/images/header.jpg);">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="page-header__wrapper clearfix">
                        <div class="page-header__title">
                            <h2>Terms & Condition</h2>
                        </div>
                        <div class="page-header__menu">
                            <ul class="page-header__menu-list list-unstyled clearfix">
                                <li><a href="{{ route('home') }}">Home</a></li>
                                <li class="active">Terms & Condition</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--Page Header End-->


    <!-- Terms & Condition Starts Here -->


    {!! $page->description !!}

    <!-- Terms & Condition Ends Here -->
@endsection