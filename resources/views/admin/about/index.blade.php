@extends('layouts.backend')

@section('content')

<div id="page-content">

    <div class="block full">

        <div class="block-title">

            <h2>About Table</h2>

            <div class="block-options pull-right">

                <a href="{{ route('about.create') }}"
                   class="btn btn-primary btn-sm">

                    Add About

                </a>

            </div>

        </div>

        <table id="example-datatable"
               class="table table-bordered table-striped">

            <thead>

                <tr>

                    <th>ID</th>

                    <th>Image</th>

                    <th>Title</th>

                    <th>Experience</th>

                    <th>Status</th>

                    <th>Action</th>

                </tr>

            </thead>

            <tbody>

                @foreach($abouts as $about)

                <tr>

                    <td>{{ $about->id }}</td>

                    <td>

                        <img src="{{ asset($about->image) }}"
                             width="80">

                    </td>

                    <td>{{ $about->title }}</td>

                    <td>{{ $about->experience_year }} Years</td>

                    <td>

                        @if($about->is_active)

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

                        <a href="{{ route('about.edit',$about->id) }}"
                           class="btn btn-xs btn-primary">

                            <i class="fa fa-pencil"></i>

                        </a>

                        <form action="{{ route('about.destroy',$about->id) }}"
                              method="POST"
                              style="display:inline-block;">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-xs btn-danger">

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