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
                <h5 class="mb-0">About Us</h5>
               

            </div>
            <?php 
                $about_us_title = \App\Models\AboutusPageSetting::where('meta_key', 'about_us_title')->first();
                $about_us_description_1 = \App\Models\AboutusPageSetting::where('meta_key', 'about_us_description_1')->first();
                $about_us_description_2 = \App\Models\AboutusPageSetting::where('meta_key', 'about_us_description_2')->first();
                $about_us_description_3 = \App\Models\AboutusPageSetting::where('meta_key', 'about_us_description_3')->first();
                $about_us_image = \App\Models\AboutusPageSetting::where('meta_key', 'about_us_image')->first();
                $about_us_image_title = \App\Models\AboutusPageSetting::where('meta_key', 'about_us_image_title')->first();
                
                $about_us_phone = \App\Models\AboutusPageSetting::where('meta_key', 'about_us_phone')->first();
                $about_us_email = \App\Models\AboutusPageSetting::where('meta_key', 'about_us_email')->first();
            ?>

            <form method="post" action="{{ route('about_page_setting_store') }}" id="admin_form" enctype="multipart/form-data">
                 @csrf
                <div class="card-body">

                    <!-- Row 1: About Us Title & Image -->
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>About Us Title</label>
                            <input type="text" name="about_us_title" class="form-control jqv-input" value="{{ $about_us_title ? $about_us_title->meta_value : '' }}" placeholder="Enter About Us Title" required>
                        </div>

                        <div class="col-md-6 form-group">
                            <label>About Us Image</label>
                            <input type="file" name="about_us_image" class="form-control jqv-input" accept="image/*">
                            @if($about_us_image)
                                <div class="mt-2">
                                    <img src="{{ $about_us_image->meta_value}}" alt="About Us Image" width="150" height="150">
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Row 2: Image Title & Phone -->
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label>Image Title</label>
                            <input type="text" name="about_us_image_title" class="form-control jqv-input" value="{{ $about_us_image_title ? $about_us_image_title->meta_value : '' }}" placeholder="Enter Image Title">
                        </div>

                        <div class="col-md-4 form-group">
                            <label>Phone</label>
                            <input type="text" name="about_us_phone" class="form-control jqv-input" value="{{ $about_us_phone ? $about_us_phone->meta_value : '' }}" placeholder="Enter Phone Number" required>
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Email</label>
                            <input type="email" name="about_us_email" class="form-control jqv-input" value="{{ $about_us_email ? $about_us_email->meta_value : '' }}" placeholder="Enter Email Address" required>
                        </div>
                    </div>

                    <!-- Row 3: Email & Description 1 -->
                    <div class="row">
                        

                        <div class="col-md-12 form-group">
                            <label>Description 1</label>
                            <textarea id="editor1" class="form-control jqv-input description" name="about_us_description_1" placeholder="Enter Description 1" rows="5" required>{{ $about_us_description_1 ? $about_us_description_1->meta_value : '' }}</textarea>
                        </div>
                    </div>

                    <!-- Row 4: Description 2 & Submit Button -->
                    <div class="row">
                        <div class="col-md-12 form-group">
                            <label>Description 2</label>
                            <textarea id="editor2" class="form-control jqv-input description" name="about_us_description_2" placeholder="Enter Description 2" rows="5" required>{{ $about_us_description_2 ? $about_us_description_2->meta_value : '' }}</textarea>
                        </div>
                        <div class="col-md-12 form-group">
                            <label>Description Under About us</label>
                            <textarea id="editor3" class="form-control jqv-input description" name="about_us_description_3" placeholder="Enter Description 2" rows="5" required>{{ $about_us_description_3 ? $about_us_description_3->meta_value : '' }}</textarea>
                        </div>

                        <div class="col-md-6 form-group text-center">
                            <button type="submit" class="main-btn primary-btn btn-hover">
                                Submit
                            </button>
                        </div>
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
        CKEDITOR.replace('editor3');
        App.initFormView();
        let form_in_progress = 0;

        
    </script>
@stop
