<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Show the public login form
     */
    public function showLogin()
    {
        return view('website.login');
    }



    /**
     * Show the register form
     */
    public function showRegister()
    {
        return view('website.register');
    }

    /**
     * Handle the registration request
     */
    public function register(Request $request)
    {
        $request->validate([
            'role' => 'required|in:influencer,brand',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = \App\Models\User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
            'role' => $request->role,
        ]);

        if ($request->role === 'influencer') {
            // Note: In real app, make sure to validate dynamically or accept empty depending on requirements
            $request->validate([
                'username' => 'nullable|string|max:255',
                'platform' => 'nullable|string',
                'category' => 'nullable|string',
                'followers' => 'nullable|numeric',
                'bio' => 'nullable|string',
                'profile_image' => 'nullable|image',
                'location' => 'nullable|string|max:255',
                'tiktok_link' => 'nullable|url',
                'youtube_link' => 'nullable|url',
                'package_price' => 'nullable|numeric|min:0',
            ]);

            $imagePath = null;
            if ($request->hasFile('profile_image')) {
                $imagePath = $request->file('profile_image')->store('influencers', 'public');
            }

            \App\Models\Influencer::create([
                'user_id' => $user->id,
                'username' => $request->username,
                'platform' => $request->platform,
                'category' => $request->category,
                'followers' => $request->followers,
                'bio' => $request->bio,
                'image' => $imagePath,
                'location' => $request->location,
                'tiktok_link' => $request->tiktok_link,
                'youtube_link' => $request->youtube_link,
                'package_price' => $request->package_price,
            ]);

        } elseif ($request->role === 'brand') {
            $request->validate([
                'company_name' => 'nullable|string|max:255',
                'website_url' => 'nullable|url',
                'brand_description' => 'nullable|string',
                'logo_upload' => 'nullable|image',
                'industry' => 'nullable|string|max:255',
            ]);

            $logoPath = null;
            if ($request->hasFile('logo_upload')) {
                $logoPath = $request->file('logo_upload')->store('brands', 'public');
            }

            \App\Models\Brand::create([
                'user_id' => $user->id,
                'company_name' => $request->company_name,
                'website' => $request->website_url,
                'description' => $request->brand_description,
                'logo' => $logoPath,
                'industry' => $request->industry,
            ]);
        }

        return redirect()->route('login')->with('success', 'Registration successful. Please log in.');
    }



    /**
     * Handle the public login request
     */
    public function login(Request $request)
    {
        // 1. Validate incoming request
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // 2. Attempt login
        if (Auth::attempt($credentials, $request->boolean('rememberMe'))) {
            // Regenerate session to prevent session fixation attacks
            $request->session()->regenerate();

            // 3. Dispatch based on role
            $role = Auth::user()->role;
            if ($role === 'influencer') {
                return redirect()->route('website.home');
            } elseif ($role === 'brand') {
                return redirect()->route('website.home');
            }

            // Fallback
            return redirect('/');
        }

        // Failed login
        return back()->withErrors([
            'email' => 'Invalid credentials.',
        ])->onlyInput('email');
    }

    /**
     * Handle the logout request
     */
    public function logout(Request $request)
    {
        Auth::logout();

        // Invalidate session and regenerate CSRF token
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
