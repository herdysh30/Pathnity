<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Vacancies;
use App\Notifications\ApplicationStageNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashOrgController extends Controller
{
    public function index()
    {
        $organizerId = Auth::guard('organizer')->id();

        $workers = Application::with(['user', 'vacancy'])
            ->whereHas('vacancy', fn ($q) => $q->where('organizer_id', $organizerId))
            ->where('status', 'accepted')
            ->latest()
            ->take(10)
            ->get();

        $activeVacancies = Vacancies::with(['category', 'type'])
            ->withCount('applications')
            ->where('status', true)
            ->where('organizer_id', $organizerId)
            ->latest()
            ->get();

        $inactiveVacancies = Vacancies::with(['category', 'type'])
            ->withCount('applications')
            ->where('status', false)
            ->where('organizer_id', $organizerId)
            ->latest()
            ->get();

        $stats = [
            'active_vacancies' => $activeVacancies->count(),
            'inactive_vacancies' => $inactiveVacancies->count(),
            'total_applicants' => Application::whereHas('vacancy', fn ($q) => $q->where('organizer_id', $organizerId))->count(),
            'workers_count' => Application::whereHas('vacancy', fn ($q) => $q->where('organizer_id', $organizerId))->where('status', 'accepted')->count(),
        ];

        return view('dashorg.dashorg', compact('activeVacancies', 'inactiveVacancies', 'workers', 'stats'));
    }

    public function seeApplicants(Request $request, Vacancies $vacancy)
    {
        abort_if((int) $vacancy->organizer_id !== (int) Auth::guard('organizer')->id(), 403);

        $vacancy->load(['category', 'type']);

        $query = $vacancy->applications()->with('user')->latest();
        if ($request->filled('status') && in_array($request->status, Application::STATUSES, true)) {
            $query->where('status', $request->status);
        }

        $applicants = $query->paginate(15)->withQueryString();

        return view('dashorg.see-aplicants', compact('vacancy', 'applicants'));
    }

    public function workers()
    {
        $organizerId = Auth::guard('organizer')->id();

        $workers = Application::with(['user', 'vacancy'])
            ->whereHas('vacancy', fn ($q) => $q->where('organizer_id', $organizerId))
            ->where('status', 'accepted')
            ->latest()
            ->paginate(15);

        return view('dashorg.seemore-worker', compact('workers'));
    }

    public function activeVacancies()
    {
        $organizerId = Auth::guard('organizer')->id();

        $vacancies = Vacancies::with(['category', 'type'])
            ->withCount('applications')
            ->where('organizer_id', $organizerId)
            ->where('status', true)
            ->latest()
            ->paginate(15);

        return view('dashorg.seemore-activevacancies', compact('vacancies'));
    }

    public function waitingApplicants()
    {
        $organizerId = Auth::guard('organizer')->id();

        $applicants = Application::with(['user', 'vacancy'])
            ->whereHas('vacancy', fn ($q) => $q->where('organizer_id', $organizerId))
            ->whereIn('status', ['pending', 'interview'])
            ->latest()
            ->paginate(15);

        return view('dashorg.seemore-waiting', compact('applicants'));
    }

    public function fireWorker(Application $application)
    {
        $application->loadMissing(['vacancy.organizer', 'user']);
        abort_if((int) $application->vacancy?->organizer_id !== (int) Auth::guard('organizer')->id(), 403);

        $application->update(['status' => 'fired']);

        $orgName = $application->vacancy->organizer?->organization_name ?? 'Organizer';
        $application->user?->notify(new ApplicationStageNotification(
            title: 'Career Status Ended',
            message: "Your position as {$application->vacancy->title} at {$orgName} has been marked as ended.",
            stage: 'fired',
            applicationId: $application->id,
            vacancyId: $application->vacancy_id,
            vacancyTitle: $application->vacancy->title,
            actorName: $orgName,
            url: route('career.detail', $application->id),
        ));

        return redirect()->back()->with('success', 'Worker status updated to ended.');
    }
}
