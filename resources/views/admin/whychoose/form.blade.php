@extends('layouts.backend')

@section('content')

<div id="page-content">

    <div class="block">

        <div class="block-title">

            <h2>

                {{ isset($whychoose) ? 'Edit Why Choose' : 'Add Why Choose' }}

            </h2>

        </div>

        <form action="{{ isset($whychoose) ? route('whychoose.update',$whychoose->id) : route('whychoose.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="form-horizontal form-bordered">

            @csrf

            @if(isset($whychoose))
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
                           value="{{ isset($whychoose) ? $whychoose->small_title : '' }}">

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
                           value="{{ isset($whychoose) ? $whychoose->title : '' }}">

                </div>

            </div>

            <div class="form-group">

                <label class="col-md-3 control-label">
                    Main Heading
                </label>

                <div class="col-md-6">

                    <input type="text"
                           name="main_heading"
                           class="form-control"
                           value="{{ isset($whychoose) ? $whychoose->main_heading : '' }}">

                </div>

            </div>

            <div class="form-group">

                <label class="col-md-3 control-label">
                    Description
                </label>

                <div class="col-md-6">

                    <textarea name="description"
                              rows="5"
                              class="form-control">{{ isset($whychoose) ? $whychoose->description : '' }}</textarea>

                </div>

            </div>

            <div class="form-group">

                <label class="col-md-3 control-label">
                    Bottom Description
                </label>

                <div class="col-md-6">

                    <textarea name="bottom_description"
                              rows="5"
                              class="form-control">{{ isset($whychoose) ? $whychoose->bottom_description : '' }}</textarea>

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
                           value="{{ isset($whychoose) ? $whychoose->button_text : '' }}">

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
                           value="{{ isset($whychoose) ? $whychoose->button_link : '' }}">

                </div>

            </div>

            <div class="form-group">

                <label class="col-md-3 control-label">
                    Video Link
                </label>

                <div class="col-md-6">

                    <input type="text"
                           name="video_link"
                           class="form-control"
                           value="{{ isset($whychoose) ? $whychoose->video_link : '' }}">

                </div>

            </div>

            <div class="form-group">

                <label class="col-md-3 control-label">
                    Video Image
                </label>

                <div class="col-md-6">

                    <input type="file"
                           name="video_image"
                           class="form-control">

                    @if(isset($whychoose) && $whychoose->video_image)

                        <br>

                        <img src="{{ asset($whychoose->video_image) }}"
                             width="150">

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
                               {{ isset($whychoose) && $whychoose->is_active ? 'checked' : '' }}>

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