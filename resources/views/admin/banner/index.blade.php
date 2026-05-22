@extends('layouts.backend')
@section('content')
    <div id="page-content">

        <div class="content-header">
            <div class="header-section">
                <h1>
                    <i class="fa fa-image"></i> Banner List
                </h1>
            </div>
        </div>

        <ul class="breadcrumb breadcrumb-top">
            <li>Banner</li>
            <li><a href="">List</a></li>
        </ul>

        <div class="block full">

            <div class="block-title">

                <h2><strong>Banner</strong> Table</h2>

                <div class="block-options pull-right">
                    <a href="{{ route('banner.create') }}" class="btn btn-sm btn-primary">
                        <i class="fa fa-plus"></i> Add Banner
                    </a>
                </div>

            </div>

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="table-responsive">

                <table id="example-datatable" class="table table-vcenter table-condensed table-bordered">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($banners as $banner)
                            <tr>

                                <td>{{ $banner->id }}</td>

                                <td>
                                    @if ($banner->image)
                                        <img src="{{ asset($banner->image) }}" width="80" class="img-thumbnail">
                                    @endif
                                </td>

                                <td>{{ $banner->title }}</td>

                                <td>{{ $banner->priority }}</td>

                                <td>
                                    @if ($banner->is_active)
                                        <span class="label label-success">Active</span>
                                    @else
                                        <span class="label label-danger">Inactive</span>
                                    @endif
                                </td>

                                <td>

                                    <div class="btn-group">

                                        <a href="{{ route('banner.edit', $banner->id) }}" class="btn btn-xs btn-default"
                                            data-toggle="tooltip" title="Edit">

                                            <i class="fa fa-pencil"></i>

                                        </a>

                                        <form action="{{ route('banner.destroy', $banner->id) }}" method="POST">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-xs btn-danger"
                                                onclick="return confirm('Delete Banner ?')">

                                                <i class="fa fa-times"></i>

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>
                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>
@endsection
