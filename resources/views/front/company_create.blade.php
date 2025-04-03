@extends('front.layout')
@section('header')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
     <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>
     <style>
         .select2-container--default .select2-selection--single {
            border: 1px solid #eee;
            border-radius: 5px;
            padding: 3px 20px;
            height: 56px;
            border-color: #d1d2e1;
            background-color: #f8f8f8;
            font-size: 15px;
            font-weight: 600;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 50px;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 50px;
        }
        .select2-container--default .select2-selection--multiple {
            border: 1px solid #eee;
            border-radius: 5px;
            padding: 3px 20px;
            min-height: 56px;
            /*color: #ababab;*/
            border-color: #d1d2e1;
            background-color: #f8f8f8;
            font-size: 15px;
            font-weight: 600;
        }
        .form-control-plaintext{
            border: 1px solid #d1d2e1;
            background-color: #f8f8f8;
        }
        input.form-control-plaintext::file-selector-button {
          font-weight: bold;
          padding: 0.5em;
          border: thin solid grey;
          border-radius: 3px;
        }
        
        /* Additional CSS to make it match other form-controls */
        .custom-form-control{
            width: 100%;
            outline: none;
            border: 1px solid #d1d2e1;
            border-radius: 5px;
            padding: 3px 20px;
            height: 56px;
            color: var(--primary-color) !important;
            border-color: #d1d2e1 !important;
            background-color: #f8f8f8;
            font-size: 15px;
            font-weight: 600;
            /* margin-bottom: 20px; */
            display: flex;
            align-items: center;
        }
        .StripeElement {
          box-sizing: border-box;
          height: calc(2.25rem + 2px);
          padding: .375rem .75rem;
          border: 1px solid #ced4da;
          border-radius: .25rem;
          background-color: #fff;
          background-clip: padding-box;
          box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.075);
          transition: border-color .15s ease-in-out, box-shadow .15s ease-in-out;
        }
        
        .StripeElement--focus {
          color: #495057;
          background-color: #fff;
          border-color: #80bdff;
          outline: 0;
          box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }
        
        .StripeElement--invalid {
          border-color: #dc3545;
        }
        
        .StripeElement--webkit-autofill {
          background-color: #fefde5 !important;
        }
        .custom-form-control iframe{
            height: 50px;
        }
        .custom-form-control .__PrivateStripeElement{
            width: 100%;
        }
     </style>
