@extends('front.layout')
@section('content')

<section class="hero-slider hero-style oveflow-hidden">
        <div class="swiper-container swiper-banner oveflow-hidden">
          <div class="swiper-wrapper oveflow-hidden">
           
          @foreach ($banners as $key => $webbanner)
            <div class="swiper-slide">
                <div class="slide-inner slide-bg-image" data-background="{{ get_uploaded_image_url($webbanner->image, 'banner_image_upload_dir', 'placeholder.png') }}">
                  <div class="container">
                   
                    <div class="row">
                        <div class="col-lg-10">
                            <div data-swiper-parallax="300" class="slide-title">
                                <h2>{{ $webbanner->name }}</h2>
                              </div>
                              <!-- <div data-swiper-parallax="400" class="slide-text">
                                <p>Mover who can join our network of mover across the UAE.</p>
                              </div> -->
                              <a href="#applyform" class="thm-btn">Apply Now</a>
                        </div>
                        <div class="col-lg-2"></div>
                      </div>
                  </div>
                </div>
                <!-- end slide-inner -->
              </div>
              <!-- end swiper-slide -->
              @endforeach
          </div>
         
          <!-- end swiper-wrapper -->
      
          <!-- swipper controls -->
          <div class="swiper-button-next"></div>
          <div class="swiper-button-prev"></div>
          <div class="swiper-pagination"></div>
        </div>
    </section>
      <!-- end of hero slider -->
    <!-- Homepage Slider Ends Here -->

    <!-- New Slider Starts Here -->
    <!-- <section class="hero-area-l1 bg-cover position-relative overflow-hidden" style="background-image: url(assets/images/hero-bg.png);">
        <div class="container">
            <div class="swiper-container newbanne-slider overflow-hidden">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="row justify-content-center align-items-center">
                            <div class="col-lg-6 col-md-12 order-lg-1 order-1">
                                <div class="content">
                                    <h2>Manage your relocation needs on the go</h2>
                                    <p>Thinking of moving home, moving items or finding storage, let Moovzy find you the best quotations from our trusted movers directly from the Moovzy application</p>
                                    <div class="slider-btns">
                                        <a href="#!">
                                            <img src="assets/images/appstore.png" class="img-fluid" alt="">
                                        </a>
                                        <a href="#!">
                                            <img src="assets/images/playstore.png" class="img-fluid" alt="">
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="offset-lg-1 col-lg-5 col-md-12 mb-4 mb-lg-0 order-lg-1 order-0 text-center">
                                <div class="banner-right-img">
                                    <img src="assets/images/slider/slider3.png" class="img-fluid" alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="row justify-content-center align-items-center">
                            <div class="col-lg-6 col-md-12 order-lg-1 order-1">
                                <div class="content">
                                    <h2>Movers you can trust</h2>
                                    <p>The Moovzy network of movers will provide a hassle free experience for all your relation needs</p>
                                    <div class="slider-btns">
                                        <a href="#!">
                                            <img src="assets/images/appstore.png" class="img-fluid" alt="">
                                        </a>
                                        <a href="#!">
                                            <img src="assets/images/playstore.png" class="img-fluid" alt="">
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="offset-lg-1 col-lg-5 col-md-12 mb-4 mb-lg-0 order-lg-1 order-0 text-center">
                                <div class="banner-right-img">
                                    <img src="assets/images/slider/slider4.png" class="img-fluid" alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-pagination"></div>
            </div>
        </div>
    </section> -->
    <!-- New Slider Ends Here -->


    <!-- About Us Starts Here -->
           <?php 
                $about_us_title = \App\Models\AboutusPageSetting::where('meta_key', 'about_us_title')->first();
                $about_us_title = $about_us_title && $about_us_title->meta_value ? $about_us_title->meta_value  : '';
                $about_us_description_1 = \App\Models\AboutusPageSetting::where('meta_key', 'about_us_description_1')->first();
                $about_us_description_1 = $about_us_description_1 && $about_us_description_1->meta_value ? $about_us_description_1->meta_value  : '';
                $about_us_description_2 = \App\Models\AboutusPageSetting::where('meta_key', 'about_us_description_2')->first();
                $about_us_description_2 = $about_us_description_2 && $about_us_description_2->meta_value ? $about_us_description_2->meta_value  : '';

                $about_us_description_3 = \App\Models\AboutusPageSetting::where('meta_key', 'about_us_description_3')->first();
                $about_us_description_3 = $about_us_description_3 && $about_us_description_3->meta_value ? $about_us_description_3->meta_value  : '';

                $about_us_image = \App\Models\AboutusPageSetting::where('meta_key', 'about_us_image')->first();
                $about_us_image = $about_us_image && $about_us_image->meta_value ? $about_us_image->meta_value  : '';
                $about_us_image_title = \App\Models\AboutusPageSetting::where('meta_key', 'about_us_image_title')->first();
                $about_us_image_title = $about_us_image_title && $about_us_image_title->meta_value ? $about_us_image_title->meta_value  : '';
                
                $about_us_phone = \App\Models\AboutusPageSetting::where('meta_key', 'about_us_phone')->first();
                $about_us_phone = $about_us_phone && $about_us_phone->meta_value ? $about_us_phone->meta_value  : '';
                $about_us_email = \App\Models\AboutusPageSetting::where('meta_key', 'about_us_email')->first();
                $about_us_email = $about_us_email && $about_us_email->meta_value ? $about_us_email->meta_value  : '';
            ?>

      <section class="section-gapTop introduction-section" id="aboutus">
        <div class="container">
            <div class="row align-items-center">
                <div class="image-column col-lg-6 col-md-12 col-sm-12  mb-4">
                    <div class="inner-column text-center">
                        <div class="image">
                            <img src="{{$about_us_image}}" class="img-fluid mx-auto" alt="">
                            <div class="projects">{!! $about_us_image_title !!}</div> 
                          </div>
                    </div>
                </div>
                <div class="content-column col-lg-6 col-md-12 col-sm-12  mb-4">
                    <div class="inner-column">
                      <div class="sec-title">
                        <!-- <div class="title">Our introduction</div> -->
                        <h2 class="d-flex flex-wrap align-items-end">{!! $about_us_title !!}</h2>
                      </div>
                      {!! $about_us_description_1 !!}
                      {!! $about_us_description_2 !!}
                      <!-- Contact -->
                      <div class="contact"> <span class="question">Get in Touch</span> <a href="mailto:{{$about_us_email}}">{{$about_us_email}}</a> </div>
                    </div>
                  </div>
            </div>
            {!! $about_us_description_3 !!}
        </div>
      </section>

    <!-- About Us Ends Here -->



    <!-- Services Starts Here -->

      <section class="section-gapTop bg-lightblue pb-40" id="services">
        <div class="container">
            <div class="section-title text-center mb-3">
                <!-- <span class="section-title__tagline">OUR SERVICES</span> -->
                <h2 class="section-title__title">Services We Provide</h2>
                <p class="section_subtitle mb-0">Whether you are looking for home relocation, office relocation, item delivery or even storage service. MOOVZY has you covered with a tailored list of service for you to choose from</p>
            </div>

            <div class="service-list-slider">
            @foreach ($services as $key => $service)
                <div class="service-box h-100 position-relative">
                    <!-- <div class="service-box-icon"> </div> -->
                    <div class="service-img">
                        <img src="{{ get_uploaded_image_url($service->image, 'service_image_upload_dir', 'placeholder.png') }}" class="w-100 img-fluid" alt="">
                    </div>
                    <div class="service-box-content">
                        <h5>{{$service->title}}</h5>
                        @php
                            $description = $service->details;
                            $wordLimit = 100;
                            $words = explode(' ', strip_tags($description));
                            if (count($words) > $wordLimit) {
                                $words = array_slice($words, 0, $wordLimit);
                                $description = implode(' ', $words) . '...';
                            }
                        @endphp
                        <p>{!! $description !!}</p>
                    </div>
                    <a href="#!" data-bs-toggle="modal" data-bs-target="#appmodal" class="service-link-over"></a>
                </div>
                @endforeach
            </div>
        </div>
      </section>

    <!-- Services Ends Here -->

    <!-- Counter Starts Here -->
    <section class="ptb--100 bg-cover-50 d-none" style="background: linear-gradient(0deg, rgba(0, 0, 0, 0.445), rgba(0, 0, 0, 0.479)), url({{ asset('') }}front/assets/images/counter-bg.jpg);">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-3 col-md-6 mb-lg-0 mb-4">
                    <div class="counter-item text-center" data-number="675" style="visibility: visible;">
                        <h4 id="number1" class="number">675</h4>
                        <p>Happy Clients</p>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 mb-lg-0 mb-4">
                    <div class="counter-item text-center" data-number="670" style="visibility: visible;">
                        <h4 id="number2" class="number">670</h4>
                        <p>Delivered Package</p>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 mb-lg-0 mb-4">
                    <div class="counter-item text-center" data-number="895" style="visibility: visible;">
                        <h4 id="number3" class="number">895</h4>
                        <p>Interests</p>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 mb-lg-0 mb-4">
                    <div class="counter-item text-center" data-number="2" style="visibility: visible;">
                        <h4 id="number4" class="number">5</h4>
                        <p>Years in Business</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Counter Ends Here -->


    <!-- Why Choose Us Starts Here -->


    <section class="whychoose-1">
        <div class="container">
            <div class="row">
            <?php 
                $join_title = \App\Models\AboutusPageSetting::where('meta_key', 'join_title')->first();
                $join_title = $join_title && $join_title->meta_value ? $join_title->meta_value  : '';
                $join_form_title = \App\Models\AboutusPageSetting::where('meta_key', 'join_form_title')->first();
                $join_form_title = $join_form_title && $join_form_title->meta_value ? $join_form_title->meta_value  : '';
                $join_form_description = \App\Models\AboutusPageSetting::where('meta_key', 'join_form_description')->first();
                $join_form_description = $join_form_description && $join_form_description->meta_value ? $join_form_description->meta_value  : '';
            ?>
                <div class="col-lg-6 ptb-60">
                    <div class="fh-section-title clearfix  text-left pb-40">
                      <h2>{!!  $join_title !!}</h2>

                    </div>
                    {!! $join_form_description !!}
                </div>
                <div class="col-lg-5 offset-lg-1 ptb-60" id="applyform">
                    <div class="fh-section-title clearfix  text-left pb-40">
                        <h2>{!!  $join_form_title !!}</h2>
                    </div>
                    <form id="joiningrequest" method="post">
                    @csrf
                        <div class="fh-form-1 fh-form">
                            <div class="row fh-form-row">
                                <!-- Your Name -->
                                <div class="col-12 mb-2">
                                    <label for="name">Your Name</label>
                                    <input id="name" name="name" placeholder="Your Name*" type="text">
                                    <div class="error-message"></div> <!-- Error message container -->
                                </div>
                                
                                <!-- Company Name -->
                                <div class="col-12 mb-2">
                                    <label for="company_name">Company Name</label>
                                    <input id="company_name" name="company_name" placeholder="Company Name*" type="text">
                                    <div class="error-message"></div>
                                </div>
                                
                                <!-- Contact Number -->
                                <div class="col-12 mb-2">
                                    <label for="contact_number">Contact Number</label>
                                    <input id="contact_number" name="contact_number" placeholder="Contact number*" type="number">
                                    <div class="error-message"></div>
                                </div>
                                
                                <!-- Company Description -->
                                <div class="col-12 mb-2">
                                    <label for="company_description">Company Description</label>
                                    <textarea id="company_description" name="company_description" rows="4" placeholder="Company description*"></textarea>
                                    <div class="error-message"></div>
                                </div>
                                
                                <!-- Submit Button -->
                                <div class="col-md-12 col-sm-12 col-xs-12">
                                    <button type="submit" class="thm-btn w-100">Apply</button>
                                </div>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us Ends Here -->
@endsection