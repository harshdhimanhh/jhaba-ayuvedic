<?php

namespace App\Http\Controllers;

use App\Models\WhyChoose;
use App\Models\WhyChooseFeature;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class WhyChooseFeatureController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $features = WhyChooseFeature::with('whyChoose')
                    ->orderBy('priority','asc')
                    ->get();

        return view('admin.whychoosefeature.index', compact('features'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $feature = null;

        $whychooses = WhyChoose::where('is_active',1)->get();

        return view('admin.whychoosefeature.form', compact(
            'feature',
            'whychooses'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $feature = new WhyChooseFeature();

        $feature->why_choose_id = $request->why_choose_id;

        $feature->title = $request->title;

        $feature->description = $request->description;

        $feature->priority = $request->priority;

        $feature->is_active = $request->has('is_active') ? 1 : 0;

        if($request->hasFile('icon')){

            $image = $request->file('icon');

            $imageName = time().'.'.$image->getClientOriginalExtension();

            $image->move(public_path('uploads/whyfeature'), $imageName);

            $feature->icon = 'uploads/whyfeature/'.$imageName;
        }

        $feature->save();

        return redirect()->route('whychoosefeature.index')
                         ->with('success','Feature Added Successfully');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $feature = WhyChooseFeature::findOrFail($id);

        $whychooses = WhyChoose::where('is_active',1)->get();

        return view('admin.whychoosefeature.form', compact(
            'feature',
            'whychooses'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $feature = WhyChooseFeature::findOrFail($id);

        $feature->why_choose_id = $request->why_choose_id;

        $feature->title = $request->title;

        $feature->description = $request->description;

        $feature->priority = $request->priority;

        $feature->is_active = $request->has('is_active') ? 1 : 0;

        if($request->hasFile('icon')){

            if($feature->icon && File::exists(public_path($feature->icon))){
                File::delete(public_path($feature->icon));
            }

            $image = $request->file('icon');

            $imageName = time().'.'.$image->getClientOriginalExtension();

            $image->move(public_path('uploads/whyfeature'), $imageName);

            $feature->icon = 'uploads/whyfeature/'.$imageName;
        }

        $feature->save();

        return redirect()->route('whychoosefeature.index')
                         ->with('success','Feature Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $feature = WhyChooseFeature::findOrFail($id);

        if($feature->icon && File::exists(public_path($feature->icon))){
            File::delete(public_path($feature->icon));
        }

        $feature->delete();

        return redirect()->route('whychoosefeature.index')
                         ->with('success','Feature Deleted Successfully');
    }
}