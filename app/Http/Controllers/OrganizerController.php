<?php

namespace App\Http\Controllers;

use App\Models\Organizer;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class OrganizerController extends Controller
{
    public function updateOrganizer(Request $request)
    {
        /** @var Organizer $organizer */
        $organizer = Auth::guard('organizer')->user();

        $validated = $request->validate([
            'organization_name' => 'required|string|max:255',
            'username' => ['required', 'string', 'max:255', 'alpha_dash', Rule::unique('organizers', 'username')->ignore($organizer->id)],
            'phone_number' => 'nullable|digits_between:10,15',
            'position' => 'required|in:Manager,HRD,Admin',
            'website' => 'nullable|string|max:255',
            'tax_id' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:1500',
            'province' => 'nullable|string|max:255',
            'regency' => 'nullable|string|max:255',
            'district' => 'nullable|string|max:255',
            'address_details' => 'nullable|string|max:500',
            'logo_organizer' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'logo-organizer' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $organizer->organization_name = $validated['organization_name'];
        $organizer->username = $validated['username'];
        $organizer->phone_number = $validated['phone_number'] ?? $organizer->phone_number;
        $organizer->position = $validated['position'];
        $organizer->website = $validated['website'] ?? $organizer->website;
        $organizer->tax_id = $validated['tax_id'] ?? $organizer->tax_id;
        $organizer->description = $validated['description'] ?? $organizer->description;

        if (!empty($validated['province']) && !empty($validated['regency']) && !empty($validated['district'])) {
            $details = trim((string) ($validated['address_details'] ?? ''));
            $parts = array_filter([$details, $validated['district'], $validated['regency'], $validated['province']]);
            $organizer->address = implode(', ', $parts);
        } elseif (!empty($validated['address_details'])) {
            $organizer->address = $validated['address_details'];
        }

        $logoFile = $request->file('logo_organizer') ?? $request->file('logo-organizer');
        if ($logoFile) {
            if ($organizer->avatar && Storage::disk('public')->exists($organizer->avatar)) {
                Storage::disk('public')->delete($organizer->avatar);
            }
            $organizer->avatar = $logoFile->store('organizers', 'public');
        }

        $organizer->save();

        return redirect('/settingOrg')->with('success', 'Organization profile updated successfully!');
    }

    public function changePassword(Request $request)
    {
        /** @var Organizer $organizer */
        $organizer = Auth::guard('organizer')->user();

        $validated = $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed|different:current_password',
        ], [
            'new_password.different' => 'The new password must be different from the current password.',
            'new_password.confirmed' => 'The new password confirmation does not match.',
        ]);

        if (!Hash::check($validated['current_password'], $organizer->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $organizer->password = Hash::make($validated['new_password']);
        $organizer->save();

        return redirect('/settingOrg')->with('success', 'Password changed successfully!');
    }

    public function generatePdfReport()
    {
        $organizers = Organizer::withCount('vacancies')->get();
        $pdf = Pdf::loadView('dashboard.organizer.pdf', compact('organizers'));
        $pdf->setPaper('A4', 'landscape');

        return $pdf->download('Organizer_Report.pdf');
    }
}
