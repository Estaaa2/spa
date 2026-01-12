@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto p-6">
    <!-- Header with Add Staff button -->
    <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
        <h1 class="text-3xl font-bold text-gray-800 dark:text-gray-100">Staff List</h1>

        <a href="{{ route('staff.create') }}"
           class="bg-green-600 hover:bg-green-700 text-white font-semibold px-5 py-2 rounded-lg shadow transition">
            + Add Staff
        </a>
    </div>

    <!-- Table Card -->
    <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl overflow-hidden">
        <table class="w-full border-collapse">
            <thead class="bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-100">
                <tr>
                    <th class="p-4 text-left font-medium">Name</th>
                    <th class="p-4 text-left font-medium">Phone</th>
                    <th class="p-4 text-left font-medium">Status</th>
                    <th class="p-4 text-left font-medium">Role</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($staff as $member)
                    <tr class="border-t border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                        <td class="p-4 text-gray-700 dark:text-gray-200">{{ $member->name }}</td>
                        <td class="p-4 text-gray-700 dark:text-gray-200">{{ $member->phone }}</td>
                        <td class="p-4">
                            <span class="px-3 py-1 rounded-full text-sm font-medium
                                {{ $member->status === 'active' ? 'bg-green-100 text-green-800 dark:bg-green-700 dark:text-green-100' : 'bg-red-100 text-red-800 dark:bg-red-700 dark:text-red-100' }}">
                                {{ ucfirst($member->status) }}
                            </span>
                        </td>
                        <td class="p-4 text-gray-700 dark:text-gray-200">{{ ucfirst($member->roles) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="p-6 text-center text-gray-500 dark:text-gray-400">
                            No staff found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
