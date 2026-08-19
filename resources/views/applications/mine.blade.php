<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display font-semibold text-xl text-navy-900">My Applications</h2>
    </x-slot>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if ($applications->isEmpty())
            <div class="bg-white rounded-xl border border-gray-100 p-12 text-center">
                <p class="text-gray-500">You haven't applied to any jobs yet.</p>
                <a href="{{ route('home') }}" class="inline-block mt-4 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium px-5 py-2.5 rounded-lg transition">
                    Browse Jobs
                </a>
            </div>
        @else
            <div class="space-y-4">
                @foreach ($applications as $application)
                    <div class="bg-white rounded-xl border border-gray-100 p-6 flex items-center justify-between gap-4">
                        <div>
                            <h3 class="font-display font-semibold text-navy-900">
                                <a href="{{ route('jobs.show', $application->job) }}" class="hover:text-emerald-700">{{ $application->job->title }}</a>
                            </h3>
                            <p class="text-sm text-gray-500 mt-1">
                                {{ $application->job->employer->company_name ?? $application->job->employer->name }}
                            </p>
                            <p class="text-xs text-gray-400 mt-1">Applied {{ $application->created_at->diffForHumans() }}</p>
                        </div>
                        <span class="shrink-0 text-xs font-medium px-3 py-1 rounded-full capitalize
                            {{ match($application->status) {
                                'pending' => 'bg-amber-100 text-amber-600',
                                'shortlisted' => 'bg-emerald-100 text-emerald-700',
                                'rejected' => 'bg-red-100 text-red-600',
                                'hired' => 'bg-navy-100 text-navy-700',
                                default => 'bg-gray-100 text-gray-600',
                            } }}">
                            {{ $application->status }}
                        </span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-app-layout>

