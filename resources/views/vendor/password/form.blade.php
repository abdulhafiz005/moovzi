@extends('front.layout')
@section('header')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
     <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>
     <style>
     
     :root {
    --body-font: 'Poppins', sans-serif;
    --gray-color: #757783;
    --black-color: #000;
    --white-color: #fff;
    --primary-color: #2e3280;
    --secondary-color: #f1586c;
    --light-blue: #F7F8FD;
}
     
        label {
            font-size: 1rem;
            font-weight: 500;
            color: var(--black-color);
        }
        
        
        input {
            width: 100%;
            outline: none;
            border: 1px solid #d1d2e1;
            border-radius: 5px !important;
            padding: 3px 20px;
            height: 56px;
            color: #000 !important;
            border-color: #d1d2e1 !important;
            background-color: #f8f8f8;
            font-size: 15px;
            font-weight: 600;
            /* margin-bottom: 20px; */
        }
        
        input::-webkit-input-placeholder, textarea::-webkit-input-placeholder { /* Edge */
            color: var(--gray-color);
            font-weight: 400;
          }
          
          input:-ms-input-placeholder, textarea:-ms-input-placeholder { /* Internet Explorer 10-11 */
            color: var(--gray-color);
            font-weight: 400;
          }
          
          input::placeholder, textarea::placeholder {
            color: var(--gray-color);
            font-weight: 400;
          }
          
          .contact-widget .contact i, .contact-widget .contact svg {
                color: var(--secondary-color) !important;
                float: left !important;
                font-size: 38px !important;
                /* margin-top: -5px; */
                margin-top: 10px !important;
            }
            
            textarea:focus, input:focus {
                color: var(--primary-color);
                border-color: var(--primary-color);
                background-color: var(--white-color);
              }

     </style>
@stop
@section('content')



    <section class="contact-page pt-60 pb-60">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-10 col-md-6 col-lg-6">
                 <div class="section-title">
                            <h2 class="section-title__title">{{$page_title}}</h2>
                        </div>
                        @if ($errors->any())
    <!--<div class="alert alert-danger">-->
    <!--    <ul>-->
    <!--        @foreach ($errors->all() as $error)-->
    <!--            <li>{{ $error }}</li>-->
    <!--        @endforeach-->
    <!--    </ul>-->
    <!--</div>-->
