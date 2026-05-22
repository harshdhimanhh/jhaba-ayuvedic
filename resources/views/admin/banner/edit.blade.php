@extends('layouts.backend')
@section('content')
    <div id="page-content">

        <div class="content-header">
            <div class="header-section">
                <h1>
                    <i class="fa fa-pencil"></i> Edit Banner
                </h1>
            </div>
        </div>

        <div class="block">

            <div class="block-title">
                <h2><strong>Edit</strong> Banner</h2>
            </div>

            <form action="{{ route('banner.update', $banner->id) }}" method="POST" enctype="multipart/form-data"
                class="form-horizontal form-bordered">

                @csrf
                @method('PUT')

                <div class="form-group">

                    <label class="col-md-3 control-label">
                        Title
                    </label>

                    <div class="col-md-6">
                        <input type="text" name="title" value="{{ $banner->title }}" class="form-control">
                    </div>

                </div>

                <div class="form-group">

                    <label class="col-md-3 control-label">
                        Description
                    </label>

                    <div class="col-md-6">

                        <textarea name="description" rows="4" class="form-control">{{ $banner->description }}</textarea>

                    </div>

                </div>

                <div class="form-group">

                    <label class="col-md-3 control-label">
                        Image
                    </label>

                    <div class="col-md-6">

                        <input type="file" name="image" class="form-control">

                        <br>

                        @if ($banner->image)
                            <img src="{{ asset($banner->image) }}" width="120" class="img-thumbnail">
                        @endif

                    </div>

                </div>

                <div class="form-group">

                    <label class="col-md-3 control-label">
                        Link
                    </label>

                    <div class="col-md-6">
                        <input type="text" name="link" value="{{ $banner->link }}" class="form-control">
                    </div>

                </div>

                <div class="form-group">

                    <label class="col-md-3 control-label">
                        Priority
                    </label>

                    <div class="col-md-6">
                        <input type="number" name="priority" value="{{ $banner->priority }}" class="form-control">
                    </div>

                </div>

                <div class="form-group">

                    <label class="col-md-3 control-label">
                        Status
                    </label>

                    <div class="col-md-6">

                        <label class="switch switch-success">

                            <input type="checkbox" name="is_active" {{ $banner->is_active ? 'checked' : '' }}>

                            <span></span>

                        </label>

                    </div>

                </div>

                <div class="form-group form-actions">

                    <div class="col-md-9 col-md-offset-3">

                        <button type="submit" class="btn btn-sm btn-primary">

                            <i class="fa fa-save"></i> Update

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>
@endsection
