<?php

namespace App\Http\Controllers\Technician;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show()
    {
        $user = auth()->user();
        return view('technician.profile.show', compact('user'));
    }

        public function edit()
    {
        $user = auth()->user();
        return view('technician.profile.edit', compact('user'));
    }

        
    public function update(Request $request)
    {   
        $user = auth()->user();

        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'password' => 'nullable|min:8|confirmed',
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        $data = $request->only(['name', 'email', 'phone']);

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        // Handle profile image upload
        if ($request->hasFile('profile_image')) {
            // Delete old image if it exists
            if ($user->profile_image) {
                Storage::disk('public')->delete($user->profile_image);
            }

            // Store new image
            $path = $request->file('profile_image')->store('profile_images', 'public');
            $data['profile_image'] = $path;
        }

        $user->update($data);

        return redirect()->route('technician.profile')
            ->with('success', 'Profile updated successfully!');
    }

    
    public function destroy(Request $request)
    {
        // Validate the request - require password confirmation
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();
        
        // Logout the user first
        auth()->logout();
        
        // Delete the user
        $user->delete();
        
        // Invalidate the session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Redirect to home page with success message
        return redirect('/')->with('success', 'Your account has been deleted successfully.');
    }

    public function updateImage(Request $request)
{
    $request->validate([
        'profile_image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    $user = auth()->user();

    // Delete old image
    if ($user->profile_image) {
        Storage::disk('public')->delete($user->profile_image);
    }

    // Store new image
    $path = $request->file('profile_image')
        ->store('profile_images', 'public');

    $user->update([
        'profile_image' => $path,
    ]);

    return back()->with('success', 'Profile image updated!');
}

}
