@extends('layouts.backend')

@section('content')

<div id="page-content">

    <div class="block full">

        <div class="block-title">

            <h2>Product Table</h2>

            <div class="block-options pull-right">

                <a href="{{ route('product.create') }}"
                   class="btn btn-primary btn-sm">

                    Add Product

                </a>

            </div>

        </div>

        <table id="example-datatable"
               class="table table-bordered table-striped">

            <thead>

                <tr>

                    <th>ID</th>

                    <th>Image</th>

                    <th>Name</th>

                    <th>Category</th>

                    <th>Price</th>

                    <th>Status</th>

                    <th>Action</th>

                </tr>

            </thead>

            <tbody>

                @foreach($products as $product)

                <tr>

                    <td>{{ $product->id }}</td>

                    <td>

                        <img src="{{ asset($product->image) }}"
                             width="70">

                    </td>

                    <td>{{ $product->name }}</td>

                    <td>{{ $product->category->name ?? '' }}</td>

                    <td>₹{{ $product->sale_price }}</td>

                    <td>

                        @if($product->is_active)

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

                        <a href="{{ route('product.edit',$product->id) }}"
                           class="btn btn-xs btn-primary">

                            <i class="fa fa-pencil"></i>

                        </a>

                        <form action="{{ route('product.destroy',$product->id) }}"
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