<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display font-semibold text-xl text-navy-900">
            Applicants for "{{ $job->title }}"
        </h2>
    </x-slot>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if ($applications->isEmpty())
            <div class="bg-white rounded-xl border border-gray-100 p-12 text-center">
                <p class="text-gray-500">No applications yet for this job.</p>
            </div>
        @else
            <div class="space-y-4">
                @foreach ($applications as $application)
                    <div class="bg-white rounded-xl border border-gray-100 p-6">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h3 class="font-display font-semibold text-navy-900">{{ $application->seeker->name }}</h3>
                                <p class="text-sm text-gray-500">{{ $application->seeker->email }}</p>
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

                        @if ($application->cover_letter)
                            <p class="text-sm text-gray-600 mt-3 leading-relaxed">{{ $application->cover_letter }}</p>
                        @endif

                        <div class="flex items-center gap-3 mt-4">
                            @if ($application->resume)
                                <a href="{{ Storage::url($application->resume) }}" target="_blank" class="text-sm font-medium text-emerald-700 hover:text-emerald-800">
                                    View Resume
                                </a>
                            @endif

                            <form action="{{ route('applications.updateStatus', $application) }}" method="POST" class="ms-auto flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <select name="status" onchange="this.form.submit()" class="text-sm rounded-lg border-gray-200 focus:ring-emerald-500 focus:border-emerald-500">
                                    <option value="pending" {{ $application->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="shortlisted" {{ $application->status == 'shortlisted' ? 'selected' : '' }}>Shortlisted</option>
                                    <option value="rejected" {{ $application->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                    <option value="hired" {{ $application->status == 'hired' ? 'selected' : '' }}>Hired</option>
                                </select>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-app-layout>
