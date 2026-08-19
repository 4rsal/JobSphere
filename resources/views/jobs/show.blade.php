<x-app-layout>
    <div class="bg-navy-900">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <a href="{{ route('home') }}" class="text-navy-300 hover:text-white text-sm inline-flex items-center gap-1">
                &larr; Back to all jobs
            </a>
            <div class="flex items-start justify-between gap-4 mt-4">
                <div>
                    <h1 class="font-display font-bold text-3xl text-white">{{ $job->title }}</h1>
                    <p class="text-navy-200 mt-2">
                        {{ $job->employer->company_name ?? $job->employer->name }}
                        @if ($job->location)
                            &middot; {{ $job->location }}
                        @endif
                    </p>
                </div>
                <span class="shrink-0 bg-emerald-500 text-white text-xs font-medium px-3 py-1 rounded-full capitalize">
                    {{ str_replace('-', ' ', $job->job_type) }}
                </span>
            </div>
        </div>
    </div>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Job Description -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl border border-gray-100 p-6">
                    <h2 class="font-display font-semibold text-navy-900 text-lg mb-4">Job Description</h2>
                    <div class="text-gray-600 text-sm leading-relaxed whitespace-pre-line">{{ $job->description }}</div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1 space-y-4">
                <div class="bg-white rounded-xl border border-gray-100 p-6">
                    <h3 class="font-display font-semibold text-navy-900 text-sm uppercase tracking-wide mb-4">Job Details</h3>
                    <dl class="space-y-3 text-sm">
                        @if ($job->category)
                            <div class="flex justify-between">
                                <dt class="text-gray-500">Category</dt>
                                <dd class="text-navy-900 font-medium">{{ $job->category->name }}</dd>
                            </div>
                        @endif
                        @if ($job->salary_min || $job->salary_max)
                            <div class="flex justify-between">
                                <dt class="text-gray-500">Salary</dt>
                                <dd class="text-navy-900 font-medium">
                                    {{ $job->salary_min ? number_format($job->salary_min) : '' }}
                                    @if ($job->salary_min && $job->salary_max) &ndash; @endif
                                    {{ $job->salary_max ? number_format($job->salary_max) : '' }}
                                </dd>
                            </div>
                        @endif
                        @if ($job->deadline)
                            <div class="flex justify-between">
                                <dt class="text-gray-500">Deadline</dt>
                                <dd class="text-navy-900 font-medium">{{ \Carbon\Carbon::parse($job->deadline)->format('d M Y') }}</dd>
                            </div>
                        @endif
                        <div class="flex justify-between">
                            <dt class="text-gray-500">Posted</dt>
                            <dd class="text-navy-900 font-medium">{{ $job->created_at->diffForHumans() }}</dd>
                        </div>
                    </dl>
                </div>

                <!-- Apply Box -->
                <div class="bg-white rounded-xl border border-gray-100 p-6">
                    @auth
                        @if (auth()->user()->isSeeker())
                            @if ($hasApplied)
                                <div class="text-center">
                                    <p class="text-emerald-700 bg-emerald-50 rounded-lg py-3 text-sm font-medium">You've applied to this job</p>
                                </div>
                            @else
                                <form action="{{ route('applications.store', $job) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                                    @csrf
                                    <div>
                                        <label class="block text-sm font-medium text-navy-900 mb-1">Cover Letter (optional)</label>
                                        <textarea name="cover_letter" rows="4" class="w-full rounded-lg border-gray-200 text-sm focus:ring-emerald-500 focus:border-emerald-500" placeholder="Tell them why you're a great fit..."></textarea>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-navy-900 mb-1">Resume (optional)</label>
                                        <input type="file" name="resume" class="w-full text-sm text-gray-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-emerald-50 file:text-emerald-700 file:text-sm">
                                    </div>
                                    <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-medium py-2.5 rounded-lg transition">
                                        Apply Now
                                    </button>
                                </form>
                            @endif
                        @elseif (auth()->user()->isEmployer())
                            <p class="text-sm text-gray-500 text-center">Employers can't apply to jobs.</p>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="block w-full text-center bg-emerald-600 hover:bg-emerald-700 text-white font-medium py-2.5 rounded-lg transition">
                            Log in to Apply
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
