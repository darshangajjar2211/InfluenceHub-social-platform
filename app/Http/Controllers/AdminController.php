<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    /**
     * Show the specific admin login form
     */
    public function showAdminLogin()
    {
        return view('admin.login');
    }

    /**
     * Handle the admin login request
     */
    public function adminLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Attempt login securely against the admins table
        $attempt = Auth::guard('admin')->attempt($credentials, $request->boolean('rememberMe'));
        \Illuminate\Support\Facades\Log::info('Admin login attempt', ['email' => $credentials['email'], 'attempt_result' => $attempt]);
        
        if ($attempt) {
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }

        // Failed login
        return back()->with('error', 'Invalid admin credentials.')->onlyInput('email');
    }

    /**
     * Handle the admin logout request
     */
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    /**
     * Show the admin registration form
     */
    public function showAdminRegister()
    {
        return view('admin.register');
    }

    /**
     * Handle the admin registration request
     */
    public function adminRegister(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email',
            'password' => 'required|min:8|confirmed',
        ]);

        $admin = Admin::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
        ]);

        // Log in the newly created admin
        Auth::guard('admin')->login($admin);

        return redirect()->route('admin.dashboard')->with('success', 'Admin account created successfully!');
    }

    public function dashboard()
    {
        $totalUsers = \App\Models\User::query()->count();
        $influencersCount = \App\Models\Influencer::query()->count();
        $activeBrandsCount = \App\Models\Brand::query()->count();
        $collabRequests = \App\Models\Request::query()->count() + \App\Models\Campaign::query()->count(); // Estimate for requests/campaigns

        return view('admin.index', compact('totalUsers', 'influencersCount', 'activeBrandsCount', 'collabRequests'));
    }

    public function users()
    {
        $users = \App\Models\User::query()->paginate(10);
        return view('admin.users', compact('users'));
    }

    public function banUser(string $id)
    {
        $user = \App\Models\User::findOrFail($id);
        $user->status = 'banned';
        $user->save();
        return back()->with('success', 'User banned successfully.');
    }

    public function unbanUser(string $id)
    {
        $user = \App\Models\User::findOrFail($id);
        $user->status = 'active';
        $user->save();
        return back()->with('success', 'User unbanned successfully.');
    }

    public function influencers()
    {
        $influencers = \App\Models\Influencer::with('user')->paginate(10);
        return view('admin.influencers', compact('influencers'));
    }

    public function approvals()
    {
        $pendingInfluencers = \App\Models\Influencer::with('user')->where('approval_status', 'pending')->paginate(10);
        return view('admin.approvals', compact('pendingInfluencers'));
    }

    public function approveInfluencer(string $id)
    {
        $influencer = \App\Models\Influencer::findOrFail($id);
        $influencer->approval_status = 'approved';
        $influencer->save();
        return back()->with('success', 'Influencer approved successfully.');
    }

    public function rejectInfluencer(string $id)
    {
        $influencer = \App\Models\Influencer::findOrFail($id);
        $influencer->approval_status = 'rejected';
        $influencer->save();
        return back()->with('success', 'Influencer rejected successfully.');
    }

    public function toggleFeatured(string $id)
    {
        $influencer = \App\Models\Influencer::findOrFail($id);
        $influencer->is_featured = !$influencer->is_featured;
        $influencer->save();

        return redirect()->back()->with('success', 'Influencer featured status updated.');
    }

    public function brands()
    {
        $brands = \App\Models\Brand::with('user')->paginate(10);
        return view('admin.brands', compact('brands'));
    }

    public function brandApprovals()
    {
        $pendingBrands = \App\Models\Brand::with('user')->where('approval_status', 'pending')->paginate(10);
        return view('admin.brand_approvals', compact('pendingBrands'));
    }

    public function approveBrand(string $id)
    {
        $brand = \App\Models\Brand::findOrFail($id);
        $brand->approval_status = 'approved';
        $brand->save();
        return back()->with('success', 'Brand approved successfully.');
    }

    public function rejectBrand(string $id)
    {
        $brand = \App\Models\Brand::findOrFail($id);
        $brand->approval_status = 'rejected';
        $brand->save();
        return back()->with('success', 'Brand rejected successfully.');
    }

    public function toggleFeaturedBrand(string $id)
    {
        $brand = \App\Models\Brand::findOrFail($id);
        $brand->is_featured = !$brand->is_featured;
        $brand->save();

        return redirect()->back()->with('success', 'Brand featured status updated.');
    }

    public function messages()
    {
        $messages = \App\Models\Message::with(['sender', 'receiver'])->latest()->paginate(10);
        return view('admin.messages', compact('messages'));
    }

    public function reviewMessage(string $id)
    {
        $message = \App\Models\Message::findOrFail($id);
        $message->is_flagged = false; // Or handle review logic
        $message->save();
        return back()->with('success', 'Message reviewed.');
    }
}
