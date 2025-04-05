@extends('admin.template.layout')
@section('header')
   <style>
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

    </style>
@stop
@section('content')
    <div class="card mb-5">
        <div class="card-body">
            <div class="col-xs-12">
                <form method="post" id="admin-form" action="{{ route('user_cards.store') }}" enctype="multipart/form-data"
                    data-parsley-validate="true">
                    <input type="hidden" name="id" id="cid" value="{{ $id }}">
                    @csrf()
                    <div class="row">
                        <div class="col-lg-12 mb-4">
                            <label class="form-label">Card Details</label>
                            <div id="card-element"></div>
                        <div id="card-errors" role="alert"></div>
                            
                        </div>
                        <div class="col-md-12 mt-2">
                            <div class="form-group">
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-xs-12 col-sm-6">
            </div>
        </div>
    </div>
@stop
@section('script')
<script src="https://js.stripe.com/v3/"></script>
    <script>

        $('#select2').select2();
        App.initFormView();
        // $(document).ready(function() {
        //     if (!$("#cid").val()) {
        //         $(".b_img_div").removeClass("d-none");
        //     }
        // });
        // $(".parent_cat").change(function() {
        //     if (!$(this).val()) {
        //         $(".b_img_div").removeClass("d-none");
        //     } else {
        //         $(".b_img_div").addClass("d-none");
        //     }
        // });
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
        $('body').off('submit', '#admin-form');
        $('body').on('submit', '#admin-form', function(e) {
            e.preventDefault();
            var $form = $(this);
            var formData = new FormData(this);
            $(".invalid-feedback").remove();

            App.loading(true);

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
           
           
            $form.find('button[type="submit"]')
                .text('Saving')
                .attr('disabled', true);

            var parent_tree = $('option:selected', "#parent_id").attr('data-tree');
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
                dataType: 'json',
                success: function(res) {
                    App.loading(false);

                    if (res['status'] == 0) {
                        if (typeof res['errors'] !== 'undefined') {
                            var error_def = $.Deferred();
                            var error_index = 0;
                            jQuery.each(res['errors'], function(e_field, e_message) {
                                if (e_message != '') {
                                    $('[name="' + e_field + '"]').eq(0).addClass('is-invalid');
                                    $('<div class="invalid-feedback">' + e_message + '</div>')
                                        .insertAfter($('[name="' + e_field + '"]').eq(0));
                                    if (error_index == 0) {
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
                            var m = res['message'] ||
                            'Unable to save category. Please try again later.';
                            App.alert(m, 'Oops!');
                        }
                    } else {
                        App.alert(res['message'], 'Success!');
                                setTimeout(function(){
                                    window.location.href = App.siteUrl('/admin/user_cards');
                                },1500);
                       
                    }

                    $form.find('button[type="submit"]')
                        .text('Save')
                        .attr('disabled', false);
                },
                error: function(e) {
                    App.loading(false);
                    $form.find('button[type="submit"]')
                        .text('Save')
                        .attr('disabled', false);
                    App.alert(e.responseText, 'Oops!');
                }
            });
        }
    });
        });

    </script>
@stop
