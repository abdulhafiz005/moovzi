<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{$page_title}}</title>

    <!-- Favicons Starts Here -->
    <link rel="apple-touch-icon" sizes="57x57" href="{{ asset('') }}front/assets/images/favicon/apple-icon-57x57.png">
    <link rel="apple-touch-icon" sizes="60x60" href="{{ asset('') }}front/assets/images/favicon/apple-icon-60x60.png">
    <link rel="apple-touch-icon" sizes="72x72" href="{{ asset('') }}front/assets/images/favicon/apple-icon-72x72.png">
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('') }}front/assets/images/favicon/apple-icon-76x76.png">
    <link rel="apple-touch-icon" sizes="114x114" href="{{ asset('') }}front/assets/images/favicon/apple-icon-114x114.png">
    <link rel="apple-touch-icon" sizes="120x120" href="{{ asset('') }}front/assets/images/favicon/apple-icon-120x120.png">
    <link rel="apple-touch-icon" sizes="144x144" href="{{ asset('') }}front/assets/images/favicon/apple-icon-144x144.png">
    <link rel="apple-touch-icon" sizes="152x152" href="{{ asset('') }}front/assets/images/favicon/apple-icon-152x152.png">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('') }}front/assets/images/favicon/apple-icon-180x180.png">
    <link rel="icon" type="image/png" sizes="192x192"  href="{{ asset('') }}front/assets/images/favicon/android-icon-192x192.png">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('') }}front/assets/images/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('') }}front/assets/images/favicon/favicon-96x96.png">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('') }}front/assets/images/favicon/favicon-16x16.png">
    <link rel="manifest" href="{{ asset('') }}front/assets/images/favicon/manifest.json">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="{{ asset('') }}front/assets/images/favicon/ms-icon-144x144.png">
    <meta name="theme-color" content="#ffffff">
    <!-- Favicons Ends Here -->

    <!-- Fonts Linking Starts Here -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <!-- Fonts Linking Ends Here -->

    <!-- CSS Linking Starts Here -->
    <link rel="stylesheet" href="{{ asset('') }}front/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('') }}front/assets/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('') }}front/assets/css/slick.min.css">
    <link rel="stylesheet" href="{{ asset('') }}front/assets/css/swiper-bundle.min.css">
    <link rel="stylesheet" href="{{ asset('') }}front/assets/css/global.css">
    <link rel="stylesheet" href="{{ asset('') }}front/assets/css/spacing.css">
    <link rel="stylesheet" href="{{ asset('') }}front/assets/css/menu.css">
    <!-- <link rel="stylesheet" href="assets/css/newslider.css"> -->
    <link rel="stylesheet" href="{{ asset('') }}front/assets/css/homepage-slider.css">
    <link rel="stylesheet" href="{{ asset('') }}front/assets/css/app.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">     
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- CSS Linking Ends Here -->
    @yield('header')
</head>
<style>
    /* Error Field Styling */
.error-field {
    border: 1px solid red !important;
}

/* Error Message Styling */
.error-message {
    color: red;
    font-size: 12px;
    margin-top: 5px;
 
}

