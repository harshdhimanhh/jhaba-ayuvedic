<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class BannerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $banners = Banner::orderBy('priority', 'asc')->get();

        return view('admin.banner.index', compact('banners'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.banner.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        // $request->validate([
        //     'title'       => 'nullable|string|max:255',
        //     'description' => 'nullable|string',
        //     'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp',
        //     'link'        => 'nullable|string|max:255',
        //     'priority'    => 'nullable|integer',
        // ]);

        $banner = new Banner();

        $banner->title       = $request->title;
        $banner->description = $request->description;
        $banner->link        = $request->link;
        $banner->priority    = $request->priority;
        $banner->is_active   = $request->has('is_active') ? 1 : 0;

        if ($request->hasFile('image')) {

            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();

            $image->move(public_path('uploads/banner'), $imageName);

            $banner->image = 'uploads/banner/' . $imageName;
        }
// dd($banner);
        $banner->save();

        return redirect()->route('banner.index')->with('success', 'Banner Added Successfully');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $banner = Banner::findOrFail($id);

        return view('admin.banner.edit', compact('banner'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'title'       => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp',
            'link'        => 'nullable|string|max:255',
            'priority'    => 'nullable|integer',
        ]);

        $banner = Banner::findOrFail($id);

        $banner->title       = $request->title;
        $banner->description = $request->description;
        $banner->link        = $request->link;
        $banner->priority    = $request->priority;
        $banner->is_active   = $request->has('is_active') ? 1 : 0;

        if ($request->hasFile('image')) {

            if ($banner->image && File::exists(public_path($banner->image))) {
                File::delete(public_path($banner->image));
            }

            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();

            $image->move(public_path('uploads/banner'), $imageName);

            $banner->image = 'uploads/banner/' . $imageName;
        }

        $banner->save();

        return redirect()->route('banner.index')->with('success', 'Banner Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $banner = Banner::findOrFail($id);

        if ($banner->image && File::exists(public_path($banner->image))) {
            File::delete(public_path($banner->image));
        }

        $banner->delete();

        return redirect()->route('banner.index')->with('success', 'Banner Deleted Successfully');
    }
}