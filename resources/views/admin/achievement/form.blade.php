@extends('layouts.backend')

@section('content')

<div id="page-content">

    <div class="block">

        <div class="block-title">

            <h2>

                {{ isset($achievement) ? 'Edit Achievement' : 'Add Achievement' }}

            </h2>

        </div>

        <form action="{{ isset($achievement) ? route('achievement.update',$achievement->id) : route('achievement.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="form-horizontal form-bordered">

            @csrf

            @if(isset($achievement))
                @method('PUT')
            @endif

            <div class="form-group">

                <label class="col-md-3 control-label">
                    Title
                </label>

                <div class="col-md-6">

                    <input type="text"
                           name="title"
                           class="form-control"
                           value="{{ isset($achievement) ? $achievement->title : '' }}">

                </div>

            </div>

            <div class="form-group">

                <label class="col-md-3 control-label">
                    Count Number
                </label>

                <div class="col-md-6">

                    <input type="text"
                           name="count_number"
                           class="form-control"
                           placeholder="25+ / 100%"
                           value="{{ isset($achievement) ? $achievement->count_number : '' }}">

                </div>

            </div>

            <div class="form-group">

                <label class="col-md-3 control-label">
                    Icon
                </label>

                <div class="col-md-6">

                    <input type="file"
                           name="icon"
                           class="form-control">

                    @if(isset($achievement) && $achievement->icon)

                        <br>

                        <img src="{{ asset($achievement->icon) }}"
                             width="80">

                    @endif

                </div>

            </div>

            <div class="form-group">

                <label class="col-md-3 control-label">
                    Priority
                </label>

                <div class="col-md-6">

                    <input type="number"
                           name="priority"
                           class="form-control"
                           value="{{ isset($achievement) ? $achievement->priority : '' }}">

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
                               {{ isset($achievement) && $achievement->is_active ? 'checked' : '' }}>

                        <span></span>

                    </label>

                </div>

            </div>

            <div class="form-group form-actions">

                <div class="col-md-9 col-md-offset-3">

                    <button type="submit"
                            class="btn btn-primary">

                        Save

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

@endsection