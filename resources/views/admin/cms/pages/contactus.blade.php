@extends("admin.template.layout")

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        @if ( session('success'))
            <div class="alert alert-success alert-dismissable custom-success-box" style="margin: 15px;">
                <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                <strong> {{ session('success') }} </strong>
            </div>
        @endif
        @if ( session('error'))
            <div class="alert alert-danger alert-dismissable custom-danger-box" style="margin: 15px;">
                <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                <strong> {{ session('error') }} </strong>
            </div>
        @endif
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Join  Us</h5>
               

            </div>
            <?php 
                $toll_free_number = \App\Models\ContactusSetting::where('meta_key', 'toll_free_number')->first();
                $contact_number = \App\Models\ContactusSetting::where('meta_key', 'contact_number')->first();
                $whatsapp_number = \App\Models\ContactusSetting::where('meta_key', 'whatsapp_number')->first();
                $email = \App\Models\ContactusSetting::where('meta_key', 'email')->first();
                $address = \App\Models\ContactusSetting::where('meta_key', 'address')->first();
                $office_timings = \App\Models\ContactusSetting::where('meta_key', 'office_timings')->first();
                $facebook_link = \App\Models\ContactusSetting::where('meta_key', 'facebook_link')->first();
                $instagram_link = \App\Models\ContactusSetting::where('meta_key', 'instagram_link')->first();
                $twitter_link = \App\Models\ContactusSetting::where('meta_key', 'twitter_link')->first();
                $pinterest_link = \App\Models\ContactusSetting::where('meta_key', 'pinterest_link')->first();
            ?>

            <form method="post" action="{{ route('contact_us_page_setting_store') }}" id="admin_form" enctype="multipart/form-data">
                @csrf
                <div class="card-body">

                    <!-- Row 1: Toll Free Number & Contact Number -->
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Toll Free Number</label>
                            <input type="text" name="toll_free_number" class="form-control jqv-input" value="{{ $toll_free_number ? $toll_free_number->meta_value : '' }}" placeholder="Enter Toll Free Number" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Contact Number</label>
                            <input type="text" name="contact_number" class="form-control jqv-input" value="{{ $contact_number ? $contact_number->meta_value : '' }}" placeholder="Enter Contact Number" required>
                        </div>
                    </div>

                    <!-- Row 2: WhatsApp Number & Email -->
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>WhatsApp Number</label>
                            <input type="text" name="whatsapp_number" class="form-control jqv-input" value="{{ $whatsapp_number ? $whatsapp_number->meta_value : '' }}" placeholder="Enter WhatsApp Number" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control jqv-input" value="{{ $email ? $email->meta_value : '' }}" placeholder="Enter Email" required>
                        </div>
                    </div>

                    <!-- Row 3: Address -->
                    <div class="row">
                        <div class="col-md-12 form-group">
                            <label>Address</label>
                            <input type="text" name="address" class="form-control jqv-input" value="{{ $address ? $address->meta_value : '' }}" placeholder="Enter Address" required>
                        </div>
                    </div>

                    <!-- Row 4: Office Timings -->
                    <div class="row">
                        <div class="col-md-12 form-group">
                            <label>Office Timings</label>
                            <textarea id="editor1" class="form-control jqv-input description" name="office_timings" placeholder="Enter Office Timings" rows="5" required>{{ $office_timings ? $office_timings->meta_value : '' }}</textarea>
                        </div>
                    </div>

                    <!-- Row 5: Social Media Links (Facebook, Instagram, Twitter, Pinterest) -->
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Facebook Link</label>
                            <input type="url" name="facebook_link" class="form-control jqv-input" value="{{ $facebook_link ? $facebook_link->meta_value : '' }}" placeholder="Enter Facebook Link">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Instagram Link</label>
                            <input type="url" name="instagram_link" class="form-control jqv-input" value="{{ $instagram_link ? $instagram_link->meta_value : '' }}" placeholder="Enter Instagram Link">
                        </div>
                    </div>

                    <!-- Row 6: Twitter & Pinterest Links -->
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Twitter Link</label>
                            <input type="url" name="twitter_link" class="form-control jqv-input" value="{{ $twitter_link ? $twitter_link->meta_value : '' }}" placeholder="Enter Twitter Link">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Pinterest Link</label>
                            <input type="url" name="pinterest_link" class="form-control jqv-input" value="{{ $pinterest_link ? $pinterest_link->meta_value : '' }}" placeholder="Enter Pinterest Link">
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="form-group text-center">
                        <button type="submit" class="main-btn primary-btn btn-hover">
                            Submit
                        </button>
                    </div>

                </div>
            </form>



        </div>


    </div>
@stop

@section('script')
    <script src="{{asset('')}}ckeditor/ckeditor.js"></script>

    <script>
        CKEDITOR.replace('editor1');
        CKEDITOR.replace('editor2');
        App.initFormView();
        let form_in_progress = 0;

        
    </script>
@stop
