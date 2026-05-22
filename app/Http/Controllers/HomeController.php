<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use Illuminate\Http\Request;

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

        return view('welcome', compact('banners', 'categories'));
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
