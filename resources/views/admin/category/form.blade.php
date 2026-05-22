@extends('layouts.backend')

@section('content')

<div id="page-content">

    <div class="content-header">
        <div class="header-section">

            <h1>

                <i class="fa fa-folder"></i>

                {{ isset($category) ? 'Edit Category' : 'Add Category' }}

            </h1>

        </div>
    </div>

    <div class="block">

        <div class="block-title">

            <h2>

                <strong>

                    {{ isset($category) ? 'Edit' : 'Create' }}

                </strong>

                Category

            </h2>

        </div>

        <form action="{{ isset($category) ? route('category.update',$category->id) : route('category.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="form-horizontal form-bordered">

            @csrf

            @if(isset($category))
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
                           value="{{ isset($category) ? $category->name : '' }}">

                </div>

            </div>

            <div class="form-group">

                <label class="col-md-3 control-label">
                    Description
                </label>

                <div class="col-md-6">

                    <textarea name="description"
                              rows="4"
                              class="form-control">{{ isset($category) ? $category->description : '' }}</textarea>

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

                    @if(isset($category) && $category->image)

                        <br>

                        <img src="{{ asset($category->image) }}"
                             width="120"
                             class="img-thumbnail">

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
                           value="{{ isset($category) ? $category->priority : '' }}">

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
                               {{ isset($category) && $category->is_active ? 'checked' : '' }}>

                        <span></span>

                    </label>

                </div>

            </div>

            <div class="form-group form-actions">

                <div class="col-md-9 col-md-offset-3">

                    <button type="submit"
                            class="btn btn-sm btn-primary">

                        <i class="fa fa-save"></i>

                        {{ isset($category) ? 'Update' : 'Save' }}

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

@endsection