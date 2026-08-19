<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\JobListing;
use Illuminate\Http\Request;

class JobApiController extends Controller
{
    // Sab open jobs (search/filter ke sath) — public
    public function index(Request $request)
    {
        $query = JobListing::where('status', 'open')->with(['category', 'employer']);

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('job_type')) {
            $query->where('job_type', $request->job_type);
        }

        $jobs = $query->latest()->paginate(10);

        return response()->json($jobs);
    }

    // Ek job ki detail — public
    public function show(JobListing $job)
    {
        $job->load(['category', 'employer']);
        return response()->json($job);
    }

    // Job post karo — employer only
    public function store(Request $request)
    {
        if (!$request->user()->isEmployer()) {
            return response()->json(['message' => 'Only employers can post jobs'], 403);
        }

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

        $validated['user_id'] = $request->user()->id;

        $job = JobListing::create($validated);

        return response()->json(['message' => 'Job posted successfully', 'job' => $job], 201);
    }

    // Job update karo — sirf owner employer
    public function update(Request $request, JobListing $job)
    {
        if ($job->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'category_id' => 'nullable|exists:categories,id',
            'location' => 'nullable|string|max:255',
            'job_type' => 'sometimes|required|in:full-time,part-time,remote,contract',
            'salary_min' => 'nullable|numeric',
            'salary_max' => 'nullable|numeric',
            'status' => 'sometimes|required|in:open,closed',
            'deadline' => 'nullable|date',
        ]);

        $job->update($validated);

        return response()->json(['message' => 'Job updated successfully', 'job' => $job]);
    }

    // Job delete karo — sirf owner employer
    public function destroy(Request $request, JobListing $job)
    {
        if ($job->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $job->delete();

        return response()->json(['message' => 'Job deleted successfully']);
    }

    // Employer: apni saari jobs
    public function myJobs(Request $request)
    {
        $jobs = JobListing::where('user_id', $request->user()->id)
            ->withCount('applications')
            ->latest()
            ->get();

        return response()->json($jobs);
    }
}