@endif
                <form method="POST" id="create-password-form" action="{{ route('vendor-password.update') }}">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">
                    <div class="row">
                        <!--<div class="col-md-12 text-center mb-4">-->
                        <!--    <img alt="logo" src="{{ asset('') }}admin-assets/assets/img/logo.svg" style="width: 150px;" class="theme-logo">-->
                        <!--</div>-->
                        <div class="col-md-12">
                           <label for="inputPassword" class="">Password</label>
                            {{-- <input id="password" type="password" class="@error('password') is-invalid @enderror" name="password" required autocomplete="current-password" /> --}}
                            <div class="input-group mb-4">
                                <div class="input-group-append" style="display: block; margin-left: auto; margin-top: 14px; margin-bottom: -44px; z-index: 5;">
                                    <span class="input-group-text" onclick="password_show_hide();" style="background: transparent; border-color: transparent;">
                                        <i class="fas fa-eye" id="show_eye"></i>
                                        <i class="fas fa-eye-slash d-none" id="hide_eye"></i>
                                    </span>
                                </div>
                                <input id="password" type="password" class="@error('password') is-invalid @enderror" name="password"/>
                                @if ($errors->has('password'))
                                    <span class="invalid-feedback" role="alert" style="display:block;">
                                        <strong>{{ $errors->first('password') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <label for="inputPassword" class="">Confirm Password</label>
                            {{-- <input id="password" type="password" class="@error('password') is-invalid @enderror" name="password" required autocomplete="current-password" /> --}}
                            <div class="input-group mb-4">
                                <div class="input-group-append" style="display: block; margin-left: auto; margin-top: 14px; margin-bottom: -44px; z-index: 5;">
                                    <span class="input-group-text" onclick="confirm_password_show_hide();" style="background: transparent; border-color: transparent;">
                                        <i class="fas fa-eye" id="confirm_show_eye"></i>
                                        <i class="fas fa-eye-slash d-none" id="confirm_hide_eye"></i>
                                    </span>
                                </div>
                                <input id="password_confirmation" type="password" class="@error('password_confirmation') is-invalid @enderror" name="password_confirmation" required />
                                @if ($errors->has('password_confirmation'))
                                    <span class="invalid-feedback" role="alert" style="display:block;">
                                        <strong>{{ $errors->first('password_confirmation') }}</strong>
                                    </span>
                                @endif
                            </div>
                            <button type="submit" class="thm-btn w-100 m-0 mb-4">Create</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@stop
    
    @section('script')
    <!-- BEGIN GLOBAL MANDATORY SCRIPTS -->
    <script src="{{ asset('admin-assets/assets/js/libs/jquery-3.1.1.min.js') }}"></script>
    <script src="{{ asset('admin-assets/bootstrap/js/popper.min.js') }}"></script>
    <script src="{{ asset('admin-assets/bootstrap/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('admin-assets/plugins/jqvalidation/jqBootstrapValidation-1.3.7.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.3/jquery.validate.js"></script>
    <script src="{{ asset('admin-assets/plugins/notification/toastr/toastr.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/js/all.min.js" integrity="sha512-8pHNiqTlsrRjVD4A/3va++W1sMbUHwWxxRPWNyVlql3T+Hgfd81Qc6FC5WMXDC+tSauxxzp1tgiAvSKFu1qIlA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="{{ asset('admin-assets/assets/js/app.js') }}"></script>
<script src="{{ asset('js/app.js') }}"></script>
    <script>
        // Toaster options
        toastr.options = {
            "closeButton": false,
            "debug": false,
            "newestOnTop": false,
            "progressBar": false,
            "rtl": false,
            "positionClass": "toast-top-right",
            "preventDuplicates": false,
            "onclick": null,
            "showDuration": 300,
            "hideDuration": 1000,
            "timeOut": 2000,
            "extendedTimeOut": 1000,
            "showEasing": "swing",
            "hideEasing": "linear",
            "showMethod": "fadeIn",
            "hideMethod": "fadeOut"
        }

        $(document).ready(function() {
        @if (\Session::has('error') && \Session::get('error') != null)
            toastr["error"]("{{\Session::get('error')}}");
        @endif

        })

        function password_show_hide() {
        var x = document.getElementById("password");
        var show_eye = document.getElementById("show_eye");
        var hide_eye = document.getElementById("hide_eye");
        hide_eye.classList.remove("d-none");
        if (x.type === "password") {
            x.type = "text";
            show_eye.style.display = "none";
            hide_eye.style.display = "block";
        } else {
            x.type = "password";
            show_eye.style.display = "block";
            hide_eye.style.display = "none";
        }
    }

            function confirm_password_show_hide() {
                var x = document.getElementById("password_confirmation");
                var show_eye = document.getElementById("confirm_show_eye");
                var hide_eye = document.getElementById("confirm_hide_eye");
                hide_eye.classList.remove("d-none");
                if (x.type === "password") {
                    x.type = "text";
                    show_eye.style.display = "none";
                    hide_eye.style.display = "block";
                } else {
                    x.type = "password";
                    show_eye.style.display = "block";
                    hide_eye.style.display = "none";
                }
            }
    $(document).on('click', '.main-btn.secondary-btn.btn-hover', function() {
        $('.btn-close').trigger('click');
});
    </script>

<?php if(isset($_GET['acknowledge'])){ ?>
    
    <script>
        App.initFormView();
        var m = 'Thanks for acknowledging the quote acceptance mail. You will get one more email with the customer details.';
        App.alert(m, 'Thanks!','success');
                            
    </script>
    <?php } ?>

    <!-- END GLOBAL MANDATORY SCRIPTS -->
    @stop
