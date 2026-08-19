<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display font-semibold text-xl text-navy-900">Admin Dashboard</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
            <div class="bg-white rounded-xl border border-gray-100 p-5">
                <p class="text-sm text-gray-500">Total Users</p>
                <p class="font-display font-bold text-2xl text-navy-900 mt-1">{{ $stats['total_users'] }}</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-100 p-5">
                <p class="text-sm text-gray-500">Employers</p>
                <p class="font-display font-bold text-2xl text-navy-900 mt-1">{{ $stats['total_employers'] }}</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-100 p-5">
                <p class="text-sm text-gray-500">Job Seekers</p>
                <p class="font-display font-bold text-2xl text-navy-900 mt-1">{{ $stats['total_seekers'] }}</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-100 p-5">
                <p class="text-sm text-gray-500">Total Jobs</p>
                <p class="font-display font-bold text-2xl text-navy-900 mt-1">{{ $stats['total_jobs'] }}</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-100 p-5">
                <p class="text-sm text-gray-500">Open Jobs</p>
                <p class="font-display font-bold text-2xl text-emerald-600 mt-1">{{ $stats['open_jobs'] }}</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-100 p-5">
                <p class="text-sm text-gray-500">Total Applications</p>
                <p class="font-display font-bold text-2xl text-navy-900 mt-1">{{ $stats['total_applications'] }}</p>
            </div>
        </div>

        <div class="flex gap-3 mt-8">
            <a href="{{ route('admin.users') }}" class="bg-navy-900 hover:bg-navy-800 text-white text-sm font-medium px-5 py-2.5 rounded-lg transition">
                Manage Users
            </a>
            <a href="{{ route('admin.jobs') }}" class="bg-white border border-gray-200 hover:border-navy-300 text-navy-900 text-sm font-medium px-5 py-2.5 rounded-lg transition">
                Manage Jobs
            </a>
        </div>
    </div>
</x-app-layout>