@stop
@section('content')
 <!--Page Header Start-->
    <!--<section class="page-header clearfix" style="background-image: url({{ asset('') }}front/assets/images/header.jpg);">-->
    <!--    <div class="container">-->
    <!--        <div class="row">-->
    <!--            <div class="col-xl-12">-->
    <!--                <div class="page-header__wrapper clearfix">-->
    <!--                    <div class="page-header__title">-->
    <!--                        <h2>Create an Account</h2>-->
    <!--                    </div>-->
    <!--                    <div class="page-header__menu">-->
    <!--                        <ul class="page-header__menu-list list-unstyled clearfix">-->
    <!--                            <li><a href="{{ route('home') }}">Home</a></li>-->
    <!--                            <li class="active">Create an Account</li>-->
    <!--                        </ul>-->
    <!--                    </div>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</section>-->
    
    <section class="contact-page pt-60 pb-60">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12">
                    <div class="contact-page__left">
                        <div class="section-title">
                            <span class="section-title__tagline">Get in touch with us!</span>
                            <h2 class="section-title__title">We Always Ready to Hear From You</h2>
                        </div>
                        
                         <form id="admin_form" method="post" action="{{route('company.fornt.submit')}}" enctype="multipart/form-data">
                    
                        <div class="row">
                            <div class="col-lg-6 mb-4 ">
                                <label class="form-label" >Categories</label>
                                <div class="select2-error">
                                    <select class=" select2 w-100" name = "categories[]" data-jqv-required="true" multiple >
                                <option value = "">Select Categories</option>
                                @foreach(get_categories() as $category)
                                    <option value = "{{$category->id}}" {{in_array($category->id,$categories)?'selected':''}}>{{$category->name}}</option>
                                @endforeach
                            </select>
                                </div>
                                  
                            
                                </div>

                        <input type = "hidden" name = "account_type" value = "1" id = "account_type">
                        

                        
                        
                        
                        <div class="col-lg-6 mb-4">
                                <label class="form-label" >First Name<span class="text-danger">*</span> </label>
                                <input
                                    type="text"
                                    class="" data-jqv-required="true"
                                    id="first_name"
                                    name="first_name"
                                    value="{{$first_name ?? ''}}"
                                />

                        </div>

                        <div class="col-lg-6 mb-4">
                                <label class="form-label" for="bs-validation-name">Last Name<span class="text-danger">*</span> </label>
                                <input
                                    type="text"
                                     data-jqv-required="true"
                                    id="last_name"
                                    name="last_name"
                                    value="{{$last_name ?? ''}}"
                                />

                        </div>

                         <div class="col-lg-6 mb-4">

                            @csrf()
                            <input type="hidden" name="id" value="{{$id}}">
                                <label class="form-label" for="bs-validation-name">Company Name<span class="text-danger">*</span> </label>
                                <input
                                    type="text"
                                    data-jqv-required="true"
                                    id="company_name"
                                    name="company_name"
                                    value="{{$company_name ?? ''}}"
                                />

                        </div>

                             <div class="col-lg-4 mb-4">
                                <label class="form-label">Email</label>
                                <input type = "email"  name = "email" value = "{{$company_email ?? ''}}" data-jqv-required="true">
                            </div>
                             <div class="col-lg-4 mb-4">
                                <label class="form-label">Password</label>
                                <input type = "password"  name = "password" value = "" id = "password" data-jqv-required="true">
                            </div>
                             <div class="col-lg-4 mb-4">
                                <label class="form-label">Confirm Password</label>
                                <input type = "password"  name = "confirm_password" value = "" id = "confirm_password" data-jqv-required="true">
                                <span id='password-message'></span>
                            </div>
                             <div class="col-lg-6 mb-4">
                                        <label class="form-label">Phone</label>
                                 <div class="row row align-items-start">
                                     <div class="col-lg-4 col-5 pe-0 select2-error">
                                        <select class=" select2 w-100" name = "dial_code" data-jqv-required="true">
                                            <option value = "">Dial Code</option>
                                            @foreach(dial_codes() as $key => $country)
                                            <option value = "{{$key}}" {{ $key == $dial_code?'selected':'' }}>{{$country}}</option>
                                            @endforeach
                                        </select>
                                     </div>
                                     <div class="col-lg-8 col-7">
                                        <input type = "text" placeholder="Number"  name = "phone" value = "{{ $phone ?? '' }}" data-jqv-required="true">
                                     </div>
                                 </div>
                            </div>
                            <div class="col-lg-6 mb-4">
                                <label class="form-label">Card Details</label>
                                <div id="card-element"></div>
                            <div id="card-errors" role="alert"></div>
                                
                            </div>

                            <!-- <div class="col-lg-6 mb-4">-->
                            <!--    <label class="form-label">Number</label>-->
                            <!--    <input type = "text"  name = "phone" value = "{{ $phone ?? '' }}" data-jqv-required="true">-->
                            <!--</div>-->


                            

                                 <div class="col-lg-4 col-md-6 mb-4">
                                    
                                    <label class="form-label">Company Logo <span class="text-danger">*</span></label>
                                    <input type = "file" value="{{ $logo }}" name = "logo" class = "form-control-plaintext" >
                                    @if($logo != null)
                                    <img src = "{{ $logo }}" style="height: 50px; width: 50px">
                                    @endif
                                </div>


                                <div class="col-lg-4 col-md-6 mb-3 company">
                                    
                                    <label class="form-label">Company License <span class="text-danger">*</span></label>
                                    <input type = "file" name = "company_license" class = "form-control-plaintext" >
                                    @if($company_license != null)
                                    <img src = "{{ $company_license}}" style="height: 50px; width: 50px">
                                    @endif
                                </div>

                                <div class="col-lg-4 col-md-6 company">
                                    
                                    <label class="form-label">Company Banner <span class="text-danger">*</span></label>
                                    <input type = "file"  name = "banner" class = "form-control-plaintext" >
                                    @if($banner != null)
                                    <img src = "{{ $banner }}" style="height: 50px; width: 50px">
                                    @endif
                                </div>
                                
                                <div class="col-lg-12 mb-4">
                                    <label class="form-label">About Us</label>
                                    <textarea placeholder="Message" style="resize: none;" name = "about_us" id="" cols="30" rows="4"></textarea>
                                    
                                </div>

                               

                                

                                

                            <div class="col-md-12 mb-4">
                                <div class="form-group" value = "{{$address ?? ''}}">

                                    <x-elements.map-location  
                                    addressFieldName="address"
                                    :lat="$latitude ?? ''"
                                    :lng="$longitude ?? ''"
                                    :address="$address ?? ''"
                                    
                                    />
                                </div>
                            </div>    

                            
                            <div class="col-12 text-center">
                                <div class="d-flex flex-column gap-3 justify-content-center align-items-center">
                                    <button type="submit" style="width:280px;" class="thm-btn d-flex gap-2 align-items-center justify-content-center" >
                                        Submit
                                    </button>
                                    
                                    <a class="btn btn-outline-primary text-center custom-btn-size" style="width:280px;" href="{{route('vendor.login')}}">Got to Login</a>
                                </div>
                            </div>

                        </div>
                </form>
    
                </div>
                
            </div>
        </div>
    </section>
