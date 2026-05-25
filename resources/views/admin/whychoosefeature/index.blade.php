@extends('layouts.backend')

@section('content')

<div id="page-content">

    <div class="block full">

        <div class="block-title">

            <h2>Why Choose Feature Table</h2>

            <div class="block-options pull-right">

                <a href="{{ route('whychoosefeature.create') }}"
                   class="btn btn-primary btn-sm">

                    Add Feature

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

                    <th>Icon</th>

                    <th>Why Choose</th>

                    <th>Title</th>

                    <th>Priority</th>

                    <th>Status</th>

                    <th>Action</th>

                </tr>

            </thead>

            <tbody>

                @foreach($features as $feature)

                <tr>

                    <td>{{ $feature->id }}</td>

                    <td>

                        @if($feature->icon)

                            <img src="{{ asset($feature->icon) }}"
                                 width="60">

                        @endif

                    </td>

                    <td>{{ $feature->whyChoose->title ?? '' }}</td>

                    <td>{{ $feature->title }}</td>

                    <td>{{ $feature->priority }}</td>

                    <td>

                        @if($feature->is_active)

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

                        <a href="{{ route('whychoosefeature.edit',$feature->id) }}"
                           class="btn btn-xs btn-primary">

                            <i class="fa fa-pencil"></i>

                        </a>

                        <form action="{{ route('whychoosefeature.destroy',$feature->id) }}"
                              method="POST"
                              style="display:inline-block;">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-xs btn-danger"
                                    onclick="return confirm('Delete Feature ?')">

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