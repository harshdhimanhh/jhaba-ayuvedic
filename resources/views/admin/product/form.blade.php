@extends('layouts.backend')

@section('content')

<div id="page-content">

    <div class="block">

        <div class="block-title">

            <h2>

                {{ isset($product) ? 'Edit Product' : 'Add Product' }}

            </h2>

        </div>

        <form action="{{ isset($product) ? route('product.update',$product->id) : route('product.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="form-horizontal form-bordered">

            @csrf

            @if(isset($product))
                @method('PUT')
            @endif

            <div class="form-group">

                <label class="col-md-3 control-label">
                    Category
                </label>

                <div class="col-md-6">

                    <select name="category_id" class="form-control">

                        <option value="">Select Category</option>

                        @foreach($categories as $category)

                            <option value="{{ $category->id }}"
                                {{ isset($product) && $product->category_id == $category->id ? 'selected' : '' }}>

                                {{ $category->name }}

                            </option>

                        @endforeach

                    </select>

                </div>

            </div>

            <div class="form-group">

                <label class="col-md-3 control-label">
                    Name
                </label>

                <div class="col-md-6">

                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ isset($product) ? $product->name : '' }}">

                </div>

            </div>

            <div class="form-group">

                <label class="col-md-3 control-label">
                    Image
                </label>

                <div class="col-md-6">

                    <input type="file"
                           name="image"
                           class="form-control">

                </div>

            </div>

            <div class="form-group">

                <label class="col-md-3 control-label">
                    Price
                </label>

                <div class="col-md-6">

                    <input type="number"
                           name="price"
                           class="form-control"
                           value="{{ isset($product) ? $product->price : '' }}">

                </div>

            </div>

            <div class="form-group">

                <label class="col-md-3 control-label">
                    Sale Price
                </label>

                <div class="col-md-6">

                    <input type="number"
                           name="sale_price"
                           class="form-control"
                           value="{{ isset($product) ? $product->sale_price : '' }}">

                </div>

            </div>

            <div class="form-group">

                <label class="col-md-3 control-label">
                    Rating
                </label>

                <div class="col-md-6">

                    <input type="text"
                           name="rating"
                           class="form-control"
                           value="{{ isset($product) ? $product->rating : '4.5/5' }}">

                </div>

            </div>

            <div class="form-group">

                <label class="col-md-3 control-label">
                    Badge
                </label>

                <div class="col-md-6">

                    <input type="text"
                           name="badge"
                           class="form-control"
                           placeholder="Sale / Trending / 30% Off">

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
                           value="{{ isset($product) ? $product->priority : '' }}">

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
                               {{ isset($product) && $product->is_active ? 'checked' : '' }}>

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