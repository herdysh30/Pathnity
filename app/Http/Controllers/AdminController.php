<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Organizer;
use App\Models\Type;
use App\Models\User;
use App\Models\Vacancies;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_users' => User::where('role', '!=', 0)->count(),
            'total_organizers' => Organizer::count(),
            'active_vacancies' => Vacancies::where('status', true)->count(),
            'inactive_vacancies' => Vacancies::where('status', false)->count(),
            'total_applications' => Application::count(),
            'total_blogs' => Blog::count(),
        ];

        $applicationsByStatus = collect(Application::STATUSES)->mapWithKeys(function (string $status) {
            return [$status => Application::where('status', $status)->count()];
        });

        $vacanciesByCategory = Category::withCount('vacancies')
            ->orderByDesc('vacancies_count')
            ->get(['id', 'name', 'vacancies_count']);

        $recentApplications = Application::with(['user', 'vacancy.organizer'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.dashboard', compact('stats', 'applicationsByStatus', 'vacanciesByCategory', 'recentApplications'));
    }

    // ==================== USERS CRUD ====================

    public function index(Request $request)
    {
        $query = User::latest();

        if ($request->filled('search')) {
            $term = $request->search;
            $query->where(function ($q) use ($term) {
                $q->where('first_name', 'like', "%{$term}%")
                    ->orWhere('last_name', 'like', "%{$term}%")
                    ->orWhere('email', 'like', "%{$term}%");
            });
        }

        $users = $query->paginate(15)->withQueryString();

        return view('dashboard.users.users', compact('users'));
    }

    public function create()
    {
        return view('dashboard.users.create-user');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'username' => 'nullable|string|max:255|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|max:255|confirmed',
            'gender' => 'nullable|in:Male,Female',
            'phone_number' => 'nullable|string|max:20',
            'birth_date' => 'nullable|date|before:today',
            'address' => 'nullable|string|max:255',
            'headline' => 'nullable|string|max:255',
            'role' => 'required|in:0,2',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        User::create($validated);

        return redirect()->route('admin.user.dashboard')->with('success', 'User created successfully!');
    }

    public function show($id)
    {
        $user = User::with(['experiences', 'educations', 'skills', 'applications.vacancy'])->findOrFail($id);
        return view('dashboard.users.detail-user', compact('user'));
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('dashboard.users.edit-user', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'username' => ['nullable', 'string', 'max:255', Rule::unique('users', 'username')->ignore($user->id)],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'gender' => 'nullable|in:Male,Female',
            'phone_number' => 'nullable|string|max:20',
            'birth_date' => 'nullable|date|before:today',
            'address' => 'nullable|string|max:255',
            'headline' => 'nullable|string|max:255',
            'role' => 'required|in:0,2',
            'password' => 'nullable|min:8|max:255|confirmed',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('admin.user.dashboard')->with('success', 'User updated successfully!');
    }

    public function destroy($id)
    {
        if ((int) $id === (int) Auth::guard('web')->id()) {
            return redirect()->route('admin.user.dashboard')->withErrors(['error' => 'You cannot delete your own admin account.']);
        }

        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('admin.user.dashboard')->with('success', 'User deleted successfully!');
    }

    public function search(Request $request)
    {
        $query = $request->get('query');

        $users = $query
            ? User::where('first_name', 'like', "%{$query}%")
                ->orWhere('last_name', 'like', "%{$query}%")
                ->orWhere('email', 'like', "%{$query}%")
                ->get()
            : User::latest()->get();

        return response()->json(['users' => $users]);
    }

    // ==================== ORGANIZERS CRUD ====================

    public function indexOrg(Request $request)
    {
        $query = Organizer::withCount('vacancies')->latest();

        if ($request->filled('search')) {
            $term = $request->search;
            $query->where(function ($q) use ($term) {
                $q->where('organization_name', 'like', "%{$term}%")
                    ->orWhere('username', 'like', "%{$term}%")
                    ->orWhere('email', 'like', "%{$term}%");
            });
        }

        $organizers = $query->paginate(15)->withQueryString();

        return view('dashboard.organizer.organizer', compact('organizers'));
    }

    public function createOrganizer()
    {
        return view('dashboard.organizer.create-organizer');
    }

    public function storeOrganizer(Request $request)
    {
        $validated = $request->validate([
            'organization_name' => 'required|string|max:255',
            'username' => 'required|string|max:255|alpha_dash|unique:organizers,username',
            'email' => 'required|email|unique:organizers,email',
            'phone_number' => 'required|string|max:20',
            'position' => 'required|in:Manager,HRD,Admin',
            'website' => 'nullable|string|max:255',
            'tax_id' => 'nullable|string|max:100',
            'address' => 'required|string|max:500',
            'description' => 'nullable|string|max:1500',
            'password' => 'required|min:8|max:255|confirmed',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['role'] = 1;

        Organizer::create($validated);

        return redirect()->route('dashboard.organizer.organizer')->with('success', 'Organizer created successfully!');
    }

    public function showOrganizer($id)
    {
        $organizer = Organizer::with('vacancies')->findOrFail($id);
        return view('dashboard.organizer.detail-organizer', compact('organizer'));
    }

    public function editOrganizer($id)
    {
        $organizer = Organizer::findOrFail($id);
        return view('dashboard.organizer.edit-organizer', compact('organizer'));
    }

    public function updateOrganizer(Request $request, $id)
    {
        $organizer = Organizer::findOrFail($id);

        $validated = $request->validate([
            'organization_name' => 'required|string|max:255',
            'username' => ['required', 'string', 'max:255', 'alpha_dash', Rule::unique('organizers', 'username')->ignore($organizer->id)],
            'email' => ['required', 'email', Rule::unique('organizers', 'email')->ignore($organizer->id)],
            'phone_number' => 'required|string|max:20',
            'position' => 'required|in:Manager,HRD,Admin',
            'website' => 'nullable|string|max:255',
            'tax_id' => 'nullable|string|max:100',
            'address' => 'required|string|max:500',
            'description' => 'nullable|string|max:1500',
            'password' => 'nullable|min:8|max:255|confirmed',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $organizer->update($validated);

        return redirect()->route('dashboard.organizer.organizer')->with('success', 'Organizer updated successfully!');
    }

    public function destroyOrganizer($id)
    {
        $organizer = Organizer::findOrFail($id);
        $organizer->delete();

        return redirect()->route('dashboard.organizer.organizer')->with('success', 'Organizer deleted successfully!');
    }

    public function searchOrganizer(Request $request)
    {
        $query = $request->get('query');

        $organizers = $query
            ? Organizer::where('organization_name', 'like', "%{$query}%")
                ->orWhere('username', 'like', "%{$query}%")
                ->orWhere('email', 'like', "%{$query}%")
                ->get()
            : Organizer::latest()->get();

        return response()->json(['organizers' => $organizers]);
    }

    // ==================== VACANCIES CRUD ====================

    public function showVacancies(Request $request)
    {
        $query = Vacancies::with(['category', 'type', 'organizer'])->withCount('applications')->latest();

        if ($request->filled('search')) {
            $term = $request->search;
            $query->where(function ($q) use ($term) {
                $q->where('title', 'like', "%{$term}%")
                    ->orWhereHas('organizer', fn ($oq) => $oq->where('organization_name', 'like', "%{$term}%"));
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('status') && in_array($request->status, ['0', '1'], true)) {
            $query->where('status', (bool) $request->status);
        }

        $vacancies = $query->paginate(15)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('dashboard.vacancies.vacancies', compact('vacancies', 'categories'));
    }

    public function detailVacancy($id)
    {
        $vacancy = Vacancies::with(['category', 'type', 'organizer', 'applications.user'])->findOrFail($id);
        return view('dashboard.vacancies.detail-vacancy', compact('vacancy'));
    }

    public function editVacancy($id)
    {
        $vacancy = Vacancies::findOrFail($id);
        $categories = Category::orderBy('name')->get();
        $types = Type::orderBy('name')->get();
        $organizers = Organizer::orderBy('organization_name')->get();

        return view('dashboard.vacancies.edit-vacancy', compact('vacancy', 'categories', 'types', 'organizers'));
    }

    public function updateVacancy(Request $request, $id)
    {
        $vacancy = Vacancies::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'types_id' => 'required|exists:types,id',
            'organizer_id' => 'required|exists:organizers,id',
            'salary' => 'nullable|integer|min:0',
            'numberofworker' => 'required|integer|min:1',
            'location' => 'nullable|string|max:255',
            'description' => 'required|string',
            'status' => 'required|boolean',
        ]);

        $validated['salary'] = $request->filled('salary') ? (int) $validated['salary'] : null;
        $validated['description'] = strip_tags($validated['description']);

        $vacancy->update($validated);

        return redirect()->route('dashboard.vacancies')->with('success', 'Vacancy updated successfully!');
    }

    public function toggleVacancyStatus($id)
    {
        $vacancy = Vacancies::findOrFail($id);
        $vacancy->status = !$vacancy->status;
        $vacancy->save();

        return redirect()->back()->with('success', 'Vacancy status updated successfully!');
    }

    public function destroyVacancies($id)
    {
        $vacancy = Vacancies::findOrFail($id);
        $vacancy->delete();

        return redirect()->route('dashboard.vacancies')->with('success', 'Vacancy deleted successfully!');
    }
}
