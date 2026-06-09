<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use Illuminate\Http\Request;

class CampaignController extends Controller
{
    /**
     * Display a listing of the campaigns.
     */
    public function index()
    {
        $campaigns = Campaign::with('brand')->latest()->where('status', 'active')->paginate(10);
        return view('website.find-campaigns', compact('campaigns'));
    }

    /**
     * Show the form for creating a new campaign.
     * Route points to website.post-campaign
     */
    public function create()
    {
        return view('website.post-campaign');
    }

    /**
     * Store a newly created campaign in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'platform' => 'required|string',
            'budget' => 'required|numeric',
            'description' => 'required|string',
            'requirements' => 'nullable|string',
        ]);

        $brand = auth()->user()->brand;
        if (!$brand) {
            return redirect()->back()->with('error', 'You must set up your brand profile first.');
        }

        Campaign::create([
            'brand_id' => $brand->id,
            'title' => $request->title,
            'description' => $request->description,
            'requirements' => $request->requirements,
            'platform' => $request->platform,
            'budget' => $request->budget,
            'status' => 'active',
        ]);

        return redirect()->route('brand.dashboard')->with('success', 'Campaign posted successfully.');
    }
}
