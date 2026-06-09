<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Request as CollabRequest;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    /**
     * Show the brand dashboard.
     */
    public function dashboard()
    {
        $user = auth()->user();
        $brand = $user->brand;

        if (!$brand) {
            // Provide empty stats if brand profile is not set up
            $stats = [
                'active_campaigns' => 0,
                'creators_hired' => 0,
                'total_spend' => 0,
            ];
            $recentRequests = collect();
            $shortlist = collect();
            return view('website.dashboard-brand', compact('stats', 'recentRequests', 'shortlist'));
        }

        // Active campaigns created by this brand
        $active_campaigns = $brand->campaigns()->where('status', 'active')->count();

        // Creators hired via accepted requests
        $creators_hired = CollabRequest::where('brand_id', $brand->id)->where('status', 'accepted')->count();

        // Mock total spend for now or calculate from accepted campaigns if budget logic exists
        $total_spend = 180000; 

        $stats = [
            'active_campaigns' => $active_campaigns,
            'creators_hired' => $creators_hired,
            'total_spend' => $total_spend,
        ];

        $recentRequests = CollabRequest::with(['influencer.user', 'campaign'])
            ->where('brand_id', $brand->id)
            ->latest()
            ->take(5)
            ->get();
            
        // Mocking shortlist for now as there's no favorites table
        $shortlist = collect();

        return view('website.dashboard-brand', compact('stats', 'recentRequests', 'shortlist'));
    }
}
