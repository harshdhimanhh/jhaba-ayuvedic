@extends('layouts.backend')

@section('content')

<div id="page-content">

    <div class="block full">

        <div class="block-title">

            <h2>Testimonial Table</h2>

            <div class="block-options pull-right">

                <a href="{{ route('testimonial.create') }}"
                   class="btn btn-primary btn-sm">

                    Add Testimonial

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

                    <th>Name</th>

                    <th>Message</th>

                    <th>Status</th>

                    <th>Action</th>

                </tr>

            </thead>

            <tbody>

                @foreach($testimonials as $testimonial)

                <tr>

                    <td>{{ $testimonial->id }}</td>

                    <td>

                        @if($testimonial->image)

                            <img src="{{ asset($testimonial->image) }}"
                                 width="60">

                        @endif

                    </td>

                    <td>{{ $testimonial->name }}</td>

                    <td>{{ Str::limit($testimonial->message,80) }}</td>

                    <td>

                        @if($testimonial->is_active)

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

                        <a href="{{ route('testimonial.edit',$testimonial->id) }}"
                           class="btn btn-xs btn-primary">

                            <i class="fa fa-pencil"></i>

                        </a>

                        <form action="{{ route('testimonial.destroy',$testimonial->id) }}"
                              method="POST"
                              style="display:inline-block;">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-xs btn-danger"
                                    onclick="return confirm('Delete Testimonial ?')">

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