<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Support\Facades\Auth;

class CareerController extends Controller
{
    public function index()
    {
        $user = Auth::guard('web')->user();

        $myCareer = Application::with(['vacancy.organizer', 'vacancy.category', 'vacancy.type'])
            ->where('user_id', $user->id)
            ->where('status', 'accepted')
            ->latest()
            ->get();

        $waiting = Application::with(['vacancy.organizer', 'vacancy.category', 'vacancy.type'])
            ->where('user_id', $user->id)
            ->whereIn('status', ['pending', 'interview'])
            ->latest()
            ->get();

        $history = Application::with(['vacancy.organizer', 'vacancy.category', 'vacancy.type'])
            ->where('user_id', $user->id)
            ->whereIn('status', ['rejected', 'interview-rejected', 'fired'])
            ->latest()
            ->get();

        return view('career.careers', compact('myCareer', 'waiting', 'history', 'user'));
    }

    public function show(Application $application)
    {
        abort_if((int) $application->user_id !== (int) Auth::guard('web')->id(), 403);

        $application->load(['vacancy.organizer', 'vacancy.category', 'vacancy.type']);

        return view('career.career', compact('application'));
    }
}
