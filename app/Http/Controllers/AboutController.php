<?php

namespace App\Http\Controllers;

use App\Models\About;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AboutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $abouts = About::latest()->get();

        return view('admin.about.index', compact('abouts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $about = null;

        return view('admin.about.form', compact('about'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $about = new About();

        $about->small_title = $request->small_title;

        $about->title = $request->title;

        $about->description = $request->description;

        $about->experience_year = $request->experience_year;

        $about->button_link = $request->button_link;

        $about->button_text = $request->button_text;

        $about->is_active = $request->has('is_active') ? 1 : 0;

        if($request->hasFile('image')){

            $image = $request->file('image');

            $imageName = time().'.'.$image->getClientOriginalExtension();

            $image->move(public_path('uploads/about'), $imageName);

            $about->image = 'uploads/about/'.$imageName;
        }

        $about->save();

        return redirect()->route('about.index')
                         ->with('success','About Added Successfully');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $about = About::findOrFail($id);

        return view('admin.about.form', compact('about'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $about = About::findOrFail($id);

        $about->small_title = $request->small_title;

        $about->title = $request->title;

        $about->description = $request->description;

        $about->experience_year = $request->experience_year;

        $about->button_link = $request->button_link;

        $about->button_text = $request->button_text;

        $about->is_active = $request->has('is_active') ? 1 : 0;

        if($request->hasFile('image')){

            if($about->image && File::exists(public_path($about->image))){
                File::delete(public_path($about->image));
            }

            $image = $request->file('image');

            $imageName = time().'.'.$image->getClientOriginalExtension();

            $image->move(public_path('uploads/about'), $imageName);

            $about->image = 'uploads/about/'.$imageName;
        }

        $about->save();

        return redirect()->route('about.index')
                         ->with('success','About Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $about = About::findOrFail($id);

        if($about->image && File::exists(public_path($about->image))){
            File::delete(public_path($about->image));
        }

        $about->delete();

        return redirect()->route('about.index')
                         ->with('success','About Deleted Successfully');
    }
}