@stop

@section('script')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://js.stripe.com/v3/"></script>
<script src="{{ asset('admin-assets/assets/js/app.js') }}"></script>
<script src="{{ asset('js/app.js') }}"></script>
<script>

    $(document).on('keyup','#admin_share',function(){

       // $('.dial_code').select2();

        
        if($('#admin_share').val() > 100) {
            $('#admin_share').val(100);
        }
        
        let admin_share = $(this).val();
        let company_share = 100;

        $('#company_share').val(company_share - admin_share);
    })

    $('.all-select').click(function(){
        $(this).siblings('.crud-items').prop('checked', this.checked);
    });
    $('.crud-items').click(function(){
        $(this).siblings('.all-select').prop('checked', false);
    });
    $('.all-p').click(function(){
        $(this).siblings('.reader').prop('checked', true);
    });
    
    App.initFormView();
   
    let form_in_progress=0;
    const stripe = Stripe('<?php echo env('STRIPE_KEY'); ?>');
// const elements = stripe.elements();

// // Create an instance of the card Element
// const card = elements.create('card');

// // Add an instance of the card Element into the `card-element` div
// card.mount('#card-element');

const elements = stripe.elements();
    
// Custom styling for the card element
const style = {
  base: {
    color: '#495057',
    fontSize: '16px',
    fontFamily: '"Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif',
    fontSmoothing: 'antialiased',
    '::placeholder': {
      color: '#6c757d',
    },
  },
  invalid: {
    color: '#dc3545',
    iconColor: '#dc3545',
  },
};

// Create an instance of the card Element with custom styling
const card = elements.create('card', {
  style: style,
  classes: {
    base: 'custom-form-control',
    focus: 'is-focused',
    invalid: 'is-invalid',
  }
});

