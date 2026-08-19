<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\JobListing;
use App\Models\User;

class AdminController extends Controller
{
    // Sab users list karo
    public function users()
    {
        $users = User::latest()->paginate(15);
        return view('admin.users', compact('users'));
    }

    // User delete karo
    public function deleteUser(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Aap apna khud ka account delete nahi kar sakte.');
        }

        $user->delete();
        return back()->with('success', 'User delete ho gaya.');
    }

    // Sab jobs list karo
    public function jobs()
    {
        $jobs = JobListing::with('employer')->withCount('applications')->latest()->paginate(15);
        return view('admin.jobs', compact('jobs'));
    }

    // Job delete karo
    public function deleteJob(JobListing $job)
    {
        $job->delete();
        return back()->with('success', 'Job delete ho gayi.');
    }
}
