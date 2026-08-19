<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display font-semibold text-xl text-navy-900">Welcome back, {{ auth()->user()->name }}</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-display font-semibold text-navy-900 text-lg">Recent Job Openings</h3>
            <a href="{{ route('home') }}" class="text-sm font-medium text-emerald-700 hover:text-emerald-800">
                Browse all jobs &rarr;
            </a>
        </div>

        @if ($recentJobs->isEmpty())
            <div class="bg-white rounded-xl border border-gray-100 p-12 text-center">
                <p class="text-gray-500">No open jobs right now. Check back soon!</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($recentJobs as $job)
                    <a href="{{ route('jobs.show', $job) }}" class="block bg-white rounded-xl border border-gray-100 p-5 hover:border-emerald-300 hover:shadow-md transition">
                        <h4 class="font-display font-semibold text-navy-900">{{ $job->title }}</h4>
                        <p class="text-sm text-gray-500 mt-1">
                            {{ $job->employer->company_name ?? $job->employer->name }}
                        </p>
                        <span class="inline-block mt-3 bg-emerald-50 text-emerald-700 text-xs font-medium px-3 py-1 rounded-full capitalize">
                            {{ str_replace('-', ' ', $job->job_type) }}
                        </span>
                    </a>
                @endforeach
            </div>
        @endif

        <div class="mt-8">
            <a href="{{ route('applications.mine') }}" class="inline-block bg-navy-900 hover:bg-navy-800 text-white text-sm font-medium px-5 py-2.5 rounded-lg transition">
                View My Applications
            </a>
        </div>
    </div>
</x-app-layout>

