<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\JobListing;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    // Seeker job pe apply kare
    public function store(Request $request, JobListing $job)
    {
        $validated = $request->validate([
            'cover_letter' => 'nullable|string',
            'resume' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
        ]);

        // Ek user ek job pe dobara apply na kar sake
        $alreadyApplied = Application::where('job_listing_id', $job->id)
            ->where('user_id', auth()->id())
            ->exists();

        if ($alreadyApplied) {
            return back()->with('error', 'Aap pehle hi is job pe apply kar chuke hain.');
        }

        $resumePath = null;
        if ($request->hasFile('resume')) {
            $resumePath = $request->file('resume')->store('resumes', 'public');
        }

        Application::create([
            'job_listing_id' => $job->id,
            'user_id' => auth()->id(),
            'cover_letter' => $validated['cover_letter'] ?? null,
            'resume' => $resumePath,
        ]);

        return back()->with('success', 'Application submit ho gayi!');
    }

    // Employer: ek specific job ki saari applications dekhe
    public function index(JobListing $job)
    {
        if ($job->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $applications = $job->applications()->with('seeker')->latest()->get();

        return view('applications.index', compact('job', 'applications'));
    }

    // Employer: application ka status update kare (shortlist/reject/hire)
    public function updateStatus(Request $request, Application $application)
    {
        if ($application->job->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'status' => 'required|in:pending,shortlisted,rejected,hired',
        ]);

        $application->update($validated);

        return back()->with('success', 'Application status update ho gaya.');
    }

    // Seeker: apni saari applications dekhe
    public function myApplications()
    {
        $applications = Application::where('user_id', auth()->id())
            ->with(['job.employer', 'job.category'])
            ->latest()
            ->get();

        return view('applications.mine', compact('applications'));
    }
}
