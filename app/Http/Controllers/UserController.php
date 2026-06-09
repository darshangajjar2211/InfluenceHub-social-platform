<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Show the profile form.
     */
    public function profile()
    {
        $user = auth()->user();
        return view('website.profile', compact('user'));
    }

    /**
     * Update the user profile.
     */
    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        if ($user->role === 'brand') {
            $request->validate([
                'company_name' => 'required|string|max:255',
                'industry' => 'nullable|string|max:255',
                'website' => 'nullable|url|max:255',
                'description' => 'nullable|string',
            ]);

            $brand = $user->brand()->firstOrCreate(['user_id' => $user->id]);
            $brand->update([
                'company_name' => $request->company_name,
                'industry' => $request->industry,
                'website' => $request->website,
                'description' => $request->description,
            ]);
        } elseif ($user->role === 'influencer') {
            $request->validate([
                'category' => 'required|string|max:255',
                'platform' => 'required|string',
                'followers' => 'required|numeric',
                'bio' => 'nullable|string',
            ]);

            $influencer = $user->influencer()->firstOrCreate(
                ['user_id' => $user->id],
                ['username' => strtolower(str_replace(' ', '', $user->name)) . '_' . uniqid()]
            );
            $influencer->update([
                'category' => $request->category,
                'platform' => $request->platform,
                'followers' => $request->followers,
                'bio' => $request->bio,
            ]);
        }

        return redirect()->back()->with('success', 'Profile updated successfully.');
    }
}
