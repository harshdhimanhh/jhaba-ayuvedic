@extends('layouts.backend')
@section('content')
<div id="page-content">

    <div class="content-header">
        <div class="header-section">
            <h1>
                <i class="fa fa-plus"></i> Add Banner
            </h1>
        </div>
    </div>

    <div class="block">

        <div class="block-title">
            <h2><strong>Create</strong> Banner</h2>
        </div>

        <form action="{{ route('banner.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="form-horizontal form-bordered">

            @csrf

            <div class="form-group">

                <label class="col-md-3 control-label">
                    Title
                </label>

                <div class="col-md-6">
                    <input type="text"
                           name="title"
                           class="form-control">
                </div>

            </div>

            <div class="form-group">

                <label class="col-md-3 control-label">
                    Description
                </label>

                <div class="col-md-6">
                    <textarea name="description"
                              rows="4"
                              class="form-control"></textarea>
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
                </div>

            </div>

            <div class="form-group">

                <label class="col-md-3 control-label">
                    Link
                </label>

                <div class="col-md-6">
                    <input type="text"
                           name="link"
                           class="form-control">
                </div>

            </div>

            <div class="form-group">

                <label class="col-md-3 control-label">
                    Priority
                </label>

                <div class="col-md-6">
                    <input type="number"
                           name="priority"
                           class="form-control">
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
                               checked>

                        <span></span>

                    </label>

                </div>

            </div>

            <div class="form-group form-actions">

                <div class="col-md-9 col-md-offset-3">

                    <button type="submit"
                            class="btn btn-sm btn-primary">

                        <i class="fa fa-save"></i> Save

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>
@endsection