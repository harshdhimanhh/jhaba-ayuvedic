@extends('layouts.backend')

@section('content')

<div id="page-content">

    <div class="block">

        <div class="block-title">

            <h2>

                {{ isset($testimonial) ? 'Edit Testimonial' : 'Add Testimonial' }}

            </h2>

        </div>

        <form action="{{ isset($testimonial) ? route('testimonial.update',$testimonial->id) : route('testimonial.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="form-horizontal form-bordered">

            @csrf

            @if(isset($testimonial))
                @method('PUT')
            @endif

            <div class="form-group">

                <label class="col-md-3 control-label">
                    Name
                </label>

                <div class="col-md-6">

                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ isset($testimonial) ? $testimonial->name : '' }}">

                </div>

            </div>

            <div class="form-group">

                <label class="col-md-3 control-label">
                    Message
                </label>

                <div class="col-md-6">

                    <textarea name="message"
                              rows="5"
                              class="form-control">{{ isset($testimonial) ? $testimonial->message : '' }}</textarea>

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

                    @if(isset($testimonial) && $testimonial->image)

                        <br>

                        <img src="{{ asset($testimonial->image) }}"
                             width="80">

                    @endif

                </div>

            </div>

            <div class="form-group">

                <label class="col-md-3 control-label">
                    Priority
                </label>

                <div class="col-md-6">

                    <input type="number"
                           name="priority"
                           class="form-control"
                           value="{{ isset($testimonial) ? $testimonial->priority : '' }}">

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
                               {{ isset($testimonial) && $testimonial->is_active ? 'checked' : '' }}>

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