</style>    
<body>


    <!-- Header Starts Here -->

    <header class="main-header main-header--one clearfix">
        <div class="main-header--one__top clearfix">
            <div class="container">
                <div class="main-header--one__top-inner clearfix">
                    <div class="main-header--one__top-left">
                        <div class="main-header--one__top-logo">
                            <a href="{{route('home')}}"><img src="{{ asset('') }}front/assets/images/logo.svg" alt="" /></a>
                        </div>
                    </div>
                    <?php 
              
                $contact_number = \App\Models\ContactusSetting::where('meta_key', 'contact_number')->first();
                $contact_number = $contact_number && $contact_number->meta_value ? $contact_number->meta_value  : '';
               
                $office_timings = \App\Models\ContactusSetting::where('meta_key', 'office_timings')->first();
                $office_timings = $office_timings && $office_timings->meta_value ? $office_timings->meta_value  : '';
                $facebook_link = \App\Models\ContactusSetting::where('meta_key', 'facebook_link')->first();
                $facebook_link = $facebook_link && $facebook_link->meta_value ? $facebook_link->meta_value  : '';
                $instagram_link = \App\Models\ContactusSetting::where('meta_key', 'instagram_link')->first();
                $instagram_link = $instagram_link && $instagram_link->meta_value ? $instagram_link->meta_value  : '';
                $twitter_link = \App\Models\ContactusSetting::where('meta_key', 'twitter_link')->first();
                $twitter_link = $twitter_link && $twitter_link->meta_value ? $twitter_link->meta_value  : '';
                $pinterest_link = \App\Models\ContactusSetting::where('meta_key', 'pinterest_link')->first();
                $pinterest_link = $pinterest_link && $pinterest_link->meta_value ? $pinterest_link->meta_value  : '';
            ?>
    
                    <div class="main-header--one__top-right clearfix">
                        <ul class="main-header--one__top-social-link list-unstyled clearfix">
                            {{-- <li>
                                <a href="{{$twitter_link}}" target="_blank"><i class="fab fa-twitter"></i></a>
                            </li>
                            <li>
                                <a href="{{$facebook_link}}" target="_blank"><i class="fab fa-facebook"></i></a>
                            </li>
                            <li>
                                <a href="{{$pinterest_link}}" target="_blank"><i class="fab fa-pinterest-p"></i></a>
                            </li> --}}
                            <li>
                                <a href="{{$instagram_link}}" target="_blank"><i class="fab fa-instagram"></i></a>
                            </li>
                        </ul>
               
    
                        <div class="main-header--one__top-contact-info clearfix">
                            <ul class="main-header--one__top-contact-info-list list-unstyled">
                                <li class="main-header--one__top-contact-info-list-item">
                                    <div class="icon">
                                        <i class="fas fa-phone-alt"></i>
                                    </div>
                                    <div class="text">
                                        <h6>Contact Us</h6>
                                        <p><a href="tel:{{$contact_number}}">{{$contact_number}}</a></p>
                                    </div>
                                </li>
                                <li class="main-header--one__top-contact-info-list-item">
                                    <div class="icon">
                                        <i class="fas fa-clock"></i>
                                    </div>
                                    <div class="text">
                                        <h6>Monday - Friday</h6>
                                        <p>{!! $office_timings !!}</p>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="main-header-one__bottom menu-item-custom clearfix">
            <div class="container">
                <div class="main-header-one__bottom-inner clearfix">
                    <nav class="main-menu main-menu--1">
                        <div class="main-menu__inner">
                            <a href="#" class="mobile-nav__toggler"><i class="fa fa-bars"></i></a>
    
                            <div class="left">
                                <ul class="main-menu__list">
                                    <li><a href="{{route('home')}}">Home</a></li>
                                    <li><a href="{{route('home')}}#aboutus">About Us</a></li>
                                    <li><a href="{{route('home')}}#services">Services</a></li>
    
                                    <!-- <li class="dropdown">
                                        <a href="#!">
                                            Our Services
                                        </a>
                                        <ul>
                                            <li><a href="#!">Domestic Home Relocation</a></li>
    
                                            <li><a href="#!">International Home Relocation</a></li>
    
                                            <li><a href="#!">Office Relocation</a></li>
    
                                            <li><a href="#!">Storage Services</a></li>
    
                                            <li><a href="#!">Vehicle Relocation</a></li>
                                            <li><a href="#!">Item Removal</a></li>
                                            <li><a href="#!">Item Delivery </a></li>
                                        </ul>
                                    </li> -->
                                    <li><a href="{{route('contactus')}}">Contact</a></li>
                                </ul>
                            </div>
    
                            <div class="right">
                                <div class="main-menu__right">
                                    <div class="main-menu__right-cart-search">
                                        <div class="main-menu__right-search-box">
                                            <a href="{{route('vendor.login')}}" class="thm-btn search-toggler">For companies</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </header>
    
    <div class="stricky-header stricked-menu menu-item-custom main-menu">
        <div class="sticky-header__content"></div>
        <!-- /.sticky-header__content -->
    </div>
    <!-- /.stricky-header -->


    <div class="mobile-nav__wrapper">
        <div class="mobile-nav__overlay mobile-nav__toggler"></div>
        <!-- /.mobile-nav__overlay -->
        <div class="mobile-nav__content">
            <span class="mobile-nav__close mobile-nav__toggler"><i class="fa fa-times"></i></span>

            <div class="logo-box">
                <a href="#" aria-label="logo image"><img src="{{ asset('') }}front/assets/images/logo-white.svg" class="img-fluid" width="155" alt="" /></a>
            </div>
            <!-- /.logo-box -->
            <div class="mobile-nav__container"></div>
            <!-- /.mobile-nav__container -->

            <ul class="mobile-nav__contact list-unstyled">
                <li>
                    <i class="fas fa-phone-alt"></i>
                    <a href="#!">{!!$office_timings!!}</a>
                </li>
                <li>
                    <i class="fas fa-clock"></i>
                    <a href="tel:+971-123456789">Contact Us<br> {{$contact_number}}</a>
                </li>
            </ul><!-- /.mobile-nav__contact -->
            <div class="mobile-nav__top">
                <div class="mobile-nav__social">
                    <a href="#" class="fab fa-twitter"></a>
                    <a href="#" class="fab fa-facebook-square"></a>
                    <a href="#" class="fab fa-pinterest-p"></a>
                    <a href="#" class="fab fa-instagram"></a>
                </div><!-- /.mobile-nav__social -->
            </div><!-- /.mobile-nav__top -->
        </div>
        <!-- /.mobile-nav__content -->
    </div>
    <!-- /.mobile-nav__wrapper -->
    

    <!-- Header Ends Here -->
    @yield('content')



    <!-- Footer Starts Here -->
    <?php 
                $toll_free_number = \App\Models\ContactusSetting::where('meta_key', 'toll_free_number')->first();
                $toll_free_number = $toll_free_number && $toll_free_number->meta_value ? $toll_free_number->meta_value  : '';
                $contact_number = \App\Models\ContactusSetting::where('meta_key', 'contact_number')->first();
                $contact_number = $contact_number && $contact_number->meta_value ? $contact_number->meta_value  : '';
                $whatsapp_number = \App\Models\ContactusSetting::where('meta_key', 'whatsapp_number')->first();
                $whatsapp_number = $whatsapp_number && $whatsapp_number->meta_value ? $whatsapp_number->meta_value  : '';
                $email = \App\Models\ContactusSetting::where('meta_key', 'email')->first();
                $email = $email && $email->meta_value ? $email->meta_value  : '';
                $address = \App\Models\ContactusSetting::where('meta_key', 'address')->first();
                $address = $address && $address->meta_value ? $address->meta_value  : '';
                $office_timings = \App\Models\ContactusSetting::where('meta_key', 'office_timings')->first();
                $office_timings = $office_timings && $office_timings->meta_value ? $office_timings->meta_value  : '';
                $facebook_link = \App\Models\ContactusSetting::where('meta_key', 'facebook_link')->first();
                $facebook_link = $facebook_link && $facebook_link->meta_value ? $facebook_link->meta_value  : '';
                $instagram_link = \App\Models\ContactusSetting::where('meta_key', 'instagram_link')->first();
                $instagram_link = $instagram_link && $instagram_link->meta_value ? $instagram_link->meta_value  : '';
                $twitter_link = \App\Models\ContactusSetting::where('meta_key', 'twitter_link')->first();
                $twitter_link = $twitter_link && $twitter_link->meta_value ? $twitter_link->meta_value  : '';
                $pinterest_link = \App\Models\ContactusSetting::where('meta_key', 'pinterest_link')->first();
                $pinterest_link = $pinterest_link && $pinterest_link->meta_value ? $pinterest_link->meta_value  : '';
            ?>
    <div class="footer-widgets bg-cover widgets-area">
        <div class="contact-widget">
            <div class="container">
                <div class="row align-items-center">
                    <div class="contact col-lg-3 col-md-6 mb-4 mb-lg-0">
                        <a href="#" class="footer-logo"><img src="{{ asset('') }}front/assets/images/logo-white.svg" class="img-fluid" width="220" alt="Footer Logo"></a>
                    </div>
                    <div class="contact col-lg-3 col-md-6 mb-4 mb-lg-0 d-none">
                        <i class="fas fa-map-marker-alt"></i>
                        <p>Address : Moovzy,</p>
                        <h4>{!!$address!!}</h4></div>
                    <div class="contact col-lg-3 col-md-6 mb-4 mb-lg-0 d-none">
                        <i class="fas fa-phone-alt"></i>
                        <p>Toll Free Number :</p>
                        <h4>{{$toll_free_number}}</h4></div>
                    <div style="width:50%;"></div>
                    <div class="contact col-lg-3 col-md-6">
                        <i class="fas fa-clock"></i>
                        <p>Opening Hours :</p>
                        <h4>{!!$office_timings!!}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-sidebars">
            <div class="container">
                <div class="row">
                    <div class="footer-sidebar footer-1 col-xs-12 col-lg-4 col-md-12 mb-4 mb-lg-0">
                        <div class="widget widget_text">
                            <h4 class="widget-title">About MOOVZY</h4>
                            <div class="textwidget">
                                <p>MOOVZY provides its customers with relocation quote for a number of services and takes the hassle out of having to spend hours online and making everything conveniently available on the MOOVZY app</p>
                            </div>
                        </div>
                        
                        <div class="widget footer-social-links-widget mt-4">
                            <div class="list-social style-1">
                                <a href="{{$facebook_link}}" target="_blank"><i class="fab fa-facebook"></i></a>
                                <a href="{{$twitter_link}}" target="_blank"><i class="fab fa-twitter"></i></a>
                                <a href="{{$instagram_link}}" target="_blank"><i class="fab fa-instagram"></i></a>
                                <!-- <a href="#" target="_blank"><i class="fab fa-twitter"></i></a> -->
                            </div>
                        </div>
                    </div>
                    <div class="footer-sidebar footer-2 col-xs-12 offset-lg-1 col-lg-4 col-md-6 mb-4 mb-lg-0">
                        <div class="widget widget_nav_menu">
                            <h4 class="widget-title">Useful Links</h4>
                            <div class="menu-service-menu-container">
                                <ul class="menu">
                                    <li><a href="{{route('home')}}#aboutus">About Us</a></li>
                                    <li><a href="{{route('home')}}#services">Services</a></li>
                                    <li><a href="{{route('terms-and-conditions')}}">Terms & Condition</a></li>
                                    <li><a href="{{route('privacy-policy')}}">Privacy Policy</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="footer-sidebar footer-4 col-xs-12 col-lg-3 col-md-12">
                        <div class="widget widget_nav_menu">
                            <h4 class="widget-title">Download App</h4>
                            <div class="download-appbtns mt-2 mb-2">
                                <a href="#!">
                                    <img src="{{ asset('') }}front/assets/images/appstore.png" class="img-fluid mb-4" width="180" alt="">
                                </a>
                                <a href="#!">
                                    <img src="{{ asset('') }}front/assets/images/playstore.png" class="img-fluid" width="180" alt="">
                                </a>
                            </div>
                            <!-- <h4 class="widget-title">Quick links</h4>
                            <div class="menu-service-menu-container">
                                <ul class="menu">
                                    <li><a href="#">Storage Services</a></li>
                                    <li><a href="#">Vehicle Relocation</a></li>
                                    <li><a href="#">Item Removal</a></li>
                                    <li><a href="#">Item Delivery</a></li>
                                </ul>
                            </div> -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <footer class="site-footer">
            <div class="container">
                <div class="row">
                    <div class="footer-copyright col-12 text-center">
                        <div class="site-info text-white">Copyright @  <script>document.write(new Date().getFullYear())</script> <a href="#" text-white>Moovzy</a>, All Right Reserved </div>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <a href="#" data-target="html" class="scroll-to-target scroll-to-top"><i class="fa fa-angle-up"></i></a>

    <a target="_blank" class="c-btn-whatsapp" href="https://wa.me/{{$whatsapp_number}}">
        <i class="fab fa-whatsapp"></i>
    </a>
    <a target="_blank" class="c-btn-phone" href="tel:{{$contact_number}}">
        <i class="fas fa-phone-alt"></i>
    </a>
    <a target="_blank" class="c-btn-mail" href="mailto:{{$email}}">
        <i class="fas fa-envelope"></i>
    </a>

    
    <!-- Modal -->
    <div class="modal fade" id="appmodal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center">
                <h4>Download the MOOVZY app to book the service.</h4>
                <div class="download-appbtns mt-4 mb-4">
                    <a href="#!">
                        <img src="{{ asset('') }}front/assets/images/appstore.png" class="img-fluid mr-2" width="180" alt="">
                    </a>
                    <a href="#!">
                        <img src="{{ asset('') }}front/assets/images/playstore.png" class="img-fluid" width="180" alt="">
                    </a>
                </div>
                <button type="button" class="thm-btn mt-2" style="margin-left: auto; display: block; height: 44px; line-height: 10px; width: 100px; text-align: center; padding: 0; background: #4b77f3;" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
        </div>
    </div>

    

    <!-- Footer Ends Here -->

    <!-- Script Linking Starts Here -->
    <script src="{{ asset('') }}front/assets/js/jquery-3.6.4.min.js"></script>
    <script src="{{ asset('') }}front/assets/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('') }}front/assets/js/slick.min.js"></script>
    <script src="{{ asset('') }}front/assets/js/swiper-bundle.min.js"></script>
    <script src="{{ asset('') }}front/assets/js/app.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/jquery.validate.min.js"></script>

    <!-- Script Linking Ends Here -->
