@extends('layouts.backend')

@section('content')

<div id="page-content">

    <div class="block">

        <div class="block-title">

            <h2>

                {{ isset($feature) ? 'Edit Feature' : 'Add Feature' }}

            </h2>

        </div>

        <form action="{{ isset($feature) ? route('whychoosefeature.update',$feature->id) : route('whychoosefeature.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="form-horizontal form-bordered">

            @csrf

            @if(isset($feature))
                @method('PUT')
            @endif

            <div class="form-group">

                <label class="col-md-3 control-label">
                    Why Choose
                </label>

                <div class="col-md-6">

                    <select name="why_choose_id"
                            class="form-control">

                        <option value="">
                            Select
                        </option>

                        @foreach($whychooses as $whychoose)

                            <option value="{{ $whychoose->id }}"
                                {{ isset($feature) && $feature->why_choose_id == $whychoose->id ? 'selected' : '' }}>

                                {{ $whychoose->title }}

                            </option>

                        @endforeach

                    </select>

                </div>

            </div>

            <div class="form-group">

                <label class="col-md-3 control-label">
                    Title
                </label>

                <div class="col-md-6">

                    <input type="text"
                           name="title"
                           class="form-control"
                           value="{{ isset($feature) ? $feature->title : '' }}">

                </div>

            </div>

            <div class="form-group">

                <label class="col-md-3 control-label">
                    Description
                </label>

                <div class="col-md-6">

                    <textarea name="description"
                              rows="4"
                              class="form-control">{{ isset($feature) ? $feature->description : '' }}</textarea>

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

                    @if(isset($feature) && $feature->icon)

                        <br>

                        <img src="{{ asset($feature->icon) }}"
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
                           value="{{ isset($feature) ? $feature->priority : '' }}">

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
                               {{ isset($feature) && $feature->is_active ? 'checked' : '' }}>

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