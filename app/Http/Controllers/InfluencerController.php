<?php

namespace App\Http\Controllers;

use App\Models\Influencer;
use App\Models\Request as CollabRequest;
use App\Models\Message;
use Illuminate\Http\Request;

class InfluencerController extends Controller
{
    public function index()
    {
        $influencers = Influencer::with('user')->where('approval_status', 'approved')->paginate(12);
        $categories = \App\Models\Category::all();
        return view('website.influencers', compact('influencers', 'categories'));
    }

    public function dashboard()
    {
        $user = auth()->user();
        $influencer = $user->influencer;

        if (!$influencer) {
            $stats = ['followers' => 0, 'earnings' => 0, 'active_collabs' => 0];
            $recentRequests = collect();
            $unreadMessages = collect();
            return view('website.dashboard-influencer', compact('stats', 'recentRequests', 'unreadMessages'));
        }

        $active_collabs = CollabRequest::where('influencer_id', $influencer->id)->where('status', 'accepted')->count();

        $stats = [
            'followers' => $influencer->followers,
            'earnings' => 124500, // mock earnings for now
            'active_collabs' => $active_collabs,
        ];

        $recentRequests = CollabRequest::with(['campaign.brand.user'])
            ->where('influencer_id', $influencer->id)
            ->latest()
            ->take(5)
            ->get();

        $unreadMessages = Message::with('sender')
            ->where('receiver_id', $user->id)
            ->latest()
            ->take(3)
            ->get();

        return view('website.dashboard-influencer', compact('stats', 'recentRequests', 'unreadMessages'));
    }
}
