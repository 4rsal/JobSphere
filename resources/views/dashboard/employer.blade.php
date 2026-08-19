<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-display font-semibold text-xl text-navy-900">
                My Posted Jobs
            </h2>
            <a href="{{ route('jobs.create') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition">
                + Post a Job
            </a>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if ($jobs->isEmpty())
            <div class="bg-white rounded-xl border border-gray-100 p-12 text-center">
                <h3 class="font-display font-semibold text-navy-900 text-lg">No jobs posted yet</h3>
                <p class="text-gray-500 text-sm mt-2">Post your first job to start receiving applications.</p>
                <a href="{{ route('jobs.create') }}" class="inline-block mt-4 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium px-5 py-2.5 rounded-lg transition">
                    Post a Job
                </a>
            </div>
        @else
            <div class="space-y-4">
                @foreach ($jobs as $job)
                    <div class="bg-white rounded-xl border border-gray-100 p-6 flex items-center justify-between gap-4">
                        <div>
                            <h3 class="font-display font-semibold text-navy-900">{{ $job->title }}</h3>
                            <div class="flex items-center gap-3 mt-1 text-sm text-gray-500">
                                <span class="capitalize">{{ str_replace('-', ' ', $job->job_type) }}</span>
                                <span>&middot;</span>
                                <span class="{{ $job->status == 'open' ? 'text-emerald-600' : 'text-red-500' }} capitalize font-medium">{{ $job->status }}</span>
                                <span>&middot;</span>
                                <span>{{ $job->applications_count }} {{ Str::plural('application', $job->applications_count) }}</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <a href="{{ route('applications.index', $job) }}" class="text-sm font-medium text-navy-700 hover:text-navy-900 border border-gray-200 px-3 py-1.5 rounded-lg transition">
                                View Applicants
                            </a>
                            <a href="{{ route('jobs.edit', $job) }}" class="text-sm font-medium text-navy-700 hover:text-navy-900 border border-gray-200 px-3 py-1.5 rounded-lg transition">
                                Edit
                            </a>
                            <form action="{{ route('jobs.destroy', $job) }}" method="POST" onsubmit="return confirm('Delete this job?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-sm font-medium text-red-600 hover:text-red-700 border border-red-100 px-3 py-1.5 rounded-lg transition">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-app-layout>

