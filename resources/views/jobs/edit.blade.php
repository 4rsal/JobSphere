<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display font-semibold text-xl text-navy-900">Edit Job</h2>
    </x-slot>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <form action="{{ route('jobs.update', $job) }}" method="POST" class="bg-white rounded-xl border border-gray-100 p-6 space-y-5">
            @csrf
            @method('PUT')

            <div>
                <x-input-label for="title" value="Job Title" />
                <x-text-input id="title" name="title" class="block mt-1 w-full" :value="old('title', $job->title)" required />
                <x-input-error :messages="$errors->get('title')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="description" value="Job Description" />
                <textarea id="description" name="description" rows="6" required class="block mt-1 w-full rounded-lg border-gray-300 focus:ring-emerald-500 focus:border-emerald-500">{{ old('description', $job->description) }}</textarea>
                <x-input-error :messages="$errors->get('description')" class="mt-2" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <x-input-label for="category_id" value="Category" />
                    <select id="category_id" name="category_id" class="block mt-1 w-full rounded-lg border-gray-300 focus:ring-emerald-500 focus:border-emerald-500">
                        <option value="">Select category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $job->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="job_type" value="Job Type" />
                    <select id="job_type" name="job_type" required class="block mt-1 w-full rounded-lg border-gray-300 focus:ring-emerald-500 focus:border-emerald-500">
                        @foreach (['full-time', 'part-time', 'remote', 'contract'] as $type)
                            <option value="{{ $type }}" {{ old('job_type', $job->job_type) == $type ? 'selected' : '' }}>
                                {{ ucfirst(str_replace('-', ' ', $type)) }}
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('job_type')" class="mt-2" />
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <x-input-label for="location" value="Location" />
                    <x-text-input id="location" name="location" class="block mt-1 w-full" :value="old('location', $job->location)" />
                    <x-input-error :messages="$errors->get('location')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="deadline" value="Application Deadline" />
                    <x-text-input id="deadline" name="deadline" type="date" class="block mt-1 w-full" :value="old('deadline', $job->deadline)" />
                    <x-input-error :messages="$errors->get('deadline')" class="mt-2" />
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <x-input-label for="salary_min" value="Minimum Salary" />
                    <x-text-input id="salary_min" name="salary_min" type="number" class="block mt-1 w-full" :value="old('salary_min', $job->salary_min)" />
                    <x-input-error :messages="$errors->get('salary_min')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="salary_max" value="Maximum Salary" />
                    <x-text-input id="salary_max" name="salary_max" type="number" class="block mt-1 w-full" :value="old('salary_max', $job->salary_max)" />
                    <x-input-error :messages="$errors->get('salary_max')" class="mt-2" />
                </div>
            </div>

            <div>
                <x-input-label for="status" value="Status" />
                <select id="status" name="status" required class="block mt-1 w-full sm:w-1/2 rounded-lg border-gray-300 focus:ring-emerald-500 focus:border-emerald-500">
                    <option value="open" {{ old('status', $job->status) == 'open' ? 'selected' : '' }}>Open</option>
                    <option value="closed" {{ old('status', $job->status) == 'closed' ? 'selected' : '' }}>Closed</option>
                </select>
                <x-input-error :messages="$errors->get('status')" class="mt-2" />
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-medium px-6 py-2.5 rounded-lg transition">
                    Update Job
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
