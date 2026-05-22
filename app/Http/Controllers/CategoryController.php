<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::orderBy('priority','asc')->get();

        return view('admin.category.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $category = null;

        return view('admin.category.form', compact('category'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required',
            'image' => 'nullable|image',
        ]);

        $category = new Category();

        $category->name = $request->name;

        $category->slug = Str::slug($request->name);

        $category->description = $request->description;

        $category->priority = $request->priority;

        $category->is_active = $request->has('is_active') ? 1 : 0;

        if($request->hasFile('image')){

            $image = $request->file('image');

            $imageName = time().'.'.$image->getClientOriginalExtension();

            $image->move(public_path('uploads/category'), $imageName);

            $category->image = 'uploads/category/'.$imageName;
        }

        $category->save();

        return redirect()->route('category.index')
                         ->with('success','Category Added Successfully');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $category = Category::findOrFail($id);

        return view('admin.category.form', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $category->name = $request->name;

        $category->slug = Str::slug($request->name);

        $category->description = $request->description;

        $category->priority = $request->priority;

        $category->is_active = $request->has('is_active') ? 1 : 0;

        if($request->hasFile('image')){

            if($category->image && File::exists(public_path($category->image))){
                File::delete(public_path($category->image));
            }

            $image = $request->file('image');

            $imageName = time().'.'.$image->getClientOriginalExtension();

            $image->move(public_path('uploads/category'), $imageName);

            $category->image = 'uploads/category/'.$imageName;
        }

        $category->save();

        return redirect()->route('category.index')
                         ->with('success','Category Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $category = Category::findOrFail($id);

        if($category->image && File::exists(public_path($category->image))){
            File::delete(public_path($category->image));
        }

        $category->delete();

        return redirect()->route('category.index')
                         ->with('success','Category Deleted Successfully');
    }
}