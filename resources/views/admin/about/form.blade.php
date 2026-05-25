@extends('layouts.backend')

@section('content')

<div id="page-content">

    <div class="block">

        <div class="block-title">

            <h2>

                {{ isset($about) ? 'Edit About' : 'Add About' }}

            </h2>

        </div>

        <form action="{{ isset($about) ? route('about.update',$about->id) : route('about.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="form-horizontal form-bordered">

            @csrf

            @if(isset($about))
                @method('PUT')
            @endif

            <div class="form-group">

                <label class="col-md-3 control-label">
                    Small Title
                </label>

                <div class="col-md-6">

                    <input type="text"
                           name="small_title"
                           class="form-control"
                           value="{{ isset($about) ? $about->small_title : '' }}">

                </div>

            </div>

            <div class="form-group">

                <label class="col-md-3 control-label">
                    Title
                </label>

                <div class="col-md-6">

                    <input type="text"
                           name="title"
                           class="form-control"
                           value="{{ isset($about) ? $about->title : '' }}">

                </div>

            </div>

            <div class="form-group">

                <label class="col-md-3 control-label">
                    Description
                </label>

                <div class="col-md-6">

                    <textarea name="description"
                              rows="5"
                              class="form-control">{{ isset($about) ? $about->description : '' }}</textarea>

                </div>

            </div>

            <div class="form-group">

                <label class="col-md-3 control-label">
                    Experience Year
                </label>

                <div class="col-md-6">

                    <input type="text"
                           name="experience_year"
                           class="form-control"
                           value="{{ isset($about) ? $about->experience_year : '' }}">

                </div>

            </div>

            <div class="form-group">

                <label class="col-md-3 control-label">
                    Button Text
                </label>

                <div class="col-md-6">

                    <input type="text"
                           name="button_text"
                           class="form-control"
                           value="{{ isset($about) ? $about->button_text : '' }}">

                </div>

            </div>

            <div class="form-group">

                <label class="col-md-3 control-label">
                    Button Link
                </label>

                <div class="col-md-6">

                    <input type="text"
                           name="button_link"
                           class="form-control"
                           value="{{ isset($about) ? $about->button_link : '' }}">

                </div>

            </div>

            <div class="form-group">

                <label class="col-md-3 control-label">
                    Image
                </label>

                <div class="col-md-6">

                    <input type="file"
                           name="image"
                           class="form-control">

                    @if(isset($about) && $about->image)

                        <br>

                        <img src="{{ asset($about->image) }}"
                             width="120">

                    @endif

                </div>

            </div>

            <div class="form-group">

                <label class="col-md-3 control-label">
                    Status
                </label>

                <div class="col-md-6">

                    <label class="switch switch-success">

                        <input type="checkbox"
                               name="is_active"
                               {{ isset($about) && $about->is_active ? 'checked' : '' }}>

                        <span></span>

                    </label>

                </div>

            </div>

            <div class="form-group form-actions">

                <div class="col-md-9 col-md-offset-3">

                    <button type="submit"
                            class="btn btn-primary">

                        Save

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

@endsection