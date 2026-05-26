<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $blogs = Blog::orderBy('priority','asc')->get();

        return view('admin.blog.index', compact('blogs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $blog = null;

        return view('admin.blog.form', compact('blog'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $blog = new Blog();

        $blog->category = $request->category;

        $blog->title = $request->title;

        $blog->slug = Str::slug($request->title);

        $blog->short_description = $request->short_description;

        $blog->description = $request->description;

        $blog->blog_date = $request->blog_date;

        $blog->priority = $request->priority;

        $blog->is_active = $request->has('is_active') ? 1 : 0;

        if($request->hasFile('image')){

            $image = $request->file('image');

            $imageName = time().'.'.$image->getClientOriginalExtension();

            $image->move(public_path('uploads/blog'), $imageName);

            $blog->image = 'uploads/blog/'.$imageName;
        }

        $blog->save();

        return redirect()->route('blog.index')
                         ->with('success','Blog Added Successfully');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $blog = Blog::findOrFail($id);

        return view('admin.blog.form', compact('blog'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $blog = Blog::findOrFail($id);

        $blog->category = $request->category;

        $blog->title = $request->title;

        $blog->slug = Str::slug($request->title);

        $blog->short_description = $request->short_description;

        $blog->description = $request->description;

        $blog->blog_date = $request->blog_date;

        $blog->priority = $request->priority;

        $blog->is_active = $request->has('is_active') ? 1 : 0;

        if($request->hasFile('image')){

            if($blog->image && File::exists(public_path($blog->image))){
                File::delete(public_path($blog->image));
            }

            $image = $request->file('image');

            $imageName = time().'.'.$image->getClientOriginalExtension();

            $image->move(public_path('uploads/blog'), $imageName);

            $blog->image = 'uploads/blog/'.$imageName;
        }

        $blog->save();

        return redirect()->route('blog.index')
                         ->with('success','Blog Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $blog = Blog::findOrFail($id);

        if($blog->image && File::exists(public_path($blog->image))){
            File::delete(public_path($blog->image));
        }

        $blog->delete();

        return redirect()->route('blog.index')
                         ->with('success','Blog Deleted Successfully');
    }
}