@extends('layouts.backend')

@section('content')

<div id="page-content">

    <div class="content-header">

        <div class="header-section">

            <h1>
                <i class="fa fa-folder"></i> Category List
            </h1>

        </div>

    </div>

    <ul class="breadcrumb breadcrumb-top">

        <li>Category</li>

        <li><a href="">List</a></li>

    </ul>

    <div class="block full">

        <div class="block-title">

            <h2><strong>Category</strong> Table</h2>

            <div class="block-options pull-right">

                <a href="{{ route('category.create') }}"
                   class="btn btn-sm btn-primary">

                    <i class="fa fa-plus"></i> Add Category

                </a>

            </div>

        </div>

        @if(session('success'))

            <div class="alert alert-success">

                {{ session('success') }}

            </div>

        @endif

        <div class="table-responsive">

            <table id="example-datatable"
                   class="table table-vcenter table-condensed table-bordered">

                <thead>

                    <tr>

                        <th>ID</th>

                        <th>Image</th>

                        <th>Name</th>

                        <th>Priority</th>

                        <th>Status</th>

                        <th>Action</th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($categories as $category)

                    <tr>

                        <td>{{ $category->id }}</td>

                        <td>

                            @if($category->image)

                                <img src="{{ asset($category->image) }}"
                                     width="80"
                                     class="img-thumbnail">

                            @endif

                        </td>

                        <td>{{ $category->name }}</td>

                        <td>{{ $category->priority }}</td>

                        <td>

                            @if($category->is_active)

                                <span class="label label-success">
                                    Active
                                </span>

                            @else

                                <span class="label label-danger">
                                    Inactive
                                </span>

                            @endif

                        </td>

                        <td>

                            <div class="btn-group">

                                <a href="{{ route('category.edit',$category->id) }}"
                                   class="btn btn-xs btn-default">

                                    <i class="fa fa-pencil"></i>

                                </a>

                                <form action="{{ route('category.destroy',$category->id) }}"
                                      method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-xs btn-danger"
                                            onclick="return confirm('Delete Category ?')">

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