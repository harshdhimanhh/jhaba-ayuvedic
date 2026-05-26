@extends('layouts.backend')

@section('content')

<div id="page-content">

    <div class="block full">

        <div class="block-title">

            <h2>Blog Table</h2>

            <div class="block-options pull-right">

                <a href="{{ route('blog.create') }}"
                   class="btn btn-primary btn-sm">

                    Add Blog

                </a>

            </div>

        </div>

        @if(session('success'))

            <div class="alert alert-success">

                {{ session('success') }}

            </div>

        @endif

        <table id="example-datatable"
               class="table table-bordered table-striped">

            <thead>

                <tr>

                    <th>ID</th>

                    <th>Image</th>

                    <th>Category</th>

                    <th>Title</th>

                    <th>Date</th>

                    <th>Status</th>

                    <th>Action</th>

                </tr>

            </thead>

            <tbody>

                @foreach($blogs as $blog)

                <tr>

                    <td>{{ $blog->id }}</td>

                    <td>

                        @if($blog->image)

                            <img src="{{ asset($blog->image) }}"
                                 width="100">

                        @endif

                    </td>

                    <td>{{ $blog->category }}</td>

                    <td>{{ $blog->title }}</td>

                    <td>{{ date('d M Y', strtotime($blog->blog_date)) }}</td>

                    <td>

                        @if($blog->is_active)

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

                        <a href="{{ route('blog.edit',$blog->id) }}"
                           class="btn btn-xs btn-primary">

                            <i class="fa fa-pencil"></i>

                        </a>

                        <form action="{{ route('blog.destroy',$blog->id) }}"
                              method="POST"
                              style="display:inline-block;">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-xs btn-danger"
                                    onclick="return confirm('Delete Blog ?')">

                                <i class="fa fa-trash"></i>

                            </button>

                        </form>

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection