<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('profile', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        // Validate the request
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048'
        ]);

        // Handle profile picture upload
        if ($request->hasFile('profile_picture') && $request->file('profile_picture')->isValid()) {
            try {
                // Delete old profile picture if exists
                if ($user->profile_pic && Storage::disk('public')->exists('profile-uploads/' . $user->profile_pic)) {
                    Storage::disk('public')->delete('profile-uploads/' . $user->profile_pic);
                }

                // Generate unique filename
                $fileName = 'user_' . $user->id . '_' . time() . '.' . $request->file('profile_picture')->getClientOriginalExtension();
                
                // Store the file
                $filePath = $request->file('profile_picture')->storeAs('profile-uploads', $fileName, 'public');
                
                if ($filePath) {
                    // Update user's profile_pic in database
                    $user->profile_pic = $fileName;
                }
            } catch (\Exception $e) {
                Log::error('Profile picture upload failed: ' . $e->getMessage());
                return redirect()->back()->withErrors(['profile_picture' => 'Failed to upload profile picture: ' . $e->getMessage()]);
            }
        }

        // Update user data
        $user->first_name = $validated['first_name'];
        $user->last_name = $validated['last_name'];
        $user->save();

        return redirect()->route('profile')->with('success', 'Profile updated successfully!');
    }
}