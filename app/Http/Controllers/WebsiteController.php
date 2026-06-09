<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WebsiteController extends Controller
{
    public function index()
    {
        $categories = \App\Models\Category::all();
        $featuredInfluencers = \App\Models\Influencer::with('user')->where('is_featured', true)->take(4)->get();
        $testimonials = \App\Models\Testimonial::all();
        
        return view('website.index', compact('categories', 'featuredInfluencers', 'testimonials'));
    }

    public function about()
    {
        return view('website.about');
    }
}
