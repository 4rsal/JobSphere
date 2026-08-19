<x-app-layout>
    <!-- Hero Section -->
    <div class="bg-navy-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <h1 class="font-display font-bold text-4xl sm:text-5xl text-white tracking-tight max-w-2xl">
                Find your next <span class="text-emerald-500">opportunity</span>.
            </h1>
            <p class="mt-4 text-navy-200 max-w-xl text-lg">
                Browse open roles from companies actively hiring — updated daily.
            </p>

            <!-- Search Form -->
            <form action="{{ route('home') }}" method="GET" class="mt-8 bg-white rounded-xl p-3 shadow-lg flex flex-col sm:flex-row gap-3 max-w-3xl">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Job title or keyword"
                    class="flex-1 border-0 focus:ring-2 focus:ring-emerald-500 rounded-lg text-navy-900 placeholder-gray-400"
                >
                <input
                    type="text"
                    name="location"
                    value="{{ request('location') }}"
                    placeholder="Location"
                    class="sm:w-48 border-0 focus:ring-2 focus:ring-emerald-500 rounded-lg text-navy-900 placeholder-gray-400"
                >
                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-medium px-6 py-2 rounded-lg transition">
                    Search
                </button>
            </form>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">

            <!-- Filters Sidebar -->
            <div class="lg:col-span-1">
                <form action="{{ route('home') }}" method="GET" class="bg-white rounded-xl border border-gray-100 p-5 space-y-6 sticky top-6">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="location" value="{{ request('location') }}">

                    <div>
                        <h3 class="font-display font-semibold text-navy-900 text-sm uppercase tracking-wide mb-3">Category</h3>
                        <select name="category" onchange="this.form.submit()" class="w-full rounded-lg border-gray-200 text-sm focus:ring-emerald-500 focus:border-emerald-500">
                            <option value="">All Categories</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <h3 class="font-display font-semibold text-navy-900 text-sm uppercase tracking-wide mb-3">Job Type</h3>
                        <select name="job_type" onchange="this.form.submit()" class="w-full rounded-lg border-gray-200 text-sm focus:ring-emerald-500 focus:border-emerald-500">
                            <option value="">All Types</option>
                            <option value="full-time" {{ request('job_type') == 'full-time' ? 'selected' : '' }}>Full-time</option>
                            <option value="part-time" {{ request('job_type') == 'part-time' ? 'selected' : '' }}>Part-time</option>
                            <option value="remote" {{ request('job_type') == 'remote' ? 'selected' : '' }}>Remote</option>
                            <option value="contract" {{ request('job_type') == 'contract' ? 'selected' : '' }}>Contract</option>
                        </select>
                    </div>

                    @if (request()->anyFilled(['search', 'location', 'category', 'job_type']))
                        <a href="{{ route('home') }}" class="block text-center text-sm text-emerald-700 hover:text-emerald-800 font-medium">
                            Clear all filters
                        </a>
                    @endif
                </form>
            </div>

            <!-- Job Listings -->
            <div class="lg:col-span-3">
                <p class="text-sm text-gray-500 mb-4">{{ $jobs->total() }} {{ Str::plural('job', $jobs->total()) }} found</p>

                <div class="space-y-4">
                    @forelse ($jobs as $job)
                        <a href="{{ route('jobs.show', $job) }}" class="block bg-white rounded-xl border border-gray-100 p-6 hover:border-emerald-300 hover:shadow-md transition">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <h2 class="font-display font-semibold text-lg text-navy-900">{{ $job->title }}</h2>
                                    <p class="text-sm text-gray-500 mt-1">
                                        {{ $job->employer->company_name ?? $job->employer->name }}
                                        @if ($job->location)
                                            &middot; {{ $job->location }}
                                        @endif
                                    </p>
                                </div>
                                <span class="shrink-0 bg-emerald-50 text-emerald-700 text-xs font-medium px-3 py-1 rounded-full capitalize">
                                    {{ str_replace('-', ' ', $job->job_type) }}
                                </span>
                            </div>

                            <p class="text-sm text-gray-600 mt-3 line-clamp-2">{{ $job->description }}</p>

                            <div class="flex items-center gap-4 mt-4 text-xs text-gray-400">
                                @if ($job->category)
                                    <span>{{ $job->category->name }}</span>
                                @endif
                                @if ($job->salary_min || $job->salary_max)
                                    <span>
                                        {{ $job->salary_min ? number_format($job->salary_min) : '' }}
                                        @if ($job->salary_min && $job->salary_max) &ndash; @endif
                                        {{ $job->salary_max ? number_format($job->salary_max) : '' }}
                                    </span>
                                @endif
                                <span>Posted {{ $job->created_at->diffForHumans() }}</span>
                            </div>
                        </a>
                    @empty
                        <div class="bg-white rounded-xl border border-gray-100 p-12 text-center">
                            <p class="text-gray-500">No jobs match your search right now.</p>
                        </div>
                    @endforelse
                </div>

                <div class="mt-8">
                    {{ $jobs->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
