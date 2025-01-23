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
                $join_title = \App\Models\AboutusPageSetting::where('meta_key', 'join_title')->first();
                $join_form_title = \App\Models\AboutusPageSetting::where('meta_key', 'join_form_title')->first();
                $join_form_description = \App\Models\AboutusPageSetting::where('meta_key', 'join_form_description')->first();
            ?>

            <form method="post" action="{{ route('about_page_setting_store') }}" id="admin_form" enctype="multipart/form-data">
                 @csrf
                <div class="card-body">

                    <!-- Row 1: About Us Title & Image -->
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Join Title</label>
                            <input type="text" name="join_title" class="form-control jqv-input" value="{{ $join_title ? $join_title->meta_value : '' }}" placeholder="Enter Join Us Title" required>
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Join Form Title</label>
                            <input type="text" name="join_form_title" class="form-control jqv-input" value="{{ $join_form_title ? $join_form_title->meta_value : '' }}" placeholder="Join Form Title">
                        </div>
                       
                    </div>


                    <!-- Row 3: Email & Description 1 -->
                    <div class="row">
                        

                        <div class="col-md-12 form-group">
                            <label>Description 1</label>
                            <textarea id="editor1" class="form-control jqv-input description" name="join_form_description" placeholder="Enter Description " rows="5" required>{{ $join_form_description ? $join_form_description->meta_value : '' }}</textarea>
                        </div>
                    </div>

                    <!-- Row 4: Description 2 & Submit Button -->
                    <div class="row">
                       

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
        App.initFormView();
        let form_in_progress = 0;

        
    </script>
@stop
