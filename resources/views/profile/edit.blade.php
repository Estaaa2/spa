@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto mt-10 p-6 bg-white dark:bg-gray-800 rounded-lg shadow-md">
    <h1 class="text-2xl font-bold mb-6">Edit Profile</h1>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('profile.update') }}" method="POST" class="space-y-4">
        @csrf
        @method('PATCH')

        <div>
            <label class="block font-medium text-gray-700 dark:text-gray-200">Name</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}"
                   class="w-full border rounded px-3 py-2 dark:bg-gray-700 dark:text-white">
            @error('name') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block font-medium text-gray-700 dark:text-gray-200">Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}"
                   class="w-full border rounded px-3 py-2 dark:bg-gray-700 dark:text-white">
            @error('email') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block font-medium text-gray-700 dark:text-gray-200">New Password</label>
            <input type="password" name="password" placeholder="Leave blank to keep current password"
                   class="w-full border rounded px-3 py-2 dark:bg-gray-700 dark:text-white">
            @error('password') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block font-medium text-gray-700 dark:text-gray-200">Confirm Password</label>
            <input type="password" name="password_confirmation"
                   class="w-full border rounded px-3 py-2 dark:bg-gray-700 dark:text-white">
        </div>

        <div class="flex gap-3">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Update Profile
            </button>

            <a href="{{ route('dashboard') }}" class="px-4 py-2 border rounded">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
