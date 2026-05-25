<?php

namespace App\Http\Controllers;

use App\Models\About;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\Achievement;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('auth')->except('index');
    }

    /**
     * Homepage
     */
    public function index()
    {
        $banners = Banner::where('is_active', 1)
            ->orderBy('priority', 'asc')
            ->get();
        $categories = Category::where('is_active', 1)
            ->orderBy('priority', 'asc')
            ->get();
        $products = Product::where('is_active', 1)
            ->orderBy('priority', 'asc')
            ->take(6)
            ->get();
        $achievements = Achievement::where('is_active', 1)
            ->orderBy('priority', 'asc')
            ->get();
        $about = About::where('is_active',1)->first();
         $whychoose = \App\Models\WhyChoose::with('features')
                    ->where('is_active',1)
                    ->first();
        return view('welcome', compact('banners', 'categories', 'products','achievements','about','whychoose'));
    }

    /**
     * User Dashboard
     */
    public function home()
    {
        return view('home');
    }

    /**
     * Admin Dashboard
     */
    public function adminDashboard()
    {
        return view('admin.dashboard');
    }

    /**
     * Super Admin Dashboard
     */
    public function superadminDashboard()
    {
        return view('superadmin.dashboard');
    }
}
