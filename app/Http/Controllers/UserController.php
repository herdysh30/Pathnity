<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function showForm()
    {
        $user = Auth::guard('web')->user();

        return view('register.register-complete', compact('user'));
    }

    public function update(Request $request)
    {
        /** @var User $user */
        $user = Auth::guard('web')->user();

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'gender' => 'required|in:Male,Female',
            'phone_number' => 'required|digits_between:10,15',
            'birth_date' => 'required|date|before:today',
            'province' => 'required|string|max:255',
            'regency' => 'required|string|max:255',
            'district' => 'required|string|max:255',
            'password' => 'required|min:8|max:255|confirmed',
        ]);

        $user->update([
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'] ?? null,
            'gender' => $validated['gender'],
            'phone_number' => $validated['phone_number'],
            'birth_date' => $validated['birth_date'],
            'address' => "{$validated['district']}, {$validated['regency']}, {$validated['province']}",
            'password' => Hash::make($validated['password']),
        ]);

        return redirect('/')->with('success', 'Profile completed successfully.');
    }

    public function updateProfile(Request $request)
    {
        /** @var User $user */
        $user = Auth::guard('web')->user();

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'headline' => 'nullable|string|max:255',
            'phone_number' => 'nullable|digits_between:10,15',
            'birth_date' => 'nullable|date|before:today',
            'gender' => 'nullable|in:Male,Female',
            'province' => 'nullable|string|max:255',
            'regency' => 'nullable|string|max:255',
            'district' => 'nullable|string|max:255',
            'profilePicture' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'coverImage' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        $user->first_name = $validated['first_name'];
        $user->last_name = $validated['last_name'] ?? null;
        $user->headline = $validated['headline'] ?? $user->headline;
        $user->phone_number = $validated['phone_number'] ?? $user->phone_number;
        $user->birth_date = $validated['birth_date'] ?? $user->birth_date;
        $user->gender = $validated['gender'] ?? $user->gender;

        if (!empty($validated['province']) && !empty($validated['regency']) && !empty($validated['district'])) {
            $user->address = "{$validated['district']}, {$validated['regency']}, {$validated['province']}";
        }

        if ($request->hasFile('profilePicture')) {
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }
            $user->avatar = $request->file('profilePicture')->store('avatars', 'public');
        }

        if ($request->hasFile('coverImage')) {
            if ($user->cover_image && Storage::disk('public')->exists($user->cover_image)) {
                Storage::disk('public')->delete($user->cover_image);
            }
            $user->cover_image = $request->file('coverImage')->store('covers', 'public');
        }

        $user->save();

        return redirect('/setting')->with('success', 'Profile updated successfully!');
    }

    public function ProfileUser($id)
    {
        $user = User::with(['experiences', 'educations', 'skills'])->findOrFail($id);

        $activeCareers = Application::with(['vacancy.organizer', 'vacancy.type'])
            ->where('user_id', $user->id)
            ->where('status', 'accepted')
            ->latest()
            ->get();

        $isOwner = Auth::guard('web')->check() && Auth::guard('web')->id() === $user->id;

        return view('profile.profile', compact('user', 'activeCareers', 'isOwner'));
    }

    public function changePassword(Request $request)
    {
        /** @var User $user */
        $user = Auth::guard('web')->user();

        $rules = [
            'new_password' => 'required|min:8|confirmed',
        ];
        if ($user->password) {
            $rules['current_password'] = 'required';
            $rules['new_password'] .= '|different:current_password';
        }

        $validated = $request->validate($rules, [
            'new_password.different' => 'The new password must be different from the current password.',
            'new_password.confirmed' => 'The new password confirmation does not match.',
        ]);

        if ($user->password && !Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->password = Hash::make($validated['new_password']);
        $user->save();

        return redirect('/setting')->with('success', 'Password changed successfully!');
    }
}