// Add an instance of the card Element into the `card-element` div
card.mount('#card-element');

    $('body').off('submit', '#admin_form');
    $('body').on('submit', '#admin_form', function(e) {
        e.preventDefault();
        var validation = $.Deferred();
        var $form = $(this);
        var formData = new FormData(this);
    
    var var_file = {};

    if(($('#account_type option:selected').val() != 0 || $('#account_type option:selected').val() != '')){
        var_file = {
            required: true, 
            extension: "png|jpeg|jpg",
        }
    }else{
        var_file = { 
            extension: "png|jpeg|jpg",
        }
    }
        

    @if($id == '')    
        $form.validate({
            rules: {
                account_type:{
                    required:true
                },
                'categories[]':{
                    required:true
                },
                // first_name:{
                //     required:function(){
                //         return ($('#account_type option:selected').val() == 0 || $('#account_type option:selected').val() == '');
                //   }
                // },
                // last_name:{
                //     required:function(){
                //         return ($('#account_type option:selected').val() == 0 || $('#account_type option:selected').val() == '');
                //     }
                // },
                // company_name:{
                //     required:function(){
                //         return $('#account_type option:selected').val() == 1;
                //   }
                // },
                company_name:{
                    required:true
                },
                email:{
                    required:true,
                    email:true
                },
                password:{
                    required:true,
                },
                confirm_password:{
                    required:true,
                    equalTo:"#password"
                },
                dial_code:{
                    required:true
                },
                phone:{
                    required:true
                },
                
                // company_license:{
                //     required:function(){
                //         return ($('#account_type option:selected').val() === 1);
                //   }  
                // },
                // logo:{
                //     required:function(){
                //         return ($('#account_type option:selected').val() === 1);
                //   }  
                // },

                company_license:{
                    required:true  
                },
                logo:{
                    required:true  
                },
                banner:{
                    required:true  
                },
                about_us:{
                    required:true  
                },
                admin_share:{
                    required:true  
                },
                company_share:{
                    required:true  
                }

            },
            errorElement: 'div',
            errorPlacement: function(error, element) {
                element.addClass('is-invalid');
                error.addClass('error');
                error.insertAfter(element);
            }
        });
    @else
    $form.validate({
            rules: {
                account_type:{
                    required:true
                },
                'categories[]':{
                    required:true
                },
                // first_name:{
                //     required:function(){
                //         return ($('#account_type option:selected').val() == 0 || $('#account_type option:selected').val() == '');
                //   }
                // },
                // last_name:{
                //     required:function(){
                //         return ($('#account_type option:selected').val() == 0 || $('#account_type option:selected').val() == '');
                //   }
                // },
                // company_name:{
                //     required:function(){
                //         return $('#account_type option:selected').val() == 1;
                //   }
                // },
                company_name:{
                    required:true
                },
                email:{
                    required:true,
                    email:true
                },
                confirm_password:{
                    equalTo:"#password"
                },
                dial_code:{
                    required:true
                },
                phone:{
                    required:true
                },
                about_us:{
                    required:true  
                },
                admin_share:{
                    required:true  
                },
                companny_share:{
                    required:true  
                },
            },
            errorElement: 'div',
            errorPlacement: function(error, element) {
                element.addClass('is-invalid');
                error.addClass('error');
                error.insertAfter(element);
            }
        });
    
    @endif    

        // Bind extra rules. This must be called after .validate()
        App.setJQueryValidationRules('#admin_form');

        if ( $form.valid() ) {
            validation.resolve();
        } else {
            var error = $form.find('.is-invalid').eq(0);
            $('html, body').animate({
                scrollTop: (error.offset().top - 100),
            }, 500);
            validation.reject();
        }

        validation.done(function() {
            $form.find('.is-invalid').removeClass('is-invalid');
            $form.find('div.error').remove();


            App.button_loading(true);


            form_in_progress = 1;
            stripe.createToken(card).then(function(result) {
        if (result.error) {
            // Inform the user if there was an error
            var errorElement = document.getElementById('card-errors');
            errorElement.textContent = result.error.message;
            $form.find('button[type="submit"]').prop('disabled', false);
        } else {
            // Send the token to your server
            var token = result.token.id;
            // Append the token to the form data
            var formData = new FormData($form[0]);
            formData.append('stripeToken', token);
            $.ajax({
                type: "POST",
                enctype: 'multipart/form-data',
                url: $form.attr('action'),
                data: formData,
                processData: false,
                contentType: false,
                cache: false,
                timeout: 600000,
                dataType:'html',
                success: function (res) {
                    res = JSON.parse(res);
                    console.log(res['status']);
                    form_in_progress = 0;
                    App.button_loading(false);
                    if ( res['status'] == 0 ) {
                        if ( typeof res['errors'] !== 'undefined' ) {
                            var error_def = $.Deferred();
                            var error_index = 0;
                            jQuery.each(res['errors'], function (e_field, e_message) {
                                if ( e_message != '' ) {
                                    $('[name="'+ e_field +'"]').eq(0).addClass('is-invalid');
                                    $('<div class="error">'+ e_message +'</div>').insertAfter($('[name="'+ e_field +'"]').eq(0));
                                    if ( error_index == 0 ) {
                                        error_def.resolve();
                                    }
                                    error_index++;
                                }
                            });
                            error_def.done(function() {
                                var error = $form.find('.is-invalid').eq(0);
                                                $('html, body').animate({
                                                    scrollTop: (error.offset().top - 100),
                                                }, 500);
                                            });
                        } else {
                            var m = res['message']||'Unable to save variation. Please try again later.';
                            App.alert(m, 'Oops!','error');
                        }
                    } else {
                        App.alert(res['message']||'Record saved successfully', 'Success!','success');
                        setTimeout(function() {
            location.reload(true); // true parameter forces a hard refresh
        }, 3000);
                       

                    }

                },
                error: function (e) {
                    form_in_progress = 0;
                    App.button_loading(false);
                    console.log(e);
                    App.alert( "Network error please try again", 'Oops!','error');
                }
            });
        }
    });
        });
    });

    $(document).ready(function(){
       $('.select2').select2() 
      let account_type = $('#account_type option:selected').val();
        
      if(account_type == 0 || account_type == ''){
            $('.company').hide();
            $('.individual').show();
        }else{
            $('.individual').hide();
            $('.company').show();
        }
    })


    $(document).on('change','#account_type',function(){
        if($(this).val() == 0){
            $('.company').hide();
            $('.individual').show();
        }else{
            $('.individual').hide();
            $('.company').show();
        }
    })

</script>
@stop
