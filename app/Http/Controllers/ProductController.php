<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::with('category')
                    ->orderBy('priority','asc')
                    ->get();

        return view('admin.product.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $product = null;

        $categories = Category::where('is_active',1)->get();

        return view('admin.product.form', compact('product','categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $product = new Product();

        $product->category_id = $request->category_id;

        $product->name = $request->name;

        $product->slug = Str::slug($request->name);

        $product->description = $request->description;

        $product->price = $request->price;

        $product->sale_price = $request->sale_price;

        $product->rating = $request->rating;

        $product->badge = $request->badge;

        $product->priority = $request->priority;

        $product->is_active = $request->has('is_active') ? 1 : 0;

        if($request->hasFile('image')){

            $image = $request->file('image');

            $imageName = time().'.'.$image->getClientOriginalExtension();

            $image->move(public_path('uploads/product'), $imageName);

            $product->image = 'uploads/product/'.$imageName;
        }

        $product->save();

        return redirect()->route('product.index')
                         ->with('success','Product Added Successfully');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $product = Product::findOrFail($id);

        $categories = Category::where('is_active',1)->get();

        return view('admin.product.form', compact('product','categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $product->category_id = $request->category_id;

        $product->name = $request->name;

        $product->slug = Str::slug($request->name);

        $product->description = $request->description;

        $product->price = $request->price;

        $product->sale_price = $request->sale_price;

        $product->rating = $request->rating;

        $product->badge = $request->badge;

        $product->priority = $request->priority;

        $product->is_active = $request->has('is_active') ? 1 : 0;

        if($request->hasFile('image')){

            if($product->image && File::exists(public_path($product->image))){
                File::delete(public_path($product->image));
            }

            $image = $request->file('image');

            $imageName = time().'.'.$image->getClientOriginalExtension();

            $image->move(public_path('uploads/product'), $imageName);

            $product->image = 'uploads/product/'.$imageName;
        }

        $product->save();

        return redirect()->route('product.index')
                         ->with('success','Product Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        if($product->image && File::exists(public_path($product->image))){
            File::delete(public_path($product->image));
        }

        $product->delete();

        return redirect()->route('product.index')
                         ->with('success','Product Deleted Successfully');
    }
}