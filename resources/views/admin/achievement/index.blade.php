@extends('layouts.backend')

@section('content')
    <div id="page-content">

        <div class="block full">

            <div class="block-title">

                <h2>Achievement Table</h2>

                <div class="block-options pull-right">

                    <a href="{{ route('achievement.create') }}" class="btn btn-primary btn-sm">

                        Add Achievement

                    </a>

                </div>

            </div>

            <table id="example-datatable" class="table table-bordered table-striped">

                <thead>

                    <tr>

                        <th>ID</th>

                        <th>Icon</th>

                        <th>Title</th>

                        <th>Count</th>

                        <th>Status</th>

                        <th>Action</th>

                    </tr>

                </thead>

                <tbody>

                    @foreach ($achievements as $achievement)
                        <tr>

                            <td>{{ $achievement->id }}</td>

                            <td>

                                <img src="{{ asset($achievement->icon) }}" width="60">

                            </td>

                            <td>{{ $achievement->title }}</td>

                            <td>{{ $achievement->count_number }}</td>

                            <td>

                                @if ($achievement->is_active)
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

                                <a href="{{ route('achievement.edit', $achievement->id) }}" class="btn btn-xs btn-primary">

                                    <i class="fa fa-pencil"></i>

                                </a>

                                <form action="{{ route('achievement.destroy', $achievement->id) }}" method="POST"
                                    style="display:inline-block;">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-xs btn-danger">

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
