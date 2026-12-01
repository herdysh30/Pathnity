<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Category;
use App\Models\Type;
use App\Models\Vacancies;
use App\Notifications\ApplicationStageNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VacanciesController extends Controller
{
    private function authorizeVacancyOwner(Vacancies $vacancy): void
    {
        abort_if((int) $vacancy->organizer_id !== (int) Auth::guard('organizer')->id(), 403);
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $types = Type::orderBy('name')->get();

        return view('dashorg.create-vacancy', compact('categories', 'types'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'types_id' => 'required|exists:types,id',
            'salary' => 'nullable|integer|min:0',
            'numberofworker' => 'required|integer|min:1',
            'location' => 'nullable|string|max:255',
        ]);

        $organizer = Auth::guard('organizer')->user();
        $validatedData['salary'] = $request->filled('salary') ? (int) $validatedData['salary'] : null;
        $validatedData['description'] = strip_tags($validatedData['description']);
        $validatedData['location'] = $validatedData['location'] ?: $organizer->address;
        $validatedData['organizer_id'] = $organizer->id;
        $validatedData['status'] = true;

        Vacancies::create($validatedData);

        return redirect()->route('dashorg.index')->with('success', 'Vacancy successfully created!');
    }

    public function edit(Vacancies $vacancy)
    {
        $this->authorizeVacancyOwner($vacancy);

        $categories = Category::orderBy('name')->get();
        $types = Type::orderBy('name')->get();

        return view('dashorg.edit-vacancy', compact('vacancy', 'categories', 'types'));
    }

    public function update(Request $request, Vacancies $vacancy)
    {
        $this->authorizeVacancyOwner($vacancy);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'types_id' => 'required|exists:types,id',
            'salary' => 'nullable|integer|min:0',
            'numberofworker' => 'required|integer|min:1',
            'location' => 'nullable|string|max:255',
        ]);

        $vacancy->update([
            'title' => $validated['title'],
            'description' => strip_tags($validated['description']),
            'category_id' => $validated['category_id'],
            'types_id' => $validated['types_id'],
            'salary' => $request->filled('salary') ? (int) $validated['salary'] : null,
            'numberofworker' => $validated['numberofworker'],
            'location' => $validated['location'] ?: $vacancy->organizer?->address,
        ]);

        return redirect()->route('dashorg.index')->with('success', 'Vacancy updated successfully!');
    }

    public function destroy(Vacancies $vacancy)
    {
        $this->authorizeVacancyOwner($vacancy);
        $vacancy->delete();

        return redirect()->route('dashorg.index')->with('success', 'Vacancy deleted successfully!');
    }

    public function toggleStatus(Vacancies $vacancy)
    {
        $this->authorizeVacancyOwner($vacancy);

        $vacancy->status = !$vacancy->status;
        $vacancy->save();

        return redirect()->back()->with('success', 'Vacancy status updated successfully!');
    }

    public function apply(Request $request, Vacancies $vacancy)
    {
        if (!$vacancy->status) {
            return redirect()->back()->withErrors(['error' => 'This vacancy is no longer accepting applications.']);
        }

        $validated = $request->validate([
            'cover_letter' => 'nullable|string|max:3000',
            'resume' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
        ]);

        $user = Auth::guard('web')->user();

        $existingApplication = Application::where('user_id', $user->id)
            ->where('vacancy_id', $vacancy->id)
            ->first();

        if ($existingApplication) {
            return redirect()->back()->withErrors(['error' => 'You have already applied for this vacancy.']);
        }

        $resumePath = null;
        if ($request->hasFile('resume')) {
            $resumePath = $request->file('resume')->store('resumes', 'public');
        }

        $application = Application::create([
            'user_id' => $user->id,
            'vacancy_id' => $vacancy->id,
            'cover_letter' => $validated['cover_letter'] ?? null,
            'resume' => $resumePath,
            'status' => 'pending',
        ]);

        if ($vacancy->organizer) {
            $vacancy->organizer->notify(new ApplicationStageNotification(
                title: 'New Job Application',
                message: "{$user->full_name} applied for {$vacancy->title}.",
                stage: 'applied',
                applicationId: $application->id,
                vacancyId: $vacancy->id,
                vacancyTitle: $vacancy->title,
                actorName: $user->full_name,
                url: route('dashorg.seeApplicants', $vacancy->id),
            ));
        }

        return redirect()->back()->with('success', 'You have successfully applied for this vacancy.');
    }
}