</body>
<script>
$(document).ready(function() {
    // Apply jQuery validation to the form
    $("#joiningrequest").validate({
        rules: {
            name: {
                required: true,
                minlength: 3
            },
            company_name: {
                required: true,
                minlength: 3
            },
            contact_number: {
                required: true,
                digits: true,
                minlength: 10
            },
            company_description: {
                required: true,
                minlength: 10
            }
        },
        messages: {
            name: {
                required: "Please enter your name",
                minlength: "Name should be at least 3 characters"
            },
            company_name: {
                required: "Please enter your company name",
                minlength: "Company name should be at least 3 characters"
            },
            contact_number: {
                required: "Please enter your contact number",
                digits: "Contact number must be digits only",
                minlength: "Contact number must be at least 10 digits"
            },
            company_description: {
                required: "Please enter a company description",
                minlength: "Description should be at least 10 characters"
            }
        },
        // Highlight error fields with red border
      
        // On form submit
        submitHandler: function(form) {
            submitForm();
        }
    });

    // Ajax form submission function
    function submitForm() {
        var formData = $("#joiningrequest").serialize(); // Serialize the form data
        
        // Clear previous error messages before sending the AJAX request
        $(".error-message").text('').hide();
        $(".error-field").removeClass("error-field");

        $.ajax({
            url: "{{ route('join_request.store') }}", // Your route to handle the form submission
            type: "POST",
            data: formData,
            success: function(response) {
                if(response.success) {
                    Swal.fire({
                    toast: true,
                    position: 'top-end', 
                    icon: 'success', 
                    title: response.message, 
                    showConfirmButton: false, 
                    timer: 3000, 
                    timerProgressBar: true, 
                });
                    $("#joiningrequest")[0].reset(); // Reset the form after successful submission
                } else {
                    alert('Something went wrong. Please try again.');
                }
            },
            error: function(response) {
                // Loop through each field in the response and show the error message below the respective field
                $.each(response.responseJSON.errors, function(field, message) {
                    // Display the error message under the respective field
                    $("#" + field).addClass("error-field");
                    $("#" + field).next('.error-message').text(message).show();
                });
            }
        });
    }
});


