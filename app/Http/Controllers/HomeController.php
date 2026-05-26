<?php

namespace App\Http\Controllers;

use App\Models\About;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\Achievement;
use App\Models\Testimonial;
use App\Models\WhyChoose;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        // $this->middleware('auth')->except('index');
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
        $about = About::where('is_active', 1)->first();
        $whychoose = \App\Models\WhyChoose::with('features')
            ->where('is_active', 1)
            ->first();
        $testimonials = \App\Models\Testimonial::where('is_active', 1)
            ->orderBy('priority', 'asc')
            ->get();
        $blogs = \App\Models\Blog::where('is_active', 1)
            ->orderBy('priority', 'asc')
            ->take(5)
            ->get();
        $trendingProducts = Product::where('is_active', 1)
            ->latest()
            ->take(4)
            ->get();
        return view('welcome', compact('banners', 'categories', 'products', 'achievements', 'about', 'whychoose', 'testimonials', 'blogs', 'trendingProducts'));
    }

public function shop()
{
    $products = Product::with('category')
        ->where('is_active', 1)
        ->orderBy('priority', 'asc')
        ->paginate(6);

    $categories = Category::where('is_active', 1)
        ->orderBy('priority', 'asc')
        ->get();

    $featuredProducts = Product::where('is_active', 1)
        ->latest()
        ->take(4)
        ->get();

    $trendingProducts = Product::where('is_active', 1)
        ->latest()
        ->take(4)
        ->get();

    return view('frontend.shop', compact(
        'products',
        'categories',
        'featuredProducts',
        'trendingProducts'
    ));
}

public function shopDetail($slug)
{
    $product = Product::where('slug', $slug)
        ->where('is_active', 1)
        ->firstOrFail();

    $trendingProducts = Product::where('is_active', 1)
        ->where('id', '!=', $product->id)
        ->latest()
        ->take(4)
        ->get();

    $testimonials = Testimonial::where('is_active', 1)
        ->orderBy('priority', 'asc')
        ->get();

    return view('frontend.shop_detail', compact(
        'product',
        'trendingProducts',
        'testimonials'
    ));
}

public function aboutUs()
{
    $about = About::where('is_active',1)->first();
// dd($about);
    $achievements = Achievement::where('is_active',1)
        ->orderBy('priority','asc')
        ->get();

    $whychoose = WhyChoose::with('features')
        ->where('is_active',1)
        ->first();

    return view('frontend.about', compact(
        'about',
        'achievements',
        'whychoose'
    ));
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
