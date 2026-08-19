<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\JobListing;
use Illuminate\Http\Request;

class JobListingController extends Controller
{
    // Sab jobs list karo (home page) — search/filter ke sath
    public function index(Request $request)
    {
        $query = JobListing::where('status', 'open')->with(['category', 'employer']);

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }

        if ($request->filled('job_type')) {
            $query->where('job_type', $request->job_type);
        }

        $jobs = $query->latest()->paginate(9)->withQueryString();
        $categories = Category::all();

        return view('jobs.index', compact('jobs', 'categories'));
    }

    // Job post karne ka form
    public function create()
    {
        $categories = Category::all();
        return view('jobs.create', compact('categories'));
    }

    // Naya job save karo
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'nullable|exists:categories,id',
            'location' => 'nullable|string|max:255',
            'job_type' => 'required|in:full-time,part-time,remote,contract',
            'salary_min' => 'nullable|numeric',
            'salary_max' => 'nullable|numeric',
            'deadline' => 'nullable|date',
        ]);

        $validated['user_id'] = auth()->id();

        JobListing::create($validated);

        return redirect()->route('dashboard')->with('success', 'Job posted successfully!');
    }

    // Ek job ki detail dikhao
    public function show(JobListing $job)
    {
        $job->load(['category', 'employer']);

        $hasApplied = false;
        if (auth()->check() && auth()->user()->isSeeker()) {
            $hasApplied = $job->applications()->where('user_id', auth()->id())->exists();
        }

        return view('jobs.show', compact('job', 'hasApplied'));
    }

    // Edit form
    public function edit(JobListing $job)
    {
        $this->authorizeJobOwner($job);

        $categories = Category::all();
        return view('jobs.edit', compact('job', 'categories'));
    }

    // Update karo
    public function update(Request $request, JobListing $job)
    {
        $this->authorizeJobOwner($job);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'nullable|exists:categories,id',
            'location' => 'nullable|string|max:255',
            'job_type' => 'required|in:full-time,part-time,remote,contract',
            'salary_min' => 'nullable|numeric',
            'salary_max' => 'nullable|numeric',
            'status' => 'required|in:open,closed',
            'deadline' => 'nullable|date',
        ]);

        $job->update($validated);

        return redirect()->route('dashboard')->with('success', 'Job updated successfully!');
    }

    // Delete karo
    public function destroy(JobListing $job)
    {
        $this->authorizeJobOwner($job);

        $job->delete();

        return redirect()->route('dashboard')->with('success', 'Job deleted successfully!');
    }

    // Helper — sirf job ka owner (employer) hi edit/delete kar sake
    private function authorizeJobOwner(JobListing $job)
    {
        if ($job->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }
    }
}
