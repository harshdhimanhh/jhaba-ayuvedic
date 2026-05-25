@extends('layouts.backend')

@section('content')

<div id="page-content">

    <div class="block full">

        <div class="block-title">

            <h2>Why Choose Table</h2>

            <div class="block-options pull-right">

                <a href="{{ route('whychoose.create') }}"
                   class="btn btn-primary btn-sm">

                    Add Why Choose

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

                    <th>Title</th>

                    <th>Main Heading</th>

                    <th>Status</th>

                    <th>Action</th>

                </tr>

            </thead>

            <tbody>

                @foreach($whychooses as $whychoose)

                <tr>

                    <td>{{ $whychoose->id }}</td>

                    <td>

                        @if($whychoose->video_image)

                            <img src="{{ asset($whychoose->video_image) }}"
                                 width="120">

                        @endif

                    </td>

                    <td>{{ $whychoose->title }}</td>

                    <td>{{ $whychoose->main_heading }}</td>

                    <td>

                        @if($whychoose->is_active)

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

                        <a href="{{ route('whychoose.edit',$whychoose->id) }}"
                           class="btn btn-xs btn-primary">

                            <i class="fa fa-pencil"></i>

                        </a>

                        <form action="{{ route('whychoose.destroy',$whychoose->id) }}"
                              method="POST"
                              style="display:inline-block;">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-xs btn-danger"
                                    onclick="return confirm('Delete Data ?')">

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