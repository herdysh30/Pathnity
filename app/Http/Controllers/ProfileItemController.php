<?php

namespace App\Http\Controllers;

use App\Models\Education;
use App\Models\Experience;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileItemController extends Controller
{
    public function updateHeader(Request $request)
    {
        /** @var User $user */
        $user = Auth::guard('web')->user();

        $validated = $request->validate([
            'headline' => 'nullable|string|max:255',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        if (array_key_exists('headline', $validated)) {
            $user->headline = $validated['headline'];
        }

        if ($request->hasFile('avatar')) {
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }
            $user->avatar = $request->file('avatar')->store('avatars', 'public');
        }

        if ($request->hasFile('cover_image')) {
            if ($user->cover_image && Storage::disk('public')->exists($user->cover_image)) {
                Storage::disk('public')->delete($user->cover_image);
            }
            $user->cover_image = $request->file('cover_image')->store('covers', 'public');
        }

        $user->save();

        return redirect()->route('profile.show', $user->id)->with('success', 'Profile header updated!');
    }

    private function validateExperience(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'company' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'is_current' => 'nullable|boolean',
            'description' => 'nullable|string|max:2000',
        ]);
    }

    private function validateEducation(Request $request): array
    {
        return $request->validate([
            'institution' => 'required|string|max:255',
            'degree' => 'required|string|max:255',
            'field_of_study' => 'nullable|string|max:255',
            'start_year' => 'required|integer|min:1950|max:2100',
            'end_year' => 'nullable|integer|min:1950|max:2100|gte:start_year',
            'description' => 'nullable|string|max:2000',
        ]);
    }

    public function storeExperience(Request $request)
    {
        $validated = $this->validateExperience($request);
        $isCurrent = $request->boolean('is_current');
        Auth::guard('web')->user()->experiences()->create([
            'title' => $validated['title'],
            'company' => $validated['company'],
            'location' => $validated['location'] ?? null,
            'start_date' => $validated['start_date'],
            'end_date' => $isCurrent ? null : ($validated['end_date'] ?? null),
            'is_current' => $isCurrent,
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()->back()->with('success', 'Experience added.');
    }

    public function updateExperience(Request $request, Experience $experience)
    {
        abort_if((int) $experience->user_id !== (int) Auth::guard('web')->id(), 403);

        $validated = $this->validateExperience($request);
        $isCurrent = $request->boolean('is_current');
        $experience->update([
            'title' => $validated['title'],
            'company' => $validated['company'],
            'location' => $validated['location'] ?? null,
            'start_date' => $validated['start_date'],
            'end_date' => $isCurrent ? null : ($validated['end_date'] ?? null),
            'is_current' => $isCurrent,
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()->back()->with('success', 'Experience updated.');
    }

    public function destroyExperience(Experience $experience)
    {
        abort_if((int) $experience->user_id !== (int) Auth::guard('web')->id(), 403);
        $experience->delete();

        return redirect()->back()->with('success', 'Experience removed.');
    }

    public function storeEducation(Request $request)
    {
        Auth::guard('web')->user()->educations()->create($this->validateEducation($request));

        return redirect()->back()->with('success', 'Education added.');
    }

    public function updateEducation(Request $request, Education $education)
    {
        abort_if((int) $education->user_id !== (int) Auth::guard('web')->id(), 403);
        $education->update($this->validateEducation($request));

        return redirect()->back()->with('success', 'Education updated.');
    }

    public function destroyEducation(Education $education)
    {
        abort_if((int) $education->user_id !== (int) Auth::guard('web')->id(), 403);
        $education->delete();

        return redirect()->back()->with('success', 'Education removed.');
    }

    public function storeSkill(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'level' => 'nullable|in:Beginner,Intermediate,Advanced,Expert',
        ]);

        Auth::guard('web')->user()->skills()->create([
            'name' => $validated['name'],
            'level' => $validated['level'] ?? 'Intermediate',
        ]);

        return redirect()->back()->with('success', 'Skill added.');
    }

    public function destroySkill(Skill $skill)
    {
        abort_if((int) $skill->user_id !== (int) Auth::guard('web')->id(), 403);
        $skill->delete();

        return redirect()->back()->with('success', 'Skill removed.');
    }
}
