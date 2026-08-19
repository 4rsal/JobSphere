<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\JobListing;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isEmployer()) {
            $jobs = JobListing::where('user_id', $user->id)
                ->withCount('applications')
                ->latest()
                ->get();

            return view('dashboard.employer', compact('jobs'));
        }

        if ($user->isSeeker()) {
            $recentJobs = JobListing::where('status', 'open')->latest()->take(6)->get();
            return view('dashboard.seeker', compact('recentJobs'));
        }

        // Admin
        $stats = [
            'total_users' => User::count(),
            'total_employers' => User::where('role', 'employer')->count(),
            'total_seekers' => User::where('role', 'seeker')->count(),
            'total_jobs' => JobListing::count(),
            'open_jobs' => JobListing::where('status', 'open')->count(),
            'total_applications' => Application::count(),
        ];

        return view('dashboard.admin', compact('stats'));
    }
}
