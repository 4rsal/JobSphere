<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display font-semibold text-xl text-navy-900">Manage Jobs</h2>
    </x-slot>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-left text-gray-500 text-xs uppercase tracking-wide">
                <tr>
                    <th class="px-6 py-3">Title</th>
                    <th class="px-6 py-3">Employer</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3">Applications</th>
                    <th class="px-6 py-3"></th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                @foreach ($jobs as $job)
                    <tr>
                        <td class="px-6 py-4 font-medium text-navy-900">{{ $job->title }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $job->employer->company_name ?? $job->employer->name }}</td>
                        <td class="px-6 py-4">
                            <span class="capitalize text-xs font-medium px-2 py-1 rounded-full {{ $job->status == 'open' ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-600' }}">{{ $job->status }}</span>
                        </td>
                        <td class="px-6 py-4 text-gray-500">{{ $job->applications_count }}</td>
                        <td class="px-6 py-4 text-right">
                            <form action="{{ route('admin.jobs.delete', $job) }}" method="POST" onsubmit="return confirm('Delete this job?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-700 text-sm font-medium">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $jobs->links() }}
        </div>
    </div>
</x-app-layout>

