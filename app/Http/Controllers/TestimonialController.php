<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class TestimonialController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $testimonials = Testimonial::orderBy('priority','asc')->get();

        return view('admin.testimonial.index', compact('testimonials'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $testimonial = null;

        return view('admin.testimonial.form', compact('testimonial'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $testimonial = new Testimonial();

        $testimonial->name = $request->name;

        $testimonial->message = $request->message;

        $testimonial->priority = $request->priority;

        $testimonial->is_active = $request->has('is_active') ? 1 : 0;

        if($request->hasFile('image')){

            $image = $request->file('image');

            $imageName = time().'.'.$image->getClientOriginalExtension();

            $image->move(public_path('uploads/testimonial'), $imageName);

            $testimonial->image = 'uploads/testimonial/'.$imageName;
        }

        $testimonial->save();

        return redirect()->route('testimonial.index')
                         ->with('success','Testimonial Added Successfully');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $testimonial = Testimonial::findOrFail($id);

        return view('admin.testimonial.form', compact('testimonial'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $testimonial = Testimonial::findOrFail($id);

        $testimonial->name = $request->name;

        $testimonial->message = $request->message;

        $testimonial->priority = $request->priority;

        $testimonial->is_active = $request->has('is_active') ? 1 : 0;

        if($request->hasFile('image')){

            if($testimonial->image && File::exists(public_path($testimonial->image))){
                File::delete(public_path($testimonial->image));
            }

            $image = $request->file('image');

            $imageName = time().'.'.$image->getClientOriginalExtension();

            $image->move(public_path('uploads/testimonial'), $imageName);

            $testimonial->image = 'uploads/testimonial/'.$imageName;
        }

        $testimonial->save();

        return redirect()->route('testimonial.index')
                         ->with('success','Testimonial Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $testimonial = Testimonial::findOrFail($id);

        if($testimonial->image && File::exists(public_path($testimonial->image))){
            File::delete(public_path($testimonial->image));
        }

        $testimonial->delete();

        return redirect()->route('testimonial.index')
                         ->with('success','Testimonial Deleted Successfully');
    }
}