$(document).ready(function() {
    $("#contactform").on("submit", function(e) {
        e.preventDefault();  // Prevent the form from submitting normally

        // Reset previous errors
        $(".error-message").remove(); 

        // Validate the form using jQuery
        var formData = new FormData(this);

        $.ajax({
            url: "{{ route('contactus.submit') }}",  // URL for the contact-us route
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {

                    Swal.fire({
                        toast: true,
                        position: 'top-end', 
                        icon: 'success', 
                        title: response.message, 
                        showConfirmButton: false, 
                        timer: 3000, 
                        timerProgressBar: true, 
                    });
                    $("#contactform")[0].reset();
                } else {
                    alert("Something went wrong. Please try again later.");
                }
            },
            error: function(response) {
                
                $.each(response.responseJSON.errors, function(field, messages) {
                    // Get the first error message (in case there are multiple errors)
                    var errorMessage = messages[0];

                    // Find the input element by its id
                    var inputField = $("#" + field);

                    // Dynamically create a new div element to show the error message
                    var errorDiv = $('<div class="error-message" style="color: red; margin-top: 5px;"></div>');

                    // Append the error message to the field's parent (after the input field)
                    errorDiv.text(errorMessage);
                    inputField.after(errorDiv);
                });
            }
        });
    });
});



</script>
@yield('script')
@stack('js')
</html>