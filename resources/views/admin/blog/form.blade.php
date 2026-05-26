@extends('layouts.backend')

@section('content')

<div id="page-content">

    <div class="block">

        <div class="block-title">

            <h2>

                {{ isset($blog) ? 'Edit Blog' : 'Add Blog' }}

            </h2>

        </div>

        <form action="{{ isset($blog) ? route('blog.update',$blog->id) : route('blog.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="form-horizontal form-bordered">

            @csrf

            @if(isset($blog))
                @method('PUT')
            @endif

            <div class="form-group">

                <label class="col-md-3 control-label">
                    Category
                </label>

                <div class="col-md-6">

                    <input type="text"
                           name="category"
                           class="form-control"
                           value="{{ isset($blog) ? $blog->category : '' }}">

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
                           value="{{ isset($blog) ? $blog->title : '' }}">

                </div>

            </div>

            <div class="form-group">

                <label class="col-md-3 control-label">
                    Blog Date
                </label>

                <div class="col-md-6">

                    <input type="date"
                           name="blog_date"
                           class="form-control"
                           value="{{ isset($blog) ? $blog->blog_date : '' }}">

                </div>

            </div>

            <div class="form-group">

                <label class="col-md-3 control-label">
                    Short Description
                </label>

                <div class="col-md-6">

                    <textarea name="short_description"
                              rows="4"
                              class="form-control">{{ isset($blog) ? $blog->short_description : '' }}</textarea>

                </div>

            </div>

            <div class="form-group">

                <label class="col-md-3 control-label">
                    Description
                </label>

                <div class="col-md-6">

                    <textarea name="description"
                              rows="6"
                              class="form-control">{{ isset($blog) ? $blog->description : '' }}</textarea>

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

                    @if(isset($blog) && $blog->image)

                        <br>

                        <img src="{{ asset($blog->image) }}"
                             width="120">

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
                           value="{{ isset($blog) ? $blog->priority : '' }}">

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
                               {{ isset($blog) && $blog->is_active ? 'checked' : '' }}>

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