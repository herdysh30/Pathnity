<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Category;
use App\Models\Type;
use App\Models\Vacancies;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = $this->buildFilteredQuery($request);

        $vacancies = $query->paginate(12)->withQueryString();
        $categories = Category::orderBy('name')->get();
        $types = Type::orderBy('name')->get();

        $selectedVacancy = null;
        if ($request->filled('vacancy')) {
            $selectedVacancy = Vacancies::with(['category', 'type', 'organizer'])->find($request->vacancy);
        } elseif ($vacancies->isNotEmpty()) {
            $selectedVacancy = $vacancies->first();
        }

        $appliedVacancyIds = Auth::guard('web')->check()
            ? Application::where('user_id', Auth::guard('web')->id())->pluck('vacancy_id')->all()
            : [];

        return view('search.search-vacancies', [
            'vacancies' => $vacancies,
            'vacancy' => $selectedVacancy,
            'categories' => $categories,
            'types' => $types,
            'appliedVacancyIds' => $appliedVacancyIds,
        ]);
    }

    public function vacancyDetails($id)
    {
        $vacancy = Vacancies::with(['category', 'type', 'organizer'])->findOrFail($id);

        $vacancies = Vacancies::with(['category', 'type', 'organizer'])
            ->active()
            ->latest()
            ->paginate(12);

        $categories = Category::orderBy('name')->get();
        $types = Type::orderBy('name')->get();

        $appliedVacancyIds = Auth::guard('web')->check()
            ? Application::where('user_id', Auth::guard('web')->id())->pluck('vacancy_id')->all()
            : [];

        return view('search.search-vacancies', compact('vacancy', 'vacancies', 'categories', 'types', 'appliedVacancyIds'));
    }

    private function buildFilteredQuery(Request $request)
    {
        $query = Vacancies::with(['category', 'type', 'organizer'])->active();

        if ($request->filled('search')) {
            $term = $request->search;
            $query->where(function ($q) use ($term) {
                $q->where('title', 'LIKE', "%{$term}%")
                    ->orWhere('description', 'LIKE', "%{$term}%")
                    ->orWhereHas('organizer', fn ($oq) => $oq->where('organization_name', 'LIKE', "%{$term}%"));
            });
        }

        if ($request->filled('location')) {
            $loc = $request->location;
            $query->where(function ($q) use ($loc) {
                $q->where('location', 'LIKE', "%{$loc}%")
                    ->orWhereHas('organizer', fn ($oq) => $oq->where('address', 'LIKE', "%{$loc}%"));
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('type')) {
            $query->where('types_id', $request->type);
        }

        if ($request->filled('min_salary') && is_numeric($request->min_salary)) {
            $query->where('salary', '>=', (int) $request->min_salary);
        }

        match ($request->input('sort')) {
            'salary_desc' => $query->orderByDesc('salary'),
            'salary_asc' => $query->orderBy('salary'),
            default => $query->latest(),
        };

        return $query;
    }
}
