<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Organizer;
use App\Models\Vacancies;

class HomeController extends Controller
{
    public function index()
    {
        $jobs = Vacancies::with(['category', 'type', 'organizer'])
            ->active()
            ->whereHas('type', fn ($q) => $q->where('slug', '!=', 'volunteer'))
            ->latest()
            ->take(6)
            ->get();

        $volunteers = Vacancies::with(['category', 'type', 'organizer'])
            ->active()
            ->whereHas('type', fn ($q) => $q->where('slug', 'volunteer'))
            ->latest()
            ->take(6)
            ->get();

        $organizers = Organizer::withCount(['vacancies' => fn ($q) => $q->active()])
            ->latest()
            ->take(12)
            ->get();

        $blogs = Blog::with('category')->latest()->take(4)->get();

        return view('home', compact('jobs', 'volunteers', 'organizers', 'blogs'));
    }
}
