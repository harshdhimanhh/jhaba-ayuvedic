<?php

namespace App\Http\Controllers;

use App\Models\WhyChoose;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class WhyChooseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $whychooses = WhyChoose::latest()->get();

        return view('admin.whychoose.index', compact('whychooses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $whychoose = null;

        return view('admin.whychoose.form', compact('whychoose'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $whychoose = new WhyChoose();

        $whychoose->small_title = $request->small_title;

        $whychoose->title = $request->title;

        $whychoose->main_heading = $request->main_heading;

        $whychoose->description = $request->description;

        $whychoose->bottom_description = $request->bottom_description;

        $whychoose->video_link = $request->video_link;

        $whychoose->button_text = $request->button_text;

        $whychoose->button_link = $request->button_link;

        $whychoose->is_active = $request->has('is_active') ? 1 : 0;

        if($request->hasFile('video_image')){

            $image = $request->file('video_image');

            $imageName = time().'.'.$image->getClientOriginalExtension();

            $image->move(public_path('uploads/whychoose'), $imageName);

            $whychoose->video_image = 'uploads/whychoose/'.$imageName;
        }

        $whychoose->save();

        return redirect()->route('whychoose.index')
                         ->with('success','Data Added Successfully');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $whychoose = WhyChoose::findOrFail($id);

        return view('admin.whychoose.form', compact('whychoose'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $whychoose = WhyChoose::findOrFail($id);

        $whychoose->small_title = $request->small_title;

        $whychoose->title = $request->title;

        $whychoose->main_heading = $request->main_heading;

        $whychoose->description = $request->description;

        $whychoose->bottom_description = $request->bottom_description;

        $whychoose->video_link = $request->video_link;

        $whychoose->button_text = $request->button_text;

        $whychoose->button_link = $request->button_link;

        $whychoose->is_active = $request->has('is_active') ? 1 : 0;

        if($request->hasFile('video_image')){

            if($whychoose->video_image && File::exists(public_path($whychoose->video_image))){
                File::delete(public_path($whychoose->video_image));
            }

            $image = $request->file('video_image');

            $imageName = time().'.'.$image->getClientOriginalExtension();

            $image->move(public_path('uploads/whychoose'), $imageName);

            $whychoose->video_image = 'uploads/whychoose/'.$imageName;
        }

        $whychoose->save();

        return redirect()->route('whychoose.index')
                         ->with('success','Data Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $whychoose = WhyChoose::findOrFail($id);

        if($whychoose->video_image && File::exists(public_path($whychoose->video_image))){
            File::delete(public_path($whychoose->video_image));
        }

        $whychoose->delete();

        return redirect()->route('whychoose.index')
                         ->with('success','Data Deleted Successfully');
    }
}