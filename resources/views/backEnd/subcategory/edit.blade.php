@extends('backEnd.layouts.master')
@section('title','Subcategory Edit')
@section('css')
<link href="{{asset('public/backEnd')}}/assets/libs/select2/css/select2.min.css" rel="stylesheet" type="text/css" />
<link href="{{asset('public/backEnd')}}/assets/libs/summernote/summernote-lite.min.css" rel="stylesheet" type="text/css" />
@endsection
@section('content')
<div class="container-fluid">

    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <a href="{{route('subcategories.index')}}" class="btn btn-primary rounded-pill">Manage</a>
                </div>
                <h4 class="page-title">Subcategory Edit</h4>
            </div>
        </div>
    </div>
    <!-- end page title -->
   <div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form action="{{route('subcategories.update')}}" method="POST" class="row" data-parsley-validate="" name="editForm"  enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" value="{{$edit_data->id}}" name="id">


                    <div class="col-sm-12">
                        <div class="form-group mb-3">
                            <label for="category_id" class="form-label">Category *</label>
                             <select class="form-control select2-multiple @error('category_id') is-invalid @enderror" id="category_id" name="category_id" value="{{ old('category_id') }}" data-placeholder="Choose ..."required>
                                <optgroup >
                                    <option value="">Choose..</option>
                                    @foreach($categories as $key=>$value)
                                    <option value="{{$value->id}}" @if($value->id == $edit_data->category_id) selected @endif>{{$value->name}}</option>
                                    @endforeach
                                </optgroup>
                            </select>
                            @error('category_id')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <!-- col end -->

                    <div class="col-sm-12">
                        <div class="form-group mb-3">
                            <label for="subcategoryName" class="form-label">SubcategoryName *</label>
                            <input type="text" id="subcategoryName" class="form-control @error('subcategoryName') is-invalid @enderror" name="subcategoryName" value="{{ $edit_data->subcategoryName }}"  required="">
                            @error('subcategoryName')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <!-- col-end -->

                    <div class="col-sm-12">
                        <div class="form-group mb-3">
                            <label for="h1_title" class="form-label">H1 Title (ফাঁকা থাকলে Name ব্যবহার হবে)</label>
                            <input type="text" class="form-control @error('h1_title') is-invalid @enderror" name="h1_title" value="{{ old('h1_title', $edit_data->h1_title) }}" id="h1_title">
                            @error('h1_title')
                            <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
                            @enderror
                        </div>
                    </div>
                    <!-- col-end -->
                    <div class="col-sm-12">
                        <div class="form-group mb-3">
                            <label for="meta_title" class="form-label">Meta Title</label>
                            <input type="text" class="form-control @error('meta_title') is-invalid @enderror" name="meta_title" value="{{ $edit_data->meta_title }}" id="meta_title">
                            @error('meta_title')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="col-sm-12">
                        <div class="form-group mb-3">
                            <label for="meta_description" class="form-label">Meta Description (১৫০-১৬০ অক্ষর)</label>
                            <textarea class="form-control @error('meta_description') is-invalid @enderror" name="meta_description" rows="3" id="meta_description">{{ old('meta_description', strip_tags((string) $edit_data->meta_description)) }}</textarea>
                            @error('meta_description')
                            <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
                            @enderror
                        </div>
                    </div>
                    <!-- col-end -->

                    <div class="col-sm-12">
                        <div class="form-group mb-3">
                            <label for="focus_keyword" class="form-label">Focus Keyword</label>
                            <input type="text" maxlength="150" class="form-control @error('focus_keyword') is-invalid @enderror" name="focus_keyword" value="{{ old('focus_keyword', $edit_data->focus_keyword) }}" id="focus_keyword" placeholder="POS Printer Bangladesh">
                            @error('focus_keyword')
                            <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
                            @enderror
                        </div>
                    </div>
                    <!-- col-end -->
                    <div class="col-sm-12">
                        <div class="form-group mb-3">
                            <label for="meta_keyword" class="form-label">Meta Keyword (Optional)</label>
                            <textarea class="form-control @error('meta_keyword') is-invalid @enderror" name="meta_keyword" rows="2" id="meta_keyword">{{ old('meta_keyword', $edit_data->meta_keyword) }}</textarea>
                            @error('meta_keyword')
                            <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
                            @enderror
                        </div>
                    </div>
                    <!-- col-end -->
                    <div class="col-sm-12">
                        <div class="form-group mb-3">
                            <label for="secondary_keywords" class="form-label">Secondary Keywords (কমা দিয়ে আলাদা)</label>
                            <textarea class="form-control @error('secondary_keywords') is-invalid @enderror" name="secondary_keywords" rows="2" id="secondary_keywords">{{ old('secondary_keywords', $edit_data->secondary_keywords) }}</textarea>
                            @error('secondary_keywords')
                            <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
                            @enderror
                        </div>
                    </div>
                    <!-- col-end -->
                    <div class="col-sm-4">
                        <div class="form-group mb-3">
                            <label for="meta_robots" class="form-label">Meta Robots</label>
                            <input type="text" class="form-control @error('meta_robots') is-invalid @enderror" name="meta_robots" value="{{ old('meta_robots', $edit_data->meta_robots ?: 'index,follow') }}" id="meta_robots">
                            @error('meta_robots')
                            <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
                            @enderror
                        </div>
                    </div>
                    <!-- col-end -->
                    <div class="col-sm-4">
                        <div class="form-group mb-3">
                            <label for="canonical_url" class="form-label">Canonical URL (সাধারণত ফাঁকা)</label>
                            <input type="text" class="form-control @error('canonical_url') is-invalid @enderror" name="canonical_url" value="{{ old('canonical_url', $edit_data->canonical_url) }}" id="canonical_url">
                            @error('canonical_url')
                            <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
                            @enderror
                        </div>
                    </div>
                    <!-- col-end -->
                    <div class="col-sm-4">
                        <div class="form-group mb-3">
                            <label for="og_image" class="form-label">OG Image (শেয়ার ছবি)</label>
                            <input type="text" class="form-control @error('og_image') is-invalid @enderror" name="og_image" value="{{ old('og_image', $edit_data->og_image) }}" id="og_image">
                            @error('og_image')
                            <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
                            @enderror
                        </div>
                    </div>
                    <!-- col-end -->
                    <div class="col-sm-12 mb-3">
                        <div class="form-group">
                            <label for="page_content" class="form-label">Page Content (পেজের নিচের ৩০০-৭০০ শব্দের লেখা)</label>
                            <textarea name="page_content" id="page_content" rows="8" class="summernote form-control @error('page_content') is-invalid @enderror">{{ old('page_content', $edit_data->page_content) }}</textarea>
                            @error('page_content')
                            <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
                            @enderror
                        </div>
                    </div>
                    <!-- col end -->

                    <div class="col mb-3">
                        <div class="form-group">
                            <label for="status" class="d-block">Status</label>
                            <label class="switch">
                              <input type="checkbox" value="1" name="status" @if($edit_data->status==1)checked @endif>
                              <span class="slider round"></span>
                            </label>
                            @error('status')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <!-- col end -->



                    <div>
                        <input type="submit" class="btn btn-success" value="Submit">
                    </div>

                </form>

            </div> <!-- end card-body-->
        </div> <!-- end card-->
    </div> <!-- end col-->
   </div>
</div>
@endsection



@section('script')
<script src="{{asset('public/backEnd/')}}/assets/libs/parsleyjs/parsley.min.js"></script>
<script src="{{asset('public/backEnd/')}}/assets/js/pages/form-validation.init.js"></script>
<script src="{{asset('public/backEnd/')}}/assets/libs/select2/js/select2.min.js"></script>
<script src="{{asset('public/backEnd/')}}/assets/js/pages/form-advanced.init.js"></script>

<script src="{{asset('public/backEnd/')}}/assets/libs//summernote/summernote-lite.min.js"></script>
<script>
    $(".summernote").summernote({
        placeholder: "Enter Your Text Here",
    });
</script>

<script type="text/javascript">
    {{--document.forms["editForm"].elements["subcategorytype"].value = "{{$edit_data->subcategorytype}}";--}}
    document.forms["editForm"].elements["category_id"].value = "{{$edit_data->category_id}}";
</script>
<!-- /.content -->
@endsection
