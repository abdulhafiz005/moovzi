@extends('front.layout')
@section('content')

    <!--Page Header Start-->
    <section class="page-header clearfix" style="background-image: url({{ asset('') }}front/assets/images/header.jpg);">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="page-header__wrapper clearfix">
                        <div class="page-header__title">
                            <h2>Contact Us</h2>
                        </div>
                        <div class="page-header__menu">
                            <ul class="page-header__menu-list list-unstyled clearfix">
                                <li><a href="{{ route('home') }}">Home</a></li>
                                <li class="active">Contact Us</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--Page Header End-->


    <section class="contact-page pt-60 pb-60">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="contact-page__left">
                        <div class="section-title">
                            <span class="section-title__tagline">Get in touch with us!</span>
                            <h2 class="section-title__title">We Always Ready to Hear From You</h2>
                        </div>
                        <form id="contactform" action="{{ route('contactus.submit') }}" method="post" novalidate="novalidate">
                            @csrf
                            <div class="row">
                                <div class="col-lg-6 mb-4">
                                    <label for="name">Your Name</label>
                                    <input name="name" id="name" value="" placeholder="Your Name*" required type="text">
                                </div>
                                <div class="col-lg-6 mb-4">
                                    <label for="email">Your Email</label>
                                    <input name="email" id="email" value="" placeholder="Your Email*" type="email">
                                </div>
                                <div class="col-lg-6 mb-4">
                                    <label for="phone">Phone Number</label>
                                    <input name="phone" id="phone" value="" placeholder="Phone Number*" required type="number">
                                </div>
                                <div class="col-lg-6 mb-4">
                                    <label for="subject">Subject</label>
                                    <input name="subject" id="subject" value="" placeholder="Subject" type="text">
                                </div>
                                <div class="col-12 mb-4">
                                    <label for="message">Message</label>
                                    <textarea placeholder="Message" style="resize: none;" name="message" id="message" cols="30" rows="4"></textarea>
                                </div>
                                <div class="col-12 mb-4">
                                    <button type="submit" class="thm-btn w-100">Send Message</button>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>
                <div class="col-lg-5 offset-lg-1">
                    <div class="contact-page__right">
                        <div class="section-title mb-3">
                            <h2 class="section-title__title">Have any question?</h2>
                            <p class="section_subtitle">Whether you are looking for home relocation, office relocation, item delivery or even storage service. MOOVZY has you covered with a tailored list of service for you to choose from</p>
                        </div>
                        <div class="contact_info_list">
                            <ul>
                                <li>
                                    <i class="fas fa-phone-alt"></i>
                                    <span>
                                        <h6>Call Us</h6>
                                        <a href="tel:+971-123456789">+971-123456789</a>
                                    </span>
                                </li>
                                <li>
                                    <i class="fas fa-envelope-open"></i>
                                    <span>
                                        <h6>Email Us</h6>
                                        <a href="mailto:info@moovzy.ae">info@moovzy.ae</a>
                                    </span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection