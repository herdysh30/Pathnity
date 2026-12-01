<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\User;
use App\Notifications\ApplicationStageNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicantController extends Controller
{
    private function authorizeApplicationOwner(Application $application): void
    {
        $application->loadMissing(['vacancy.organizer', 'user']);
        abort_if((int) $application->vacancy?->organizer_id !== (int) Auth::guard('organizer')->id(), 403);
    }

    public function showProfile($id)
    {
        $user = User::with(['experiences', 'educations', 'skills'])->findOrFail($id);

        return view('profile.profile', [
            'user' => $user,
            'activeCareers' => Application::with(['vacancy.organizer', 'vacancy.type'])
                ->where('user_id', $user->id)
                ->where('status', 'accepted')
                ->latest()
                ->get(),
            'isOwner' => false,
        ]);
    }

    public function updateStatus(Application $application, string $status)
    {
        $this->authorizeApplicationOwner($application);

        abort_unless(in_array($status, ['rejected', 'interview-rejected', 'fired'], true), 422);

        $application->update(['status' => $status]);

        $orgName = $application->vacancy->organizer?->organization_name ?? 'Organizer';
        $vacancyTitle = $application->vacancy->title;

        $message = match ($status) {
            'interview-rejected' => "Thank you for interviewing for {$vacancyTitle} at {$orgName}. Unfortunately, you were not selected this time.",
            'fired' => "Your employment/volunteer role for {$vacancyTitle} at {$orgName} has ended.",
            default => "Your application for {$vacancyTitle} at {$orgName} was not selected.",
        };

        $application->user?->notify(new ApplicationStageNotification(
            title: 'Application Status Updated',
            message: $message,
            stage: $status,
            applicationId: $application->id,
            vacancyId: $application->vacancy_id,
            vacancyTitle: $vacancyTitle,
            actorName: $orgName,
            url: route('career.detail', $application->id),
        ));

        return redirect()->back()->with('success', "Applicant status updated to {$status}.");
    }

    public function setInterview(Request $request, Application $application)
    {
        $this->authorizeApplicationOwner($application);

        $validated = $request->validate([
            'interview_message' => 'required|string|max:1000',
        ]);

        $application->update([
            'status' => 'interview',
            'interview_message' => $validated['interview_message'],
        ]);

        $orgName = $application->vacancy->organizer?->organization_name ?? 'Organizer';
        $vacancyTitle = $application->vacancy->title;

        $application->user?->notify(new ApplicationStageNotification(
            title: 'Interview Invitation',
            message: "{$orgName} invited you to an interview for {$vacancyTitle}.",
            stage: 'interview',
            applicationId: $application->id,
            vacancyId: $application->vacancy_id,
            vacancyTitle: $vacancyTitle,
            actorName: $orgName,
            url: route('career.detail', $application->id),
        ));

        return redirect()->back()->with('success', 'Applicant set for interview with a message.');
    }

    public function setAccept(Request $request, Application $application)
    {
        $this->authorizeApplicationOwner($application);

        $validated = $request->validate([
            'accept_message' => 'required|string|max:1000',
        ]);

        $application->update([
            'status' => 'accepted',
            'accept_message' => $validated['accept_message'],
        ]);

        $orgName = $application->vacancy->organizer?->organization_name ?? 'Organizer';
        $vacancyTitle = $application->vacancy->title;

        $application->user?->notify(new ApplicationStageNotification(
            title: 'Application Accepted!',
            message: "Congratulations! {$orgName} accepted your application for {$vacancyTitle}.",
            stage: 'accepted',
            applicationId: $application->id,
            vacancyId: $application->vacancy_id,
            vacancyTitle: $vacancyTitle,
            actorName: $orgName,
            url: route('career.detail', $application->id),
        ));

        return redirect()->back()->with('success', 'Applicant accepted with a message.');
    }
}
