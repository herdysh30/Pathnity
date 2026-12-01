<?php

namespace App\Http\Controllers;

use App\Models\Organizer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'gender' => 'required|in:Male,Female',
            'phone_number' => 'required|digits_between:10,15',
            'birth_date' => 'required|date|before:today',
            'province' => 'required|string|max:255',
            'regency' => 'required|string|max:255',
            'district' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|max:255|confirmed',
        ]);

        $validatedData['password'] = Hash::make($validatedData['password']);
        $validatedData['address'] = "{$validatedData['district']}, {$validatedData['regency']}, {$validatedData['province']}";
        $validatedData['role'] = 2;

        User::create($validatedData);

        return redirect('/login')->with('success', 'Registration successful! Please login.');
    }

    public function storeOrganizer(Request $request)
    {
        $validatedData = $request->validate([
            'organization_name' => 'required|string|max:255',
            'username' => 'required|string|max:255|alpha_dash|unique:organizers,username',
            'phone_number' => 'required|digits_between:10,15',
            'position' => 'required|in:Manager,HRD,Admin',
            'website' => 'nullable|string|max:255',
            'tax_id' => 'nullable|string|max:100',
            'province' => 'required|string|max:255',
            'regency' => 'required|string|max:255',
            'district' => 'required|string|max:255',
            'address_details' => 'required|string|max:500',
            'email' => 'required|email|unique:organizers,email',
            'password' => 'required|min:8|max:255|confirmed',
        ]);

        $validatedData['password'] = Hash::make($validatedData['password']);
        $validatedData['address'] = "{$validatedData['address_details']}, {$validatedData['district']}, {$validatedData['regency']}, {$validatedData['province']}";
        $validatedData['role'] = 1;

        Organizer::create($validatedData);

        return redirect('/login')->with('success', 'Organization registration successful! Please login.');
    }
}
