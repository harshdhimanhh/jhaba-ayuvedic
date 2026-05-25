<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AchievementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $achievements = Achievement::orderBy('priority','asc')->get();

        return view('admin.achievement.index', compact('achievements'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $achievement = null;

        return view('admin.achievement.form', compact('achievement'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $achievement = new Achievement();

        $achievement->title = $request->title;

        $achievement->count_number = $request->count_number;

        $achievement->priority = $request->priority;

        $achievement->is_active = $request->has('is_active') ? 1 : 0;

        if($request->hasFile('icon')){

            $image = $request->file('icon');

            $imageName = time().'.'.$image->getClientOriginalExtension();

            $image->move(public_path('uploads/achievement'), $imageName);

            $achievement->icon = 'uploads/achievement/'.$imageName;
        }

        $achievement->save();

        return redirect()->route('achievement.index')
                         ->with('success','Achievement Added Successfully');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $achievement = Achievement::findOrFail($id);

        return view('admin.achievement.form', compact('achievement'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $achievement = Achievement::findOrFail($id);

        $achievement->title = $request->title;

        $achievement->count_number = $request->count_number;

        $achievement->priority = $request->priority;

        $achievement->is_active = $request->has('is_active') ? 1 : 0;

        if($request->hasFile('icon')){

            if($achievement->icon && File::exists(public_path($achievement->icon))){
                File::delete(public_path($achievement->icon));
            }

            $image = $request->file('icon');

            $imageName = time().'.'.$image->getClientOriginalExtension();

            $image->move(public_path('uploads/achievement'), $imageName);

            $achievement->icon = 'uploads/achievement/'.$imageName;
        }

        $achievement->save();

        return redirect()->route('achievement.index')
                         ->with('success','Achievement Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $achievement = Achievement::findOrFail($id);

        if($achievement->icon && File::exists(public_path($achievement->icon))){
            File::delete(public_path($achievement->icon));
        }

        $achievement->delete();

        return redirect()->route('achievement.index')
                         ->with('success','Achievement Deleted Successfully');
    }
}